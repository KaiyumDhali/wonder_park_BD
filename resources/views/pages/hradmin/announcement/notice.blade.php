<x-default-layout>
    <div class="px-5">
        <div class="card">
            <div class="card-body">
                <h3 class="mb-2">{{ $announcement->title }}</h3>
                <div class="text-muted mb-6">{{ \Carbon\Carbon::parse($announcement->start_date)->format('d M Y') }}</div>
                <div class="fs-5 mb-6" style="white-space: pre-line">{{ $announcement->description }}</div>
                @if ($announcement->file_path)
                    <a class="btn btn-sm btn-primary me-2" href="{{ route('announcement_notifications.file', $announcement->id) }}">Download file</a>
                @endif
                <a class="btn btn-sm btn-light" href="{{ route('dashboard') }}">Back to dashboard</a>
            </div>
        </div>
    </div>
</x-default-layout>
