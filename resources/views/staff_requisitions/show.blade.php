@section('title', 'Requisition ' . $r->number)
<x-default-layout>
    @include('my._alerts')
    <div class="card card-flush mb-5">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-4 p-7">
            <div>
                <h3 class="fw-bold mb-1">{{ $r->number }}: {{ $r->subject }}</h3>
                <div class="text-muted">{{ $r->employee?->employee_name }} &middot; Required {{ $r->required_date->format('d M Y') }} &middot; Total {{ number_format($r->total, 2) }}</div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('staff_requisitions.index', ['status' => $r->status]) }}" class="btn btn-sm btn-light">Back</a>
                <a href="{{ route('staff_requisitions.pdf', $r->id) }}" target="_blank" class="btn btn-sm btn-light-primary">PDF</a>
            </div>
        </div>
    </div>

    <div class="row g-5 mb-5">
        @php
            $tasks = $items->whereNotNull('task_id')->unique('task_id');
        @endphp
        @include('my._stat', ['label' => 'Items with task', 'value' => $items->whereNotNull('task_id')->count() . '/' . $items->count(), 'color' => 'primary', 'icon' => 'bi-list-check'])
        @include('my._stat', ['label' => 'Tasks completed', 'value' => $tasks->where('task_status', 'completed')->count() . '/' . $tasks->count(), 'color' => 'success', 'icon' => 'bi-check2-circle'])
        @include('my._stat', ['label' => 'Task budget', 'value' => number_format($tasks->sum('task_budget')), 'color' => 'info', 'icon' => 'bi-wallet2'])
        @include('my._stat', ['label' => 'Spent', 'value' => number_format($tasks->sum('task_spent')), 'color' => 'warning', 'icon' => 'bi-cash-stack'])
    </div>

    <form method="GET" action="{{ route('tasks.create') }}" class="card card-flush">
        <input type="hidden" name="requisition_id" value="{{ $r->id }}">
        <div class="card-header"><h3 class="card-title fw-bold">Items</h3></div>
        <div class="card-body pt-0 table-responsive">
            <table class="table table-row-dashed align-middle">
                <thead><tr class="fw-bold text-muted fs-7 text-uppercase"><th></th><th>Item</th><th>Qty</th><th>Amount</th><th>Task</th></tr></thead>
                <tbody>
                    @foreach ($items as $i)
                        <tr>
                            <td>
                                @if ($r->status === 'approved' && !$i->task_id)
                                    <input type="checkbox" class="form-check-input" name="item_ids[]" value="{{ $i->id }}">
                                @endif
                            </td>
                            <td>{{ $i->item }}</td>
                            <td>{{ $i->qty }} {{ $i->unit }}</td>
                            <td>{{ number_format($i->amount, 2) }}</td>
                            <td>
                                @if ($i->task_id)
                                    {{ $i->task_title }}
                                    <span class="badge badge-light-{{ $i->task_status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($i->task_status) }}</span>
                                @else
                                    <span class="text-muted">No task yet</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($r->status === 'approved' && $items->whereNull('task_id')->count())
            <div class="card-footer d-flex justify-content-end"><button class="btn btn-primary">Create task from selected items</button></div>
        @endif
    </form>
</x-default-layout>
