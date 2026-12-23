@section('title', 'My Attendance')
<x-default-layout>
@include('my._alerts')
@include('my._summary')
<div class="card card-flush mb-5">
<div class="card-header"><h3 class="card-title fw-bold">Attendance details</h3><div class="card-toolbar"><form class="d-flex gap-2"><input type="month" name="month" value="{{ $month }}" max="{{ date('Y-m') }}" class="form-control form-control-sm form-control-solid"><button class="btn btn-sm btn-primary">Show</button></form></div></div>
<div class="card-body pt-0">
<div class="table-responsive"><table class="table table-row-dashed table-row-gray-300 align-middle gy-4">
<thead><tr class="fw-bold text-muted text-uppercase fs-7"><th>Date</th><th>Day</th><th>Check in</th><th>Check out</th><th>Work time</th><th>Status</th></tr></thead>
<tbody>
@forelse ($rows as $r)
@php
    $late = str_starts_with((string) $r->LateTime, '-');
    $present = preg_match('/^\d{1,2}:\d{2}/', (string) $r->InTime);
    [$label, $color] = $late ? ['Late', 'warning'] : ($present ? ['Present', 'success'] : [$r->InTime ?: '-', in_array($r->InTime, ['Absent', 'A', 'Absences']) ? 'danger' : 'info']);
@endphp
<tr><td class="fw-semibold">{{ \Carbon\Carbon::parse($r->_date)->format('d M Y') }}</td><td>{{ $r->Day }}</td><td>{{ $present ? $r->InTime : '-' }}</td><td>{{ $r->OutTime ?? '-' }}</td><td>{{ $r->WorkTime ?? '-' }}</td><td><span class="badge badge-light-{{ $color }}">{{ $label }}</span></td></tr>
@empty
<tr><td colspan="6" class="text-center text-muted py-10">No records found.</td></tr>
@endforelse
</tbody></table></div>
</div>
</div>
</x-default-layout>
