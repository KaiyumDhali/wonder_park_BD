<?php
namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\EmpBranch;
use App\Models\Employee;
use App\Models\EmployeePerformance;
use App\Models\PerformanceType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeePerformanceController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:read employee performance|write employee performance|create employee performance', ['only' => ['index', 'show', 'report']]);
        $this->middleware('permission:create employee performance', ['only' => ['create', 'store']]);
        $this->middleware('permission:write employee performance', ['only' => ['edit', 'update', 'destroy']]);
    }

    // ---------- helpers ----------

    private function max(): int
    {
        return EmployeePerformance::MAX_MARK;
    }

    private function percent($total, $max): float
    {
        return $max > 0 ? round(($total / $max) * 100, 2) : 0;
    }

    /** "2026-12" => [2026, 12] */
    private function parseMonth(string $value): array
    {
        $date = Carbon::createFromFormat('Y-m-d', $value . '-01')->startOfMonth();
        return [$date->year, $date->month];
    }

    private function doneBy(): string
    {
        $user = Auth::user();
        return trim((string) ($user->name ?? '')) ?: (string) ($user->email ?? '');
    }

    private function marksRules(): array
    {
        return [
            'marks'     => 'required|array',
            'marks.*'   => 'required|numeric|min:0|max:' . $this->max(),
            'remarks'   => 'nullable|array',
            'remarks.*' => 'nullable|string|max:255',
        ];
    }

    private function marksMessages(): array
    {
        return [
            'marks.*.required' => 'Marks are required for every performance type.',
            'marks.*.numeric'  => 'Marks must be a number.',
            'marks.*.min'      => 'Marks cannot be less than 0.',
            'marks.*.max'      => 'Marks cannot be more than ' . $this->max() . '.',
        ];
    }

    // ---------- ajax ----------

    public function employeePerformanceBranchDetails($id)
    {
        $employees = Employee::where('status', 1)
            ->where('branch_id', $id)
            ->select('employees.id', 'employees.employee_name')
            ->get();
        return response()->json($employees);
    }

    /** Entry form er mark table (HTML) + oi mase age entry thakle edit link */
    public function employeePerformancType(Request $request, $id)
    {
        $types = PerformanceType::where('status', 1)->orderBy('id')->get();

        $editUrl = null;
        if ($request->filled('month') && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            [$year, $month] = $this->parseMonth($request->month);
            $row = EmployeePerformance::where('employee_id', $id)
                ->where('performance_year', $year)
                ->where('performance_month', $month)
                ->orderBy('id')->first();
            if ($row) {
                $editUrl = route('employee_performance.edit', $row->id);
            }
        }

        $html = view('pages.employee.employee_performance._marks', [
            'types'   => $types,
            'marks'   => collect(),
            'remarks' => collect(),
            'max'     => $this->max(),
        ])->render();

        return response()->json([
            'html'     => $html,
            'count'    => $types->count(),
            'edit_url' => $editUrl,
        ]);
    }

    // ---------- CRUD (ek employee + ek month = ekta entry) ----------

    public function index()
    {
        $entries = EmployeePerformance::select(
                DB::raw('MIN(id) as id'),
                'employee_id',
                'performance_year',
                'performance_month',
                DB::raw('SUM(performance_rate) as total'),
                DB::raw('COUNT(*) as items'),
                DB::raw('MAX(done_by) as done_by')
            )
            ->with('employee:id,employee_name,employee_code')
            ->groupBy('employee_id', 'performance_year', 'performance_month')
            ->orderByDesc('performance_year')
            ->orderByDesc('performance_month')
            ->orderByRaw('MIN(id) DESC')
            ->get();

        return view('pages.employee.employee_performance.index', [
            'entries' => $entries,
            'max'     => $this->max(),
        ]);
    }

    public function create()
    {
        $allEmpBranch = EmpBranch::where('status', 1)->pluck('branch_name', 'id')->all();
        return view('pages.employee.employee_performance.employee_performance_add', compact('allEmpBranch'));
    }

    public function store(Request $request)
    {
        $request->validate(array_merge([
            'employee_id'       => 'required|exists:employees,id',
            'performance_month' => 'required|date_format:Y-m',
        ], $this->marksRules()), $this->marksMessages());

        [$year, $month] = $this->parseMonth($request->performance_month);

        $typeIds = PerformanceType::where('status', 1)->pluck('id');
        if ($typeIds->isEmpty()) {
            return back()->withInput()->withErrors(['marks' => 'There is no active Performance Type.']);
        }
        foreach ($typeIds as $typeId) {
            if (!isset($request->marks[$typeId])) {
                return back()->withInput()->withErrors(['marks' => 'Marks are required for every performance type.']);
            }
        }

        $existing = EmployeePerformance::where('employee_id', $request->employee_id)
            ->where('performance_year', $year)
            ->where('performance_month', $month)
            ->orderBy('id')->first();
        if ($existing) {
            return back()->withInput()->withErrors([
                'performance_month' => 'An entry already exists for this employee in this month. Edit it here: ' . route('employee_performance.edit', $existing->id),
            ]);
        }

        $doneBy = $this->doneBy();
        $date   = sprintf('%04d-%02d-01', $year, $month);

        DB::transaction(function () use ($request, $typeIds, $year, $month, $date, $doneBy) {
            foreach ($typeIds as $typeId) {
                EmployeePerformance::create([
                    'employee_id'       => $request->employee_id,
                    'performance_date'  => $date,
                    'performance_month' => $month,
                    'performance_year'  => $year,
                    'performance_id'    => $typeId,
                    'performance_rate'  => $request->marks[$typeId],
                    'remarks'           => $request->remarks[$typeId] ?? null,
                    'done_by'           => $doneBy,
                ]);
            }
        });

        return redirect()->route('employee_performance.index')->with([
            'message'    => 'successfully created !',
            'alert-type' => 'success',
        ]);
    }

    /** Index theke "View" -> oi employee er monthly report */
    public function show($id)
    {
        $row = EmployeePerformance::findOrFail($id);
        return redirect()->route('employee_performance_report', [
            'type'        => 'monthly',
            'month'       => sprintf('%04d-%02d', $row->performance_year, $row->performance_month),
            'employee_id' => $row->employee_id,
        ]);
    }

    public function edit($id)
    {
        $row  = EmployeePerformance::findOrFail($id);
        $rows = EmployeePerformance::where('employee_id', $row->employee_id)
            ->where('performance_year', $row->performance_year)
            ->where('performance_month', $row->performance_month)
            ->get();

        // active type + age je type e mark deya hoyechilo (pore inactive hole-o)
        $types = PerformanceType::where('status', 1)
            ->orWhereIn('id', $rows->pluck('performance_id'))
            ->orderBy('id')->get();

        return view('pages.employee.employee_performance.employee_performance_edit', [
            'row'      => $row,
            'employee' => Employee::find($row->employee_id),
            'types'    => $types,
            'marks'    => $rows->pluck('performance_rate', 'performance_id'),
            'remarks'  => $rows->pluck('remarks', 'performance_id'),
            'max'      => $this->max(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $row = EmployeePerformance::findOrFail($id);
        $request->validate($this->marksRules(), $this->marksMessages());

        $existingTypeIds = EmployeePerformance::where('employee_id', $row->employee_id)
            ->where('performance_year', $row->performance_year)
            ->where('performance_month', $row->performance_month)
            ->pluck('performance_id');
        $allowedIds = PerformanceType::where('status', 1)->pluck('id')->merge($existingTypeIds)->unique();

        $doneBy = $this->doneBy();
        $date   = sprintf('%04d-%02d-01', $row->performance_year, $row->performance_month);

        DB::transaction(function () use ($request, $row, $allowedIds, $doneBy, $date) {
            foreach ($request->marks as $typeId => $mark) {
                if (!$allowedIds->contains((int) $typeId)) {
                    continue;
                }
                EmployeePerformance::updateOrCreate(
                    [
                        'employee_id'       => $row->employee_id,
                        'performance_year'  => $row->performance_year,
                        'performance_month' => $row->performance_month,
                        'performance_id'    => $typeId,
                    ],
                    [
                        'performance_date' => $date,
                        'performance_rate' => $mark,
                        'remarks'          => $request->remarks[$typeId] ?? null,
                        'done_by'          => $doneBy,
                    ]
                );
            }
        });

        return redirect()->route('employee_performance.index')->with([
            'message'    => 'successfully updated !',
            'alert-type' => 'info',
        ]);
    }

    /** Oi employee er oi mase'r sob entry delete */
    public function destroy($id)
    {
        $row = EmployeePerformance::findOrFail($id);
        EmployeePerformance::where('employee_id', $row->employee_id)
            ->where('performance_year', $row->performance_year)
            ->where('performance_month', $row->performance_month)
            ->delete();

        return redirect()->route('employee_performance.index')->with([
            'message'    => 'successfully deleted !',
            'alert-type' => 'warning',
        ]);
    }

    // ---------- Report (monthly / yearly) ----------

    public function report(Request $request)
    {
        $type  = $request->input('type') === 'yearly' ? 'yearly' : 'monthly';
        $month = preg_match('/^\d{4}-\d{2}$/', (string) $request->input('month')) ? $request->input('month') : now()->format('Y-m');
        $year  = (int) $request->input('year', now()->year);
        $branchId   = $request->input('branch_id');
        $employeeId = $request->input('employee_id');

        $query = EmployeePerformance::query()
            ->with('employee:id,employee_name,employee_code,branch_id');

        if ($branchId) {
            $query->whereHas('employee', fn ($q) => $q->where('branch_id', $branchId));
        }
        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        if ($type === 'monthly') {
            [$y, $m] = $this->parseMonth($month);
            $query->where('performance_year', $y)->where('performance_month', $m);
        } else {
            $query->where('performance_year', $year);
        }

        $rows  = $query->get();
        $max   = $this->max();
        $types = collect();
        $report = collect();

        $byName = fn ($item) => strtolower(optional($item['employee'])->employee_name ?? '');

        if ($type === 'monthly') {
            $types = PerformanceType::whereIn('id', $rows->pluck('performance_id')->unique())->orderBy('id')->get();

            $report = $rows->groupBy('employee_id')->map(function ($items) use ($max) {
                $total = $items->sum('performance_rate');
                $possible = $items->count() * $max;
                return [
                    'employee' => $items->first()->employee,
                    'marks'    => $items->pluck('performance_rate', 'performance_id'),
                    'total'    => $total,
                    'max'      => $possible,
                    'percent'  => $this->percent($total, $possible),
                ];
            })->sortBy($byName)->values();
        } else {
            $report = $rows->groupBy('employee_id')->map(function ($items) use ($max) {
                $months = $items->groupBy('performance_month')->map(function ($m) use ($max) {
                    $total = $m->sum('performance_rate');
                    $possible = $m->count() * $max;
                    return ['total' => $total, 'max' => $possible, 'percent' => $this->percent($total, $possible)];
                });
                $total = $months->sum('total');
                $possible = $months->sum('max');
                return [
                    'employee'     => $items->first()->employee,
                    'months'       => $months,
                    'months_count' => $months->count(),
                    'avg_total'    => $months->count() ? round($total / $months->count(), 2) : 0,
                    'total'        => $total,
                    'max'          => $possible,
                    'percent'      => $this->percent($total, $possible),
                ];
            })->sortBy($byName)->values();
        }

        if ($request->input('export') === 'csv') {
            return $this->exportCsv($type, $report, $types, $month, $year);
        }

        $allEmpBranch = EmpBranch::where('status', 1)->pluck('branch_name', 'id')->all();
        $employees = Employee::where('status', 1)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->orderBy('employee_name')
            ->pluck('employee_name', 'id');

        return view('pages.employee.employee_performance.report', compact(
            'type', 'month', 'year', 'branchId', 'employeeId', 'allEmpBranch', 'employees', 'report', 'types', 'max'
        ));
    }

    private function exportCsv($type, $report, $types, $month, $year)
    {
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $filename = $type === 'monthly' ? "performance_report_{$month}.csv" : "performance_report_{$year}.csv";

        return response()->streamDownload(function () use ($type, $report, $types, $monthNames) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // Excel e Bangla/UTF-8 thik dekhanor jonno

            if ($type === 'monthly') {
                fputcsv($out, array_merge(['SL', 'Employee'], $types->pluck('performance_name')->all(), ['Total', 'Out Of', 'Percentage %']));
                foreach ($report as $i => $r) {
                    $line = [$i + 1, optional($r['employee'])->employee_name];
                    foreach ($types as $t) {
                        $line[] = $r['marks'][$t->id] ?? '';
                    }
                    fputcsv($out, array_merge($line, [$r['total'], $r['max'], $r['percent']]));
                }
            } else {
                fputcsv($out, array_merge(['SL', 'Employee'], array_map(fn ($m) => $m . ' %', $monthNames), ['Months', 'Avg Mark/Month', 'Total', 'Out Of', 'Overall %']));
                foreach ($report as $i => $r) {
                    $line = [$i + 1, optional($r['employee'])->employee_name];
                    for ($m = 1; $m <= 12; $m++) {
                        $line[] = isset($r['months'][$m]) ? $r['months'][$m]['percent'] : '';
                    }
                    fputcsv($out, array_merge($line, [$r['months_count'], $r['avg_total'], $r['total'], $r['max'], $r['percent']]));
                }
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
