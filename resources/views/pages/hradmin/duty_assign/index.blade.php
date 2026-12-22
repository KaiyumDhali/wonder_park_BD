<x-default-layout>
    <div class="px-5">
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        @if (session('message'))
            <div class="alert alert-{{ session('alert-type') }}">{{ session('message') }}</div>
        @endif

        <div class="card mb-6"><div class="card-body">
            <h3>Shifts</h3>
            <p class="text-muted">Add start and end time in Set Timetable, then set the details here.</p>
            @foreach ($shifts as $s)
                <form method="POST" action="{{ route('duty_assign.shift', $s->id) }}" class="row g-3 align-items-end mb-4">
                    @csrf
                    <div class="col-md-2 fw-bold">{{ $s->start_time }} to {{ $s->end_time }}</div>
                    <div class="col-md-3"><label class="form-label">Shift name</label><input class="form-control form-control-sm" name="name" value="{{ $s->name }}" required></div>
                    <div class="col-md-2"><label class="form-label">Late after</label><input type="time" class="form-control form-control-sm" name="late_time" value="{{ substr($s->late_time ?? '', 0, 5) }}" required></div>
                    <div class="col-md-2"><label class="form-label">Allowance per night</label><input type="number" step="0.01" min="0" class="form-control form-control-sm" name="night_allowance" value="{{ $s->night_allowance }}"></div>
                    <div class="col-md-2"><label class="form-check"><input type="checkbox" class="form-check-input" name="is_night" value="1" @checked($s->is_night)> Night shift</label></div>
                    <div class="col-md-1"><button class="btn btn-sm btn-light-primary">Save</button></div>
                </form>
            @endforeach
        </div></div>

        <div class="card mb-6"><div class="card-body">
            <h3>Assign duty for dates</h3>
            <p class="text-muted">After the end date the employee goes back to the default shift.</p>
            <form method="POST" action="{{ route('duty_assign.store') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-4"><label class="form-label">Employees</label>
                    <select class="form-select form-select-sm" name="employee_ids[]" data-control="select2" multiple required>
                        @foreach ($employees as $e)
                            <option value="{{ $e->id }}">{{ $e->employee_code }} - {{ $e->employee_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">Shift</label>
                    <select class="form-select form-select-sm" name="work_time_id" required>
                        @foreach ($shifts->whereNotNull('name') as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><label class="form-label">From</label><input type="date" class="form-control form-control-sm" name="from_date" value="{{ old('from_date') }}" required></div>
                <div class="col-md-2"><label class="form-label">To</label><input type="date" class="form-control form-control-sm" name="to_date" value="{{ old('to_date') }}" required></div>
                <div class="col-md-1"><button class="btn btn-sm btn-primary">Assign</button></div>
            </form>
        </div></div>

        <div class="card mb-6"><div class="card-body">
            <h3>Night Off (manual)</h3>
            <p class="text-muted">The day after a night duty is Night Off automatically. Use this only to change it. Without a manual entry the automatic rule applies.</p>
            @if ($nightOffs === null)
                <div class="alert alert-warning mb-0">Run database/sql/night_off.sql once to use manual Night Off.</div>
            @else
                <form method="POST" action="{{ route('night_off.store') }}" class="row g-3 align-items-end mb-5">
                    @csrf
                    <div class="col-md-4"><label class="form-label">Employees</label>
                        <select class="form-select form-select-sm" name="employee_ids[]" data-control="select2" multiple required>
                            @foreach ($employees as $e)
                                <option value="{{ $e->id }}">{{ $e->employee_code }} - {{ $e->employee_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3"><label class="form-label">Action</label>
                        <select class="form-select form-select-sm" name="is_off">
                            <option value="1">Give Night Off</option>
                            <option value="0" @selected(old('is_off') === '0')>Cancel Night Off (working day)</option>
                        </select>
                    </div>
                    <div class="col-md-2"><label class="form-label">From</label><input type="date" class="form-control form-control-sm" name="off_from" value="{{ old('off_from') }}" required></div>
                    <div class="col-md-2"><label class="form-label">To</label><input type="date" class="form-control form-control-sm" name="off_to" value="{{ old('off_to') }}" required></div>
                    <div class="col-md-1"><button class="btn btn-sm btn-primary">Save</button></div>
                </form>
                <div class="table-responsive">
                    <table class="table table-row-bordered">
                        <thead><tr class="fw-bold"><th>Employee</th><th>Date</th><th>Manual setting</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($nightOffs as $n)
                                <tr>
                                    <td>{{ $n->employee_code }} - {{ $n->employee_name }}</td>
                                    <td>{{ $n->date }}</td>
                                    <td>{{ $n->is_off ? 'Night Off' : 'Night Off cancelled' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('night_off.destroy', $n->id) }}" onsubmit="return confirm('Go back to automatic for this date?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-light-danger">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4">No manual entry. All automatic.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div></div>

        <div class="card"><div class="card-body table-responsive">
            <table class="table table-row-bordered">
                <thead><tr class="fw-bold"><th>Employee</th><th>Shift</th><th>From</th><th>To</th><th></th></tr></thead>
                <tbody>
                    @forelse ($assigns as $a)
                        <tr>
                            <td>{{ $a->employee_code }} - {{ $a->employee_name }}</td>
                            <td>{{ $a->shift_name }} ({{ $a->start_time }} to {{ $a->end_time }})</td>
                            <td>{{ $a->from_date }}</td>
                            <td>{{ $a->to_date }}</td>
                            <td>
                                <form method="POST" action="{{ route('duty_assign.destroy', $a->id) }}" onsubmit="return confirm('Remove this duty?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No duty assigned yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div></div>
    </div>
</x-default-layout>
