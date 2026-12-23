@section('title', 'My Leave')
<x-default-layout>
@include('my._alerts')
<div class="card card-flush mb-5">
<div class="card-header"><h3 class="card-title fw-bold">Leave balance</h3></div>
<div class="card-body pt-0">
@include('my._balances')
</div>
</div>
<div class="card card-flush mb-5">
<div class="card-header"><h3 class="card-title fw-bold">Apply for leave</h3></div>
<div class="card-body pt-0">
<form method="POST" action="{{ route('my.leaves.store') }}" class="row g-4 align-items-end">
@csrf
<div class="col-md-3"><label class="form-label fw-semibold">Leave type</label><select name="leave_type" class="form-select form-select-solid" required>@foreach (['Casual', 'Sick', 'Annual', 'Special'] as $t)<option value="{{ $t }}" @selected(old('leave_type') === $t)>{{ $t }}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label fw-semibold">From</label><input type="date" name="leave_start_date" value="{{ old('leave_start_date') }}" class="form-control form-control-solid" required></div>
<div class="col-md-2"><label class="form-label fw-semibold">To</label><input type="date" name="leave_end_date" value="{{ old('leave_end_date') }}" class="form-control form-control-solid" required></div>
<div class="col-md-3"><label class="form-label fw-semibold">Alternative employee</label><select name="alternative_employee_id" class="form-select form-select-solid"><option value="">-- Select --</option>@foreach ($alternatives as $id => $name)<option value="{{ $id }}" @selected((int) old('alternative_employee_id') === $id)>{{ $name }}</option>@endforeach</select></div>
<div class="col-md-10"><label class="form-label fw-semibold">Reason</label><input name="reason_for_leave" value="{{ old('reason_for_leave') }}" maxlength="155" class="form-control form-control-solid" required></div>
<div class="col-md-2"><button class="btn btn-primary w-100">Apply</button></div>
</form>
</div>
</div>
<div class="card card-flush mb-5">
<div class="card-header"><h3 class="card-title fw-bold">Leave history</h3></div>
<div class="card-body pt-0">
<div class="table-responsive"><table class="table table-row-dashed table-row-gray-300 align-middle gy-4">
<thead><tr class="fw-bold text-muted text-uppercase fs-7"><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Alternative</th><th>Status</th><th></th></tr></thead>
<tbody>
@forelse ($entries as $e)
@php
    $state = \App\Http\Controllers\Employee\MyController::state($e);
    $color = ['Approved' => 'success', 'Rejected' => 'danger'][$state] ?? 'warning';
    $waiting = !$e->department_status ? 'Department' : (!$e->hr_status ? 'HR' : 'Management');
@endphp
<tr><td class="fw-semibold">{{ $e->leave_type }}</td><td>{{ $e->leave_start_date ?? '-' }}</td><td>{{ $e->leave_end_date ?? '-' }}</td><td>{{ $e->total_days }}</td><td>{{ $names[$e->alternative_employee_id] ?? '-' }}</td><td><span class="badge badge-light-{{ $color }}">{{ $state }}</span>@if ($state === 'Pending')<div class="text-muted fs-8">Waiting for {{ $waiting }}</div>@endif</td>
<td class="text-end">@if ($state === 'Pending' && !$e->department_status && !$e->hr_status && !$e->management_status)
<form method="POST" action="{{ route('my.leaves.cancel', $e->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-light-danger">Cancel</button></form>
@endif</td></tr>
@empty
<tr><td colspan="7" class="text-center text-muted py-10">No leave application yet.</td></tr>
@endforelse
</tbody></table></div>
</div>
</div>
</x-default-layout>
