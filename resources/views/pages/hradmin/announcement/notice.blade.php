<x-default-layout>
    <div class="px-5">
        <div class="card">
            <div class="card-body">
                <h3 class="mb-2">{{ $announcement->title }}</h3>
                <div class="text-muted mb-6">{{ \Carbon\Carbon::parse($announcement->start_date)->format('d M Y') }}</div>
                <div class="fs-5 mb-6" style="white-space: pre-line">{{ $announcement->description }}</div>
                @if ($hasFile)
                    @php($viewUrl = route('my.notices.file', ['id' => $announcement->id, 'view' => 1]))
                    @if ($preview === 'pdf')
                        <iframe src="{{ $viewUrl }}" title="Notice file" class="w-100 border rounded mb-4" style="height: 75vh"></iframe>
                    @elseif ($preview === 'image')
                        <img src="{{ $viewUrl }}" alt="Notice file" class="mw-100 border rounded mb-4 d-block">
                    @else
                        <div class="alert alert-secondary">This file type cannot be shown here. Please download it.</div>
                    @endif
                    @if ($preview)
                        <a class="btn btn-sm btn-light-primary me-2" href="{{ $viewUrl }}" target="_blank" rel="noopener">Open in new tab</a>
                    @endif
                    <a class="btn btn-sm btn-primary me-2" href="{{ route('my.notices.file', $announcement->id) }}">Download file</a>
                @elseif ($announcement->file_path)
                    <div class="alert alert-warning">The attached file was not found on the server.</div>
                @endif
                <a class="btn btn-sm btn-light" href="{{ route('dashboard') }}">Back to dashboard</a>
            </div>
        </div>
    </div>
</x-default-layout>
