<x-default-layout>
    <style>
        .table> :not(caption)>*>* { padding: 0.35rem !important; }
        @media print {
            body * { visibility: hidden; }
            #printArea, #printArea * { visibility: visible; }
            #printArea { position: absolute; left: 0; top: 0; width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
    @php
        $badge = fn($p) => $p >= 80 ? 'success' : ($p >= 60 ? 'primary' : ($p >= 40 ? 'warning' : 'danger'));
        $monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    @endphp

    <div class="app-toolbar py-3 py-lg-6 no-print">
        <div class="app-container d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h3>Employee Performance Report</h3>
            </div>
        </div>
    </div>

    <div class="app-content flex-column-fluid">
        <div class="app-container">
            <div class="card card-flush">
                <div class="card-header py-5 no-print">
                    <form method="GET" action="{{ route('employee_performance_report') }}" class="row g-3 align-items-end w-100">
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Report Type</label>
                            <select name="type" id="reportType" class="form-select form-select-sm">
                                <option value="monthly" @selected($type === 'monthly')>Monthly</option>
                                <option value="yearly" @selected($type === 'yearly')>Yearly</option>
                            </select>
                        </div>
                        <div class="col-md-2" id="monthBox">
                            <label class="form-label fw-semibold">Month</label>
                            <input type="month" name="month" value="{{ $month }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2" id="yearBox">
                            <label class="form-label fw-semibold">Year</label>
                            <input type="number" name="year" value="{{ $year }}" min="2000" max="2100" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Branch</label>
                            <select name="branch_id" id="reportBranch" class="form-select form-select-sm">
                                <option value="">All Branches</option>
                                @foreach ($allEmpBranch as $id => $name)
                                    <option value="{{ $id }}" @selected($branchId == $id)>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Employee</label>
                            <select name="employee_id" id="reportEmployee" class="form-select form-select-sm">
                                <option value="">All Employees</option>
                                @foreach ($employees as $id => $name)
                                    <option value="{{ $id }}" @selected($employeeId == $id)>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12 d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-primary">Show Report</button>
                            <button type="button" class="btn btn-sm btn-light-info" onclick="window.print()">Print</button>
                            <a class="btn btn-sm btn-light-success" href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}">Export Excel (CSV)</a>
                        </div>
                    </form>
                </div>

                <div class="card-body" id="printArea">
                    <h4 class="mb-1">
                        {{ $type === 'monthly' ? 'Monthly' : 'Yearly' }} Performance Report
                        -
                        {{ $type === 'monthly' ? \Carbon\Carbon::createFromFormat('Y-m-d', $month . '-01')->format('F Y') : $year }}
                    </h4>
                    <div class="text-muted mb-5">Protita performance type e maximum mark: {{ $max }}</div>

                    @if ($report->isEmpty())
                        <div class="alert alert-warning">Ei filter e kono performance entry paoa jayni.</div>
                    @elseif ($type === 'monthly')
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle fs-6">
                                <thead>
                                    <tr class="fw-bold text-uppercase fs-7">
                                        <th>SL</th>
                                        <th>Employee</th>
                                        @foreach ($types as $t)
                                            <th class="text-center">{{ $t->performance_name }}<br><span class="text-muted">/ {{ $max }}</span></th>
                                        @endforeach
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($report as $r)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ optional($r['employee'])->employee_name }}</td>
                                            @foreach ($types as $t)
                                                <td class="text-center">{{ isset($r['marks'][$t->id]) ? (float) $r['marks'][$t->id] : '-' }}</td>
                                            @endforeach
                                            <td class="text-center fw-bold">{{ (float) $r['total'] }} / {{ $r['max'] }}</td>
                                            <td class="text-center"><span class="badge badge-light-{{ $badge($r['percent']) }} fs-6">{{ $r['percent'] }} %</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle fs-7">
                                <thead>
                                    <tr class="fw-bold text-uppercase">
                                        <th>SL</th>
                                        <th>Employee</th>
                                        @foreach ($monthNames as $mn)
                                            <th class="text-center">{{ $mn }} %</th>
                                        @endforeach
                                        <th class="text-center">Months</th>
                                        <th class="text-center">Avg Mark / Month</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Overall %</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($report as $r)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ optional($r['employee'])->employee_name }}</td>
                                            @for ($m = 1; $m <= 12; $m++)
                                                <td class="text-center">{{ isset($r['months'][$m]) ? $r['months'][$m]['percent'] : '-' }}</td>
                                            @endfor
                                            <td class="text-center">{{ $r['months_count'] }}</td>
                                            <td class="text-center">{{ $r['avg_total'] }}</td>
                                            <td class="text-center fw-bold">{{ (float) $r['total'] }} / {{ $r['max'] }}</td>
                                            <td class="text-center"><span class="badge badge-light-{{ $badge($r['percent']) }} fs-6">{{ $r['percent'] }} %</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-default-layout>

<script>
    function toggleReportType() {
        var yearly = $('#reportType').val() === 'yearly';
        $('#monthBox').toggleClass('d-none', yearly);
        $('#yearBox').toggleClass('d-none', !yearly);
    }
    $('#reportType').on('change', toggleReportType);
    toggleReportType();

    $('#reportBranch').on('change', function () {
        var $emp = $('#reportEmployee').empty().append('<option value="">All Employees</option>');
        var branch = $(this).val();
        if (!branch) return;
        var url = '{{ route('employeePerformanceBranchDetails', ':id') }}'.replace(':id', branch);
        $.getJSON(url, function (data) {
            $.each(data, function (k, v) { $emp.append('<option value="' + v.id + '">' + v.employee_name + '</option>'); });
        });
    });
</script>
