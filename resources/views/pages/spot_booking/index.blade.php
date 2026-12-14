<x-default-layout>

<style>
    .report-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        padding: 24px;
    }

    .page-title {
        font-size: 17px;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 4px;
    }

    .page-sub {
        font-size: 13px;
        color: #888;
        margin-bottom: 20px;
    }

    /* ── Filter Bar ── */
    .filter-bar {
        background: #f8f9fb;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 20px;
    }

    .filter-bar .row {
        row-gap: 10px;
    }

    .filter-bar label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #888;
        margin-bottom: 4px;
        display: block;
    }

    .filter-bar .form-control,
    .filter-bar .form-select {
        font-size: 13px;
        border-radius: 6px;
        border: 1px solid #dee2e6;
        height: 36px;
        padding: 4px 10px;
    }

    .filter-bar .form-control:focus,
    .filter-bar .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 2px rgba(13,110,253,.12);
    }

    .filter-group-title {
        font-size: 12px;
        font-weight: 700;
        color: #0d6efd;
        margin-bottom: 0;
    }

    .date-group {
        background: #fff;
        border: 1px dashed #cfd8e3;
        border-radius: 8px;
        padding: 10px 12px;
        height: 100%;
    }

    .btn-filter {
        font-size: 13px;
        height: 36px;
        padding: 0 16px;
        border-radius: 6px;
    }

    /* ── Active filter tags ── */
    .active-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 14px;
    }

    .filter-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #e7f1ff;
        color: #0d6efd;
        font-size: 12px;
        padding: 3px 10px;
        border-radius: 20px;
        font-weight: 500;
    }

    .filter-tag a {
        color: #0d6efd;
        text-decoration: none;
        font-size: 14px;
        line-height: 1;
    }

    /* ── Table ── */
    .report-table th {
        background: #f1f3f5;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #555;
        white-space: nowrap;
        vertical-align: middle;
    }

    .report-table td {
        font-size: 13px;
        vertical-align: middle;
    }

    .report-table tbody tr:hover {
        background: #f8f9fb;
    }

    .booking-no {
        font-weight: 600;
        color: #0d6efd;
        font-size: 13px;
    }

    .text-green  { color: #198754; font-weight: 600; }
    .text-red    { color: #dc3545; font-weight: 600; }
    .text-orange { color: #fd7e14; font-weight: 600; }

    /* ── Status select ── */
    .status-select {
        font-size: 12px;
        border-radius: 20px;
        font-weight: 600;
        text-align: center;
        text-align-last: center;
        border: 1px solid #dee2e6;
        padding: 4px 10px;
        height: auto;
    }

    .status-pending   { background-color: #fff3cd; color: #664d03; }
    .status-approved  { background-color: #d1e7dd; color: #0a3622; }
    .status-cancelled { background-color: #f8d7da; color: #58151c; }

    /* ── Action buttons ── */
    .action-btns {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        justify-content: center;
    }

    .action-btns .btn {
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 600;
    }

    .pagination-info {
        font-size: 13px;
        color: #888;
    }

    @media (max-width: 768px) {
        table td, table th {
            white-space: nowrap;
        }
    }
</style>

{{-- Alerts --}}
<div class="container-fluid mt-4">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('message'))
        <div class="alert alert-{{ session('alert-type', 'success') }}">
            {{ session('message') }}
        </div>
    @endif
</div>

<div class="container-fluid">
<div class="report-card">

    <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <div class="page-title mb-0">Spot Bookings</div>
            <div class="page-sub mb-0">List of all spot package bookings</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('spot-bookings.report.pdf') . '?' . http_build_query(request()->all()) }}"
               target="_blank" class="btn btn-light-primary btn-filter">
                <i class="ti ti-file-type-pdf me-1"></i> Download PDF
            </a>
            <a href="{{ route('spot-bookings.create') }}" class="btn btn-primary btn-filter">
                <i class="ti ti-plus me-1"></i> New Booking
            </a>
        </div>
    </div>

    {{-- ── DEFAULT BANNER ──
         Kono filter na dile backend-e ajker created booking dekhano hoy.
         Date field prefill kora hoy na, tai Booking date filter-er shathe conflict hoy na. --}}
    @if($defaultToday ?? false)
        <div class="alert alert-info py-2 px-3 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2" style="font-size:13px">
            <span>
                <i class="ti ti-info-circle me-1"></i>
                No filter applied, so showing <b>today's ({{ now()->format('d M Y') }}) created bookings</b>.
            </span>
            <a href="{{ route('spot-bookings.index', ['all' => 1]) }}" class="btn btn-sm btn-outline-primary">
                Show All Bookings
            </a>
        </div>
    @endif

    {{-- ── FILTER BAR ──
         Created From/To  => booking kokhon toiri hoyeche (created_at)
         Booking From/To  => customer kon date-e ashbe (booking_date) --}}
    <form method="GET" action="{{ route('spot-bookings.index') }}" id="filterForm">
    @if(request()->boolean('all'))
        <input type="hidden" name="all" value="1">
    @endif
    <div class="filter-bar">
        <div class="row g-2 align-items-end">

            {{-- Row 1 --}}
            <div class="col-12 col-sm-6 col-md-3">
                <label>Invoice</label>
                <input type="text" name="invoice" value="{{ request('invoice') }}" class="form-control" placeholder="INV0000…">
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label>Mobile</label>
                <input type="text" name="customer_mobile" value="{{ request('customer_mobile') }}" class="form-control" placeholder="01XXXXXXXXX">
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label>NID</label>
                <input type="text" name="nid" value="{{ request('nid') }}" class="form-control" placeholder="NID number…">
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="0" {{ request('status')=='0' ? 'selected' : '' }}>Pending</option>
                    <option value="1" {{ request('status')=='1' ? 'selected' : '' }}>Approved</option>
                    <option value="2" {{ request('status')=='2' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            {{-- Row 2 : Created date group --}}
            <div class="col-12 col-md-6">
                <div class="date-group">
                    <div class="filter-group-title mb-2">
                        <i class="ti ti-clock me-1"></i> Created Date
                        <span class="text-muted fw-normal">(booking kokhon toiri hoyeche)</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label>From</label>
                            <input type="date" name="created_from" id="created_from"
                                   value="{{ request('created_from') }}" class="form-control">
                        </div>
                        <div class="col-6">
                            <label>To</label>
                            <input type="date" name="created_to" id="created_to"
                                   value="{{ request('created_to') }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Row 2 : Booking date group --}}
            <div class="col-12 col-md-6">
                <div class="date-group">
                    <div class="filter-group-title mb-2">
                        <i class="ti ti-calendar-event me-1"></i> Booking Date
                        <span class="text-muted fw-normal">(customer kon date-e ashbe)</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label>From</label>
                            <input type="date" name="booking_from" id="booking_from"
                                   value="{{ request('booking_from') }}" class="form-control">
                        </div>
                        <div class="col-6">
                            <label>To</label>
                            <input type="date" name="booking_to" id="booking_to"
                                   value="{{ request('booking_to') }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 d-flex gap-2 justify-content-end">
                <button type="submit" class="btn btn-primary btn-filter">Filter</button>
                <a href="{{ route('spot-bookings.index') }}" class="btn btn-outline-secondary btn-filter px-3" title="Reset">&#x21BA;</a>
            </div>

        </div>
    </div>
    </form>

    {{-- ── ACTIVE FILTER TAGS ── --}}
    @php
        $activeFilters = array_filter([
            'invoice'         => request('invoice'),
            'customer_mobile' => request('customer_mobile'),
            'nid'             => request('nid'),
            'created_from'    => request('created_from'),
            'created_to'      => request('created_to'),
            'booking_from'    => request('booking_from'),
            'booking_to'      => request('booking_to'),
            'status'          => match(request('status')) { '0'=>'Pending','1'=>'Approved','2'=>'Cancelled', default=>null },
        ]);
    @endphp

    @if(count($activeFilters) || ($defaultToday ?? false) || request()->boolean('all'))
    <div class="active-filters">
        @if($defaultToday ?? false)
            <span class="filter-tag">Default: <b>Today's created bookings</b></span>
        @endif

        @if(request()->boolean('all'))
            <span class="filter-tag">
                Showing: <b>All bookings</b>
                <a href="{{ route('spot-bookings.index') }}">×</a>
            </span>
        @endif

        @foreach($activeFilters as $key => $val)
            @php
                $removeUrl = route('spot-bookings.index') . '?' . http_build_query(request()->except($key));
            @endphp
            <span class="filter-tag">
                {{ ucfirst(str_replace('_', ' ', $key)) }}: <b>{{ $val }}</b>
                <a href="{{ $removeUrl }}">×</a>
            </span>
        @endforeach
    </div>
    @endif

    {{-- ── TABLE ── --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped report-table mb-0">
            <thead>
                <tr>
                    <th class="text-center">#</th>
                    <th>Invoice</th>
                    <th>Booking Date</th>
                    <th>Customer</th>
                    <th class="text-center">Persons</th>
                    <th class="text-end">Total (৳)</th>
                    <th class="text-end">Discount</th>
                    <th class="text-end">Net Total (৳)</th>
                    <th class="text-end">Paid (৳)</th>
                    <th class="text-end">Refundable</th>
                    <th class="text-center">Days Left</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($bookings as $booking)
                @php
                    $statusClass = match((int) $booking->status) {
                        1 => 'status-approved',
                        2 => 'status-cancelled',
                        default => 'status-pending',
                    };
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td><span class="booking-no">{{ $booking->invoice_number }}</span></td>

                    <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</td>

                    <td>
                        <div style="font-weight:500;font-size:13px">{{ $booking->customer_name ?? '—' }}</div>
                        @if($booking->customer_mobile)
                            <div style="font-size:11px;color:#888">{{ $booking->customer_mobile }}</div>
                        @endif
                        @if($booking->organization_name)
                            <div style="font-size:11px;color:#0d6efd">{{ $booking->organization_name }}</div>
                        @endif
                    </td>

                    <td class="text-center">{{ $booking->total_persons }}</td>

                    <td class="text-end">{{ number_format($booking->invoice_amount + $booking->manual_discount_amount, 2) }}</td>

                    <td class="text-end text-orange">
                        {{ $booking->manual_discount_amount > 0 ? '-'.number_format($booking->manual_discount_amount, 2) : '—' }}
                    </td>

                    <td class="text-end text-green fw-bold">{{ number_format($booking->invoice_amount, 2) }}</td>

                    <td class="text-end text-green">{{ number_format($booking->paid_amount, 2) }}</td>

                    <td class="text-end text-orange">{{ number_format($booking->refundable_amount, 2) }}</td>

                    <td class="text-center">{{ $booking->daysBeforeBooking ?? 0 }}</td>

                    {{-- Status dropdown --}}
                    <td class="text-center">
                        <select class="form-select status-select status-dropdown {{ $statusClass }}"
                            data-invoice="{{ $booking->invoice_number }}">
                            <option value="0" {{ $booking->status == 0 ? 'selected' : '' }}>Pending</option>
                            <option value="1" {{ $booking->status == 1 ? 'selected' : '' }}>Approved</option>
                            <option value="2" {{ $booking->status == 2 ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('spot-bookings.edit1', $booking->invoice_number) }}" class="btn btn-light-warning">
                                <i class="ti ti-edit"></i> Edit
                            </a>
                            <a href="{{ route('spot-bookings.show.invoice', $booking->invoice_number) }}" class="btn btn-light-primary">
                                <i class="ti ti-eye"></i> View
                            </a>
                            <a href="{{ route('spot-bookings.invoice.pdf', $booking->invoice_number) }}" class="btn btn-light-primary">
                                <i class="ti ti-file-type-pdf"></i> PDF
                            </a>

                            @if((int) $booking->status !== 2)
    <a href="{{ route('spot-bookings.due.create', $booking->invoice_number) }}" class="btn btn-light-success">
        <i class="ti ti-cash"></i> Payments
    </a>
@endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="13" class="text-center py-4 text-muted">
                        <i class="ti ti-search" style="font-size:22px"></i><br>
                        No bookings found for the selected filters.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- ── PAGINATION ── --}}
    @if(method_exists($bookings, 'hasPages') && $bookings->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <div class="pagination-info">
            Showing {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} of {{ $bookings->total() }} bookings
        </div>
        <div>
            {{ $bookings->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif

</div>
</div>

{{-- jQuery + status update --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {

    // ===== Date range link: From <-> To =====
    function linkDates(fromSel, toSel) {
        const $from = $(fromSel), $to = $(toSel);

        function sync() {
            if ($from.val()) $to.attr('min', $from.val()); else $to.removeAttr('min');
            if ($to.val())   $from.attr('max', $to.val()); else $from.removeAttr('max');
        }

        $from.on('change', function () {
            if ($to.val() && $from.val() > $to.val()) $to.val($from.val());
            sync();
        });

        $to.on('change', function () {
            if ($from.val() && $to.val() < $from.val()) $from.val($to.val());
            sync();
        });

        sync();
    }

    linkDates('#created_from', '#created_to');
    linkDates('#booking_from', '#booking_to');

    // ===== Status dropdown =====
    function updateDropdownColor(dropdown) {
        let val = dropdown.val();
        dropdown.removeClass('status-pending status-approved status-cancelled');
        if (val == 0) dropdown.addClass('status-pending');
        else if (val == 1) dropdown.addClass('status-approved');
        else if (val == 2) dropdown.addClass('status-cancelled');
    }

    $('.status-dropdown').each(function() {
        updateDropdownColor($(this));
    });

    $('.status-dropdown').change(function() {
        let dropdown = $(this);
        let invoice  = dropdown.data('invoice');
        let status   = dropdown.val();
        let token    = '{{ csrf_token() }}';

        updateDropdownColor(dropdown);

        $.ajax({
            url: '{{ route("spot-bookings.updateStatus") }}',
            type: 'POST',
            data: {
                _token: token,
                invoice_number: invoice,
                status: status
            },
            success: function(response) {
                Swal.fire('Success', response.message, 'success');
            },
            error: function(xhr) {
                Swal.fire('Error', xhr.responseText, 'error');
            }
        });
    });
});
</script>

</x-default-layout>