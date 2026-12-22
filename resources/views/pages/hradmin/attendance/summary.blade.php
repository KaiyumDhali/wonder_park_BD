<x-default-layout>
    <div class="px-5">
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <div class="card mb-6"><div class="card-body">
            <h3 class="mb-5">Attendance Summary Report</h3>
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-2"><label class="form-label">Report type</label>
                    <select class="form-select form-select-sm" name="type" id="report_type">
                        <option value="monthly" @selected($type === 'monthly')>Monthly</option>
                        <option value="yearly" @selected($type === 'yearly')>Yearly</option>
                    </select>
                </div>
                <div class="col-md-2 period-monthly"><label class="form-label">Month</label>
                    <input type="month" class="form-control form-control-sm" name="month" value="{{ $month }}">
                </div>
                <div class="col-md-2 period-yearly"><label class="form-label">Year</label>
                    <input type="number" class="form-control form-control-sm" name="year" min="2000" max="2100" value="{{ $year }}">
                </div>
                <div class="col-md-4"><label class="form-label">Employee</label>
                    <select class="form-select form-select-sm" name="employee_id" data-control="select2">
                        <option value="">All employees</option>
                        @foreach ($employees as $e)
                            <option value="{{ $e->id }}" @selected($employeeId === (int) $e->id)>{{ $e->employee_code }} - {{ $e->employee_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-sm btn-primary">Show</button>
                    <button class="btn btn-sm btn-danger" name="pdf" value="1" formtarget="_blank">PDF</button>
                </div>
            </form>
        </div></div>

        <div class="card mb-6"><div class="card-body table-responsive">
            <div class="fw-bold mb-3">{{ $period }} (best attendance first)</div>
            <table class="table table-row-bordered align-middle">
                <thead><tr class="fw-bold">
                    <th>Rank</th><th>Employee</th><th>Department</th><th>Working days</th><th>Present</th><th>Absent</th>
                    <th>Late</th><th>Leave</th><th>Holiday</th><th>Weekend</th><th>Night Off</th><th>Extra duty</th><th class="min-w-150px">Attendance %</th>
                </tr></thead>
                <tbody>
                    @forelse ($rows as $r)
                        <tr>
                            <td>{{ $r['rank'] ?? '-' }}</td>
                            <td>{{ $r['code'] }} - {{ $r['name'] }}<div class="text-muted fs-8">{{ $r['designation'] }}</div></td>
                            <td>{{ $r['department'] }}</td>
                            <td>{{ $r['working'] }}</td><td>{{ $r['present'] }}</td><td>{{ $r['absent'] }}</td>
                            <td>{{ $r['late'] }}</td><td>{{ $r['leave'] }}</td><td>{{ $r['holiday'] }}</td>
                            <td>{{ $r['weekend'] }}</td><td>{{ $r['night_off'] }}</td><td>{{ $r['extra'] }}</td>
                            <td>
                                @if ($r['ratio'] === null)
                                    -
                                @else
                                    <span class="fw-bold">{{ number_format($r['ratio'], 2) }}%</span>
                                    <div class="progress h-6px">
                                        <div class="progress-bar {{ $r['ratio'] >= 90 ? 'bg-success' : ($r['ratio'] >= 75 ? 'bg-warning' : 'bg-danger') }}" style="width: {{ $r['ratio'] }}%"></div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="13" class="text-center">No data found</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="text-muted fs-8">Attendance % = Present / Working days. Weekend, holiday, approved leave and Night Off are not working days.</div>
        </div></div>

        @if ($type === 'yearly' && $rows)
            <div class="card"><div class="card-body table-responsive">
                <div class="fw-bold mb-3">Month wise attendance %</div>
                <table class="table table-row-bordered">
                    <thead><tr class="fw-bold"><th>Employee</th>
                        @foreach (range(1, 12) as $m) <th>{{ date('M', mktime(0, 0, 0, $m, 1)) }}</th> @endforeach
                    </tr></thead>
                    <tbody>
                        @foreach ($rows as $r)
                            <tr><td>{{ $r['name'] }}</td>
                                @foreach (range(1, 12) as $m) <td>{{ $r['months'][sprintf('%d-%02d', $year, $m)] ?? '-' }}</td> @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div></div>
        @endif
    </div>

    <script>
        (function () {
            const type = document.getElementById('report_type');
            const toggle = () => ['monthly', 'yearly'].forEach(t =>
                document.querySelector('.period-' + t).style.display = type.value === t ? '' : 'none');
            type.addEventListener('change', toggle);
            toggle();
        })();
    </script>
</x-default-layout>
