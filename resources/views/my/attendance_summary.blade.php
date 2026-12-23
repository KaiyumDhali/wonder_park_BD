@section('title', 'Attendance Summary')
<x-default-layout>
    @include('my._alerts')
    <div class="card card-flush mb-5">
        <div class="card-body p-6">
            <form class="row g-4 align-items-end">
                <div class="col-md-3"><label class="form-label fw-semibold">Report type</label>
                    <select name="type" class="form-select form-select-solid" onchange="this.form.submit()">
                        <option value="monthly" @selected($type === 'monthly')>Monthly</option>
                        <option value="yearly" @selected($type === 'yearly')>Yearly</option>
                    </select>
                </div>
                <div class="col-md-3">
                    @if ($type === 'yearly')
                        <label class="form-label fw-semibold">Year</label><input type="number" name="year" min="2000" max="{{ date('Y') }}" value="{{ $year }}" class="form-control form-control-solid">
                    @else
                        <label class="form-label fw-semibold">Month</label><input type="month" name="month" max="{{ date('Y-m') }}" value="{{ $month }}" class="form-control form-control-solid">
                    @endif
                </div>
                <div class="col-md-6 d-flex gap-3">
                    <button class="btn btn-primary">Show</button>
                    <a class="btn btn-light-primary" target="_blank" href="{{ route('my.attendance_summary', ['type' => $type, 'month' => $month, 'year' => $year, 'pdf' => 1]) }}"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
                </div>
            </form>
        </div>
    </div>

    @if ($row)
        <h4 class="fw-bold mb-4">{{ $period }}</h4>
        <div class="row g-5 mb-5">
            @foreach ([
                ['Attendance %', $row['ratio'] === null ? '-' : number_format($row['ratio'], 2) . '%', 'primary', 'bi-percent'],
                ['Working days', $row['working'], 'primary', 'bi-briefcase'],
                ['Present', $row['present'], 'success', 'bi-check2-circle'],
                ['Absent', $row['absent'], 'danger', 'bi-x-circle'],
                ['Late', $row['late'], 'warning', 'bi-clock-history'],
                ['Leave', $row['leave'], 'info', 'bi-calendar-check'],
                ['Holiday', $row['holiday'], 'info', 'bi-gift'],
                ['Weekend', $row['weekend'], 'info', 'bi-calendar-week'],
                ['Night off', $row['night_off'], 'info', 'bi-moon'],
                ['Extra duty', $row['extra'], 'success', 'bi-plus-circle'],
            ] as [$label, $value, $color, $icon])
                @include('my._stat', compact('label', 'value', 'color', 'icon'))
            @endforeach
        </div>
        @if ($type === 'yearly')
            <div class="card card-flush">
                <div class="card-header"><h3 class="card-title fw-bold">Month wise attendance</h3></div>
                <div class="card-body pt-0">
                    @foreach (range(1, 12) as $m)
                        @php
                            $percent = $row['months'][sprintf('%d-%02d', $year, $m)] ?? null;
                        @endphp
                        <div class="d-flex align-items-center gap-4 py-2">
                            <span class="w-50px fw-semibold">{{ date('M', mktime(0, 0, 0, $m, 1)) }}</span>
                            <div class="progress h-8px flex-grow-1"><div class="progress-bar bg-success" style="width: {{ $percent ?? 0 }}%"></div></div>
                            <span class="w-60px text-end">{{ $percent === null ? '-' : $percent . '%' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @else
        <div class="card"><div class="card-body text-center text-muted py-10">No data for this period.</div></div>
    @endif
</x-default-layout>
