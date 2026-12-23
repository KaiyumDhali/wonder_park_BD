<x-default-layout>
    <div class="px-5">
        <div class="card">
            <div class="card-body table-responsive">
                <h3 class="mb-5">My Tasks</h3>
                <table class="table table-row-bordered align-middle">
                    <thead>
                        <tr class="fw-bold"><th>Title</th><th>Start date</th><th>Last date</th><th>Priority</th><th>Status</th><th class="text-end">Budget (৳)</th><th class="text-end">Spent (৳)</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            <tr>
                                <td>{{ $task->title }}</td>
                                <td>{{ $task->issue_date?->format('d M Y') }}</td>
                                <td>{{ $task->end_date?->format('d M Y') }}
                                    @if ($task->is_overdue) <span class="badge badge-light-danger">Overdue</span> @endif
                                </td>
                                <td>{{ ucfirst($task->priority) }}</td>
                                <td>{{ ucfirst($task->status) }}</td>
                                <td class="text-end">{{ number_format($task->budget, 2) }}</td>
                                <td class="text-end {{ $task->actual_cost > $task->budget ? 'text-danger fw-bold' : '' }}">{{ number_format($task->actual_cost, 2) }}</td>
                                <td><a class="btn btn-sm btn-light-primary" href="{{ route('my.tasks.show', $task->id) }}">View</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted">No task assigned to you</td></tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $tasks->links() }}
            </div>
        </div>
    </div>
</x-default-layout>
