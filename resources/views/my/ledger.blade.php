@section('title', 'My Ledger')
<x-default-layout>
@include('my._alerts')
<div class="card card-flush mb-5">
<div class="card-header"><h3 class="card-title fw-bold">Ledger</h3></div>
<div class="card-body pt-0">
<div class="table-responsive"><table class="table table-row-dashed table-row-gray-300 align-middle gy-4">
<thead><tr class="fw-bold text-muted text-uppercase fs-7"><th>Date</th><th>Remarks</th><th class="text-end">Debit</th><th class="text-end">Credit</th></tr></thead>
<tbody>
@forelse ($rows as $r)
<tr><td>{{ $r->date }}</td><td>{{ $r->remarks }}</td><td class="text-end">{{ number_format($r->debit, 2) }}</td><td class="text-end">{{ number_format($r->credit, 2) }}</td></tr>
@empty
<tr><td colspan="4" class="text-center text-muted py-10">No ledger entry.</td></tr>
@endforelse
<tr class="fw-bold"><td colspan="2">Total</td><td class="text-end">{{ number_format($rows->sum('debit'), 2) }}</td><td class="text-end">{{ number_format($rows->sum('credit'), 2) }}</td></tr>
</tbody></table></div>
</div>
</div>
<div class="card card-flush mb-5">
<div class="card-header"><h3 class="card-title fw-bold">Loans</h3></div>
<div class="card-body pt-0">
<div class="table-responsive"><table class="table table-row-dashed table-row-gray-300 align-middle gy-4">
<thead><tr class="fw-bold text-muted text-uppercase fs-7"><th>Title</th><th>Amount</th><th>Start</th><th>End</th></tr></thead>
<tbody>
@forelse ($loans as $l)
<tr><td class="fw-semibold">{{ $l->title }}</td><td>{{ $l->amount }}</td><td>{{ $l->start_date }}</td><td>{{ $l->end_date }}</td></tr>
@empty
<tr><td colspan="4" class="text-center text-muted py-10">No loan.</td></tr>
@endforelse
</tbody></table></div>
</div>
</div>
</x-default-layout>
