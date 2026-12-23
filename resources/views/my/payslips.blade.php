@extends('my.layout')
@section('title', 'My Payslips')
@section('content')
<table class="table">
<tr><th>Month</th><th>Net payable</th><th></th></tr>
@forelse ($salaries as $s)
<tr><td>{{ $s->salary_month }}</td><td>{{ number_format($s->net_payble, 2) }}</td><td><a href="{{ route('my.payslip', $s->id) }}" target="_blank">PDF</a></td></tr>
@empty <tr><td colspan="3">Kono approved payslip nei.</td></tr>
@endforelse
</table>
@endsection
