@extends('my.layout')
@section('title', 'Dashboard')
@section('content')
<h3>{{ $employee->employee_name }} ({{ $employee->employee_code }})</h3>
<p>Today: In {{ $today->InTime ?? '-' }}, Out {{ $today->OutTime ?? '-' }}</p>
<h5>This month</h5>
<p>@foreach ($summary as $label => $count)<span class="badge badge-light-primary fs-6 me-2">{{ $label }}: {{ $count }}</span>@endforeach</p>
<h5>Leave left</h5>
<p>@forelse ($balances as $type => $b)<span class="badge badge-light-success fs-6 me-2">{{ $type }}: {{ $b['left'] }}</span>@empty Leave setting nei. @endforelse</p>
@endsection
