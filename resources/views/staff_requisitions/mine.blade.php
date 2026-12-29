@section('title', 'Requisition')
<x-default-layout>
    @include('my._alerts')
    <form method="POST" action="{{ route('my.requisitions.store') }}" class="card card-flush mb-5">
        @csrf
        <div class="card-header"><h3 class="card-title fw-bold">New requisition</h3></div>
        <div class="card-body pt-0">
            <div class="row g-4 mb-5">
                <div class="col-md-6"><label class="form-label fw-semibold">Subject</label><input name="subject" value="{{ old('subject') }}" class="form-control form-control-solid" required></div>
                <div class="col-md-3"><label class="form-label fw-semibold">Required date</label><input type="date" name="required_date" min="{{ date('Y-m-d') }}" value="{{ old('required_date') }}" class="form-control form-control-solid" required></div>
                <div class="col-md-3"><label class="form-label fw-semibold">Priority</label><select name="priority" class="form-select form-select-solid">@foreach (['low', 'medium', 'high'] as $p)<option value="{{ $p }}" @selected(old('priority', 'medium') === $p)>{{ ucfirst($p) }}</option>@endforeach</select></div>
                <div class="col-12"><label class="form-label fw-semibold">Purpose</label><textarea name="purpose" rows="2" class="form-control form-control-solid">{{ old('purpose') }}</textarea></div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr class="fw-bold text-muted fs-7 text-uppercase"><th class="min-w-200px">Item</th><th>Qty</th><th>Unit</th><th>Rate</th><th></th></tr></thead>
                    <tbody id="req_items">
                        @foreach (old('items', [[]]) as $i => $item)
                            <tr>
                                <td><input name="items[{{ $i }}][item]" value="{{ $item['item'] ?? '' }}" class="form-control" required></td>
                                <td><input type="number" step="0.01" min="0.01" name="items[{{ $i }}][qty]" value="{{ $item['qty'] ?? '' }}" class="form-control" required></td>
                                <td><input name="items[{{ $i }}][unit]" value="{{ $item['unit'] ?? '' }}" class="form-control"></td>
                                <td><input type="number" step="0.01" min="0" name="items[{{ $i }}][rate]" value="{{ $item['rate'] ?? '' }}" class="form-control"></td>
                                <td><button type="button" class="btn btn-sm btn-light-danger" onclick="if (this.closest('tbody').rows.length > 1) this.closest('tr').remove()">&times;</button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-sm btn-light-primary" id="req_add">+ Add item</button>
        </div>
        <div class="card-footer d-flex justify-content-end"><button class="btn btn-primary">Submit requisition</button></div>
    </form>

    <div class="card card-flush">
        <div class="card-header"><h3 class="card-title fw-bold">My requisitions</h3></div>
        <div class="card-body pt-0 table-responsive">
            <table class="table table-row-dashed align-middle">
                <thead><tr class="fw-bold text-muted fs-7 text-uppercase"><th>No</th><th>Date</th><th>Subject</th><th>Total</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($requisitions as $r)
                        <tr><td class="fw-bold">{{ $r->number }}</td><td>{{ $r->created_at->format('d M Y') }}</td><td>{{ $r->subject }}</td><td>{{ number_format($r->total, 2) }}</td>
                            <td><span class="badge badge-light-{{ ['approved' => 'success', 'rejected' => 'danger'][$r->status] ?? 'warning' }}">{{ ucfirst($r->status) }}</span><div class="text-muted fs-8">{{ $r->remarks }}</div>@if ($r->status === 'approved')@php $lines = $r->items(); @endphp<div class="text-muted fs-8">Done {{ $lines->where('task_status', 'completed')->count() }}/{{ $lines->count() }} items</div>@endif</td>
                            <td class="text-end"><a href="{{ route('my.requisitions.pdf', $r->id) }}" target="_blank" class="btn btn-sm btn-light-primary">PDF</a></td></tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-10">No requisition yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $requisitions->links() }}
        </div>
    </div>
    <script>
        (function () {
            var body = document.getElementById('req_items'), next = Date.now();
            document.getElementById('req_add').addEventListener('click', function () {
                var row = body.rows[0].cloneNode(true);
                next++;
                row.querySelectorAll('input').forEach(function (el) {
                    el.name = el.name.replace(/items\[\d+\]/, 'items[' + next + ']');
                    el.value = '';
                });
                body.appendChild(row);
            });
        })();
    </script>
</x-default-layout>
