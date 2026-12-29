@section('title', 'Requisition ' . $r->number)
<x-default-layout>
    @include('my._alerts')
    @php
        $pending = $items->whereNull('task_id');
        $groups = $items->whereNotNull('task_id')->groupBy('task_id');
        $done = $groups->filter(fn ($g) => $g->first()->task_status === 'completed')->count();
        $percent = $items->count() ? round(($items->count() - $pending->count()) * 100 / $items->count()) : 0;
    @endphp

    <div class="card card-flush mb-5">
        <div class="card-body p-7">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-4">
                <div>
                    <h3 class="fw-bold mb-1">{{ $r->number }}: {{ $r->subject }}</h3>
                    <div class="text-muted">{{ $r->employee?->employee_name }} &middot; Required {{ $r->required_date->format('d M Y') }} &middot; Total {{ number_format($r->total, 2) }}</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('staff_requisitions.index', ['status' => $r->status]) }}" class="btn btn-sm btn-light">Back</a>
                    <a href="{{ route('staff_requisitions.pdf', $r->id) }}" target="_blank" class="btn btn-sm btn-light-primary">PDF</a>
                </div>
            </div>
            @if ($r->status === 'approved')
                <div class="d-flex justify-content-between mt-6 mb-2 fw-semibold">
                    <span>{{ $items->count() - $pending->count() }} of {{ $items->count() }} items assigned to task</span>
                    <span class="text-muted">{{ $done }} of {{ $groups->count() }} tasks completed</span>
                </div>
                <div class="progress h-8px"><div class="progress-bar bg-success" style="width: {{ $percent }}%"></div></div>
            @endif
        </div>
    </div>

    <div class="card card-flush mb-5">
        <div class="card-header align-items-center">
            <h3 class="card-title fw-bold">Pending items <span class="badge badge-light-warning ms-3">{{ $pending->count() }}</span></h3>
            @if ($r->status === 'approved' && $pending->count())
                <div class="card-toolbar"><button type="button" class="btn btn-sm btn-primary" id="open_task" disabled>Create task (<span id="picked">0</span>)</button></div>
            @endif
        </div>
        <div class="card-body pt-0 table-responsive">
            <table class="table table-row-dashed align-middle">
                <thead><tr class="fw-bold text-muted fs-7 text-uppercase">
                    <th class="w-40px">@if ($r->status === 'approved' && $pending->count())<input type="checkbox" class="form-check-input" id="pick_all">@endif</th>
                    <th>Item</th><th>Qty</th><th class="text-end">Amount</th></tr></thead>
                <tbody>
                    @forelse ($pending as $i)
                        <tr>
                            <td>@if ($r->status === 'approved')<input type="checkbox" class="form-check-input pick" value="{{ $i->id }}" data-item="{{ $i->item }}" data-qty="{{ trim($i->qty . ' ' . $i->unit) }}" data-amount="{{ $i->amount }}">@endif</td>
                            <td class="fw-semibold">{{ $i->item }}</td><td>{{ $i->qty }} {{ $i->unit }}</td><td class="text-end">{{ number_format($i->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-success py-8">All items have a task.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($groups->count())
        <div class="card card-flush">
            <div class="card-header"><h3 class="card-title fw-bold">Created tasks <span class="badge badge-light-primary ms-3">{{ $groups->count() }}</span></h3></div>
            <div class="card-body pt-0">
                @foreach ($groups as $group)
                    @php
                        $task = $group->first();
                    @endphp
                    <div class="border border-dashed border-gray-300 rounded p-5 mb-4">
                        <div class="d-flex flex-wrap justify-content-between gap-3">
                            <div class="fw-bold fs-5">{{ $task->task_title }}</div>
                            <span class="badge badge-light-{{ $task->task_status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($task->task_status) }}</span>
                        </div>
                        <div class="text-muted fs-7 mb-2">Budget {{ number_format($task->task_budget, 2) }} &middot; Spent {{ number_format($task->task_spent ?? 0, 2) }}</div>
                        <ul class="mb-0">@foreach ($group as $i)<li>{{ $i->item }} ({{ trim($i->qty . ' ' . $i->unit) }})</li>@endforeach</ul>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($r->status === 'approved' && $pending->count())
        <div class="modal fade" id="task_modal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <form method="POST" action="{{ route('tasks.store') }}" class="modal-content" id="task_form">
                    @csrf
                    <input type="hidden" name="requisition_id" value="{{ $r->id }}">
                    <input type="hidden" name="requisition_items">
                    <div class="modal-header"><h3 class="modal-title">Create task</h3><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body" style="overflow-y: auto">
                        <div class="row g-4">
                            <div class="col-md-8"><label class="form-label fw-semibold">Title</label><input name="title" maxlength="255" class="form-control form-control-solid" required></div>
                            <div class="col-md-4"><label class="form-label fw-semibold">Priority</label><select name="priority" class="form-select form-select-solid">@foreach (['low', 'medium', 'high'] as $p)<option value="{{ $p }}" @selected($r->priority === $p)>{{ ucfirst($p) }}</option>@endforeach</select></div>
                            <div class="col-12"><label class="form-label fw-semibold">Description</label><textarea name="description" rows="5" class="form-control form-control-solid"></textarea></div>
                            <div class="col-md-4"><label class="form-label fw-semibold">Start date</label><input type="date" name="issue_date" value="{{ date('Y-m-d') }}" class="form-control form-control-solid" required></div>
                            <div class="col-md-4"><label class="form-label fw-semibold">End date</label><input type="date" name="end_date" value="{{ max($r->required_date->toDateString(), date('Y-m-d')) }}" class="form-control form-control-solid" required></div>
                            <div class="col-md-4"><label class="form-label fw-semibold">Budget</label><input type="number" step="0.01" min="0" name="budget" class="form-control form-control-solid" required></div>
                            <div class="col-12"><label class="form-label fw-semibold">Remarks</label><input name="remarks" maxlength="255" class="form-control form-control-solid"></div>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button><button class="btn btn-primary">Save task</button></div>
                </form>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var boxes = Array.from(document.querySelectorAll('.pick')),
                    button = document.getElementById('open_task'),
                    form = document.getElementById('task_form'),
                    selected = function () { return boxes.filter(function (b) { return b.checked; }); },
                    refresh = function () {
                        var n = selected().length;
                        document.getElementById('picked').textContent = n;
                        button.disabled = !n;
                    };
                boxes.forEach(function (b) { b.addEventListener('change', refresh); });
                document.getElementById('pick_all').addEventListener('change', function (e) {
                    boxes.forEach(function (b) { b.checked = e.target.checked; });
                    refresh();
                });
                button.addEventListener('click', function () {
                    var picked = selected(),
                        field = function (name) { return form.elements[name]; };
                    field('requisition_items').value = picked.map(function (b) { return b.value; }).join(',');
                    field('title').value = @json($r->number . ': ') + (picked.length === 1 ? picked[0].dataset.item : @json($r->subject));
                    field('description').value = picked.map(function (b) { return '- ' + b.dataset.item + ': ' + b.dataset.qty; }).join('\n');
                    field('budget').value = picked.reduce(function (sum, b) { return sum + Number(b.dataset.amount); }, 0).toFixed(2);
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('task_modal')).show();
                });
            });
        </script>
    @endif
</x-default-layout>
