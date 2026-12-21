<?php

namespace App\Http\Controllers\Hradmin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DutyAssignController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read timetable|write timetable|create timetable', ['only' => ['index', 'report']]);
        $this->middleware('permission:create timetable', ['only' => ['store']]);
        $this->middleware('permission:write timetable', ['only' => ['shift', 'destroy']]);
    }

    public function index()
    {
        $shifts = DB::table('work_times')->orderBy('id')->get();
        $employees = DB::table('employees')->where('status', 1)->orderBy('employee_name')->get(['id', 'employee_code', 'employee_name']);
        $assigns = DB::table('duty_assigns as d')
            ->join('employees as e', 'e.id', '=', 'd.employee_id')
            ->join('work_times as w', 'w.id', '=', 'd.work_time_id')
            ->select('d.*', 'e.employee_code', 'e.employee_name', 'w.name as shift_name', 'w.start_time', 'w.end_time')
            ->orderByDesc('d.from_date')->limit(300)->get();

        return view('pages.hradmin.duty_assign.index', compact('shifts', 'employees', 'assigns'));
    }

    public function shift(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'late_time' => 'required',
            'night_allowance' => 'nullable|numeric|min:0',
        ]);
        $data['is_night'] = $request->boolean('is_night');
        $data['night_allowance'] = $data['night_allowance'] ?? 0;
        DB::table('work_times')->where('id', $id)->update($data);

        return back()->with(['message' => 'Shift saved.', 'alert-type' => 'success']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'integer|exists:employees,id',
            'work_time_id' => 'required|exists:work_times,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);

        // একই তারিখে এক জনের দুইটা duty হবে না
        $busy = DB::table('duty_assigns as d')->join('employees as e', 'e.id', '=', 'd.employee_id')
            ->whereIn('d.employee_id', $data['employee_ids'])
            ->where('d.from_date', '<=', $data['to_date'])->where('d.to_date', '>=', $data['from_date'])
            ->pluck('e.employee_name')->unique();
        if ($busy->isNotEmpty()) {
            return back()->withInput()->withErrors('Already assigned in these dates: ' . $busy->implode(', '));
        }

        DB::table('duty_assigns')->insert(array_map(fn ($employeeId) => [
            'employee_id' => $employeeId,
            'work_time_id' => $data['work_time_id'],
            'from_date' => $data['from_date'],
            'to_date' => $data['to_date'],
            'created_by' => Auth::user()->name,
            'created_at' => now(),
            'updated_at' => now(),
        ], array_unique($data['employee_ids'])));

        return back()->with(['message' => 'Duty assigned.', 'alert-type' => 'success']);
    }

    public function destroy($id)
    {
        DB::table('duty_assigns')->where('id', $id)->delete();

        return back()->with(['message' => 'Duty removed.', 'alert-type' => 'success']);
    }

    public function report(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'nullable|integer',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);
        $from = Carbon::parse($data['from'] ?? now()->startOfMonth())->startOfDay();
        $to = Carbon::parse($data['to'] ?? now())->startOfDay();
        if ($from->diffInDays($to) > 30) {
            $to = $from->copy()->addDays(30);
        }
        $employeeId = $data['employee_id'] ?? null;

        $employees = DB::table('employees')->where('status', 1)->orderBy('employee_name')
            ->get(['id', 'employee_code', 'employee_name', 'work_time_id']);
        $shifts = DB::table('work_times')->get()->keyBy('id');
        $rows = [];
        $summary = [];

        if ($request->has('from')) {
            foreach ($employeeId ? $employees->where('id', $employeeId) : $employees as $e) {
                $assigns = DB::table('duty_assigns')->where('employee_id', $e->id)
                    ->where('from_date', '<=', $to->toDateString())
                    ->where('to_date', '>=', $from->copy()->subDay()->toDateString())->get();
                $punches = DB::table('attendances')->where('employee_id', $e->id)
                    ->whereBetween('date_time_record', [$from->copy()->subDays(2), $to->copy()->addDays(3)])
                    ->orderBy('date_time_record')->pluck('date_time_record')
                    ->map(fn ($t) => Carbon::parse($t));
                $last = null; // আগের duty-তে ব্যবহার হওয়া শেষ punch
                $sum = ['employee' => $e->employee_code . ' - ' . $e->employee_name, 'present' => 0, 'late' => 0, 'night' => 0, 'allowance' => 0];

                // আগের রাতের punch আলাদা করতে এক দিন আগে থেকে শুরু
                for ($day = $from->copy()->subDay(); $day->lte($to); $day->addDay()) {
                    $date = $day->toDateString();
                    $assign = $assigns->first(fn ($a) => $a->from_date <= $date && $a->to_date >= $date);
                    $shift = $shifts->get($assign->work_time_id ?? $e->work_time_id);
                    $row = ['date' => $date, 'employee' => $sum['employee'], 'shift' => $shift->name ?? 'No shift', 'in' => null, 'out' => null, 'hours' => null, 'status' => 'No shift set'];

                    if ($shift) {
                        $start = Carbon::parse("$date {$shift->start_time}");
                        $end = Carbon::parse("$date {$shift->end_time}");
                        if ($end->lte($start)) {
                            $end->addDay(); // রাত পার হওয়া duty
                        }
                        $open = $start->copy()->subHours(4);
                        $close = $end->copy()->addHours(6);
                        $used = $punches->filter(fn ($t) => $t->between($open, $close) && (! $last || $t->gt($last)))->values();
                        $in = $used->first();
                        $row['status'] = 'No punch';

                        if ($in) {
                            $last = $used->last();
                            $out = $last->diffInMinutes($in, true) >= 1 ? $last : null;
                            $lateAt = Carbon::parse("$date " . ($shift->late_time ?? $shift->start_time));
                            if ($end->toDateString() !== $date && $lateAt->lt($open)) {
                                $lateAt->addDay();
                            }
                            $row['in'] = $in->format('d M h:i A');
                            $row['out'] = $out?->format('d M h:i A');
                            $row['hours'] = $out ? gmdate('H:i', (int) abs($out->diffInSeconds($in))) : null;
                            $row['status'] = $in->gt($lateAt) ? 'Late' : 'Present';
                        }
                    }

                    if ($day->lt($from)) {
                        continue;
                    }
                    if ($row['in']) {
                        $sum['present']++;
                        $sum['late'] += $row['status'] === 'Late' ? 1 : 0;
                        if ($shift->is_night) {
                            $sum['night']++;
                            $sum['allowance'] += $shift->night_allowance;
                        }
                    }
                    $rows[] = $row;
                }
                $summary[] = $sum;
            }
        }

        return view('pages.hradmin.duty_assign.report', compact('employees', 'employeeId', 'from', 'to', 'rows', 'summary'));
    }
}
