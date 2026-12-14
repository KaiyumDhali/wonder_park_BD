@extends('pages.frontend.layouts.app')
@section('content')

{{-- ================= DATA ================= --}}
<script>
    const spots = @json($spots);
    const commonFacilities = @json($commonFacilities);
    const packages = @json($packages);
    const bookings = @json($calendarData);
    const bookedSpots = @json($bookedSpots);
    const MAX_DISCOUNT = {{ $discountLimit }};
    const MULTIPLE_SPOT_DISCOUNT = {{ $multipleSpotDiscountLimit }};
    const allServices = @json($additionalServices);
    const allRooms = @json($rooms);
</script>
<section class="bg-white">
<form action="{{ route('spot.store.1') }}" method="POST">
@csrf

<div class="booking-wrap container">

    {{-- ================= HEADER ================= --}}
    <div class="booking-header d-flex align-items-center justify-content-between mb-6">
        <div class="d-flex align-items-center gap-4">
            <div class="booking-icon">
                <i class="fa fa-calendar-check text-white"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-0">Create Spot Booking</h3>
            </div>
        </div>
        <a href="javascript:history.back()" class="btn btn-outline-secondary back-btn" aria-label="Go back">
            <i class="fa fa-arrow-left"></i>
            <span class="back-text">Back</span>
        </a>
    </div>

    {{-- ================= STEP PROGRESS ================= --}}
    <div class="step-track mb-6">
        <div class="step-item active" data-step="1">
            <span class="step-dot">1</span>
            <span class="step-label">Date &amp; Zone</span>
        </div>
        <div class="step-line"></div>
        <div class="step-item" data-step="2">
            <span class="step-dot">2</span>
            <span class="step-label">Packages</span>
        </div>
        <div class="step-line"></div>
        <div class="step-item" data-step="3">
            <span class="step-dot">3</span>
            <span class="step-label">Rooms &amp; Services</span>
        </div>
        <div class="step-line"></div>
        <div class="step-item" data-step="4">
            <span class="step-dot">4</span>
            <span class="step-label">Review &amp; Pay</span>
        </div>
    </div>

    {{-- ================= HIDDEN ACCOUNT FIELDS (kept, unused visually) ================= --}}
    <div class="shad-card mb-6 d-none">
        <div class="shad-body">
            <div class="row g-5">
                <div class="col-12 col-md-5">
                    <label class="shad-label required">
                        <i class="fa fa-user me-2 text-primary"></i>
                        Customer Name
                    </label>
                    <div class="input-group">
                        <div class="flex-grow-1">
                            <select id="changeCustomer"
                                class="form-control shad-input"
                                name="customer_id"
                                data-control="select2"
                                data-placeholder="Select Customer">
                                <option></option>
                                @foreach ($customerAccounts as $c)
                                    <option value="{{ $c->id }}">{{ $c->account_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button"
                                class="btn btn-light-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#add_customer_modal"
                                title="Add Customer">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <label class="shad-label required">
                        <i class="fa fa-credit-card me-2 text-primary"></i>
                        Receive Account Type
                    </label>
                    <select id="changeAccountsName"
                            class="form-control shad-input"
                            name="receive_account"
                            data-control="select2"
                            data-placeholder="Select Payment Account">
                        <option></option>
                        @foreach ($toAccounts as $acc)
                            <option value="11">{{ $acc->account_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-sm-3 col-md-2">
                    <label class="shad-label required">
                        <i class="fa fa-money-bill me-2 text-primary"></i>
                        Receive Amount
                    </label>
                    <input type="number" min="0" name="receive_amount"
                           class="form-control shad-input"
                           placeholder="Enter amount"
                           value="0">
                </div>

                <div class="col-6 col-sm-3 col-md-2">
                    <label class="shad-label">
                        <i class="fa fa-check-circle me-2 text-primary"></i>
                        Status
                    </label>
                    <select name="status" class="form-select shad-input">
                        <option value="1" {{ old('status',1)==1 ? 'selected':'' }}>Confirmed</option>
                        <option value="0" {{ old('status')=='0' ? 'selected':'' }}>Pending</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= CUSTOMER INFO ================= --}}
    <div class="shad-card mb-6 customer-info-card">
        <div class="shad-head">
            <h4 class="fw-semibold mb-0">
                <i class="fa fa-id-card me-2 text-primary"></i>
                Your Information
            </h4>
            <p class="text-muted mb-0 mt-1 small">Tell us who's booking — we'll use this to confirm your reservation</p>
        </div>
        <div class="shad-body">
            <div class="row g-5">

                <div class="col-12 col-md-4">
                    <label class="shad-label required">
                        <i class="fa fa-user me-2 text-primary"></i>
                        Name
                    </label>
                    <input type="text" name="customer_name" class="form-control shad-input" placeholder="Full name" required>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <label class="shad-label required">
                        <i class="fa fa-phone me-2 text-primary"></i>
                        Mobile
                    </label>
                    <input type="text" name="customer_mobile" class="form-control shad-input" inputmode="tel" placeholder="01XXXXXXXXX" required>
                </div>

                <div class="col-12 col-sm-6 col-md-5">
                    <label class="shad-label required">
                        <i class="fa fa-location-dot me-2 text-primary"></i>
                        Address
                    </label>
                    <input type="text" name="customer_address" class="form-control shad-input" placeholder="Your address" required>
                </div>

            </div>
        </div>
    </div>

    {{-- ================= CALENDAR + SPOTS ================= --}}
    <div class="row g-6 mb-6">

        {{-- Calendar --}}
        <div class="col-12 col-lg-4">
            <div class="shad-card h-100">
                <div class="shad-head">
                    <h4 class="fw-semibold mb-0">
                        <span class="head-step-no">1</span>
                        <i class="fa fa-calendar-days me-2 text-primary"></i>
                        Select Booking Date
                    </h4>
                </div>
                <div class="shad-body">
                    <div id="spot_booking_calendar"></div>

                    <div class="legend-box mt-5">
                        <div class="legend-title">
                            <i class="fa fa-circle-info me-2"></i> Availability Legend
                        </div>
                        <div class="legend-grid">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-color free"></span> Available
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-color partial"></span> Partially Booked
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-color full"></span> Fully Booked
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-color past"></span> Past Date
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Spot Selection --}}
        <div class="col-12 col-lg-8">
            <div class="shad-card h-100">
                <div class="shad-head d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h4 class="fw-semibold mb-0">
                        <span class="head-step-no">2</span>
                        <i class="fa fa-map-pin me-2 text-primary"></i>
                        Select Zone
                    </h4>
                    <span id="selected_date_text" class="date-pill"></span>
                </div>

                <div class="shad-body">
                    <div class="zone-info text-center mb-3">
                        <i class="fa fa-hand-pointer me-2 text-primary"></i>
                        Click a zone on the map to select it
                    </div>

                    {{-- ================= ZONE LEGEND ================= --}}
                    <div class="zone-legend mb-3">
                        <span class="zone-legend-item">
                            <span class="zone-swatch zone-swatch-available"></span> Available
                        </span>
                        <span class="zone-legend-item">
                            <span class="zone-swatch zone-swatch-hover"></span> Hover
                        </span>
                        <span class="zone-legend-item">
                            <span class="zone-swatch zone-swatch-selected"></span> Selected
                        </span>
                        <span class="zone-legend-item">
                            <span class="zone-swatch zone-swatch-booked"></span> Booked
                        </span>
                    </div>

                    <div class="map-shell">
                        <div class="map-frame" id="mapFrame">
                            <div class="map-zoom-level" id="mapZoomLevel">100%</div>
                            <div class="map-wrapper" id="mapWrapper">
                                <img src="{{ asset('images/map/map.png') }}" id="mapImage">
                                <div class="map-overlay" id="spot_boxes">
                                    {!! file_get_contents(public_path('images/map/zones.svg')) !!}
                                </div>
                            </div>

                            <div class="map-zoom-controls">
                                <button type="button" class="map-zoom-btn" id="zoomInBtn" title="Zoom in" aria-label="Zoom in">
                                    <i class="fa fa-plus"></i>
                                </button>
                                <button type="button" class="map-zoom-btn" id="zoomOutBtn" title="Zoom out" aria-label="Zoom out">
                                    <i class="fa fa-minus"></i>
                                </button>
                                <button type="button" class="map-zoom-btn map-zoom-reset" id="zoomResetBtn" title="Reset zoom" aria-label="Reset zoom">
                                    <i class="fa fa-arrows-rotate"></i>
                                </button>
                            </div>

                            <div class="map-hint d-lg-none" id="mapHint">
                                <i class="fa fa-hand-pointer me-1"></i> Pinch or use +/− to zoom · drag to pan · tap a zone to select
                            </div>
                        </div>
                        <div class="map-zoom-hint d-none d-lg-block">
                            <i class="fa fa-magnifying-glass-plus me-1"></i> Scroll / pinch to zoom (cursor point) · drag to pan
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ================= SELECTED PACKAGES ================= --}}
    <div class="shad-card mb-6 d-none" id="selectedPackagesCard">
        <div class="shad-head">
            <h4 class="fw-semibold mb-0">
                <i class="fa fa-box-open me-2 text-primary"></i>
                Selected Spot
            </h4>
        </div>
        <div class="shad-body">
            <div class="row g-4" id="selected_grid"></div>

            <div class="total-row mt-5">
                <span class="text-muted">Spot Total</span>
                <span class="fw-bold text-primary fs-4">৳ <span id="spotTotal">0</span></span>
            </div>

            <input type="hidden" name="booking_date" id="booking_date">
            <input type="hidden" name="items" id="items">
            <input type="hidden" name="total_price" id="total_price">
        </div>
    </div>

    {{-- ================= PACKAGES OF SELECTED SPOT ================= --}}
    <div class="shad-card mb-6" id="spotPackagesCard">
        <div class="shad-head">
            <h4 class="fw-semibold mb-0">
                <span class="head-step-no">3</span>
                <i class="fa fa-box me-2 text-primary"></i>
                Packages for <span id="spotTitleText" class="text-primary"></span>
            </h4>
        </div>
        <div class="shad-body">
            <div class="row g-4" id="spot_packages_grid"></div>
            <div class="total-row mt-5">
                <span class="text-muted">Package Total</span>
                <span class="fw-bold text-primary fs-4">৳ <span id="summaryPackage">0</span></span>
            </div>
        </div>
    </div>

    {{-- ================= INCLUDED FACILITIES ================= --}}
    <div class="shad-card mb-6">
        <div class="shad-head">
            <h4 class="fw-semibold mb-0">
                <i class="fa fa-circle-check me-2 text-primary"></i>
                Included Facility
            </h4>
        </div>
        <div class="shad-body">
            <div id="spotFacilitiesContainer">
                {{-- Spot facilities and common facilities will be dynamically injected here --}}
            </div>
        </div>
    </div>

    {{-- ================= ROOM SELECTION ================= --}}
    <div class="shad-card mb-6" id="roomSelectionCard">
        <div class="shad-head">
            <h4 class="fw-semibold mb-0">
                <i class="fa fa-bed me-2 text-primary"></i>
                Add Rooms (Optional)
            </h4>
        </div>
        <div class="shad-body">
            <div class="row g-4" id="room_boxes">
                <div class="text-muted small text-center py-4">
                    Select a date from the calendar to see available rooms
                </div>
            </div>

            <div class="total-row mt-4">
                <span class="text-muted">Room Total</span>
                <span class="fw-bold text-primary fs-4">৳ <span id="roomTotal">0</span></span>
            </div>
        </div>
    </div>

    {{-- ================= SERVICES TOGGLE ================= --}}
    <div class="services-toggle-bar mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="toggleServices" checked>
            </div>
            <label for="toggleServices" class="fw-semibold cursor-pointer mb-0">
                <i class="fa fa-sparkles me-2 text-warning"></i>
                Add Additional Services
            </label>
        </div>
    </div>

    {{-- ================= SERVICES CARD ================= --}}
    <div class="shad-card mb-6" id="additionalServicesCard">
        <div class="shad-head">
            <h4 class="fw-semibold mb-0">
                <span class="head-step-no">4</span>
                <i class="fa fa-sparkles me-2 text-warning"></i>
                Additional Services
            </h4>
        </div>
        <div class="shad-body">
            <div class="table-responsive">
                <table class="table shad-table align-middle">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th width="120">Price</th>
                            <th width="150">Qty(Per Person)</th>
                            <th width="120">Total</th>
                            <th width="80" class="text-center">Select</th>
                        </tr>
                    </thead>
                    <tbody id="service_tbody">

                    </tbody>
                </table>
                <div class="total-row mt-5">
                    <span class="text-muted">Additional service Total</span>
                    <span class="fw-bold text-primary fs-4">৳ <span id="serviceTotalDisplay">0</span></span>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="additional_services" id="additional_services">
    <input type="hidden" name="discount_percent" id="discount_percent">
    <input type="hidden" name="spot_discount_percent" id="spot_discount_percent">

    {{-- ================= DISCOUNT + SUMMARY ================= --}}
    <div class="shad-card mb-6 summary-card">
        <div class="shad-head">
            <h4 class="fw-semibold mb-0">
                <i class="fa fa-receipt me-2 text-primary"></i>
                Booking Summary
            </h4>
        </div>
        <div class="shad-body">
            <div class="row g-5 align-items-start justify-content-end">
                <div class="col-12 col-md-7 col-lg-6">
                    <div class="summary-box">

                        <div class="summary-line">
                            <span>Room Total</span>
                            <span class="fw-semibold">৳ <span id="summaryRoom">0</span></span>
                        </div>

                        <div class="summary-line">
                            <span>Spot Total</span>
                            <span class="fw-semibold">৳ <span id="summarySpot">0</span></span>
                        </div>

                        <div class="summary-line">
                            <span>Package Total</span>
                            <span class="fw-semibold">৳ <span id="Packaget">0</span></span>
                        </div>

                        <div class="summary-line">
                            <span>Service Total</span>
                            <span class="fw-semibold">৳ <span id="summaryService">0</span></span>
                        </div>

                        <div class="summary-total mt-3 py-3 d-none">
                            <span>Grand Total</span>
                            <span class="grand-total">৳ <span id="grandTotal1">0</span></span>
                        </div>

                        <div class="row">
                            <div class="d-none text-danger col-12 d-flex align-items-center justify-content-between flex-wrap" id="discountRow">
                                <div>
                                    <span>Discount (<span id="discountLabel">0</span>%)</span>
                                    <input type="number"
                                        id="discountPercent"
                                        class="ps-0 ms-2 shad-input-sm1 text-end"
                                        value="0"
                                        min="0" max="{{ $discountLimit }}">
                                </div>
                                <span id="discountAmountText">৳ 0</span>
                            </div>

                            <div class="d-none col-12 d-flex justify-content-between">
                                <span class="fw-semibold">After Discount Amount</span>
                                <span class="fw-semibold">৳ <span id="afterDiscountAmount">0</span></span>
                            </div>

                            <div class="d-none summary-line mt-2" id="invoiceAdjustmentRow">
                                <span>Invoice Adjustment Discount</span>
                                <span class="text-end">-৳
                                    <span id="invoiceAdjustmentAmount" style="cursor:pointer;">0</span>
                                    <input type="number"
                                           id="discountAmountInput"
                                           class="shad-input-sm1 d-none text-end"
                                           value="0"
                                           min="0"
                                           disabled>
                                </span>
                            </div>

                            <input type="hidden" name="discount_amount" id="discount_amount" value="0">
                            <input type="hidden" name="invoice_adjustment_discount" id="invoice_adjustment_discount" value="0">

                            <div class="summary-total mt-3">
                                <span class="fw-semibold">Net Payable</span>
                                <span class="grand-total fw-semibold">৳ <span id="grandTotal">0</span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= SAVE BUTTON ================= --}}
    <button type="submit" id="saveBookingBtn"
        class="btn shad-save-btn w-100 py-3 fw-bold"
        disabled>
        <i class="fa fa-save me-2 text-white"></i> Save Booking
    </button>

    {{-- ================= MOBILE STICKY CHECKOUT BAR ================= --}}
    <div class="mobile-sticky-bar" id="mobileStickyBar">
        <div class="msb-info">
            <span class="msb-label">Net Payable</span>
            <span class="msb-amount">৳ <span id="mobileGrandTotal">0</span></span>
        </div>
        <button type="submit" id="mobileSaveBtn" class="btn shad-save-btn msb-btn" disabled>
            <i class="fa fa-save me-2"></i> Save Booking
        </button>
    </div>

</div>
</form>


  {{-- add new customer modal --}}
    <div class="modal fade" id="add_customer_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add Customer</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i style="font-size: 20px" class="fas fa-times"></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-5">
                    <form id="new_card_form" class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST"
                        action="{{ route('customers.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="required form-label">Customer Type</label>
                                        <select class="form-select form-select-sm" data-control="select2"
                                            name="customer_type" required>
                                            <option value="">Select Customer Type</option>
                                            @foreach ($customerTypes as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="required form-label">Name</label>
                                        <input type="text" name="customer_name"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Name"
                                            value="" required>
                                        <input type="text" class="form-control form-control-sm" name="sumite_type"
                                            value="1" hidden>
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="required form-label">Cell Number</label>
                                        <input type="text" name="customer_mobile"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Mobile"
                                            value="" required>
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label"> E-mail </label>
                                        <input type="text" name="customer_email"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Email"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Customer Address</label>
                                        <input type="text" name="customer_address"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Address"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Status</label>
                                        <select class="form-select form-select-sm" data-control="select2"
                                            name="status">
                                            <option value="">--Select Status--</option>
                                            <option value="1" selected>Active</option>
                                            <option value="0">Disable</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="text-center pt-5">
                            <button class="btn btn-sm btn-success me-5" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                                <span class="indicator-label">Submit</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                        <!--end::Actions-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
    </div>
</section>
{{-- ================= STYLES ================= --}}
<style>
:root{
    --booking-primary:#1aa782;
    --booking-primary-light:#1fc29b;
    --booking-primary-soft:rgba(26,167,130,.08);
    --booking-primary-soft2:rgba(26,167,130,.14);
    --booking-border:#eef0f2;
    --booking-text:#1f2937;
    --booking-muted:#6b7280;
    --booking-bg:#f7f9f8;
    --booking-radius-lg:18px;
    --booking-radius-md:14px;
    --booking-radius-sm:10px;
    --booking-shadow:0 8px 24px rgba(15,23,42,.05);

    /* ===== ZONE MAP COLORS (deep / saturated) ===== */
    --zone-available-fill: rgba(26,167,130,.16);
    --zone-available-stroke: rgba(15,118,90,.55);

    --zone-hover-fill: rgba(217, 89, 4, .78);
    --zone-hover-stroke: #9a3a00;

    --zone-selected-fill: #eab308;
    --zone-selected-stroke: #7c5b00;

    --zone-booked-fill: rgba(153, 27, 27, .88);
    --zone-booked-stroke: #5c0d0d;
}

.spot-facilities {
    list-style: none;
    padding-left: 0;
    margin: 0;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:8px 16px;
}

.spot-facilities li {
    font-size: 14px;
    color: var(--booking-text);
    display: flex;
    align-items: center;
    background:var(--booking-primary-soft);
    border:1px solid rgba(26,167,130,.15);
    border-radius:var(--booking-radius-sm);
    padding:8px 12px;
}

.facility-icon {
    display: inline-block;
    color: var(--booking-primary);
    margin-right: 8px;
    font-size: 14px;
}

.input-group .select2-container { width: 100% !important; }
.input-group { flex-wrap: nowrap !important; }

.spot-btn{ position:relative; }
.spot-btn.disabled{ opacity:.5; pointer-events:none; }
.spot-btn.selected{
    background:var(--booking-primary);
    color:#fff;
    border-color:var(--booking-primary);
}
.spot-btn.selected .pkg-price{ color:rgba(255,255,255,.85); }

/* =========================
   FULLCALENDAR THEME
========================= */
#spot_booking_calendar {
    --fc-border-color: #f0f1f3;
    --fc-page-bg-color: transparent;
    --fc-today-bg-color: var(--booking-primary-soft);
    --fc-neutral-bg-color: transparent;
}

.fc .fc-toolbar { margin-bottom: 14px !important; flex-wrap: wrap; gap: 10px; }
.fc .fc-toolbar-title { font-size: 17px !important; font-weight: 700 !important; color: var(--booking-text) !important; }

.fc .fc-button {
    background: #fff !important;
    border: 1px solid #e5e7eb !important;
    color: #374151 !important;
    border-radius: 10px !important;
    padding: 6px 12px !important;
    font-weight: 600 !important;
    box-shadow: 0 1px 2px rgba(0,0,0,.04);
    transition: .2s;
}
.fc .fc-button:hover { border-color: rgba(26,167,130,.4) !important; color: var(--booking-primary) !important; }
.fc .fc-button:focus { box-shadow: 0 0 0 3px rgba(26,167,130,.12) !important; }
.fc .fc-button-primary:not(:disabled).fc-button-active {
    background: var(--booking-primary-soft2) !important;
    border-color: rgba(26,167,130,.4) !important;
    color: var(--booking-primary) !important;
}

.fc-theme-standard td, .fc-theme-standard th { border: none !important; }

.fc .fc-col-header-cell { padding: 8px 0 !important; }
.fc .fc-col-header-cell-cushion {
    color: var(--booking-muted) !important;
    font-weight: 700 !important;
    font-size: 11px !important;
    text-transform: uppercase;
    letter-spacing:.04em;
}

.fc .fc-daygrid-day-frame { padding: 4px !important; }
.fc .fc-daygrid-day-top { justify-content: center !important; }
.fc .fc-daygrid-day-number {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
    color: #374151 !important;
    margin: 2px auto !important;
    transition: .2s;
}

.fc .fc-daygrid-day:hover .fc-daygrid-day-number {
    background: var(--booking-primary-soft2);
    color: var(--booking-primary) !important;
}

.fc .fc-day-today .fc-daygrid-day-number {
    background: rgba(26,167,130,.18);
    color: var(--booking-primary) !important;
}

.fc .fc-daygrid-day.selected-day .fc-daygrid-day-number,
.fc .fc-daygrid-day.selected-day .fc-daygrid-day-number a{
    background:var(--booking-primary) !important;
    color:#ffffff !important;
    font-weight:800 !important;
    box-shadow:0 4px 10px rgba(26,167,130,.35);
}
.fc .fc-daygrid-day.selected-day:hover .fc-daygrid-day-number,
.fc .fc-daygrid-day.selected-day:hover .fc-daygrid-day-number a{
    background:var(--booking-primary) !important;
    color:#ffffff !important;
}
.fc .fc-day-today.selected-day .fc-daygrid-day-number,
.fc .fc-day-today.selected-day .fc-daygrid-day-number a{
    background:var(--booking-primary) !important;
    color:#ffffff !important;
}

.fc .fc-daygrid-day.free-date .fc-daygrid-day-number { background: rgba(34,197,94,.14); color: #16a34a !important; }
.fc .fc-daygrid-day.partially-booked-date .fc-daygrid-day-number { background: rgba(245,158,11,.18); color: #b45309 !important; }
.fc .fc-daygrid-day.fully-booked-date .fc-daygrid-day-number { background: rgba(239,68,68,.18); color: #dc2626 !important; }

.fc { padding: 8px 4px 12px; }
.fc-daygrid-event-dot { display: none !important; }

@media (max-width: 768px) {
    .shad-table th, .shad-table td { white-space: nowrap; font-size: 14px; }
    .shad-table td input.shad-input-sm, .shad-table td .row-total { min-width: 60px; }
    .shad-table td.qty-wrap input.qty { width: 50px; }
    .shad-table th:nth-child(2), .shad-table td:nth-child(2) { min-width: 120px; }
    .shad-table th:nth-child(4), .shad-table td:nth-child(4) { min-width: 70px; }
}

/* =========================
   PAGE / LAYOUT
========================= */
.booking-wrap{ margin:0 auto; padding-bottom: 48px; padding-top: 120px; max-width:1180px; }

.booking-header{ padding-bottom:4px; flex-wrap: wrap; row-gap: 12px; }
.booking-header h3{ font-size: clamp(18px, 3.6vw, 26px); }
.step-subtitle{ font-size:13px; }

.booking-icon{
    width:32px;height:32px;border-radius:14px;
    background:linear-gradient(135deg,var(--booking-primary),var(--booking-primary-light));
    display:flex;align-items:center;justify-content:center;
    box-shadow:0 0 20px rgba(26,167,130,.25);
    flex-shrink:0;
}

.back-btn{ display:inline-flex; align-items:center; gap:6px; border-radius:10px; white-space:nowrap; }

/* Step progress bar */
.step-track{
    display:flex;
    align-items:center;
    background:#fff;
    border:1px solid var(--booking-border);
    border-radius:var(--booking-radius-md);
    padding:14px 18px;
    box-shadow:var(--booking-shadow);
    overflow-x:auto;
}
.step-item{
    display:flex;
    align-items:center;
    gap:8px;
    flex-shrink:0;
}
.step-dot{
    width:28px;height:28px;border-radius:50%;
    background:#f1f3f4;color:var(--booking-muted);
    display:flex;align-items:center;justify-content:center;
    font-size:13px;font-weight:700;
    transition:.2s;
}
.step-item.active .step-dot{
    background:var(--booking-primary);
    color:#fff;
    box-shadow:0 4px 10px rgba(26,167,130,.3);
}
.step-label{
    font-size:13px;font-weight:600;color:var(--booking-muted);
    white-space:nowrap;
}
.step-item.active .step-label{ color:var(--booking-text); }
.step-line{
    flex:1;
    height:2px;
    background:#eee;
    margin:0 12px;
    min-width:24px;
}

.head-step-no{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width:22px;height:22px;
    border-radius:50%;
    background:var(--booking-primary-soft2);
    color:var(--booking-primary);
    font-size:12px;
    font-weight:800;
    margin-right:8px;
    vertical-align:middle;
}

/* Cards */
.shad-card{
    background:#fff;border:1px solid var(--booking-border);border-radius:var(--booking-radius-lg);
    box-shadow:var(--booking-shadow);
    overflow:hidden;
    margin-bottom: 28px;
}
.shad-head{
    padding:16px 22px;border-bottom:1px solid #f3f3f3;
    background:linear-gradient(180deg,#fff,#fafbfb);
}
.shad-body{padding:22px;}

/* inputs */
.shad-label{font-weight:600;font-size:13px;margin-bottom:8px;display:block;color:var(--booking-text);}
.shad-label.required:after{ content:" *"; color:#ef4444; }
.shad-input{
    height:46px;border-radius:12px;
    border:1px solid #e8e8e8;
    background:#fff;
    padding:10px 14px;
    width:100%;
    transition:.2s;
}
.shad-input:focus{border-color:var(--booking-primary);box-shadow:0 0 0 3px rgba(26,167,130,.12); outline:none;}

.shad-input-sm{ height:36px;border-radius:10px;border:1px solid #e8e8e8; }
.shad-input-sm1{ height:26px;border-radius:6px;border:1px solid #e8e8e8; }

/* Legend */
.legend-box{background:var(--booking-bg);border-radius:var(--booking-radius-md);padding:14px;border:1px solid var(--booking-border);}
.legend-title{font-weight:700;font-size:12px;margin-bottom:10px;color:#222;text-transform:uppercase;letter-spacing:.03em;}
.legend-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:12.5px;color:var(--booking-muted);}
.legend-color{width:14px;height:14px;border-radius:5px;display:inline-block;border:1px solid #ddd;}
.legend-color.free{background:rgba(34,197,94,.15);border-color:rgba(34,197,94,.25)}
.legend-color.partial{background:rgba(245,158,11,.18);border-color:rgba(245,158,11,.3)}
.legend-color.full{background:rgba(239,68,68,.18);border-color:rgba(239,68,68,.3)}
.legend-color.past{background:#f1f5f9;border-color:#e2e8f0}

.zone-info{
    font-size:13px;
    color:var(--booking-muted);
    background:var(--booking-bg);
    border-radius:var(--booking-radius-sm);
    padding:8px 12px;
    border:1px dashed #e2e8f0;
}

/* ===== Zone map mini legend ===== */
.zone-legend{
    display:flex;
    flex-wrap:wrap;
    gap:10px 16px;
    justify-content:center;
    font-size:12px;
    color:var(--booking-muted);
    font-weight:600;
}
.zone-legend-item{ display:flex; align-items:center; gap:6px; }
.zone-swatch{
    width:14px;height:14px;border-radius:4px;display:inline-block;border:1px solid rgba(0,0,0,.1);
}
.zone-swatch-available{ background:var(--zone-available-fill); border-color:var(--zone-available-stroke); }
.zone-swatch-hover{ background:var(--zone-hover-fill); border-color:var(--zone-hover-stroke); }
.zone-swatch-selected{ background:var(--zone-selected-fill); border-color:var(--zone-selected-stroke); }
.zone-swatch-booked{ background:var(--zone-booked-fill); border-color:var(--zone-booked-stroke); }

.date-pill{
    background:var(--booking-primary-soft2);
    color:var(--booking-primary);
    font-weight:700;
    font-size:12.5px;
    padding:6px 12px;
    border-radius:999px;
}

/* spot selection */
.spot-box{padding:16px;border-radius:var(--booking-radius-md);border:2px solid var(--booking-border);transition:.2s;background:#fff;}
.spot-box:hover{border-color:rgba(26,167,130,.4);box-shadow:0 10px 20px rgba(0,0,0,.05);}
.spot-box.active{border-color:var(--booking-primary);background:var(--booking-primary-soft);box-shadow:0 0 20px rgba(26,167,130,.08);}
.spot-box.disabled{opacity:.5;cursor:not-allowed;background:#f8fafc;}

.pkg-btn{
    border:2px solid var(--booking-border);border-radius:var(--booking-radius-md);padding:14px 10px;text-align:center;
    background:linear-gradient(135deg,rgba(26,167,130,.04),rgba(26,167,130,.09));
    cursor:pointer;
    min-height:64px;
    position:relative;
    transition:.2s;
}
.pkg-btn:hover{border-color:rgba(26,167,130,.4); transform:translateY(-2px);}
.pkg-btn.selected{ background:var(--booking-primary);color:#fff;border-color:var(--booking-primary); }
.pkg-price{font-size:12px;margin-top:6px;font-weight:700;color:var(--booking-primary);}
.pkg-btn.selected .pkg-price{color:rgba(255,255,255,.85);}

/* selected packages */
.selected-card{
    background:linear-gradient(135deg,rgba(26,167,130,.05),rgba(26,167,130,.1));
    border:1px solid rgba(26,167,130,.2);
    padding:16px;border-radius:var(--booking-radius-md);position:relative;
    height:100%;
}
.remove-btn{
    position:absolute;top:8px;right:8px;
    border:none;background:rgba(255,255,255,.9);font-size:14px;
    opacity:1;transition:.2s;color:#ef4444;
    width:26px;height:26px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
}
.total-row{display:flex;justify-content:space-between;align-items:center;border-top:1px solid #eee;padding-top:14px;flex-wrap:wrap;gap:8px;}

/* qty */
.qty-wrap{display:flex;align-items:center;gap:6px;}
.qty-wrap input.qty{width:48px;text-align:center;}
.qty-btn{
    width:34px;height:34px;border-radius:10px;border:1px solid #eee;
    background:#fff;font-weight:800;cursor:pointer;
    display:flex;align-items:center;justify-content:center;flex-shrink:0;
}
.qty-btn:active{ background:var(--booking-primary-soft); }

/* services toggle bar */
.services-toggle-bar{
    background:#fff;
    border:1px solid var(--booking-border);
    border-radius:var(--booking-radius-md);
    padding:14px 20px;
    box-shadow:var(--booking-shadow);
}

/* summary */
.summary-card .shad-body{ background:linear-gradient(180deg,#fff,var(--booking-bg)); }
.summary-box{
    padding:18px 20px;border-radius:var(--booking-radius-md);background:#fff;border:1px solid var(--booking-border);
    box-shadow:0 4px 14px rgba(15,23,42,.04);
}
.summary-line{display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:10px;color:var(--booking-muted);gap:10px;flex-wrap:wrap;}
.summary-total{
    border-top:1px solid #eee;padding-top:12px;margin-top:12px;
    display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;
}
.grand-total{ font-size:20px; color:var(--booking-primary); }

.percent-sign{position:absolute;right:14px;top:50%;transform:translateY(-50%);color:#888;font-weight:600;}

/* customer info card */
.customer-info-card .shad-head{
    background:linear-gradient(180deg,#fff,var(--booking-primary-soft));
}

/* save button */
.shad-save-btn{
    background:linear-gradient(135deg,var(--booking-primary),var(--booking-primary-light));
    color:white;border-radius:14px;font-size:16px;
    box-shadow:0 12px 24px rgba(26,167,130,.22);
    border:none;
    transition:.2s;
}
.shad-save-btn:hover:not(:disabled){ transform:translateY(-1px); box-shadow:0 16px 28px rgba(26,167,130,.28); }
.shad-save-btn:disabled{opacity:.45;cursor:not-allowed; box-shadow:none;}

.spot-check{
    position:absolute;
    top:12px;
    right:12px;
    width:24px;
    height:24px;
    border-radius:50%;
    background:#fff;
    color:var(--booking-primary);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:13px;
    font-weight:900;
    box-shadow:0 4px 10px rgba(0,0,0,.15);
}

.spot-box{ position:relative; }
.spot-box.has-package{ border-color:var(--booking-primary); background:var(--booking-primary-soft); }

/* =========================
   MAP (zoom fixed within frame + cursor-based zoom)
========================= */
.map-shell{
    background:
        radial-gradient(circle at 20% 20%, rgba(26,167,130,.06), transparent 40%),
        radial-gradient(circle at 80% 80%, rgba(26,167,130,.05), transparent 40%),
        linear-gradient(135deg, #f7f9f8 0%, #eef4f1 100%);
    background-image:
        linear-gradient(rgba(26,167,130,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(26,167,130,.04) 1px, transparent 1px),
        radial-gradient(circle at 20% 20%, rgba(26,167,130,.06), transparent 40%),
        linear-gradient(135deg, #f7f9f8 0%, #eef4f1 100%);
    background-size: 24px 24px, 24px 24px, auto, auto;
    padding: 8px;
    border-radius: var(--booking-radius-md);
}

.map-frame{
    position: relative;
    overflow: hidden;
    border-radius: var(--booking-radius-sm);
    background:#dfe9e4;
    touch-action: none;
    box-shadow: inset 0 0 0 1px rgba(15,23,42,.06);
}

.map-wrapper {
    position: relative;
    width: 100%;
    max-width: 100%;
    overflow: hidden;
    touch-action: none;
    cursor: grab;
    /* will-change: transform;  ← eta muche din */
}
.map-wrapper:active{ cursor: grabbing; }

.map-wrapper img {
    width: 100%;
    display: block;
    user-select: none;
    pointer-events: none;
    -webkit-user-drag: none;
    /* image-rendering: -webkit-optimize-contrast;  ← eta muche din */
}

.map-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: all;
}
.map-overlay svg{ width:100%; height:100%; display:block; }

/* ===== Zone base state (always visible, deep tint so boundaries read clearly) ===== */
.map-overlay path{
    fill: var(--zone-available-fill);
    stroke: var(--zone-available-stroke);
    stroke-width: 2;
    cursor: pointer;
    transition: fill .18s ease, stroke .18s ease, stroke-width .18s ease, filter .18s ease;
}

/* ===== Hover — deep, saturated orange ===== */
.map-overlay path:hover {
    fill: var(--zone-hover-fill);
    stroke: var(--zone-hover-stroke);
    stroke-width: 3.5;
    filter: drop-shadow(0 2px 6px rgba(154,58,0,.45));
}

/* ===== Selected — solid, deep gold ===== */
.map-overlay path.selected {
    fill: var(--zone-selected-fill);
    stroke: var(--zone-selected-stroke);
    stroke-width: 4;
    filter: drop-shadow(0 3px 8px rgba(124,91,0,.45));
}

.map-overlay path.selected:hover {
    fill: var(--zone-selected-fill);
    stroke: var(--zone-selected-stroke);
    stroke-width: 4.5;
    filter: drop-shadow(0 4px 10px rgba(124,91,0,.55));
}

/* ===== Booked / disabled — deep, solid red ===== */
.map-overlay path.disabled {
    fill: var(--zone-booked-fill);
    stroke: var(--zone-booked-stroke);
    stroke-width: 3.5;
    cursor: not-allowed;
    pointer-events: none;
    filter: drop-shadow(0 2px 6px rgba(92,13,13,.4));
}

/* Zoom % badge */
.map-zoom-level{
    position:absolute;
    top:14px;
    left:14px;
    background:rgba(255,255,255,.95);
    border:1px solid var(--booking-border);
    border-radius:999px;
    padding:5px 13px;
    font-size:12px;
    font-weight:800;
    color:var(--booking-text);
    box-shadow:0 4px 10px rgba(15,23,42,.1);
    z-index:6;
    pointer-events:none;
    letter-spacing:.02em;
}

.map-zoom-hint{
    text-align:center;
    font-size:12px;
    color:var(--booking-muted);
    margin-top:8px;
}

.map-hint{
    position:absolute;
    top:10px;
    left:10px;
    right:10px;
    z-index:5;
    background:rgba(17,24,39,.78);
    color:#fff;
    font-size:11.5px;
    padding:8px 12px;
    border-radius:999px;
    text-align:center;
    pointer-events:none;
    line-height:1.3;
}

/* Zoom controls */
.map-zoom-controls{
    position:absolute;
    right:14px;
    bottom:14px;
    display:flex;
    flex-direction:column;
    gap:8px;
    z-index:6;
}
.map-zoom-btn{
    width:38px;
    height:38px;
    border-radius:10px;
    border:1px solid var(--booking-border);
    background:#fff;
    color:var(--booking-text);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:14px;
    cursor:pointer;
    box-shadow:0 4px 12px rgba(15,23,42,.12);
    transition:.15s;
}
.map-zoom-btn:hover{
    background:var(--booking-primary);
    color:#fff;
    border-color:var(--booking-primary);
    transform:translateY(-1px);
}
.map-zoom-btn:active{ transform:translateY(0); }
.map-zoom-btn.map-zoom-reset{
    font-size:12px;
    color:var(--booking-muted);
}
.map-zoom-btn.map-zoom-reset:hover{
    background:#374151;
    color:#fff;
    border-color:#374151;
}

/* shad-table refresh */
.shad-table thead th{
    font-size:11.5px;
    text-transform:uppercase;
    letter-spacing:.03em;
    color:var(--booking-muted);
    border-bottom:1px solid var(--booking-border) !important;
    font-weight:700;
}
.shad-table td{ vertical-align:middle; }

/* =========================
   MOBILE STICKY CHECKOUT BAR
========================= */
.mobile-sticky-bar{
    display:none;
    position:fixed;
    left:0;right:0;bottom:0;
    z-index:1030;
    background:#fff;
    border-top:1px solid var(--booking-border);
    box-shadow:0 -10px 28px rgba(15,23,42,.10);
    padding:10px 16px;
    padding-bottom:calc(10px + env(safe-area-inset-bottom));
    align-items:center;
    justify-content:space-between;
    gap:14px;
}
.msb-info{display:flex;flex-direction:column;line-height:1.2;}
.msb-label{font-size:10.5px;color:var(--booking-muted);text-transform:uppercase;letter-spacing:.05em;font-weight:700;}
.msb-amount{font-size:19px;font-weight:800;color:var(--booking-primary);}
.msb-btn{
    width:auto;flex-shrink:0;
    padding:12px 22px;border-radius:12px;font-size:14px;
}

a:focus-visible,
button:focus-visible,
input:focus-visible,
select:focus-visible,
.pkg-btn:focus-visible,
.map-overlay path:focus-visible{
    outline:3px solid rgba(26,167,130,.5);
    outline-offset:2px;
}

@media (prefers-reduced-motion: reduce){
    .spot-box, .pkg-btn, .qty-btn, .map-zoom-btn, .fc .fc-button, .fc .fc-daygrid-day-number{
        transition:none !important;
    }
}

@media (max-width:991px){
    .booking-wrap{padding-top:140px;}
    #saveBookingBtn{display:none;}
    .mobile-sticky-bar{display:flex;}
    .booking-wrap{padding-bottom:96px;}
}

@media (max-width:576px){
    .booking-wrap{padding-top:108px;}
    .shad-body{padding:14px;}
    .shad-head{padding:12px 14px;}
    .shad-head h4{font-size:15px;}
    .back-btn{padding:9px 12px;}
    .mb-6{margin-bottom:24px !important;}
    .map-zoom-controls{right:8px;bottom:8px;}
    .map-zoom-btn{width:36px;height:36px;}
    .shad-input-sm1{height:32px;font-size:13px;}
}

@media (max-width:400px){
    .back-text{display:none;}
}

@media (max-width:680px){
    #additionalServicesCard .table-responsive{overflow:visible;}
    .shad-table thead{display:none;}
    .shad-table, .shad-table tbody{display:block;width:100%;}
    .shad-table tr.service-row{
        display:block;
        border:1px solid var(--booking-border);
        border-radius:14px;
        margin-bottom:12px;
        padding:12px 14px;
        background:#fff;
    }
    .shad-table tr:not(.service-row){display:block;}
    .shad-table td{
        display:flex;
        justify-content:space-between;
        align-items:center;
        padding:7px 0;
        border:none !important;
        width:100% !important;
        white-space:normal !important;
        min-width:0 !important;
    }
    .shad-table td[data-label]::before{
        content:attr(data-label);
        font-weight:600;
        color:var(--booking-muted);
        font-size:11.5px;
        text-transform:uppercase;
        letter-spacing:.03em;
        margin-right:10px;
        flex-shrink:0;
    }
    .shad-table td .form-control{
        max-width:140px;
        margin-left:auto;
    }
    .shad-table td .service-check{
        width:22px;height:22px;
    }
}

.modal-dialog.mw-650px{max-width:650px;}
@media (max-width:576px){
    .modal-dialog.mw-650px{max-width:calc(100% - 1rem);margin:.5rem auto;}
    #add_customer_modal .modal-body{padding:16px !important;}
}
</style>

{{-- Fullcalendar --}}
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

{{-- ================= SCRIPT LOGIC (UNCHANGED business logic) ================= --}}

<script>
/* ================= GLOBAL ================= */
let selectedSpots = [];
let tickedPackage = null;
let totalCapacity = 0;
let serviceTotal = 0;
let discountPercent = 0;
let manualDiscountAmount = 0;
let useManualDiscount = false;
let selectedRooms = [];
let roomTotal = 0;
function round2(num){
    return Math.round((Number(num) + Number.EPSILON) * 100) / 100;
}


function getSpotDiscountPercent(){
    const spotCount = selectedSpots.length;

    if (spotCount <= 1) return 0;

    const effectiveSpotCount = Math.min(spotCount, 4); // 👈 cap at 4
    return effectiveSpotCount * MULTIPLE_SPOT_DISCOUNT;
}

function formatMoney(num){
    return (num || 0).toLocaleString();
}

/* ================= ROOMS ================= */
function toggleRoom(btn){
    const id = parseInt(btn.dataset.id);
    const title = btn.dataset.title;
    const price = parseFloat(btn.dataset.price);

    const exists = selectedRooms.find(r => r.id === id);

    if(exists){
        selectedRooms = selectedRooms.filter(r => r.id !== id);
        btn.classList.remove('selected');
        btn.querySelector('.spot-check')?.classList.add('d-none');
    } else {
        selectedRooms.push({ id, title, price, type: 'room' });
        btn.classList.add('selected');
        btn.querySelector('.spot-check')?.classList.remove('d-none');
    }

    updateRoomTotal();
    updateItems();
    updateSummary();
}

function updateRoomTotal(){
    roomTotal = selectedRooms.reduce((sum, r) => sum + r.price, 0);
    const roomTotalEl = document.getElementById('roomTotal');
    const summaryRoomEl = document.getElementById('summaryRoom');
    if(roomTotalEl) roomTotalEl.innerText = formatMoney(roomTotal);
    if(summaryRoomEl) summaryRoomEl.innerText = formatMoney(roomTotal);
}

function loadAvailableRooms(dateStr){
    const roomBoxes = document.getElementById('room_boxes');
    if(!roomBoxes) return;

    roomBoxes.innerHTML = '<div class="text-muted small text-center py-4">Loading rooms...</div>';

    // date বদলালে আগের room selection reset
    selectedRooms = [];
    updateRoomTotal();

    fetch(`/available-rooms?date=${dateStr}`)
        .then(res => res.json())
        .then(rooms => {
            roomBoxes.innerHTML = '';

            if(!rooms || rooms.length === 0){
                roomBoxes.innerHTML = `
                    <div class="col-12 text-center text-muted small py-4">
                        No rooms available for this date
                    </div>`;
                updateItems();
                updateSummary();
                return;
            }

            rooms.forEach(room => {
                roomBoxes.insertAdjacentHTML('beforeend', `
                    <div class="col-6 col-sm-4 col-md-3">
                        <div class="pkg-btn room-btn" style="position:relative;"
                             data-id="${room.id}"
                             data-title="${room.room_name}"
                             data-price="${room.price_per_night}"
                             onclick="toggleRoom(this)">
                            <span class="spot-check d-none">✔</span>
                            <div class="fw-bold">${room.room_name}</div>
                            <div class="text-muted small">${room.room_number}</div>
                            <div class="fw-bold text-primary">৳ ${Number(room.price_per_night).toLocaleString()}</div>
                            <div class="text-muted small">1 Night</div>
                        </div>
                    </div>
                `);
            });

            updateItems();
            updateSummary();
        })
        .catch(() => {
            roomBoxes.innerHTML = `<div class="text-danger small text-center py-4">Failed to load rooms</div>`;
        });
}

/* ================= CALENDAR ================= */
document.addEventListener('DOMContentLoaded', function(){
    document.getElementById('discount_percent').value = 0;

    const isMobile = window.innerWidth < 576;

    // const calendar = new FullCalendar.Calendar(
    window.spotCalendar = new FullCalendar.Calendar(
        document.getElementById('spot_booking_calendar'), {
        initialView:'dayGridMonth',
        height: isMobile ? 'auto' : 480,
        headerToolbar:{
            left:'prev',
            center:'title',
            right:'next'
        },

        dayCellClassNames(arg){
            const d = arg.date;
            const today = new Date(); today.setHours(0,0,0,0);
             const dateStr = d.getFullYear() + '-' +
        String(d.getMonth() + 1).padStart(2, '0') + '-' +
        String(d.getDate()).padStart(2, '0');

             if(d < today) return ['disabled-date'];
            if(bookings[dateStr]){
                const total = spots.length;
                const booked = bookings[dateStr].booked;
                if(booked >= total) return ['fully-booked-date'];
                if(booked > 0) return ['partially-booked-date'];
            }
            return ['free-date'];
        },

        dateClick(info){
            const d = info.date;
            const today = new Date(); today.setHours(0,0,0,0);
             if(d < today){ alert('Past date not allowed'); return; }

            document.querySelectorAll('.fc-daygrid-day')
                .forEach(x=>x.classList.remove('selected-day'));
            info.dayEl.classList.add('selected-day');

        const dateStr = d.getFullYear() + '-' +
    String(d.getMonth() + 1).padStart(2, '0') + '-' +
    String(d.getDate()).padStart(2, '0');

            document.getElementById('booking_date').value = dateStr;
            document.getElementById('selected_date_text').innerText = `(${dateStr})`;

            renderSpots(dateStr);
            loadAvailableRooms(dateStr);
        }
    });
    
    const calendar = window.spotCalendar;

    calendar.render();
    bindTopValidation();
    initServiceEvents();
    initDiscountEvents();
    initToggleServices();
     initManualDiscountEvents(); 
     renderSpotCapacities(); 
     preSelectSpotFromUrl();
     setFrameRatio();
});

/* ================= SPOTS ================= */
function renderSpots(dateStr){

    const totalSpots  = spots.length;
    const bookedCount = bookings[dateStr]?.booked || 0;
    const isFullyBooked = bookedCount >= totalSpots;

    const bookedSpotIds = Array.isArray(bookedSpots[dateStr])
        ? bookedSpots[dateStr].map(id => parseInt(id))
        : [];

    spots.forEach(spot=>{

        const path = document.getElementById('zone-'+spot.id);
        if(!path) return;

        path.classList.remove('selected','disabled');

        const isBookedSpot =
            isFullyBooked ||
            bookedSpotIds.includes(parseInt(spot.id));

        if(isBookedSpot){
            path.classList.add('disabled');
        }

        if(selectedSpots.find(s=>s.id===spot.id)){
            path.classList.add('selected');
        }

        path.onclick = () => {

            if(path.classList.contains('disabled')) return;

            if(path.classList.contains('selected')){

                path.classList.remove('selected');
                removeSpot(spot.id);

            }else{

                path.classList.add('selected');
                addSpot(spot);

            }

        };

    });

}

/* ================= SPOT HANDLING ================= */
function addSpot(spot){
    if(selectedSpots.find(s=>s.id===spot.id)) return;

    selectedSpots.push({
        id: spot.id,
        title: spot.title,
        price: parseFloat(spot.price),
        max_capacity: parseInt(spot.max_capacity),
        min_capacity: parseInt(spot.min_capacity),
        facilities: spot.facilities
    });

    recalcCapacity();

    if(!tickedPackage){
        tickedPackage = { type: 'auto' };   // auto-select minimum package by default
    }

    renderPackagesByCapacity();
    renderSelected();
    renderSpotsButtons();
     renderSpotFacilities();
     renderServices();
}

function removeSpot(spotId){
    selectedSpots = selectedSpots.filter(s=>s.id!==spotId);
    recalcCapacity();

    if(selectedSpots.length === 0){
        tickedPackage = null;               // reset package when no spots left
    } else {
        validateTickedPackage();
    }

    renderPackagesByCapacity();
    renderSelected();
    renderSpotsButtons();
    renderSpotFacilities();
    renderServices();

    const path = document.getElementById('zone-'+spotId);
    if(path) path.classList.remove('selected');
}

/* ================= SPOT BUTTONS SYNC ================= */
function renderSpotsButtons(){

    spots.forEach(spot=>{

        const path = document.getElementById('zone-'+spot.id);
        if(!path) return;

        const isSelected = selectedSpots.find(s=>s.id===spot.id);

        if(isSelected){
            path.classList.add('selected');
        }else{
            path.classList.remove('selected');
        }

    });

}
function recalcCapacity(){
    totalCapacity = selectedSpots.reduce((sum,s)=>sum+s.max_capacity,0);
}

/* ================= AUTO MINIMUM PACKAGE (COMBINED capacity match) ================= */
function getAutoPackage(){
    if(selectedSpots.length === 0) return null;

    // ===== ধাপ ১: সব spot-এর min_capacity যোগ করে total বের করা =====
    let totalMinPersons = 0;
    const breakdown = [];

    selectedSpots.forEach(spot=>{
        const cap = parseInt(spot.min_capacity) || 0;
        if(cap > 0){
            totalMinPersons += cap;
            breakdown.push({ spot: spot.title, min_capacity: cap });
        }
    });

    // কোনো spot-এরই min_capacity সেট না থাকলে auto package দেখানোর দরকার নেই
    if(totalMinPersons <= 0) return null;

    // ===== ধাপ ২: combined total persons এর জন্য matching package খোঁজা =====
    const matchedPkg = findPackageForCapacity(totalMinPersons);
    if(!matchedPkg) return null;

    return {
        id: matchedPkg.id,
        persons: parseInt(matchedPkg.persons),
        price: parseFloat(matchedPkg.price),
        isAuto: true,
        requiredMinPersons: totalMinPersons,
        breakdown
    };
}

/* combined total persons এর জন্য package matching (exact > next-higher > largest-lower) */
function findPackageForCapacity(cap){
    if(!packages || packages.length === 0) return null;

    // 1) exact match
    let pkg = packages.find(p => parseInt(p.persons) === cap);
    if(pkg) return pkg;

    // 2) smallest package that is >= cap
    const higher = packages.filter(p => parseInt(p.persons) >= cap);
    if(higher.length){
        return higher.reduce((min,p)=> parseInt(p.persons) < parseInt(min.persons) ? p : min);
    }

    // 3) largest package that is <= cap
    const lower = packages.filter(p => parseInt(p.persons) <= cap);
    if(lower.length){
        return lower.reduce((max,p)=> parseInt(p.persons) > parseInt(max.persons) ? p : max);
    }

    return null;
}

function getEffectivePackage(){
    if(!tickedPackage) return null;

    if(tickedPackage.type === 'auto'){
        return getAutoPackage();
    }

    if(tickedPackage.type === 'manual'){
        const pkg = packages.find(p => p.id === tickedPackage.id);
        return pkg
            ? { id: pkg.id, persons: parseInt(pkg.persons), price: parseFloat(pkg.price) }
            : null;
    }

    return null;
}

/* ================= PACKAGES ================= */
function renderPackagesByCapacity(){
    const grid = document.getElementById('spot_packages_grid');
    grid.innerHTML = '';

    if(selectedSpots.length===0){
        grid.innerHTML = `<div class="text-muted text-center py-5">Select spot(s) to see packages</div>`;
        return;
    }

    // ===== AUTO MINIMUM PACKAGE CARD =====
    const autoPkg = getAutoPackage();
    if(autoPkg){
        const isAutoSelected = tickedPackage?.type === 'auto';
        grid.insertAdjacentHTML('beforeend', `
            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                <div class="pkg-btn ${isAutoSelected ? 'selected':''}" style="border-color:#1aa782;" onclick="selectAutoPackage()">
                    <div class="small fw-bold text-uppercase" style="font-size:10px;opacity:.75;letter-spacing:.5px;">
                        Minimum Package
                    </div>
                    <div class="fw-bold">${autoPkg.persons} Persons</div>
                    <div>৳ ${formatMoney(autoPkg.price)}</div>
                    <span class="spot-check" style="${isAutoSelected ? '' : 'display:none'}">✔</span>
                </div>
            </div>
        `);
    }

    // ===== MANUAL PACKAGES (শুধু auto minimum এর persons থেকে বেশি হলে upgrade option হিসেবে দেখাবে) =====
    const minPersonsThreshold = autoPkg ? autoPkg.persons : 0;

    const validPackages = packages.filter(p =>
        parseInt(p.persons) <= totalCapacity &&
        parseInt(p.persons) > minPersonsThreshold   // 👈 নতুন কন্ডিশন
    );

    if(validPackages.length===0 && !autoPkg){
        grid.insertAdjacentHTML('beforeend',
            `<div class="text-muted text-center py-5 w-100">No package available for this capacity</div>`);
    }

    validPackages.forEach(pkg=>{
        const selected = tickedPackage?.type === 'manual' && tickedPackage.id === pkg.id;
        grid.insertAdjacentHTML('beforeend', `
            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                <div class="pkg-btn ${selected?'selected':''}" onclick="selectPackage(${pkg.id})">
                    <div class="fw-bold">${pkg.persons} Persons</div>
                    <div>৳ ${formatMoney(pkg.price)}</div>
                    <span class="spot-check" style="${selected?'':'display:none'}">✔</span>
                </div>
            </div>
        `);
    });

    document.getElementById('spotTitleText').innerText =
        selectedSpots.map(s=>s.title).join(', ') + ` (Capacity: ${totalCapacity})`;
}

function selectPackage(pkgId){
    if(tickedPackage?.type === 'manual' && tickedPackage.id === pkgId){
        // আবার একই package ক্লিক করলে -> auto minimum package এ ফিরে যাবে
        tickedPackage = { type: 'auto' };
    } else {
        tickedPackage = { type: 'manual', id: pkgId };
    }
    renderPackagesByCapacity();
    renderSelected();
    renderServices();
}

function selectAutoPackage(){
    tickedPackage = { type: 'auto' };
    renderPackagesByCapacity();
    renderSelected();
    renderServices();
}

function validateTickedPackage(){
    if(!tickedPackage) return;

    if(tickedPackage.type === 'manual'){
        const pkg = packages.find(p => p.id === tickedPackage.id);
        if(!pkg || parseInt(pkg.persons) > totalCapacity){
            tickedPackage = { type: 'auto' };
        }
    }
    // type 'auto' সবসময় valid, dynamically recalculate হয়
}


function renderSelected(){
    const grid = document.getElementById('selected_grid');
    const card = document.getElementById('selectedPackagesCard');
    grid.innerHTML = '';

    let rawSpotTotal = 0;

    selectedSpots.forEach(s=>{
        rawSpotTotal += s.price;
        grid.insertAdjacentHTML('beforeend', `
            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                <div class="selected-card">
                    <button type="button" class="remove-btn" onclick="removeSpot(${s.id})" aria-label="Remove ${s.title}">✕</button>
                    <div class="fw-bold">${s.title}</div>
                    <div>৳ ${formatMoney(s.price)}</div>
                </div>
            </div>
        `);
    });

    card.classList.toggle('d-none', selectedSpots.length===0);

    // ===== SPOT DISCOUNT =====
    const spotDiscount = getSpotDiscountPercent();
    const discountedSpot = round2(rawSpotTotal - (rawSpotTotal * spotDiscount / 100));

    document.getElementById('spotTotal').innerText = formatMoney(discountedSpot);

    // 🔥 VERY IMPORTANT
    document.getElementById('spot_discount_percent').value = spotDiscount;

    updateServices();
    updateSummary();
    updateItems();
    bindTopValidation();
}

/* ================= SERVICES ================= */
function updateServices(){
    serviceTotal = 0;
    let services = [];

    document.querySelectorAll('.service-row').forEach(row=>{
        const chk = row.querySelector('.service-check');
        const priceInput = row.querySelector('.price');
        const qtyInput = row.querySelector('.qty');
        if(!chk || !priceInput || !qtyInput) return;

        const price = parseFloat(priceInput.value || 0);
        const qty = parseInt(qtyInput.value || 1);
        const total = price * qty;

        const totalEl = row.querySelector('.row-total');
        if(totalEl) totalEl.innerText = formatMoney(total);

        if(chk.checked){
            serviceTotal += total;
            services.push({
                service_id: chk.dataset.id || null,
                title: chk.dataset.title || chk.value || 'Service',
                price, qty, total
            });
        }
    });

    document.getElementById('serviceTotalDisplay').innerText = formatMoney(serviceTotal);
    document.getElementById('additional_services').value = JSON.stringify(services);

    updateSummary();
}

/* ================= UPDATE ITEMS (ROOMS + SPOTS + PACKAGE + SERVICES) ================= */
function updateItems(){
    const itemsArr = [];

    // Spots
    selectedSpots.forEach(s=>{
        itemsArr.push({
            id: s.id,
            title: s.title,
            price: s.price,
            max_capacity: s.max_capacity,
            type: 'spot'
        });
    });

    // Rooms
    selectedRooms.forEach(r=>{
        itemsArr.push({
            id: r.id,
            title: r.title,
            price: r.price,
            type: 'room'
        });
    });

    // Package
    const effPkg = getEffectivePackage();
    if(effPkg){
        itemsArr.push({
            id: effPkg.id,
            title: `${effPkg.persons} Persons Package`,
            price: parseFloat(effPkg.price),
            persons: effPkg.persons,
            type: 'package',
            spot_id: selectedSpots.length === 1 ? selectedSpots[0].id : null
        });
    }

    // Services
    document.querySelectorAll('.service-row').forEach(row=>{
        const chk = row.querySelector('.service-check');
        if(chk && chk.checked){
            const price = parseFloat(row.querySelector('.price').value || 0);
            const qty = parseInt(row.querySelector('.qty').value || 1);
            itemsArr.push({
                service_id: chk.dataset.id,
                title: chk.dataset.title || chk.value || 'Service',
                price, qty, total: price*qty,
                type: 'service'
            });
        }
    });

    document.getElementById('items').value = JSON.stringify(itemsArr);
}

/* ================= SUMMARY ================= */

function updateSummary(){
    const rawSpot = selectedSpots.reduce((s,x)=>s+x.price,0);
    const spotDisc = getSpotDiscountPercent();
    const spotTotal = round2(rawSpot - (rawSpot * spotDisc / 100));

    const effPkg = getEffectivePackage();
    const packageTotal = effPkg ? effPkg.price : 0;

    const subtotal = spotTotal + packageTotal + serviceTotal + roomTotal;
     const pact =packageTotal;
const percentDiscountAmount = round2(
    subtotal * discountPercent / 100
);

const invoiceDiscount = useManualDiscount ? round2(manualDiscountAmount) : 0;

const totalDiscount = round2(percentDiscountAmount + invoiceDiscount);
const afterDiscountAmount = round2(subtotal - percentDiscountAmount);
const grandTotal = round2(subtotal - totalDiscount);




    // ===== UI UPDATE =====
    document.getElementById('summaryRoom').innerText = formatMoney(roomTotal);
    document.getElementById('summarySpot').innerText = formatMoney(spotTotal);
    document.getElementById('summaryPackage').innerText = formatMoney(packageTotal);
    document.getElementById('Packaget').innerText = formatMoney(pact);
    document.getElementById('summaryService').innerText = formatMoney(serviceTotal);

    // % label update
    document.getElementById('discountLabel').innerText = discountPercent;

    // % discount amount (first line)
    document.getElementById('discountAmountText').innerText =
        formatMoney(percentDiscountAmount);

    // invoice adjustment line
    document.getElementById('invoiceAdjustmentAmount').innerText =
    formatMoney(manualDiscountAmount);


    // After discount line
document.getElementById('afterDiscountAmount').innerText =
    formatMoney(afterDiscountAmount);

// hidden inputs (REQUEST)
// invoice adjustment discount (REQUEST)
document.getElementById('invoice_adjustment_discount').value =
    invoiceDiscount.toFixed(2);


// discount_amount already contains TOTAL discount (percent + invoice)
document.getElementById('discount_amount').value =
    totalDiscount.toFixed(2);

    document.getElementById('grandTotal1').innerText = formatMoney(subtotal);
    document.getElementById('grandTotal').innerText = formatMoney(grandTotal);
    document.getElementById('total_price').value = grandTotal.toFixed(2);

    const mobileTotalEl = document.getElementById('mobileGrandTotal');
    if(mobileTotalEl) mobileTotalEl.innerText = formatMoney(grandTotal);

    validateForm();
}

/* ================= DISCOUNT ================= */
function initDiscountEvents(){
    const discountInput = document.getElementById('discountPercent');
    const invoiceRow = document.getElementById('invoiceAdjustmentRow');

    if(!discountInput) return;

    discountInput.addEventListener('input', function(){
        let val = parseFloat(this.value || 0);
        val = Math.min(Math.max(val,0), MAX_DISCOUNT);

        discountPercent = val;
        this.value = val;
        document.getElementById('discount_percent').value = val;

        // invoice row visibility rule
        if(val > 0){
            invoiceRow.classList.remove('d-none');
        }else{
            invoiceRow.classList.add('d-none');
            manualDiscountAmount = 0;
            useManualDiscount = false;
            document.getElementById('discountAmountInput').value = '';
        }

        updateSummary();
    });
}



/* ================= TOGGLE SERVICES ================= */
function initToggleServices(){

    const toggle = document.getElementById('toggleServices');
    const card = document.getElementById('additionalServicesCard');

    if(!toggle || !card) return;

    toggle.addEventListener('change', function(){

        if(this.checked){
            card.classList.remove('d-none');
        }else{
            card.classList.add('d-none');
        }

    });

}

/* ================= SERVICE EVENTS ================= */
function initServiceEvents(){
    document.addEventListener('change', function(e){
        if(e.target.matches('.service-check')) updateServices();
    });
    document.addEventListener('input', function(e){
        if(e.target.matches('.price,.qty')) updateServices();
    });
}

/* ================= QUANTITY BUTTONS ================= */
document.addEventListener('click', function(e){
    if(e.target.closest('.qty-btn')){
        const btn = e.target.closest('.qty-btn');
        const row = btn.closest('.service-row');
        if(!row) return;

        const input = row.querySelector('.qty');
        if(!input) return;

        let val = parseInt(input.value || 1);
        if(btn.classList.contains('plus')) val++;
        if(btn.classList.contains('minus')) val = Math.max(1, val-1);

        input.value = val;
        updateServices();
    }
});

/* ================= FORM VALIDATION ================= */
function validateForm(){
    const customer = document.getElementById('changeCustomer');
    const account  = document.getElementById('changeAccountsName');
    const amount   = document.querySelector('input[name="receive_amount"]');
    const date     = document.getElementById('booking_date');
    const saveBtn  = document.getElementById('saveBookingBtn');
    const mobileSaveBtn = document.getElementById('mobileSaveBtn');

    if(!date) return;

    const ok = date.value && selectedSpots.length > 0;

    if(saveBtn) saveBtn.disabled = !ok;
    if(mobileSaveBtn) mobileSaveBtn.disabled = !ok;
}

function bindTopValidation(){
    const customer = document.getElementById('changeCustomer');
    const account  = document.getElementById('changeAccountsName');
    const amount   = document.querySelector('input[name="receive_amount"]');
    const date     = document.getElementById('booking_date');

    if(customer) customer.addEventListener('input', validateForm);
    if(account) account.addEventListener('input', validateForm);
    if(amount) amount.addEventListener('input', validateForm);
    if(date) date.addEventListener('input', validateForm);

    validateForm();
}
/* ================= MANUAL DISCOUNT ================= */
function initManualDiscountEvents(){
    const text = document.getElementById('invoiceAdjustmentAmount');
    const input = document.getElementById('discountAmountInput');
    const row = document.getElementById('invoiceAdjustmentRow');

    if(!text || !input || !row) return;

    // click to edit
    text.addEventListener('click', ()=>{
        row.classList.remove('d-none');
        text.classList.add('d-none');

        input.disabled = false;        // ✅ enable
        input.classList.remove('d-none');
        input.focus();
    });

    // typing
    input.addEventListener('input', ()=>{
        let val = parseFloat(input.value || 0);
        if(val < 0) val = 0;

        manualDiscountAmount = val;
        useManualDiscount = val > 0;

        updateSummary();
    });

    // blur
    input.addEventListener('blur', ()=>{
        input.classList.add('d-none');
        input.disabled = true;         // ✅ disable again
        text.classList.remove('d-none');

        if(manualDiscountAmount <= 0){
            useManualDiscount = false;
            row.classList.add('d-none');
        }

        updateSummary();
    });
}




document.querySelectorAll('form').forEach(form=>{
    form.addEventListener('submit', function () {
         updateSummary();
        const el = document.getElementById('spot_discount_percent');
        if(el){
            el.value = getSpotDiscountPercent();
        }
    });
});

function renderSpotFacilities() {
    const container = document.getElementById('spotFacilitiesContainer');
    container.innerHTML = '';

    if (selectedSpots.length === 0) {
        container.innerHTML = '<p class="text-muted">Select a zone to see its facilities</p>';
        return;
    }

    // ===========================
    // Spot-specific facilities
    // ===========================
    selectedSpots.forEach(spot => {
        const spotDiv = document.createElement('div');
        spotDiv.style.marginBottom = '20px';

        const ul = document.createElement('ul');
        ul.className = 'spot-facilities';

        if (spot.facilities && spot.facilities.length > 0) {
            spot.facilities.forEach(fac => {
                const li = document.createElement('li');
                li.innerHTML = `<span class="facility-icon">✔️</span> ${fac.facility}`;
                ul.appendChild(li);
            });
        }

        // শুধু যদি spot-এর facilities থাকে
        if (ul.childElementCount > 0) {
            spotDiv.appendChild(ul);
            container.appendChild(spotDiv);
        }
    });

    // ===========================
    // Common facilities (একবার)
    // ===========================
    if (typeof commonFacilities !== 'undefined' && commonFacilities.length > 0) {
        const commonDiv = document.createElement('div');
        commonDiv.style.marginBottom = '20px';
        const ul = document.createElement('ul');
        ul.className = 'spot-facilities';

        commonFacilities.forEach(cf => {
            const li = document.createElement('li');
            li.innerHTML = `<span class="facility-icon">✔️</span> ${cf.facility_name}`;
            ul.appendChild(li);
        });

        commonDiv.appendChild(ul);
        container.appendChild(commonDiv);
    }
}

function renderSpotCapacities(){
    if(!spots || spots.length===0) return;
    const svgContainer = document.getElementById('spot_boxes');
    if(!svgContainer) return;

    // আগে যদি আগের capacity flags থাকে, remove করে দাও
    document.querySelectorAll('.capacity-flag').forEach(f => f.remove());

    spots.forEach(spot=>{
        const path = document.getElementById('zone-'+spot.id);
        if(!path) return;

        const svgNS = "http://www.w3.org/2000/svg";

        // Bounding box নিয়ে flag-এর position ঠিক করি
        const bbox = path.getBBox();
        const flagWidth = 180;
        const flagHeight = 35;
        const offsetY = 3; // path top থেকে কত দূরে flag

        // Flag group
        const g = document.createElementNS(svgNS,'g');
        g.classList.add('capacity-flag');

        // Flag background (rectangle with pointer)
        const rect = document.createElementNS(svgNS,'rect');
        rect.setAttribute('x', bbox.x + bbox.width/2 - flagWidth/2);
        rect.setAttribute('y', bbox.y - flagHeight - offsetY);
        rect.setAttribute('width', flagWidth);
        rect.setAttribute('height', flagHeight);
        rect.setAttribute('rx', 4); // rounded corner
        rect.setAttribute('fill', '#ffcc00'); // yellow flag
        rect.setAttribute('stroke', '#333');
        rect.setAttribute('stroke-width', 1);

        // small pointer triangle
        const pointer = document.createElementNS(svgNS,'polygon');
        pointer.setAttribute('points', `
            ${bbox.x + bbox.width/2 - 5},${bbox.y - offsetY}
            ${bbox.x + bbox.width/2 + 5},${bbox.y - offsetY}
            ${bbox.x + bbox.width/2},${bbox.y - offsetY + 6}
        `);
        pointer.setAttribute('fill', '#ffcc00');
        pointer.setAttribute('stroke', '#333');
        pointer.setAttribute('stroke-width', 1);

        // Text inside flag
        // Text inside flag
const text = document.createElementNS(svgNS,'text');
text.setAttribute('x', bbox.x + bbox.width/2);
text.setAttribute('y', bbox.y - flagHeight/2 - offsetY + 4); // vertical center
text.setAttribute('text-anchor', 'middle');
text.setAttribute('fill', '#000');
text.setAttribute('font-size', '10px');
text.setAttribute('font-weight', 'bold');
text.textContent = `Max Capacity: ${spot.max_capacity}`;

        // append all to group
        g.appendChild(rect);
        g.appendChild(pointer);
        g.appendChild(text);

        // append group to svg
       // default hidden
g.style.opacity = "0";
g.style.transition = "0.25s ease";

// append group to svg
path.parentNode.appendChild(g);

// hover show
path.addEventListener('mouseenter', function () {
    g.style.opacity = "1";
});

// hover hide
path.addEventListener('mouseleave', function () {
    g.style.opacity = "0";
});
    });


}


function preSelectSpotFromUrl(){
    const urlParams = new URLSearchParams(window.location.search);
    const spotIdParam = urlParams.get('spot_id');
    const dateParam = urlParams.get('date'); // home page থেকে আসা check_in

    // ===== টার্গেট ডেট ঠিক করা: URL param থাকলে সেটা, নাহলে আজকের ডেট =====
    let targetDate;
    if (dateParam) {
        targetDate = new Date(dateParam + 'T00:00:00');
        if (isNaN(targetDate.getTime())) targetDate = new Date();
    } else {
        targetDate = new Date();
    }

    const dateStr = targetDate.getFullYear() + '-' +
        String(targetDate.getMonth() + 1).padStart(2, '0') + '-' +
        String(targetDate.getDate()).padStart(2, '0');

    // ===== calendar-কে ওই মাসে নিয়ে যাওয়া (date অন্য মাসের হলে) =====
    if (window.spotCalendar) {
        window.spotCalendar.gotoDate(dateStr);
    }

    document.getElementById('booking_date').value = dateStr;
    document.getElementById('selected_date_text').innerText = `(${dateStr})`;

    // calendar re-render-এর পর highlight বসানো (gotoDate async render করে)
    setTimeout(() => {
        document.querySelectorAll('.fc-daygrid-day').forEach(el => {
            el.classList.remove('selected-day');
            if (el.getAttribute('data-date') === dateStr) {
                el.classList.add('selected-day');
            }
        });
    }, 50);

    // এই ডেটের zone availability + room availability লোড করা
    renderSpots(dateStr);
    loadAvailableRooms(dateStr);

    // ===== spot_id URL-এ থাকলে (আগের ফিচার) সেটা auto-select করা =====
    if (!spotIdParam) return;

    const spotToSelect = spots.find(s => String(s.id) === String(spotIdParam));
    if (!spotToSelect) return;

    const path = document.getElementById('zone-' + spotToSelect.id);

    if (path && path.classList.contains('disabled')) {
        Swal.fire({
            icon: 'info',
            title: 'Zone booked for this date',
            text: 'This zone is not available on the selected date. Please pick another date to book it.'
        });
        return;
    }

    if (path) {
        path.classList.add('selected');
    }

    addSpot(spotToSelect);
}
</script>

{{-- ================= MAP ZOOM (PROFESSIONAL, CURSOR-BASED, BOUNDED) ================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const mapFrame    = document.getElementById('mapFrame');
    const mapWrapper  = document.getElementById('mapWrapper');
    const mapImage    = document.getElementById('mapImage');
    const zoomLevelEl = document.getElementById('mapZoomLevel');

    if (!mapFrame || !mapWrapper) {
        console.warn('Map zoom elements not found.');
        return;
    }

    /* =========================================================
       ZOOM SETTINGS
    ========================================================= */

    let zoomLevel = 1;

    const minZoom = 1;
    const maxZoom = 4;          // slightly higher max for finer inspection

    let targetZoom = 1;

    /* Map position */
    let offsetX = 0;
    let offsetY = 0;

    let targetOffsetX = 0;
    let targetOffsetY = 0;

    /* Drag */
    let isDragging = false;
    let dragMoved = false;
    let startX = 0;
    let startY = 0;

    /* Pinch */
    let lastDist = 0;

    /* Smoothing factor — higher = snappier / more "professional" feel */
    const LERP = 0.28;


    /* =========================================================
       IMAGE RATIO
       Keep map frame same ratio as original image
    ========================================================= */

    function setFrameRatio() {

        if (
            mapImage &&
            mapImage.naturalWidth &&
            mapImage.naturalHeight
        ) {
            mapFrame.style.aspectRatio =
                `${mapImage.naturalWidth} / ${mapImage.naturalHeight}`;
        }
    }

    if (mapImage) {

        if (mapImage.complete) {
            setFrameRatio();
        }

        mapImage.addEventListener('load', setFrameRatio);
    }


    /* =========================================================
       CLAMP PAN — cursor-based zoom কখনো frame এর বাইরে না যায়
    ========================================================= */

    function clampPan() {

        const frameW = mapFrame.clientWidth;
        const frameH = mapFrame.clientHeight;

        const scaledW = frameW * targetZoom;
        const scaledH = frameH * targetZoom;

        const minX = Math.min(0, frameW - scaledW);
        const minY = Math.min(0, frameH - scaledH);

        targetOffsetX = Math.min(0, Math.max(targetOffsetX, minX));
        targetOffsetY = Math.min(0, Math.max(targetOffsetY, minY));
    }


    /* =========================================================
       UPDATE MAP TRANSFORM
    ========================================================= */

    function updateTransform() {

        clampPan();

        /* Smooth zoom */
        zoomLevel += (targetZoom - zoomLevel) * LERP;

        /* Smooth movement */
        offsetX += (targetOffsetX - offsetX) * LERP;
        offsetY += (targetOffsetY - offsetY) * LERP;

        mapWrapper.style.transformOrigin = '0 0';
mapWrapper.style.transform =
    `translate(${offsetX}px, ${offsetY}px) scale(${zoomLevel})`;

        if (zoomLevelEl) {
            zoomLevelEl.innerText = Math.round(zoomLevel * 100) + '%';
        }

        requestAnimationFrame(updateTransform);
    }

    updateTransform();


    /* =========================================================
       HIDE MAP HINT
    ========================================================= */

    function hideMapHint() {

        const hint = document.getElementById('mapHint');

        if (hint) {
            hint.style.display = 'none';
        }
    }


    /* =========================================================
       CORE: ZOOM AT A GIVEN POINT (pixel coords relative to frame)
       এখানেই "mouse pointer যেখানে, zoom সেখানেই" লজিক থাকে —
       zoom in/out দুটো ক্ষেত্রেই ওই point টা fixed থাকে।
    ========================================================= */

    function zoomAtPoint(pointX, pointY, newZoom) {

        newZoom = Math.min(Math.max(newZoom, minZoom), maxZoom);

        const previousZoom = targetZoom;

        if (newZoom === previousZoom) {
            return;
        }

        /*
         * Point under cursor (in un-scaled/content space) must stay
         * under the cursor after zoom:
         * contentX = (pointX - offsetX) / zoom  → must remain constant
         */
        const contentX = (pointX - targetOffsetX) / previousZoom;
        const contentY = (pointY - targetOffsetY) / previousZoom;

        targetZoom = newZoom;

        targetOffsetX = pointX - contentX * newZoom;
        targetOffsetY = pointY - contentY * newZoom;
    }


    /* =========================================================
       DESKTOP WHEEL ZOOM — cursor-anchored
    ========================================================= */

    mapFrame.addEventListener('wheel', function (e) {

        e.preventDefault();

        hideMapHint();

        const rect = mapFrame.getBoundingClientRect();

        const mouseX = e.clientX - rect.left;
        const mouseY = e.clientY - rect.top;

        const zoomStep = 0.22;

        const newZoom = e.deltaY < 0
            ? targetZoom + zoomStep
            : targetZoom - zoomStep;

        zoomAtPoint(mouseX, mouseY, newZoom);

    }, { passive: false });


    /* =========================================================
       MOUSE DRAG / PAN
    ========================================================= */

    mapFrame.addEventListener('mousedown', function (e) {

        if (e.button !== 0) return;

        hideMapHint();

        isDragging = true;
        dragMoved = false;

        startX = e.clientX - targetOffsetX;
        startY = e.clientY - targetOffsetY;

        mapWrapper.style.cursor = 'grabbing';
    });

    window.addEventListener('mousemove', function (e) {

        if (!isDragging) return;

        targetOffsetX = e.clientX - startX;
        targetOffsetY = e.clientY - startY;

        dragMoved = true;
    });

    window.addEventListener('mouseup', function () {

        if (!isDragging) return;

        isDragging = false;
        mapWrapper.style.cursor = 'grab';
    });


    /* =========================================================
       MOBILE TOUCH — one finger pan, two finger pinch (center-anchored)
    ========================================================= */

    mapFrame.addEventListener('touchstart', function (e) {

        hideMapHint();

        if (e.touches.length === 1) {

            const touch = e.touches[0];

            startX = touch.clientX - targetOffsetX;
            startY = touch.clientY - targetOffsetY;
        }

        if (e.touches.length === 2) {

            const t1 = e.touches[0];
            const t2 = e.touches[1];

            lastDist = Math.hypot(
                t2.clientX - t1.clientX,
                t2.clientY - t1.clientY
            );
        }

    }, { passive: false });

    mapFrame.addEventListener('touchmove', function (e) {

        e.preventDefault();

        if (e.touches.length === 1) {

            const touch = e.touches[0];

            targetOffsetX = touch.clientX - startX;
            targetOffsetY = touch.clientY - startY;

            return;
        }

        if (e.touches.length === 2) {

            const t1 = e.touches[0];
            const t2 = e.touches[1];

            const currentDist = Math.hypot(
                t2.clientX - t1.clientX,
                t2.clientY - t1.clientY
            );

            if (!lastDist) {
                lastDist = currentDist;
                return;
            }

            const rect = mapFrame.getBoundingClientRect();

            const centerX = ((t1.clientX + t2.clientX) / 2) - rect.left;
            const centerY = ((t1.clientY + t2.clientY) / 2) - rect.top;

            const zoomChange = (currentDist - lastDist) * 0.006;
            const newZoom = targetZoom + zoomChange;

            zoomAtPoint(centerX, centerY, newZoom);

            lastDist = currentDist;
        }

    }, { passive: false });

    mapFrame.addEventListener('touchend', function () {
        lastDist = 0;
    });


    /* =========================================================
       ZOOM BUTTONS (+ / -) — zoom from the frame's visual center
    ========================================================= */

    function zoomMapBy(delta) {

        const rect = mapFrame.getBoundingClientRect();

        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        zoomAtPoint(centerX, centerY, targetZoom + delta);
    }

    const zoomInBtn = document.getElementById('zoomInBtn');
    if (zoomInBtn) {
        zoomInBtn.addEventListener('click', function () {
            hideMapHint();
            zoomMapBy(0.4);
        });
    }

    const zoomOutBtn = document.getElementById('zoomOutBtn');
    if (zoomOutBtn) {
        zoomOutBtn.addEventListener('click', function () {
            hideMapHint();
            zoomMapBy(-0.4);
        });
    }

    const zoomResetBtn = document.getElementById('zoomResetBtn');
    if (zoomResetBtn) {
        zoomResetBtn.addEventListener('click', function () {
            hideMapHint();
            targetZoom = minZoom;
            targetOffsetX = 0;
            targetOffsetY = 0;
        });
    }


    /* =========================================================
       DOUBLE CLICK ZOOM — cursor-anchored toggle
    ========================================================= */

    mapFrame.addEventListener('dblclick', function (e) {

        hideMapHint();

        const rect = mapFrame.getBoundingClientRect();

        const mouseX = e.clientX - rect.left;
        const mouseY = e.clientY - rect.top;

        const newZoom = targetZoom < maxZoom * 0.6
            ? Math.min(targetZoom + 1.2, maxZoom)
            : minZoom;

        if (newZoom === minZoom) {
            targetZoom = minZoom;
            targetOffsetX = 0;
            targetOffsetY = 0;
            return;
        }

        zoomAtPoint(mouseX, mouseY, newZoom);
    });


    /* =========================================================
       INITIAL HINT AUTO-HIDE
    ========================================================= */

    setTimeout(function () {
        hideMapHint();
    }, 6000);

});
</script>

<script>
function getServicesForSelectedSpots(){

    if(selectedSpots.length === 0) return [];

    const selectedIds = selectedSpots.map(s => parseInt(s.id));

    return allServices.filter(service => {

        // Global service
        if(service.is_global == 1) return true;

        // Spot match
        if(service.spots && service.spots.length > 0){
            return service.spots.some(sp =>
                selectedIds.includes(parseInt(sp.id))
            );
        }

        return false;
    });
}



function getServiceDynamicPrice(service){

    if(!service.prices || service.prices.length === 0){
        return parseFloat(service.price || 0);
    }

    const capacity = getSelectedPackageCapacity();

    if(capacity === 0){
        return parseFloat(service.price || 0);
    }

    const matched = service.prices.find(p => {
        return capacity >= parseInt(p.min_person) &&
               capacity <= parseInt(p.max_person);
    });

    return matched ? parseFloat(matched.price) : 0;
}


function getSelectedPackageCapacity(){
    const effPkg = getEffectivePackage();
    return effPkg ? parseInt(effPkg.persons) : 0;
}


function renderServices(){

    const tbody = document.getElementById('service_tbody');
    if(!tbody) return;

    tbody.innerHTML = '';
    serviceTotal = 0;

    const services = getServicesForSelectedSpots();

    if(services.length === 0){
        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-muted">
                    No service available for selected spot
                </td>
            </tr>
        `;
        return;
    }

    services.forEach(service => {

        const dynamicPrice = getServiceDynamicPrice(service);

        tbody.insertAdjacentHTML('beforeend', `
            <tr class="service-row">
                <td data-label="Service">${service.title}</td>

                <td data-label="Price">
                    <input type="number"
                        class="form-control price" readonly
                        value="${dynamicPrice}">
                </td>

                <td data-label="Qty (Per Person)">
                    <div class="qty-wrap justify-content-end">
                        <button type="button" class="qty-btn minus" aria-label="Decrease quantity">−</button>
                        <input type="number"
                            class="form-control qty text-center"
                            value="1" min="1" inputmode="numeric">
                        <button type="button" class="qty-btn plus" aria-label="Increase quantity">+</button>
                    </div>
                </td>

                <td data-label="Total">৳ <span class="row-total">0</span></td>

                <td data-label="Select">
                    <input type="checkbox"
                        class="service-check"
                        data-id="${service.id}"
                        data-title="${service.title}">
                </td>
            </tr>
        `);
    });

    updateServices();
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('booking_success'))
<script>
Swal.fire({
    icon:'success',
    title:'{{ session("booking_success") }}',
    text:'Our representative will contact you shortly.'
});
</script>
@endif
@endsection