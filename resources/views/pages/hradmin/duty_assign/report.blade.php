<x-default-layout>
    <div class="px-5">
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <div class="card mb-6"><div class="card-body">
            <h3>Shift Attendance</h3>
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4"><label class="form-label">Employee</label>
                    <select class="form-select form-select-sm" name="employee_id" data-control="select2">
                        <option value="">All employees</option>
                        @foreach ($employees as $e)
                            <option value="{{ $e->id }}" @selected($employeeId == $e->id)>{{ $e->employee_code }} - {{ $e->employee_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">From</label><input type="date" class="form-control form-control-sm" name="from" value="{{ $from->toDateString() }}" required></div>
                <div class="col-md-3"><label class="form-label">To (up to 31 days)</label><input type="date" class="form-control form-control-sm" name="to" value="{{ $to->toDateString() }}" required></div>
                <div class="col-md-2"><button class="btn btn-sm btn-primary">Show</button></div>
            </form>
        </div></div>

        <div class="card mb-6"><div class="card-body table-responsive">
            <table class="table table-row-bordered">
                <thead><tr class="fw-bold"><th>Employee</th><th>Present</th><th>Late</th><th>Night duty</th><th>Night allowance</th></tr></thead>
                <tbody>
                    @foreach ($summary as $s)
                        <tr><td>{{ $s['employee'] }}</td><td>{{ $s['present'] }}</td><td>{{ $s['late'] }}</td><td>{{ $s['night'] }}</td><td>{{ number_format($s['allowance'], 2) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div></div>

        <div class="card"><div class="card-body table-responsive">
            <table class="table table-row-bordered">
                <thead><tr class="fw-bold"><th>Duty date</th><th>Employee</th><th>Shift</th><th>In</th><th>Out</th><th>Hours</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach ($rows as $r)
                        <tr><td>{{ $r['date'] }}</td><td>{{ $r['employee'] }}</td><td>{{ $r['shift'] }}</td><td>{{ $r['in'] ?? '-' }}</td><td>{{ $r['out'] ?? '-' }}</td><td>{{ $r['hours'] ?? '-' }}</td><td>{{ $r['status'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div></div>
    </div>
</x-default-layout>
