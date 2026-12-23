@extends('my.layout')
@section('title', 'My Ledger')
@section('content')
<h5>Ledger</h5>
<table class="table table-sm"><tr><th>Date</th><th>Remarks</th><th>Debit</th><th>Credit</th></tr>
@forelse ($rows as $r)<tr><td>{{ $r->date }}</td><td>{{ $r->remarks }}</td><td>{{ $r->debit }}</td><td>{{ $r->credit }}</td></tr>
@empty <tr><td colspan="4">No entry.</td></tr>@endforelse
<tr><th colspan="2">Total</th><th>{{ number_format($rows->sum('debit'), 2) }}</th><th>{{ number_format($rows->sum('credit'), 2) }}</th></tr>
</table>
<h5>Loan</h5>
<table class="table table-sm"><tr><th>Title</th><th>Amount</th><th>Start</th><th>End</th></tr>
@forelse ($loans as $l)<tr><td>{{ $l->title }}</td><td>{{ $l->amount }}</td><td>{{ $l->start_date }}</td><td>{{ $l->end_date }}</td></tr>
@empty <tr><td colspan="4">No loan.</td></tr>@endforelse
</table>
@endsection
