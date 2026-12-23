@section('title', 'My Payslips')
<x-default-layout>
@include('my._alerts')
<div class="card card-flush mb-5">
<div class="card-header"><h3 class="card-title fw-bold">Payslips</h3></div>
<div class="card-body pt-0">
<div class="table-responsive"><table class="table table-row-dashed table-row-gray-300 align-middle gy-4">
<thead><tr class="fw-bold text-muted text-uppercase fs-7"><th>Salary month</th><th>Basic</th><th>Earnings</th><th>Deductions</th><th>Net payable</th><th></th></tr></thead>
<tbody>
@forelse ($salaries as $s)
<tr><td class="fw-bold">{{ \Carbon\Carbon::parse($s->salary_month . '-01')->format('F Y') }}</td><td>{{ number_format($s->basic_salary, 2) }}</td><td>{{ number_format($s->income, 2) }}</td><td class="text-danger">{{ number_format($s->deduction, 2) }}</td><td class="fw-bold text-success">{{ number_format($s->net_payble, 2) }}</td><td class="text-end"><a href="{{ route('my.payslip', $s->id) }}" target="_blank" class="btn btn-sm btn-light-primary"><i class="bi bi-file-earmark-pdf"></i> PDF</a></td></tr>
@empty
<tr><td colspan="6" class="text-center text-muted py-10">No approved payslip yet.</td></tr>
@endforelse
</tbody></table></div>
</div>
</div>
</x-default-layout>
