<x-default-layout>
    <div class="px-5">
        <div class="card">
            <div class="card-body">
                <h3 class="mb-5">{{ $task->title }}</h3>
                <div class="fs-5 mb-6" style="white-space: pre-line">{{ $task->description ?: 'No description' }}</div>
                <table class="table table-row-bordered w-auto">
                    <tr><th class="pe-10">Status</th><td>{{ ucfirst($task->status) }}</td></tr>
                    <tr><th>Priority</th><td>{{ ucfirst($task->priority) }}</td></tr>
                    <tr><th>Start date</th><td>{{ $task->issue_date?->format('d M Y') }}</td></tr>
                    <tr><th>Last date</th><td>{{ $task->end_date?->format('d M Y') }}</td></tr>
                    <tr><th>Assigned to</th><td>{{ $task->users->pluck('name')->join(', ') ?: '-' }}</td></tr>
                    <tr><th>Created by</th><td>{{ $task->creator?->name ?? '-' }}</td></tr>
                    @if ($task->remarks)
                        <tr><th>Remarks</th><td>{{ $task->remarks }}</td></tr>
                    @endif
                </table>
                <a class="btn btn-sm btn-light" href="{{ route('my.tasks') }}">My Tasks</a>
            </div>
        </div>
    </div>
</x-default-layout>
