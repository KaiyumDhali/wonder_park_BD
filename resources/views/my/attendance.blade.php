@extends('my.layout')
@section('title', 'My Attendance')
@section('content')
<form class="d-flex gap-2 mb-3"><input type="month" name="month" value="{{ $month }}" max="{{ date('Y-m') }}" class="form-control w-auto"><button class="btn btn-primary">Show</button></form>
<p>@foreach ($summary as $label => $count)<span class="badge badge-light-primary fs-6 me-2">{{ $label }}: {{ $count }}</span>@endforeach</p>
<table class="table table-sm table-row-bordered">
<tr><th>Date</th><th>Day</th><th>In</th><th>Out</th><th>Work time</th></tr>
@foreach ($rows as $r)
<tr><td>{{ $r->_date }}</td><td>{{ $r->Day }}</td><td class="{{ str_starts_with((string) $r->LateTime, '-') ? 'text-danger' : '' }}">{{ $r->InTime }}</td><td>{{ $r->OutTime }}</td><td>{{ $r->WorkTime }}</td></tr>
@endforeach
</table>
@endsection
