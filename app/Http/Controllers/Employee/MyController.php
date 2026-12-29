<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Hradmin\AttendanceController;
use App\Http\Controllers\Payroll\PayslipController;
use App\Models\Employee;
use App\Models\EmpPosting;
use App\Models\EmployeeLeaveEntry;
use App\Models\EmployeeLeaveSetting;
use App\Models\EmployeeLedger;
use App\Models\Loan;
use App\Models\MonthlySalary;
use App\Services\AlternativeEmployee;
use App\Services\AttendanceSummary;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

// Employee-r nijer page. employee_id kokhono URL/form theke neoa hoy na.
class MyController extends Controller
{
    private const TYPES = ['Casual' => 'casual_leave', 'Sick' => 'sick_leave', 'Annual' => 'annual_leave', 'Special' => 'special_leave'];

    private function me(): Employee
    {
        $employee = Employee::where('user_id', auth()->id())->where('status', 1)->first();
        abort_unless($employee, 403, 'No active employee is linked to your account. Please contact HR.');

        return $employee;
    }

    public function dashboard()
    {
        $employee = $this->me();
        $rows = $this->attendanceRows($employee, Carbon::today()->startOfMonth());

        return view('my.dashboard', [
            'employee' => $employee,
            'summary'  => $this->summary($rows),
            'today'    => $rows->first(fn ($r) => substr($r->_date, 0, 10) === Carbon::today()->toDateString()),
            'balances' => $this->balances($employee, (int) date('Y')),
        ]);
    }

    public function profile()
    {
        $employee = $this->me()->load('empDepartment', 'empDesignation', 'empBranch');
        // payslip-er moto: shesh posting-i ashol
        $posting = EmpPosting::where('employee_id', $employee->id)->orderByDesc('id')->first();

        return view('my.profile', compact('employee', 'posting'));
    }

    public function updateProfile(Request $request)
    {
        $employee = $this->me();
        $data = $request->validate([
            'mobile'                   => 'nullable|string|max:100',
            'mobile_two'               => 'nullable|string|max:20',
            'present_address'          => 'nullable|string|max:250',
            'permanent_address'        => 'nullable|string|max:350',
            'emergency_contact_person' => 'nullable|string|max:100',
            'emergency_contact_number' => 'nullable|string|max:100',
            'photo'                    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        unset($data['photo']);
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('public/images/employee');
        }
        $employee->update($data);

        return back()->with('success', 'Profile updated.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|string|min:8|confirmed',
        ]);
        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Password changed.');
    }

    public function attendance(Request $request)
    {
        $data = $request->validate(['month' => 'nullable|date_format:Y-m|before_or_equal:' . date('Y-m')]);
        $month = $data['month'] ?? date('Y-m');
        $rows = $this->attendanceRows($this->me(), Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfDay());

        return view('my.attendance', ['rows' => $rows, 'month' => $month, 'summary' => $this->summary($rows)]);
    }

    // Admin-er Attendance Summary (Monthly/Yearly), shudhu nijer data
    public function attendanceSummary(Request $request)
    {
        $employee = $this->me();
        $input = $request->validate([
            'type'  => 'nullable|in:monthly,yearly',
            'month' => 'nullable|date_format:Y-m',
            'year'  => 'nullable|integer|min:2000|max:2100',
        ]);
        $type = $input['type'] ?? 'monthly';
        $month = $input['month'] ?? date('Y-m');
        $year = (int) ($input['year'] ?? date('Y'));

        $from = $type === 'yearly' ? Carbon::create($year, 1, 1) : Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfDay();
        $to = $type === 'yearly' ? $from->copy()->endOfYear()->startOfDay() : $from->copy()->endOfMonth()->startOfDay();
        $rows = (new AttendanceSummary())->report($from, $to, (int) $employee->id);
        // ekjon-er report-e rank-er mane nei
        if ($rows) {
            $rows[0]['rank'] = null;
        }
        $period = $type === 'yearly' ? "Year $year" : $from->format('F Y');
        $to = $to->min(Carbon::today());

        if ($request->boolean('pdf')) {
            return Pdf::loadView('pages.pdf.attendance_summary_report_pdf', compact('rows', 'type', 'year', 'from', 'to', 'period'))
                ->setPaper('a4', 'landscape')->stream('my-attendance-summary.pdf');
        }

        return view('my.attendance_summary', ['row' => $rows[0] ?? null] + compact('type', 'month', 'year', 'period'));
    }

    // Admin report-er eki hisab (shift shoho)
    private function attendanceRows(Employee $employee, Carbon $from)
    {
        $to = $from->copy()->endOfMonth()->min(Carbon::today());

        return app(AttendanceController::class)->attendanceRows((int) $employee->id, $from->toDateString(), $to->toDateString());
    }

    private function summary($rows): array
    {
        return [
            'Present' => $rows->filter(fn ($r) => preg_match('/^\d{1,2}:\d{2}/', (string) $r->InTime))->count(),
            'Late'    => $rows->filter(fn ($r) => str_starts_with((string) $r->LateTime, '-'))->count(),
            'Absent'  => $rows->filter(fn ($r) => in_array($r->InTime, ['Absent', 'A', 'Absences']))->count(),
            'Leave'   => $rows->filter(fn ($r) => $r->InTime === 'Leave')->count(),
        ];
    }

    public function payslips()
    {
        $salaries = MonthlySalary::where('employee_id', $this->me()->id)->where('status', 1)->orderByDesc('salary_month')->get();

        return view('my.payslips', compact('salaries'));
    }

    public function payslipPdf($id)
    {
        $salary = MonthlySalary::where('employee_id', $this->me()->id)->where('status', 1)->findOrFail($id);

        return app(PayslipController::class)->pdf($salary);
    }

    public function leaves()
    {
        $employee = $this->me();

        return view('my.leaves', [
            'alternatives' => AlternativeEmployee::options((int) $employee->id),
            'names'    => Employee::pluck('employee_name', 'id'),
            'balances' => $this->balances($employee, (int) date('Y')),
            'entries'  => EmployeeLeaveEntry::where('employee_id', $employee->id)->orderByDesc('id')->limit(50)->get(),
        ]);
    }

    private function balances(Employee $employee, int $year): array
    {
        $setting = EmployeeLeaveSetting::where('employee_id', $employee->id)->where('leave_year', $year)->orderByDesc('id')->first();
        if (!$setting) {
            return [];
        }
        $entries = EmployeeLeaveEntry::where('employee_id', $employee->id)->where('leave_year', $year)->get();

        $result = [];
        foreach (self::TYPES as $type => $column) {
            $mine = $entries->where('leave_type', $type);
            $used = (float) $mine->where('final_status', 1)->sum('total_days');
            $pending = (float) $mine->filter(fn ($e) => $this->state($e) === 'Pending')->sum('total_days');
            $total = (float) $setting->{$column};
            $result[$type] = ['total' => $total, 'used' => $used, 'pending' => $pending, 'left' => $total - $used - $pending];
        }

        return $result;
    }

    public static function state($e): string
    {
        if ((int) $e->final_status === 1) {
            return 'Approved';
        }
        foreach (['final_status', 'department_status', 'hr_status', 'management_status'] as $column) {
            if ((int) $e->{$column} > 1) {
                return 'Rejected';
            }
        }

        return 'Pending';
    }

    public function applyLeave(Request $request)
    {
        $employee = $this->me();
        $data = $request->validate([
            'leave_type'       => ['required', Rule::in(array_keys(self::TYPES))],
            'leave_start_date' => 'required|date_format:Y-m-d',
            'leave_end_date'   => 'required|date_format:Y-m-d|after_or_equal:leave_start_date',
            'reason_for_leave' => 'required|string|max:155',
            'alternative_employee_id' => 'nullable|integer',
        ]);
        $start = Carbon::parse($data['leave_start_date']);
        $end = Carbon::parse($data['leave_end_date']);
        $fail = fn ($message) => throw ValidationException::withMessages(['leave_start_date' => $message]);
        if ($start->year !== $end->year) {
            $fail('Please apply separately for leave in two different years.');
        }
        $days = (int) $start->diffInDays($end) + 1;

        if (!AlternativeEmployee::allowed($data['alternative_employee_id'] ?? null, (int) $employee->id, $start->toDateString(), $end->toDateString())) {
            throw ValidationException::withMessages(['alternative_employee_id' => 'Selected alternative employee is not available on these dates.']);
        }

        DB::transaction(function () use ($employee, $data, $start, $end, $days, $fail) {
            // double submit thekate lock
            $setting = EmployeeLeaveSetting::where('employee_id', $employee->id)->where('leave_year', $start->year)
                ->orderByDesc('id')->lockForUpdate()->first();
            if (!$setting) {
                $fail('Leave settings for this year are missing. Please contact HR.');
            }
            $overlap = EmployeeLeaveEntry::where('employee_id', $employee->id)
                ->where('leave_start_date', '<=', $end->toDateString())
                ->where('leave_end_date', '>=', $start->toDateString())
                ->get()->contains(fn ($e) => self::state($e) !== 'Rejected');
            if ($overlap) {
                $fail('You already have leave on these dates.');
            }
            if ($days > $this->balances($employee, $start->year)[$data['leave_type']]['left']) {
                $fail('Not enough leave balance.');
            }

            EmployeeLeaveEntry::create($data + [
                'leave_year'             => $start->year,
                'branch_id'              => $setting->branch_id,
                'employee_id'            => $employee->id,
                'leave_application_date' => date('Y-m-d'),
                'total_days'             => $days,
                'department_status'      => 0,
                'hr_status'              => 0,
                'management_status'      => 0,
                'final_status'           => 0,
                'done_by'                => mb_substr(auth()->user()->name, 0, 55),
            ])->forceFill(['leave_settings_id' => $setting->id, 'section_id' => $setting->section_id])->save();
        });

        return back()->with('success', 'Leave application submitted.');
    }

    public function cancelLeave($id)
    {
        $deleted = EmployeeLeaveEntry::where('employee_id', $this->me()->id)->whereKey($id)
            ->where(fn ($q) => $q->whereNull('final_status')->orWhere('final_status', 0))
            ->where(fn ($q) => $q->whereNull('department_status')->orWhere('department_status', 0))
            ->where(fn ($q) => $q->whereNull('hr_status')->orWhere('hr_status', 0))
            ->where(fn ($q) => $q->whereNull('management_status')->orWhere('management_status', 0))
            ->delete();
        if (!$deleted) {
            return back()->withErrors('This leave can no longer be cancelled.');
        }

        return back()->with('success', 'Leave cancelled.');
    }

    public function ledger()
    {
        $employee = $this->me();

        return view('my.ledger', [
            'rows'  => EmployeeLedger::where('employee_id', $employee->id)->orderBy('date')->orderBy('id')->get(),
            'loans' => Loan::where('employee_id', $employee->id)->orderByDesc('id')->get(),
        ]);
    }
}
