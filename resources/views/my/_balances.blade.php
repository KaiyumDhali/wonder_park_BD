<div class="row g-5">
    @forelse ($balances as $type => $b)
        <div class="col-sm-6 col-xl-3">
            <div class="border border-dashed border-gray-300 rounded p-4 h-100">
                <div class="d-flex justify-content-between"><span class="fw-bold text-gray-800">{{ $type }}</span><span class="fw-bold text-primary">{{ $b['left'] }} left</span></div>
                <div class="progress h-6px my-3"><div class="progress-bar bg-primary" style="width: {{ $b['total'] > 0 ? min(100, round($b['used'] / $b['total'] * 100)) : 0 }}%"></div></div>
                <div class="text-muted fs-7">Used {{ $b['used'] }} of {{ $b['total'] }} &middot; Pending {{ $b['pending'] }}</div>
            </div>
        </div>
    @empty
        <div class="col-12 text-muted">Leave setting has not been added for this year.</div>
    @endforelse
</div>
