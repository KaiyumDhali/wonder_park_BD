<?php

namespace App\Http\Controllers\Hradmin;

use App\Http\Controllers\Controller;
use App\Services\AttendanceSummary;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceSummaryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read attendance|write attendance|create attendance');
    }

    public function index(Request $request)
    {
        $input = $request->validate([
            'type' => 'nullable|in:monthly,yearly',
            'month' => 'nullable|date_format:Y-m',
            'year' => 'nullable|integer|min:2000|max:2100',
            'employee_id' => 'nullable|integer',
        ]);
        $type = $input['type'] ?? 'monthly';
        $month = $input['month'] ?? now()->format('Y-m');
        $year = (int) ($input['year'] ?? now()->year);
        $employeeId = isset($input['employee_id']) ? (int) $input['employee_id'] : null;

        $from = $type === 'yearly' ? Carbon::create($year, 1, 1) : Carbon::parse("$month-01");
        $to = $type === 'yearly' ? $from->copy()->endOfYear()->startOfDay() : $from->copy()->endOfMonth()->startOfDay();

        $rows = (new AttendanceSummary())->report($from, $to, $employeeId);
        $period = $type === 'yearly' ? "Year $year" : $from->format('F Y');
        $to = $to->min(Carbon::today());
        $data = compact('rows', 'type', 'month', 'year', 'employeeId', 'from', 'to', 'period');

        if ($request->boolean('pdf')) {
            return Pdf::loadView('pages.pdf.attendance_summary_report_pdf', $data)
                ->setPaper('a4', 'landscape')
                ->stream('attendance-summary-' . ($type === 'yearly' ? $year : $month) . '.pdf');
        }

        $data['employees'] = DB::table('employees')->where('status', 1)->orderBy('employee_name')
            ->get(['id', 'employee_code', 'employee_name']);

        return view('pages.hradmin.attendance.summary', $data);
    }
}
