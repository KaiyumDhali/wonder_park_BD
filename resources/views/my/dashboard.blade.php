@section('title', 'My Dashboard')
<x-default-layout>
    @include('my._alerts')
    <div class="card card-flush mb-5">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-5 p-7">
            <div>
                <h2 class="fw-bold mb-1">Welcome, {{ $employee->employee_name }}</h2>
                <div class="text-muted">ID {{ $employee->employee_code }} &middot; {{ now()->format('l, d M Y') }}</div>
            </div>
            <div class="d-flex gap-4">
                <div class="border border-dashed border-gray-300 rounded px-6 py-3 text-center"><div class="text-muted fs-7">Check in</div><div class="fs-3 fw-bold">{{ $today->InTime ?? '-' }}</div></div>
                <div class="border border-dashed border-gray-300 rounded px-6 py-3 text-center"><div class="text-muted fs-7">Check out</div><div class="fs-3 fw-bold">{{ $today->OutTime ?? '-' }}</div></div>
            </div>
        </div>
    </div>
    <h4 class="fw-bold mb-4">This month <span class="text-muted fs-7 fw-normal">({{ now()->startOfMonth()->format('d M') }} - {{ now()->format('d M') }})</span></h4>
    @include('my._summary')
    <div class="card card-flush">
        <div class="card-header"><h3 class="card-title fw-bold">Leave balance</h3><div class="card-toolbar"><a href="{{ route('my.leaves') }}" class="btn btn-sm btn-primary">Apply leave</a></div></div>
        <div class="card-body pt-0">@include('my._balances')</div>
    </div>
</x-default-layout>
