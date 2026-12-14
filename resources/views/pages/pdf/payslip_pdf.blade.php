<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Payslip</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        table { width: 100%; border-collapse: collapse; }
        .slip { page-break-after: always; }
        .slip.last { page-break-after: auto; }
        .center { text-align: center; }
        .right { text-align: right; }
        .company { font-size: 17px; font-weight: bold; text-transform: uppercase; margin: 0; }
        .muted { color: #555; font-size: 10px; }
        .title { margin: 8px 0 10px; padding: 5px 0; border-top: 1px solid #333; border-bottom: 1px solid #333;
                 font-size: 13px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        .info td { padding: 3px 4px; vertical-align: top; }
        .info .label { width: 17%; font-weight: bold; }
        .info .sep { width: 2%; }
        .box th, .box td { border: 1px solid #777; padding: 4px 6px; }
        .box th { background: #e9ecef; text-align: left; }
        .box .total td { font-weight: bold; background: #f5f5f5; }
        .att td { border: 1px solid #777; padding: 4px 6px; text-align: center; }
        .att .h { background: #e9ecef; font-weight: bold; }
        .net { margin-top: 10px; border: 2px solid #333; }
        .net td { padding: 7px 8px; font-size: 13px; font-weight: bold; }
        .sign td { padding-top: 46px; text-align: center; }
        .sign span { border-top: 1px solid #333; padding: 3px 14px; display: inline-block; font-size: 10px; }
        .status { font-size: 10px; font-weight: bold; }
    </style>
</head>

<body>
    @foreach ($slips as $s)
        @php
            $incomes = $s['incomes'];
            $deductions = $s['deductions'];
            $rowCount = max($incomes->count() + 1, $deductions->count());   // +1 = Basic Salary
            $m = $s['salary'];
        @endphp

        <div class="slip {{ $loop->last ? 'last' : '' }}">
            <div class="center">
                <p class="company">{{ $company->company_name ?? '' }}</p>
                <div class="muted">
                    {{ $company->company_address ?? '' }}
                    @if (!empty($company->company_mobile))
                        &nbsp;|&nbsp; Mobile: {{ $company->company_mobile }}
                    @endif
                </div>
            </div>

            <div class="center title">Payslip &mdash; {{ $s['month_label'] }}</div>

            {{-- Employee info --}}
            <table class="info">
                <tr>
                    <td class="label">Employee Name</td><td class="sep">:</td><td>{{ $s['employee_name'] }}</td>
                    <td class="label">Employee ID</td><td class="sep">:</td><td>{{ $s['employee_code'] }}</td>
                </tr>
                <tr>
                    <td class="label">Designation</td><td class="sep">:</td><td>{{ $s['designation'] }}</td>
                    <td class="label">Department</td><td class="sep">:</td><td>{{ $s['department'] }}</td>
                </tr>
                <tr>
                    <td class="label">Company</td><td class="sep">:</td><td>{{ $s['branch'] }}</td>
                    <td class="label">Joining Date</td><td class="sep">:</td><td>{{ $s['joining_date'] }}</td>
                </tr>
                <tr>
                    <td class="label">A/C Number</td><td class="sep">:</td><td>{{ $s['ac_number'] }}</td>
                    <td class="label">Salary Status</td><td class="sep">:</td>
                    <td class="status">{{ $m->status == 1 ? 'Approved' : 'Pending (not approved yet)' }}</td>
                </tr>
            </table>

            {{-- Attendance summary --}}
            <table class="att" style="margin: 8px 0;">
                <tr class="h">
                    <td class="h">Working Days</td><td class="h">Present</td><td class="h">Leave</td><td class="h">Absent</td>
                </tr>
                <tr>
                    <td>{{ $m->working_days }}</td><td>{{ $m->present_days }}</td>
                    <td>{{ $m->leave_days }}</td><td>{{ $m->absent_days }}</td>
                </tr>
            </table>

            {{-- Earnings | Deductions --}}
            <table>
                <tr>
                    <td style="width:50%; padding-right:5px; vertical-align:top;">
                        <table class="box">
                            <tr><th>Earnings</th><th class="right" style="width:35%;">Amount</th></tr>
                            <tr><td>Basic Salary</td><td class="right">{{ number_format($m->basic_salary, 2) }}</td></tr>
                            @foreach ($incomes as $i)
                                <tr><td>{{ $i->head_name }}</td><td class="right">{{ number_format($i->amount, 2) }}</td></tr>
                            @endforeach
                            @for ($k = $incomes->count() + 1; $k < $rowCount; $k++)
                                <tr><td>&nbsp;</td><td>&nbsp;</td></tr>
                            @endfor
                            <tr class="total"><td>Total Earnings</td><td class="right">{{ number_format($s['total_earning'], 2) }}</td></tr>
                        </table>
                    </td>
                    <td style="width:50%; padding-left:5px; vertical-align:top;">
                        <table class="box">
                            <tr><th>Deductions</th><th class="right" style="width:35%;">Amount</th></tr>
                            @forelse ($deductions as $d)
                                <tr><td>{{ $d->head_name }}</td><td class="right">{{ number_format($d->amount, 2) }}</td></tr>
                            @empty
                                <tr><td>-</td><td class="right">0.00</td></tr>
                            @endforelse
                            @for ($k = max($deductions->count(), 1); $k < $rowCount; $k++)
                                <tr><td>&nbsp;</td><td>&nbsp;</td></tr>
                            @endfor
                            <tr class="total"><td>Total Deductions</td><td class="right">{{ number_format($s['total_deduction'], 2) }}</td></tr>
                        </table>
                    </td>
                </tr>
            </table>

            {{-- Net payable --}}
            <table class="net">
                <tr>
                    <td>Net Payable</td>
                    <td class="right">{{ number_format($s['net_payble'], 2) }}</td>
                </tr>
            </table>
            <p style="margin: 6px 0 0;"><b>In words:</b> {{ $s['in_words'] }}</p>

            {{-- Signatures --}}
            <table class="sign">
                <tr>
                    <td><span>Prepared By</span></td>
                    <td><span>HR / Accounts</span></td>
                    <td><span>Authorized Signature</span></td>
                    <td><span>Employee Signature</span></td>
                </tr>
            </table>

            <p class="muted center" style="margin-top: 14px;">
                This is a computer generated payslip. Printed on {{ now()->format('d-m-Y h:i A') }}
            </p>
        </div>
    @endforeach
</body>

</html>