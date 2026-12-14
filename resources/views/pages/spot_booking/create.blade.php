<x-default-layout>

{{-- ================= DATA ================= --}}
<script>
    const spots = @json($spots);
    const packages = @json($packages);
    const bookings = @json($calendarData);
    const bookedSpots = @json($bookedSpots);
    const MAX_DISCOUNT = {{ $discountLimit }};
    const MULTIPLE_SPOT_DISCOUNT = {{ $multipleSpotDiscountLimit }};
    const allServices = @json($additionalServices);
    const allRooms = @json($rooms);
</script>

<form action="{{ route('spot-bookings.store') }}" method="POST">
@csrf

<div class="app-container booking-wrap">

    {{-- ================= HEADER (Shadcn Style) ================= --}}
    <div class="booking-header d-flex align-items-center justify-content-between mb-6">
        <div class="d-flex align-items-center gap-4">
            <div class="booking-icon">
                <i class="fa fa-calendar-check text-white fs-3"></i>
            </div>
            <div>
                <h2 class="fw-bold mb-0">Create Spot Booking</h2>
                <p class="text-muted mb-0">Add new spot package booking</p>
            </div>
        </div>
        <a href="{{ route('spot-bookings.index') }}" class="btn btn-outline-secondary">
            <i class="fa fa-arrow-left me-2"></i> Back
        </a>
    </div>

   
    {{-- ================= CALENDAR + SPOTS ================= --}}
    <div class="row g-6 mb-6">

        {{-- Calendar --}}
        <div class="col-md-7">
            <div class="shad-card h-100">
                <div class="shad-head">
                    <h4 class="fw-semibold mb-0">
                        <i class="fa fa-calendar-days me-2 text-primary"></i>
                        Select Booking Date
                    </h4>
                </div>
                <div class="shad-body">
                    <div id="spot_booking_calendar"></div>

                    {{-- Legend --}}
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
        <div class="col-md-5">
            <div class="shad-card h-100">
                <div class="shad-head">
                    <h4 class="fw-semibold mb-0">
                        <i class="fa fa-map-pin me-2 text-primary"></i>
                        Available Spots
                        <span id="selected_date_text" class="text-muted small ms-2"></span>
                    </h4>
                </div>
                <div class="shad-body ">
                    <div class="row g-4 " id="spot_boxes">
                        <div class="text-muted small text-center py-10">
                            Select a date from the calendar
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
            <i class="fa fa-box me-2 text-primary"></i>
            Packages for <span id="spotTitleText"></span>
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

    {{-- ================= SERVICES TOGGLE ================= --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="toggleServices">
        </div>
        <label for="toggleServices" class="fw-semibold cursor-pointer">
            <i class="fa fa-sparkles me-2 text-warning"></i>
            Add Additional Services
        </label>
    </div>

    {{-- ================= SERVICES CARD ================= --}}
    <div class="shad-card mb-6 d-none" id="additionalServicesCard">
        <div class="shad-head">
            <h4 class="fw-semibold mb-0">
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
                            <th width="150">Qty (Per Person)</th>
                            <th width="120">Total</th>
                            <th width="80" class="text-center">Select</th>
                        </tr>
                    </thead>
                   <tbody id="service_tbody"></tbody>
                    
                    </tbody>
                </table>
                 <div class="total-row mt-5">
                <span class="text-muted">Additional service Total</span>
                <span class="fw-bold text-primary fs-4">৳ <span id="serviceTotalDisplay">0</span></span>
                

            </div>
            </div>
        </div>
    </div>
        {{-- ================= ROOM SELECTION ================= --}}
<div class="shad-card mb-6">
        <div class="shad-head">
            <h4 class="fw-semibold mb-0">
                <i class="fa fa-bed me-2 text-primary"></i>
                Add Rooms (Optional)
            </h4>
        </div>
        <div class="shad-body">
            <div class="row g-4" id="room_boxes">
                @foreach($rooms as $room)
                <div class="col-md-3">
                    <div class="pkg-btn room-btn" data-id="{{ $room->id }}"
                         data-title="{{ $room->room_name }}"
                         data-price="{{ $room->price_per_night }}"
                         onclick="toggleRoom(this)">
                        <span class="spot-check d-none">✔</span>
                        <!-- <div class="fw-bold">{{ $room->room_name }}</div> -->
                        <div class="fw-bold">{{ $room->room_number }}</div>
                        <div class="fw-bold text-primary">৳ {{ $room->price_per_night }}</div>
                        <div class="text-muted small">1 Night</div>
                    </div>
                </div>
                @endforeach
            </div>
    
            <div class="total-row mt-4">
                <span class="text-muted">Room Total</span>
                <span class="fw-bold text-primary fs-4">৳ <span id="roomTotal">0</span></span>
            </div>
        </div>
</div>
    <input type="hidden" name="additional_services" id="additional_services">
    <input type="hidden" name="discount_percent" id="discount_percent">
    <input type="hidden" name="spot_discount_percent" id="spot_discount_percent">


  {{-- ================= DISCOUNT + SUMMARY ================= --}}
{{-- ================= PAYMENT + SUMMARY ================= --}}
<div class="shad-card mb-6">
    <div class="shad-head">
        <h4 class="fw-semibold mb-0">
            <i class="fa fa-receipt me-2 text-primary"></i>
            Payment & Summary
        </h4>
    </div>
    <div class="shad-body">
        <div class="row g-5 align-items-start">
{{-- ===== RIGHT: SUMMARY ===== --}}
            <div class="col-md-6">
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

                    <div class="summary-total mt-3 py-3">
                        <span>Grand Total</span>
                        <span class="grand-total">৳ <span id="grandTotal1">0</span></span>
                    </div>

                    <div class="row mt-2">
                        <div class="text-danger col-md-12 d-flex align-items-center justify-content-between" id="discountRow">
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

                        <div class="col-md-12 d-flex justify-content-between mt-2">
                            <span class="fw-semibold">After Discount</span>
                            <span class="fw-semibold">৳ <span id="afterDiscountAmount">0</span></span>
                        </div>

                        <div class="summary-line mt-2 " id="invoiceAdjustmentRow">
                            <span>Invoice Adjustment</span>
                            <span class="text-end">-৳
                                <span id="invoiceAdjustmentAmount" style="cursor:pointer;">0</span>
                                <input type="number"
                                       id="discountAmountInput"
                                       class="shad-input-sm1 d-none text-end"
                                       value="0" min="0" disabled>
                            </span>
                        </div>

                        <input type="hidden" name="discount_amount" id="discount_amount" value="0">
                        <input type="hidden" name="invoice_adjustment_discount" id="invoice_adjustment_discount" value="0">

                        <div class="summary-total mt-3">
                            <span class="fw-bold fs-6">Net Payable</span>
                            <span class="grand-total fw-bold">৳ <span id="grandTotal">0</span></span>
                        </div>
                    </div>
                </div>
            </div>
            {{-- ===== LEFT: CUSTOMER + PAYMENT ===== --}}
            <div class="col-md-6">

                {{-- Customer --}}
                <div class="mb-4">
                    <label class="shad-label required">
                        <i class="fa fa-user me-2 text-primary"></i>
                        Customer Name
                    </label>
                    <div class="input-group">
                        <div class="flex-grow-1">
                            <select id="changeCustomer"
                                class="form-control shad-input"
                                name="customer_id"
                                required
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
                
                
                {{-- Organization --}}
                <div class="mb-4">
                    <label class="shad-label">
                        <i class="fa fa-building me-2 text-primary"></i>
                        Organization Name
                    </label>
                    <input type="text"
                        name="organization_name"
                        class="form-control shad-input"
                        placeholder="Organization / Company name (optional)"
                        maxlength="255"
                        value="{{ old('organization_name') }}">
                </div>

                {{-- Account --}}
                <div class="mb-4">
                    <label class="shad-label required">
                        <i class="fa fa-credit-card me-2 text-primary"></i>
                        Payment Account
                    </label>
                    <select id="changeAccountsName"
                            class="form-control shad-input"
                            name="receive_account"
                            required
                            data-control="select2"
                            data-placeholder="Select Payment Account">
                        <option></option>
                        @foreach ($toAccounts as $acc)
                            <option value="{{ $acc->id }}">{{ $acc->account_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3">
                    {{-- Received Amount --}}
                    <div class="col-7">
                        <label class="shad-label required">
                            <i class="fa fa-money-bill me-2 text-primary"></i>
                            Received Amount
                        </label>
                        <input type="number" min="0" name="receive_amount"
                               id="receiveAmount"
                               class="form-control shad-input"
                               placeholder="0.00"
                               value="{{ old('receive_amount') }}"
                               oninput="updateDue()">
                    </div>

                    {{-- Status --}}
                    <div class="col-5">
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

                {{-- Due Info Box --}}
                <div class="due-box mt-4">
                    <div class="due-row">
                        <span class="due-label">Net Payable</span>
                        <span class="due-value">৳ <span id="dueNetPayable">0</span></span>
                    </div>
                    <div class="due-row">
                        <span class="due-label">Received</span>
                        <span class="due-value text-success">৳ <span id="dueReceived">0</span></span>
                    </div>
                    <div class="due-divider"></div>
                    <div class="due-row">
                        <span class="due-label fw-bold" style="color:#111">Due Amount</span>
                        <span class="due-amount" id="dueAmount">৳ 0</span>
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
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="required form-label">Customer Code</label>
                                        <input type="text" name="customer_code"
                                            class="form-control form-control-sm mb-2" placeholder="Customer Code"
                                            value="" required>
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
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
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class="form-label">Gender</label>
                                        <select class="form-select form-select-sm" data-control="select2" name="customer_gender">
                                            <option value="" selected>--Select Gender--</option>
                                            <option value="1">Male</option>
                                            <option value="0">Female</option>
                                        </select>
                                    </div>
                                </div>
                            </div> --}}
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
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">DOB</label>
                                        <input type="date" name="customer_DOB"
                                            class="form-control form-control-sm mb-2" placeholder="Customer DOB"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">NID Number</label>
                                        <input type="text" name="nid_number"
                                            class="form-control form-control-sm mb-2" placeholder="NID Number"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Vat Reg No</label>
                                        <input type="text" name="vat_reg_no"
                                            class="form-control form-control-sm mb-2" placeholder="Vat Reg No"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label"> e-TIN No </label>
                                        <input type="text" name="tin_no"
                                            class="form-control form-control-sm mb-2" placeholder="Tin No"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Trade License</label>
                                        <input type="text" name="trade_license"
                                            class="form-control form-control-sm mb-2" placeholder="Trade License"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Commission Rate</label>
                                        <input type="text" name="discount_rate"
                                            class="form-control form-control-sm mb-2" placeholder="Discount Rate"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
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
                            {{-- <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Shipping Address</label>
                                        <input type="text" name="shipping_address"
                                            class="form-control form-control-sm mb-2" placeholder="Shipping Address"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="card-body pt-0 pb-3">
                                    <div class="fv-row fv-plugins-icon-container">
                                        <label class=" form-label">Previous Due</label>
                                        <input type="text" name="is_previous_due"
                                            class="form-control form-control-sm mb-2" placeholder="Previous Due"
                                            value="">
                                        <div class="fv-plugins-message-container invalid-feedback"></div>
                                    </div>
                                </div>
                            </div> --}}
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

{{-- ================= STYLES (Shadcn look for Blade) ================= --}}
<style>
    /* Due Box */
.due-box{
    background:#f8fafc;
    border:1px solid #eee;
    border-radius:14px;
    padding:16px;
}
.due-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
    font-size:14px;
}
.due-label{color:#6b7280;}
.due-value{font-weight:600;color:#374151;}
.due-divider{height:1px;background:#e5e7eb;margin:10px 0;}
.due-amount{
    font-size:20px;
    font-weight:700;
    color:#ef4444;
}
.due-amount.paid{color:#1aa782;}
    .input-group .select2-container {
    width: 100% !important;
}

.input-group {
    flex-wrap: nowrap !important;
}

    .spot-btn{
    position:relative;
}
.spot-btn.disabled{
    opacity:.5;
    pointer-events:none;
}
.spot-btn.selected{
    background:#1aa782;
    color:#fff;
    border-color:#1aa782;
}
.spot-btn.selected .pkg-price{
    color:rgba(255,255,255,.85);
}

    /* =========================
   FULLCALENDAR SHADCN THEME
========================= */
#spot_booking_calendar {
    --fc-border-color: #eee;
    --fc-page-bg-color: transparent;
    --fc-today-bg-color: rgba(26,167,130,.08);
    --fc-neutral-bg-color: transparent;
}

/* Toolbar */
.fc .fc-toolbar {
    margin-bottom: 14px !important;
}
.fc .fc-toolbar-title {
    font-size: 18px !important;
    font-weight: 700 !important;
    color: #111827 !important;
}

/* Buttons */
.fc .fc-button {
    background: #fff !important;
    border: 1px solid #e5e7eb !important;
    color: #374151 !important;
    border-radius: 12px !important;
    padding: 6px 12px !important;
    font-weight: 600 !important;
    box-shadow: 0 1px 2px rgba(0,0,0,.04);
    transition: .2s;
}
.fc .fc-button:hover {
    border-color: rgba(26,167,130,.4) !important;
    color: #1aa782 !important;
}
.fc .fc-button:focus {
    box-shadow: 0 0 0 3px rgba(26,167,130,.12) !important;
}
.fc .fc-button-primary:not(:disabled).fc-button-active {
    background: rgba(26,167,130,.12) !important;
    border-color: rgba(26,167,130,.4) !important;
    color: #1aa782 !important;
}

/* Remove harsh table lines */
.fc-theme-standard td,
.fc-theme-standard th {
    border: none !important;
}

/* Day header row */
.fc .fc-col-header-cell {
    padding: 10px 0 !important;
}
.fc .fc-col-header-cell-cushion {
    color: #6b7280 !important;
    font-weight: 600 !important;
    font-size: 12px !important;
    text-transform: uppercase;
}

/* Day cell base */
.fc .fc-daygrid-day-frame {
    padding: 6px !important;
}
.fc .fc-daygrid-day-top {
    justify-content: center !important;
}
.fc .fc-daygrid-day-number {
    width: 34px;
    height: 34px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
    color: #374151 !important;
    margin: 0 auto !important;
    transition: .2s;
}

/* Hover effect */
.fc .fc-daygrid-day:hover .fc-daygrid-day-number {
    background: rgba(26,167,130,.12);
    color: #1aa782 !important;
}

/* Today highlight */
.fc .fc-day-today .fc-daygrid-day-number {
    background: rgba(26,167,130,.18);
    color: #1aa782 !important;
}

/* Selected day */
/* Selected day - FORCE white text */
.fc .fc-daygrid-day.selected-day .fc-daygrid-day-number{
    background:#1aa782 !important;
    color:#ffffff !important;
    font-weight:800;
}


/* Past date */
/* .fc .fc-daygrid-day.disabled-date .fc-daygrid-day-number {
    background: #f1f5f9 !important;
    color: #9ca3af !important;
} */

/* Status colors */
.fc .fc-daygrid-day.free-date .fc-daygrid-day-number {
    background: rgba(34,197,94,.14);
    color: #16a34a !important;
}
.fc .fc-daygrid-day.partially-booked-date .fc-daygrid-day-number {
    background: rgba(245,158,11,.18);
    color: #b45309 !important;
}
.fc .fc-daygrid-day.fully-booked-date .fc-daygrid-day-number {
    background: rgba(239,68,68,.18);
    color: #dc2626 !important;
}

/* Make calendar container look card-like */
.fc {
    padding: 8px 6px 14px;
}

/* Remove event dot line */
.fc-daygrid-event-dot {
    display: none !important;
}
    .booking-wrap{max-width:1280px;margin:0 auto;padding:24px;}
    .booking-icon{
        width:52px;height:52px;border-radius:14px;
        background:linear-gradient(135deg,#1aa782,#1fc29b);
        display:flex;align-items:center;justify-content:center;
        box-shadow:0 0 20px rgba(26,167,130,.2);
    }

    /* Shadcn Card */
    .shad-card{
        background:#fff;border:1px solid #eee;border-radius:16px;
        box-shadow:0 6px 18px rgba(0,0,0,.04);
        overflow:hidden;
    }
    .shad-head{
        padding:16px 20px;border-bottom:1px solid #f3f3f3;
        background:linear-gradient(180deg,#fff,#fafafa);
    }
    .shad-body{padding:20px;}

    /* inputs */
    .shad-label{font-weight:600;font-size:13px;margin-bottom:8px;display:block;}
    .shad-input{
        height:44px;border-radius:12px;
        border:1px solid #e8e8e8;
        background:#fff;
        padding:10px 12px;
    }
    .shad-input:focus{border-color:#1aa782;box-shadow:0 0 0 3px rgba(26,167,130,.12);}

    .shad-input-sm{
        height:36px;border-radius:10px;border:1px solid #e8e8e8;
    }
    .shad-input-sm1{
        height:26px;border-radius:6px;border:1px solid #e8e8e8;
    }

    /* Legend */
    .legend-box{background:#f8fafc;border-radius:14px;padding:14px;border:1px solid #eee;}
    .legend-title{font-weight:600;font-size:13px;margin-bottom:10px;color:#222;}
    .legend-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:12px;color:#6b7280;}
    .legend-color{width:16px;height:16px;border-radius:6px;display:inline-block;border:1px solid #ddd;}
    .legend-color.free{background:rgba(34,197,94,.15);border-color:rgba(34,197,94,.25)}
    .legend-color.partial{background:rgba(245,158,11,.18);border-color:rgba(245,158,11,.3)}
    .legend-color.full{background:rgba(239,68,68,.18);border-color:rgba(239,68,68,.3)}
    .legend-color.past{background:#f1f5f9;border-color:#e2e8f0}

    /* Fullcalendar day colors */
    /* .fc-daygrid-day.free-date { background:#dcfce7 !important; }
    .fc-daygrid-day.disabled-date { background:#f1f5f9 !important; cursor:not-allowed; opacity:.6; }
    .fc-daygrid-day.partially-booked-date { background:#fef3c7 !important; }
    .fc-daygrid-day.fully-booked-date { background:#fee2e2 !important; } */

    /* spot selection */
    .spot-box{padding:16px;border-radius:16px;border:2px solid #eee;transition:.2s;background:#fff;}
    .spot-box:hover{border-color:rgba(26,167,130,.4);box-shadow:0 10px 20px rgba(0,0,0,.05);}
    .spot-box.active{border-color:#1aa782;background:rgba(26,167,130,.05);box-shadow:0 0 20px rgba(26,167,130,.08);}
    .spot-box.disabled{opacity:.5;cursor:not-allowed;background:#f8fafc;}

    .package-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:12px;}
    .pkg-btn{
        border:2px solid #eee;border-radius:12px;padding:12px;text-align:center;
        background:linear-gradient(135deg,rgba(26,167,130,.05),rgba(26,167,130,.1));
    }
    .pkg-btn:hover{border-color:rgba(26,167,130,.4);}
    .pkg-btn.selected{
        background:#1aa782;color:#fff;border-color:#1aa782;
    }
    .pkg-price{font-size:12px;margin-top:6px;font-weight:700;color:#1aa782;}
    .pkg-btn.selected .pkg-price{color:rgba(255,255,255,.85);}

    /* selected packages */
    .selected-card{
        background:linear-gradient(135deg,rgba(26,167,130,.05),rgba(26,167,130,.1));
        border:1px solid rgba(26,167,130,.2);
        padding:16px;border-radius:16px;position:relative;
    }
    .remove-btn{
        position:absolute;top:10px;right:10px;
        border:none;background:transparent;font-size:16px;
        opacity:0;transition:.2s;color:#ef4444;
    }
    .selected-card:hover .remove-btn{opacity:1;}
    .total-row{display:flex;justify-content:space-between;align-items:center;border-top:1px solid #eee;padding-top:14px;}

    /* qty */
    .qty-wrap{display:flex;align-items:center;gap:6px;}
    .qty-btn{
        width:34px;height:34px;border-radius:10px;border:1px solid #eee;
        background:#fff;font-weight:800;cursor:pointer;
    }

    /* summary */
    .summary-box{
        padding:16px;border-radius:16px;background:#f8fafc;border:1px solid #eee;
    }
    .summary-line{display:flex;justify-content:space-between;font-size:13px;margin-bottom:10px;color:#6b7280;}
    .summary-total{
        border-top:1px solid #eee;padding-top:12px;margin-top:12px;
        display:flex;justify-content:space-between;align-items:center;
    }
   
    .percent-sign{position:absolute;right:14px;top:50%;transform:translateY(-50%);color:#888;font-weight:600;}

    /* save button */
    .shad-save-btn{
        background:linear-gradient(135deg,#1aa782,#1fc29b);
        color:white;border-radius:14px;font-size:16px;
        box-shadow:0 12px 20px rgba(26,167,130,.18);
        border:none;
    }
    .shad-save-btn:disabled{opacity:.5;cursor:not-allowed;}

    .spot-check{
    position:absolute;
    top:12px;
    right:12px;
    width:26px;
    height:26px;
    border-radius:50%;
    background:#1aa782;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:14px;
    font-weight:900;
    box-shadow:0 4px 10px rgba(26,167,130,.4);
}

.spot-box{
    position:relative;
}

.spot-box.has-package{
    border-color:#1aa782;
    background:rgba(26,167,130,.05);
}
/* =============================
   FORCE selected date text WHITE
============================= */

/* number link */
.fc .fc-daygrid-day.selected-day .fc-daygrid-day-number,
.fc .fc-daygrid-day.selected-day .fc-daygrid-day-number a{
    background:#1aa782 !important;
    color:#ffffff !important;
    font-weight:800 !important;
}

/* hover হলেও white থাকবে */
.fc .fc-daygrid-day.selected-day:hover .fc-daygrid-day-number,
.fc .fc-daygrid-day.selected-day:hover .fc-daygrid-day-number a{
    background:#1aa782 !important;
    color:#ffffff !important;
}

/* today + selected conflict fix */
.fc .fc-day-today.selected-day .fc-daygrid-day-number,
.fc .fc-day-today.selected-day .fc-daygrid-day-number a{
    background:#1aa782 !important;
    color:#ffffff !important;
}

</style>

{{-- Fullcalendar --}}
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

{{-- ================= SCRIPT LOGIC ================= --}}

<script>
/* ================= GLOBAL ================= */
let selectedSpots = [];
let tickedPackage = null;
let totalCapacity = 0;
let serviceTotal = 0;
let discountPercent = 0;
let manualDiscountAmount = 0;
let useManualDiscount = false;
const serviceState = {};
function round2(num){
    return Math.round((Number(num) + Number.EPSILON) * 100) / 100;
}

/* ================= AUTO MINIMUM PACKAGE (PER SPOT min_capacity) ================= */
function getSpotMinPackage(spot){
    const cap = parseInt(spot.min_capacity);

    // 1) exact capacity match
    let pkg = packages.find(p => parseInt(p.persons) === cap);
    if(pkg) return pkg;

    // 2) fallback: smallest package that is >= capacity
    const higher = packages.filter(p => parseInt(p.persons) >= cap);
    if(higher.length){
        return higher.reduce((min,p)=> parseInt(p.persons) < parseInt(min.persons) ? p : min);
    }

    // 3) fallback: largest package that is <= capacity
    const lower = packages.filter(p => parseInt(p.persons) <= cap);
    if(lower.length){
        return lower.reduce((max,p)=> parseInt(p.persons) > parseInt(max.persons) ? p : max);
    }

    return null;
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
/* ================= ROOMS ================= */
let selectedRooms = [];
let roomTotal = 0;

function toggleRoom(btn){
    const id = parseInt(btn.dataset.id);
    const title = btn.dataset.title;
    const price = parseFloat(btn.dataset.price);

    const exists = selectedRooms.find(r => r.id === id);

    if(exists){
        // deselect
        selectedRooms = selectedRooms.filter(r => r.id !== id);
        btn.classList.remove('selected');
        btn.querySelector('.spot-check').classList.add('d-none');
    } else {
        // select
        selectedRooms.push({ id, title, price, type: 'room' });
        btn.classList.add('selected');
        btn.querySelector('.spot-check').classList.remove('d-none');
    }

    updateRoomTotal();
    updateItems();
    updateSummary();
}

function updateRoomTotal(){
    roomTotal = selectedRooms.reduce((sum, r) => sum + r.price, 0);
    document.getElementById('roomTotal').innerText = formatMoney(roomTotal);
    document.getElementById('summaryRoom').innerText = formatMoney(roomTotal);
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

/* ================= CALENDAR ================= */
document.addEventListener('DOMContentLoaded', function(){
    document.getElementById('discount_percent').value = 0;

    const calendar = new FullCalendar.Calendar(
        document.getElementById('spot_booking_calendar'), {
        initialView:'dayGridMonth',
        height:480,

        dayCellClassNames(arg){
            const d = arg.date;
            const today = new Date(); today.setHours(0,0,0,0);
             const dateStr = d.getFullYear() + '-' +
    String(d.getMonth() + 1).padStart(2, '0') + '-' +
    String(d.getDate()).padStart(2, '0');

            // if(d < today) return ['disabled-date'];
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
            // if(d < today){ alert('Past date not allowed'); return; }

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

    calendar.render();
    bindTopValidation();
    initServiceEvents();
    initDiscountEvents();
    initToggleServices();
     initManualDiscountEvents(); 
});

/* ================= SPOTS ================= */
function renderSpots(dateStr){
    const box = document.getElementById('spot_boxes');
    box.innerHTML = '';

    const totalSpots  = spots.length;
    const bookedCount = bookings[dateStr]?.booked || 0;

    const isFullyBooked = bookedCount >= totalSpots;

    // 🔑 booked spot ids (safe array)
    const bookedSpotIds = Array.isArray(bookedSpots[dateStr])
        ? bookedSpots[dateStr].map(id => parseInt(id))
        : [];

    spots.forEach(spot=>{
        const isBookedSpot =
            isFullyBooked ||
            bookedSpotIds.includes(parseInt(spot.id));

        box.insertAdjacentHTML('beforeend', `
            <div class="col-4">
                <button type="button"
                    class="pkg-btn spot-btn w-100 text-start ${isBookedSpot ? 'disabled' : ''}"
                    data-id="${spot.id}" ${isBookedSpot ? 'disabled' : ''}>
                    <span class="spot-check d-none">✔</span>
                    <div class="fw-bold">${spot.title}</div>
                    <div class="fw-bold">৳ ${spot.price}</div>
                </button>
            </div>
        `);
    });

    document.querySelectorAll('.spot-btn').forEach(btn=>{
        const id = parseInt(btn.dataset.id);

        if(selectedSpots.find(s=>s.id === id)){
            btn.classList.add('selected');
            btn.querySelector('.spot-check').classList.remove('d-none');
        }

        btn.onclick = () => {
            if(btn.classList.contains('disabled')) return;

            const spot = spots.find(s => s.id === id);

            if(btn.classList.contains('selected')){
                btn.classList.remove('selected');
                btn.querySelector('.spot-check').classList.add('d-none');
                removeSpot(spot.id);
            }else{
                btn.classList.add('selected');
                btn.querySelector('.spot-check').classList.remove('d-none');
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
        min_capacity: parseInt(spot.min_capacity)
    });

    recalcCapacity();

    if(!tickedPackage){
        tickedPackage = { type: 'auto' };   // 👈 প্রথমবার auto সেট হবে
    }

    renderPackagesByCapacity();
    renderSelected();
    renderSpotsButtons();
    renderServices();
}

function removeSpot(spotId){
    selectedSpots = selectedSpots.filter(s=>s.id!==spotId);
    recalcCapacity();

    if(selectedSpots.length === 0){
        tickedPackage = null;               // 👈 সব spot সরে গেলে package ও রিসেট
    } else {
        validateTickedPackage();
    }

    renderPackagesByCapacity();
    renderSelected();
    renderSpotsButtons();
    renderServices();
}
/* ================= SPOT BUTTONS SYNC ================= */
function renderSpotsButtons(){
    document.querySelectorAll('.spot-btn').forEach(btn=>{
        const id = parseInt(btn.dataset.id);
        const isSelected = selectedSpots.find(s=>s.id===id);

        if(isSelected){
            btn.classList.add('selected');
            btn.querySelector('.spot-check').classList.remove('d-none');
        }else{
            btn.classList.remove('selected');
            btn.querySelector('.spot-check').classList.add('d-none');
        }
    });
}
function recalcCapacity(){
    totalCapacity = selectedSpots.reduce((sum,s)=>sum+s.max_capacity,0);
}

/* ================= PACKAGES ================= */
function renderPackagesByCapacity(){
    const grid = document.getElementById('spot_packages_grid');
    grid.innerHTML = '';

    if(selectedSpots.length === 0){
        grid.innerHTML = `<div class="text-muted text-center py-5">Select spot(s) to see packages</div>`;
        return;
    }

    // ===== AUTO MINIMUM PACKAGE CARD =====
    const autoPkg = getAutoPackage();
    if(autoPkg){
        const isAutoSelected = tickedPackage?.type === 'auto';
        grid.insertAdjacentHTML('beforeend', `
            <div class="col-md-3">
                <div class="pkg-btn ${isAutoSelected ? 'selected':''}"
                     style="border-color:#1aa782;"
                     onclick="selectAutoPackage()">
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

    // ===== MANUAL PACKAGES (শুধু auto minimum এর persons >= হলে দেখাবে — upgrade option) =====
    const minPersonsThreshold = autoPkg ? autoPkg.persons : 0;

    const validPackages = packages.filter(p =>
        parseInt(p.persons) <= totalCapacity &&
        parseInt(p.persons) > minPersonsThreshold   // 👈 নতুন কন্ডিশনA
    )
    .sort((a, b) => parseInt(a.persons) - parseInt(b.persons));

    if(validPackages.length === 0 && !autoPkg){
        grid.insertAdjacentHTML('beforeend',
            `<div class="text-muted text-center py-5 w-100">No package available for this capacity</div>`);
    }

    validPackages.forEach(pkg=>{
        const selected = tickedPackage?.type === 'manual' && tickedPackage.id === pkg.id;
        grid.insertAdjacentHTML('beforeend', `
            <div class="col-md-2">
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
            <div class="col-md-2">
                <div class="selected-card">
                    <button type="button" class="remove-btn" onclick="removeSpot(${s.id})">✕</button>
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

    updateItems();   // <-- add this
    updateSummary();
}

/* ================= UPDATE ITEMS (SPOTS + PACKAGE + SERVICES) ================= */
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
selectedRooms.forEach(r => {
    itemsArr.push({
        id: r.id,
        title: r.title,
        price: r.price,
        type: 'room'
    });
});
    // Package
    if(tickedPackage){
        const pkg = packages.find(p=>p.id==tickedPackage.id);
        if(pkg){
            itemsArr.push({
                id: pkg.id,
                title: `${pkg.persons} Persons Package`,
                price: parseFloat(pkg.price),
                persons: pkg.persons,
                type: 'package',
                spot_id: selectedSpots.length === 1 ? selectedSpots[0].id : null
            });
        }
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
    
    // const packageTotal = tickedPackage
    //     ? parseFloat(packages.find(p=>p.id===tickedPackage.id).price)
    //     : 0;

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
updateDue();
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
             renderServices();
        }else{
    card.classList.add('d-none');
    Object.keys(serviceState).forEach(k => delete serviceState[k]);
    document.getElementById('service_tbody').innerHTML = '';
    serviceTotal = 0;
    document.getElementById('additional_services').value = '[]';
    updateServices();
}
    });
}

/* ================= SERVICE EVENTS ================= */
function initServiceEvents(){
    document.addEventListener('change', function(e){
        if(e.target.matches('.service-check')){
            const row = e.target.closest('.service-row');
            if(row){
                const id = String(row.dataset.id);
                serviceState[id] = { ...(serviceState[id] || {}), touched: true, checked: e.target.checked };
            }
            updateServices();
        }
    });

    document.addEventListener('input', function(e){
        if(e.target.matches('.price,.qty')){
            const row = e.target.closest('.service-row');
            if(row && e.target.matches('.price')){
                const id = String(row.dataset.id);
                serviceState[id] = {
                    ...(serviceState[id] || {}),
                    priceEdited: true,
                    price: parseFloat(e.target.value || 0)
                };
            }
            updateServices();
        }
    });
}

/* ================= QUANTITY BUTTONS ================= */
document.addEventListener('click', function(e){
    if(e.target.classList.contains('qty-btn')){
        const row = e.target.closest('.service-row');
        if(!row) return;

        const input = row.querySelector('.qty');
        if(!input) return;

        let val = parseInt(input.value || 1);
        if(e.target.classList.contains('plus')) val++;
        if(e.target.classList.contains('minus')) val = Math.max(1, val-1);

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

    if(!customer || !account || !amount || !date || !saveBtn) return;

    const ok = customer.value && account.value && amount.value && date.value && selectedSpots.length > 0;
    saveBtn.disabled = !ok;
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


// function getServicesForSelectedSpots(){
//     if(selectedSpots.length === 0) return [];

//     const selectedIds = selectedSpots.map(s => parseInt(s.id));

//     return allServices.filter(service => {

//         // ✅ Global service হলে সব সময় show
//         if(service.is_global == 1) return true;

//         // ✅ না হলে pivot match check
//         if(service.spots && service.spots.length > 0){
//             return service.spots.some(sp =>
//                 selectedIds.includes(parseInt(sp.id))
//             );
//         }

//         return false;
//     });
// }



// function renderServices(){

//     const tbody = document.getElementById('service_tbody');
//     if(!tbody) return;

//     tbody.innerHTML = '';
//  serviceTotal = 0;
//     document.getElementById('serviceTotalDisplay').innerText = '0';
//     document.getElementById('summaryService').innerText = '0';
//     const services = getServicesForSelectedSpots();

//     if(services.length === 0){
//         tbody.innerHTML = `
//             <tr>
//                 <td colspan="5" class="text-center text-muted">
//                     No service available for selected spot
//                 </td>
//             </tr>
//         `;
//         return;
//     }

//     services.forEach(service => {
//          const dynamicPrice = getServiceDynamicPrice(service);
//           const isEditable = parseInt(service.editable_status) === 1;
//         tbody.insertAdjacentHTML('beforeend', `
//             <tr class="service-row">
//                 <td class="fw-semibold">${service.title}</td>

//                  <td>
//                  <input type="number"
//                     class="form-control shad-input-sm price"
//                     value="${dynamicPrice}" min="0"
//                     ${isEditable ? '' : 'readonly'}>
//             </td>

//                 <td>
//                     <div class="qty-wrap">
//                         <button type="button" class="qty-btn minus">-</button>
//                         <input type="number" class="form-control shad-input-sm qty"
//                             value="1" min="1">
//                         <button type="button" class="qty-btn plus">+</button>
//                     </div>
//                 </td>

//                 <td class="fw-bold text-primary">
//                     ৳ <span class="row-total">0</span>
//                 </td>

//                 <td class="text-center">
//                     <input type="checkbox" class="form-check-input service-check"
//                         data-id="${service.id}"
//                         data-title="${service.title}">
//                 </td>
//             </tr>
//         `);
//     });

//     updateServices(); // 🔥 total recalc
// }

// spot-er sathe linked service id gulo
function getIncludedServiceIds(){
    if(selectedSpots.length === 0) return new Set();
    const ids = selectedSpots.map(s => parseInt(s.id));
    return new Set(
        allServices
            .filter(sv => sv.spots && sv.spots.some(sp => ids.includes(parseInt(sp.id))))
            .map(sv => String(sv.id))
    );
}

// re-render er age user er qty/price/check state save kore rakhe
function snapshotServiceRows(){
    document.querySelectorAll('#service_tbody .service-row').forEach(row=>{
        const id = String(row.dataset.id);
        const st = serviceState[id] || (serviceState[id] = {});
        st.checked = row.querySelector('.service-check').checked;
        st.qty = parseInt(row.querySelector('.qty').value || 1);
        if(st.priceEdited) st.price = parseFloat(row.querySelector('.price').value || 0);
    });
}

function renderServices(){
    const tbody = document.getElementById('service_tbody');
    if(!tbody) return;

    snapshotServiceRows();
    tbody.innerHTML = '';

    if(allServices.length === 0){
        tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted">No service available</td></tr>`;
        updateServices();
        return;
    }

    const included = getIncludedServiceIds();
    const toggleOn = document.getElementById('toggleServices')?.checked;

    // spot soriye felle, user er purono "uncheck" ar block kore rakhbe na
    Object.keys(serviceState).forEach(id => {
        const st = serviceState[id];
        if(st.touched && !st.checked && !included.has(id)) st.touched = false;
    });

    // included service gulo age
    const list = [...allServices].sort((a, b) =>
        (included.has(String(b.id)) ? 1 : 0) - (included.has(String(a.id)) ? 1 : 0)
    );

    list.forEach(service => {
        const id = String(service.id);
        const st = serviceState[id] || {};
        const isIncluded = included.has(id);
        const isEditable = parseInt(service.editable_status) === 1;

        // user nije toggle korle tar choice, na hole linked hole auto-tick
        const checked = st.touched ? !!st.checked : (toggleOn && isIncluded);
        const qty = st.qty || 1;
        const price = (st.priceEdited && isEditable)
            ? st.price
            : getServiceDynamicPrice(service);

        tbody.insertAdjacentHTML('beforeend', `
            <tr class="service-row" data-id="${service.id}">
                <td class="fw-semibold">
                    ${service.title}
                    ${isIncluded ? '<span class="badge bg-success ms-2">Included</span>' : ''}
                </td>

                <td>
                    <input type="number"
                        class="form-control shad-input-sm price"
                        value="${price}" min="0"
                        ${isEditable ? '' : 'readonly'}>
                </td>

                <td>
                    <div class="qty-wrap">
                        <button type="button" class="qty-btn minus">-</button>
                        <input type="number" class="form-control shad-input-sm qty" value="${qty}" min="1">
                        <button type="button" class="qty-btn plus">+</button>
                    </div>
                </td>

                <td class="fw-bold text-primary">
                    ৳ <span class="row-total">0</span>
                </td>

                <td class="text-center">
                    <input type="checkbox" class="form-check-input service-check"
                        data-id="${service.id}"
                        data-title="${service.title}"
                        ${checked ? 'checked' : ''}>
                </td>
            </tr>
        `);
    });

    updateServices(); // total recalc
}
function getServiceDynamicPrice(service){

    // Price rule na thakle base price
    if(!service.prices || service.prices.length === 0){
        return parseFloat(service.price || 0);
    }

    const capacity = getSelectedPackageCapacity();

    // Package select na thakle base price
    if(capacity === 0){
        return parseFloat(service.price || 0);
    }

    // 1) Exact range match
    const matched = service.prices.find(p =>
        capacity >= parseInt(p.min_person) &&
        capacity <= parseInt(p.max_person)
    );
    if(matched) return parseFloat(matched.price);

    // 2) Range er baire hole: sob rule er moddhe je rule er max_person shobcheye boro,
    //    seta (highest tier) use hobe
    const highestTier = service.prices.reduce((best, p) =>
        parseInt(p.max_person) > parseInt(best.max_person) ? p : best
    );
    if(capacity > parseInt(highestTier.max_person)){
        return parseFloat(highestTier.price);
    }

    // 3) Capacity sobcheye choto min_person er cheyeo kom hole: lowest tier
    const lowestTier = service.prices.reduce((best, p) =>
        parseInt(p.min_person) < parseInt(best.min_person) ? p : best
    );
    if(capacity < parseInt(lowestTier.min_person)){
        return parseFloat(lowestTier.price);
    }

    // 4) Rule er majhe gap thakle: nearest lower tier
    const lowerTiers = service.prices.filter(p => parseInt(p.max_person) < capacity);
    if(lowerTiers.length){
        const nearest = lowerTiers.reduce((best, p) =>
            parseInt(p.max_person) > parseInt(best.max_person) ? p : best
        );
        return parseFloat(nearest.price);
    }

    return parseFloat(service.price || 0);
}

function getSelectedPackageCapacity(){
    const effPkg = getEffectivePackage(); // auto এবং manual দুটোই সঠিকভাবে resolve করে
    return effPkg ? parseInt(effPkg.persons) : 0;
}

/* ================= LOAD ROOMS BY DATE ================= */
function loadAvailableRooms(dateStr){
    const roomBoxes = document.getElementById('room_boxes');
    roomBoxes.innerHTML = '<div class="text-muted text-center py-3">Loading rooms...</div>';

    // deselect all rooms
    selectedRooms = [];
    roomTotal = 0;
    document.getElementById('roomTotal').innerText = '0';
    document.getElementById('summaryRoom').innerText = '0';

    fetch(`/available-rooms?date=${dateStr}`)
        .then(res => res.json())
        .then(rooms => {
            roomBoxes.innerHTML = '';

            if(rooms.length === 0){
                roomBoxes.innerHTML = `
                    <div class="col-12 text-center text-muted py-4">
                        No rooms available for this date
                    </div>`;
                return;
            }

            rooms.forEach(room => {
                roomBoxes.insertAdjacentHTML('beforeend', `
                    <div class="col-md-3">
                        <div class="pkg-btn room-btn" 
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
            roomBoxes.innerHTML = `<div class="text-danger text-center py-3">Failed to load rooms</div>`;
        });
}

/* ================= DUE CALCULATION ================= */
function updateDue(){
    const received = parseFloat(document.getElementById('receiveAmount')?.value || 0);
    const netPayable = parseFloat(document.getElementById('grandTotal')?.innerText?.replace(/,/g,'') || 0);
    const due = round2(netPayable - received);

    document.getElementById('dueNetPayable').innerText = formatMoney(netPayable);
    document.getElementById('dueReceived').innerText = formatMoney(received);

    const dueEl = document.getElementById('dueAmount');
    dueEl.innerText = '৳ ' + formatMoney(Math.abs(due));

    if(due <= 0){
        dueEl.classList.add('paid');
        dueEl.classList.remove('text-danger-custom');
    } else {
        dueEl.classList.remove('paid');
        dueEl.classList.add('text-danger-custom');
    }
}


/* ================= AJAX CUSTOMER ADD ================= */
document.addEventListener('DOMContentLoaded', function(){
    const customerForm = document.getElementById('new_card_form');
    if(!customerForm) return;

    customerForm.addEventListener('submit', function(e){
        e.preventDefault();

        const btn = document.getElementById('new_card_submit');
        btn.querySelector('.indicator-label').classList.add('d-none');
        btn.querySelector('.indicator-progress').classList.remove('d-none');
        btn.disabled = true;

        fetch(customerForm.action, {
            method: 'POST',
            body: new FormData(customerForm),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                // Select2 তে নতুন option যোগ করো এবং auto select করো
                const newOption = new Option(data.account_name, data.id, true, true);
                $('#changeCustomer').append(newOption).trigger('change');

                // Modal বন্ধ করো
                bootstrap.Modal.getInstance(
                    document.getElementById('add_customer_modal')
                ).hide();

                // Form reset করো
                customerForm.reset();

                validateForm();
            } else {
                alert(data.message || 'Something went wrong!');
            }
        })
        .catch(() => alert('Server error!'))
        .finally(() => {
            btn.querySelector('.indicator-label').classList.remove('d-none');
            btn.querySelector('.indicator-progress').classList.add('d-none');
            btn.disabled = false;
        });
    });
});
</script>



</x-default-layout>