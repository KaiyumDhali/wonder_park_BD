<?php

namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\EmpBranch;
use App\Models\EmpPosting;
use App\Models\MonthlySalary;
use App\Models\MonthlySalaryDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Payslip = Monthly Salary (PayrollCalculator) er employee-wise rup.
 *
 *  - monthly_salaries         : basic, income, deduction, net, attendance summary
 *  - monthly_salary_details   : head-wise income / deduction rows
 *
 * Alada kono payslip table lage na; Salary Sheet generate korle payslip ready.
 */
class PayslipController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:read payslips|write payslips|create payslips');
    }

    /** Payslip page (month + branch filter). */
    public function index()
    {
        $allEmpBranch = EmpBranch::where('status', 1)->pluck('branch_name', 'id')->all();

        return view('pages.payroll.payslips.index', compact('allEmpBranch'));
    }

    /** Month + branch (0 = all) er payslip list (JSON). */
    public function list($month, $branch = 0)
    {
        $this->assertMonth($month);

        $rows = $this->salaryQuery($month, (int) $branch)->get()->map(fn ($ms) => [
            'id'            => $ms->id,
            'employee_code' => $ms->employee_code,
            'employee_name' => $ms->employee_name,
            'basic_salary'  => (float) $ms->basic_salary,
            'income'        => (float) $ms->income,
            'deduction'     => (float) $ms->deduction,
            'net_payble'    => (float) $ms->net_payble,
            'present_days'  => $ms->present_days,
            'absent_days'   => $ms->absent_days,
            'status'        => (int) $ms->status,
        ]);

        return response()->json($rows);
    }

    /** Ek jon employee-er payslip PDF. */
    public function pdf(MonthlySalary $monthlySalary)
    {
        $salaries = collect([$monthlySalary]);

        return $this->renderPdf($this->buildPayslips($salaries), 'payslip-' . $monthlySalary->salary_month . '-' . $monthlySalary->employee_id . '.pdf');
    }

    /** Mash-er shob (ba branch-wise) payslip ek PDF-e, ek page-e ek jon. */
    public function monthPdf($month, $branch = 0)
    {
        $this->assertMonth($month);

        $salaries = $this->salaryQuery($month, (int) $branch)->get();
        abort_if($salaries->isEmpty(), 404, 'No salary found for this month. Please generate the salary sheet first.');

        return $this->renderPdf($this->buildPayslips($salaries), 'payslips-' . $month . '.pdf');
    }

    // ------------------------------------------------------------------

    private function assertMonth(string $month): void
    {
        abort_unless(preg_match('/^\d{4}-\d{2}$/', $month), 404);
    }

    private function salaryQuery(string $month, int $branchID)
    {
        return MonthlySalary::where('salary_month', $month)
            ->when($branchID, fn ($q) => $q->where('monthly_salaries.branch_id', $branchID))
            ->join('employees', 'employees.id', '=', 'monthly_salaries.employee_id')
            ->orderBy('employees.order')
            ->select('monthly_salaries.*', 'employees.employee_name', 'employees.employee_code');
    }

    /** Salary row gulo theke payslip-er data toiri (N+1 chhara). */
    private function buildPayslips(Collection $salaries): array
    {
        $employeeIds = $salaries->pluck('employee_id')->unique();

        $employees = DB::table('employees')->whereIn('id', $employeeIds)->get()->keyBy('id');
        // latest posting-i ashol (PayrollCalculator-er moto): id ASC -> keyBy shesh ta rakhe
        $postings = EmpPosting::whereIn('employee_id', $employeeIds)->orderBy('id')->get()->keyBy('employee_id');

        $designations = DB::table('emp_designations')->pluck('designation_name', 'id');
        $departments  = DB::table('emp_departments')->pluck('department_name', 'id');
        $branches     = DB::table('emp_branches')->pluck('branch_name', 'id');

        $details = MonthlySalaryDetail::whereIn('monthly_salary_id', $salaries->pluck('id'))
            ->orderBy('id')->get()->groupBy('monthly_salary_id');

        $slips = [];
        foreach ($salaries as $ms) {
            $emp  = $employees->get($ms->employee_id);
            $post = $postings->get($ms->employee_id);
            $rows = $details->get($ms->id, collect());

            $income    = (float) $ms->income;
            $basic     = (float) $ms->basic_salary;
            $deduction = (float) $ms->deduction;

            $slips[] = [
                'salary'       => $ms,
                'month_label'  => Carbon::parse($ms->salary_month . '-01')->format('F, Y'),
                'employee_name' => $emp->employee_name ?? '',
                'employee_code' => $emp->employee_code ?? '',
                'designation'  => $designations[$post->designation_id ?? $emp->designation_id ?? 0] ?? '',
                'department'   => $departments[$post->department_id ?? $emp->department_id ?? 0] ?? '',
                'branch'       => $branches[$ms->branch_id ?? $post->branch_id ?? 0] ?? '',
                'joining_date' => !empty($post->joining_date) ? Carbon::parse($post->joining_date)->format('d-m-Y') : '',
                'ac_number'    => $post->ac_number ?? '',
                'incomes'      => $rows->where('head_type', 'Income')->values(),
                'deductions'   => $rows->where('head_type', 'Deduction')->values(),
                'total_earning' => round($basic + $income, 2),
                'total_deduction' => round($deduction, 2),
                'net_payble'   => (float) $ms->net_payble,
                'in_words'     => $this->amountInWords((float) $ms->net_payble),
            ];
        }

        return $slips;
    }

    private function renderPdf(array $slips, string $fileName)
    {
        $company = CompanySetting::where('status', 1)->orderByDesc('id')->first();

        $pdf = Pdf::loadView('pages.pdf.payslip_pdf', [
            'slips'   => $slips,
            'company' => $company,
        ]);
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream($fileName);
    }

    /** 12500.50 => "Twelve Thousand Five Hundred Taka and Fifty Paisa Only" (lakh/crore system). */
    private function amountInWords(float $amount): string
    {
        $amount = round($amount, 2);
        $taka   = (int) floor($amount);
        $paisa  = (int) round(($amount - $taka) * 100);

        $words = $taka > 0 ? $this->numberToWords($taka) . ' Taka' : 'Zero Taka';
        if ($paisa > 0) {
            $words .= ' and ' . $this->numberToWords($paisa) . ' Paisa';
        }

        return $words . ' Only';
    }

    private function numberToWords(int $n): string
    {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve',
            'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        $below100 = function (int $x) use ($ones, $tens) {
            return $x < 20 ? $ones[$x] : trim($tens[intdiv($x, 10)] . ' ' . $ones[$x % 10]);
        };

        $parts = [];
        foreach ([10000000 => 'Crore', 100000 => 'Lakh', 1000 => 'Thousand', 100 => 'Hundred'] as $unit => $label) {
            if ($n >= $unit) {
                $q = intdiv($n, $unit);
                $parts[] = ($q >= 100 ? $this->numberToWords($q) : $below100($q)) . ' ' . $label;
                $n %= $unit;
            }
        }
        if ($n > 0) {
            $parts[] = $below100($n);
        }

        return trim(implode(' ', $parts));
    }
}