<div class="row g-5 mb-5">
    @include('my._stat', ['label' => 'Present', 'value' => $summary['Present'], 'color' => 'success', 'icon' => 'bi-check2-circle'])
    @include('my._stat', ['label' => 'Late', 'value' => $summary['Late'], 'color' => 'warning', 'icon' => 'bi-clock-history'])
    @include('my._stat', ['label' => 'Absent', 'value' => $summary['Absent'], 'color' => 'danger', 'icon' => 'bi-x-circle'])
    @include('my._stat', ['label' => 'Leave', 'value' => $summary['Leave'], 'color' => 'info', 'icon' => 'bi-calendar-check'])
</div>
