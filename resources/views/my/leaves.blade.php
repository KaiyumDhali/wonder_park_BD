@extends('my.layout')
@section('title', 'My Leave')
@section('content')
<table class="table table-sm"><tr><th>Type</th><th>Total</th><th>Used</th><th>Pending</th><th>Left</th></tr>
@forelse ($balances as $type => $b)<tr><td>{{ $type }}</td><td>{{ $b['total'] }}</td><td>{{ $b['used'] }}</td><td>{{ $b['pending'] }}</td><td>{{ $b['left'] }}</td></tr>
@empty <tr><td colspan="5">Ei year-er leave setting nei.</td></tr>@endforelse
</table>
<form method="POST" action="{{ route('my.leaves.store') }}" class="row g-3 mb-6">
    @csrf
    <div class="col-md-3"><select name="leave_type" class="form-select" required>@foreach (['Casual', 'Sick', 'Annual', 'Special'] as $t)<option @selected(old('leave_type') === $t)>{{ $t }}</option>@endforeach</select></div>
    <div class="col-md-3"><input type="date" name="leave_start_date" value="{{ old('leave_start_date') }}" class="form-control" required></div>
    <div class="col-md-3"><input type="date" name="leave_end_date" value="{{ old('leave_end_date') }}" class="form-control" required></div>
    <div class="col-md-3"><input name="reason_for_leave" value="{{ old('reason_for_leave') }}" maxlength="155" placeholder="Reason" class="form-control" required></div>
    <div class="col-12"><button class="btn btn-primary">Apply</button></div>
</form>
<table class="table table-sm"><tr><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Status</th><th></th></tr>
@foreach ($entries as $e)
@php $state = \App\Http\Controllers\Employee\MyController::state($e); @endphp
<tr><td>{{ $e->leave_type }}</td><td>{{ $e->leave_start_date }}</td><td>{{ $e->leave_end_date }}</td><td>{{ $e->total_days }}</td><td>{{ $state }}</td>
<td>@if ($state === 'Pending' && !$e->department_status && !$e->hr_status && !$e->management_status)
<form method="POST" action="{{ route('my.leaves.cancel', $e->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-light-danger">Cancel</button></form>@endif</td></tr>
@endforeach
</table>
@endsection
