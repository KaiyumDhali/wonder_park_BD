@section('title', 'Requisition Approval')
<x-default-layout>
    @include('my._alerts')
    <div class="card card-flush">
        <div class="card-header"><h3 class="card-title fw-bold">Requisition Approval</h3>
            <div class="card-toolbar gap-2">
                @foreach (['pending', 'approved', 'rejected'] as $s)
                    <a href="{{ route('staff_requisitions.index', ['status' => $s]) }}" class="btn btn-sm {{ $status === $s ? 'btn-primary' : 'btn-light' }}">{{ ucfirst($s) }}</a>
                @endforeach
            </div>
        </div>
        <div class="card-body pt-0 table-responsive">
            <table class="table table-row-dashed align-middle">
                <thead><tr class="fw-bold text-muted fs-7 text-uppercase"><th>No</th><th>Employee</th><th>Subject</th><th>Required</th><th>Total</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                    @forelse ($requisitions as $r)
                        <tr><td class="fw-bold">{{ $r->number }}</td><td>{{ $r->employee?->employee_name }}</td><td>{{ $r->subject }}</td><td>{{ $r->required_date->format('d M Y') }}</td><td>{{ number_format($r->total, 2) }}</td>
                            <td><div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('staff_requisitions.pdf', $r->id) }}" target="_blank" class="btn btn-sm btn-light-primary">PDF</a>
                                @if ($r->status === 'pending')
                                    <form method="POST" action="{{ route('staff_requisitions.approve', $r->id) }}">@csrf<button class="btn btn-sm btn-success">Approve</button></form>
                                    <form method="POST" action="{{ route('staff_requisitions.reject', $r->id) }}" class="d-flex gap-2">@csrf<input name="remarks" placeholder="Reason" class="form-control form-control-sm w-125px"><button class="btn btn-sm btn-light-danger">Reject</button></form>
                                @elseif ($r->status === 'approved')
                                    @php
                                        $left = $r->items()->whereNull('task_id')->count();
                                    @endphp
                                    <a href="{{ route('staff_requisitions.show', $r->id) }}" class="btn btn-sm btn-light-{{ $left ? 'warning' : 'success' }}">{{ $left ? $left . ' item pending' : 'All tasked' }}</a>
                                @endif
                            </div></td></tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-10">No requisition.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $requisitions->links() }}
        </div>
    </div>
</x-default-layout>
