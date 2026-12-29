<x-default-layout>
    <style>
        .table> :not(caption)>*>* { padding: 0.3rem !important; }
    </style>
    @php $badge = fn($p) => $p >= 80 ? 'success' : ($p >= 60 ? 'primary' : ($p >= 40 ? 'warning' : 'danger')); @endphp

    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h3>Employee Performances List</h3>
            </div>
        </div>
    </div>

    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container">
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="card-title">
                        <input type="text" id="perfSearch" class="form-control form-control-solid w-250px p-2" placeholder="Search" />
                    </div>
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                        @can('read employee performance')
                            <a href="{{ route('employee_performance_report') }}" class="btn btn-light-primary btn-sm">Performance Report</a>
                        @endcan
                        @can('create employee performance')
                            <a href="{{ route('employee_performance.create') }}" class="btn btn-primary btn-sm">Add Employee Performance</a>
                        @endcan
                    </div>
                </div>
                <div class="card-body pt-0">
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-6 gy-5" id="perfTable">
                        <thead>
                            <tr class="text-start fs-6 text-uppercase gs-0">
                                <th>SL</th>
                                <th>Employee Name</th>
                                <th>Month</th>
                                <th>Types</th>
                                <th>Total Mark</th>
                                <th>Percentage</th>
                                <th>Done By</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-600">
                            @foreach ($entries as $entry)
                                @php
                                    $possible = $entry->items * $max;
                                    $percent = $possible ? round($entry->total / $possible * 100, 2) : 0;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ optional($entry->employee)->employee_name }}</td>
                                    <td>{{ sprintf('%04d-%02d', $entry->performance_year, $entry->performance_month) }}</td>
                                    <td>{{ $entry->items }}</td>
                                    <td>{{ (float) $entry->total }} / {{ $possible }}</td>
                                    <td><span class="badge badge-light-{{ $badge($percent) }} fs-6">{{ $percent }} %</span></td>
                                    <td>{{ $entry->done_by }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('employee_performance.show', $entry->id) }}" class="btn btn-sm btn-light-info py-1">Report</a>
                                        @can('write employee performance')
                                            <a href="{{ route('employee_performance.edit', $entry->id) }}" class="btn btn-sm btn-light-primary py-1">Edit</a>
                                            <form method="POST" action="{{ route('employee_performance.destroy', $entry->id) }}" class="d-inline"
                                                onsubmit="return confirm('All performance entries of this month will be deleted. Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light-danger py-1">Delete</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>

<script>
    document.getElementById('perfSearch').addEventListener('keyup', function () {
        var q = this.value.toLowerCase();
        document.querySelectorAll('#perfTable tbody tr').forEach(function (tr) {
            tr.style.display = tr.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
        });
    });
</script>
