<?php

namespace App\Http\Controllers\Hradmin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DutyAssignController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read timetable|write timetable|create timetable', ['only' => ['index', 'report']]);
        $this->middleware('permission:create timetable', ['only' => ['store', 'nightOffStore']]);
        $this->middleware('permission:write timetable', ['only' => ['shift', 'destroy', 'nightOffDestroy']]);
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

        // table na thakle null: page e SQL run korar kotha bolbe
        $nightOffs = Schema::hasTable('night_offs') ? DB::table('night_offs as n')
            ->join('employees as e', 'e.id', '=', 'n.employee_id')
            ->select('n.*', 'e.employee_code', 'e.employee_name')
            ->orderByDesc('n.date')->limit(300)->get() : null;

        return view('pages.hradmin.duty_assign.index', compact('shifts', 'employees', 'assigns', 'nightOffs'));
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

    public function nightOffStore(Request $request)
    {
        if (!Schema::hasTable('night_offs')) {
            return back()->withErrors('Run database/sql/night_off.sql first.');
        }
        $data = $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'integer|exists:employees,id',
            'off_from' => 'required|date',
            'off_to' => 'required|date|after_or_equal:off_from',
            'is_off' => 'required|boolean',
        ]);
        $from = Carbon::parse($data['off_from'])->startOfDay();
        $to = Carbon::parse($data['off_to'])->startOfDay();
        if ($from->diffInDays($to) > 30) {
            return back()->withInput()->withErrors('Night Off can be set for at most 31 days at a time.');
        }

        // ager set thakle notun ta boshbe
        for ($day = $from->copy(); $day->lte($to); $day->addDay()) {
            foreach (array_unique($data['employee_ids']) as $employeeId) {
                DB::table('night_offs')->updateOrInsert(
                    ['employee_id' => $employeeId, 'date' => $day->toDateString()],
                    ['is_off' => (bool) $data['is_off'], 'created_by' => Auth::user()->name, 'created_at' => now(), 'updated_at' => now()]
                );
            }
        }

        return back()->with(['message' => 'Night Off saved.', 'alert-type' => 'success']);
    }

    public function nightOffDestroy($id)
    {
        DB::table('night_offs')->where('id', $id)->delete();

        return back()->with(['message' => 'Removed. This date is automatic again.', 'alert-type' => 'success']);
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
        $rows = [];
        $summary = [];

        if ($request->has('from')) {
            foreach ($employeeId ? $employees->where('id', $employeeId) : $employees as $e) {
                $sum = ['employee' => $e->employee_code . ' - ' . $e->employee_name, 'present' => 0, 'late' => 0, 'night' => 0, 'allowance' => 0];

                foreach ((new \App\Services\ShiftAttendance())->days($e->id, $from, $to) as $date => $d) {
                    ['shift' => $shift, 'in' => $in, 'out' => $out, 'late' => $late, 'night_off' => $nightOff] = $d;
                    $rows[] = [
                        'date' => $date,
                        'employee' => $sum['employee'],
                        'shift' => $shift->name ?? 'No shift',
                        'in' => $in?->format('d M h:i A'),
                        'out' => $out?->format('d M h:i A'),
                        'hours' => $out ? gmdate('H:i', $out->getTimestamp() - $in->getTimestamp()) : null,
                        'status' => $nightOff ? ($in ? 'Extra duty (Night Off)' : 'Night Off') : (!$in ? 'No punch' : ($late ? 'Late' : 'Present')),
                    ];
                    if ($in) {
                        $sum['present']++;
                        $sum['late'] += $late ? 1 : 0;
                        if ($shift && $shift->is_night) {
                            $sum['night']++;
                            $sum['allowance'] += $shift->night_allowance;
                        }
                    }
                }
                $summary[] = $sum;
            }
        }

        return view('pages.hradmin.duty_assign.report', compact('employees', 'employeeId', 'from', 'to', 'rows', 'summary'));
    }
}
