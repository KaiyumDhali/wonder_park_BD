@php
    $selectedRooms    = $selectedRooms ?? collect();
    $selectedSpots    = $selectedSpots ?? collect();
    $selectedPackages = $selectedPackages ?? collect();
    $selectedServices = $selectedServices ?? collect();

    $selectedRoomsJs = $selectedRooms->map(fn($it) => [
        'id'       => (string) $it->item_id,
        'title'    => $it->title,
        'price'    => (float) $it->unit_price,
        'capacity' => (string) data_get($it->meta_json, 'capacity', ''),
        'number'   => (string) data_get($it->meta_json, 'room_number', ''),
        'qty'      => (int) ($it->quantity ?? 1),
        'nights'   => (int) ($it->nights ?? 1),
    ])->values();

    $selectedSpotsJs = $selectedSpots->map(fn($it) => [
        'id'  => (string) $it->item_id,
        'qty' => (int) ($it->quantity ?? 1),
    ])->values();

    $selectedPackagesJs = $selectedPackages->take(1)->map(fn($it) => [
        'id'  => (int) $it->item_id,
        'qty' => (int) ($it->quantity ?? 1),
    ])->values();

    $selectedServicesJs = $selectedServices->map(fn($it) => [
        'id'    => (string) $it->item_id,
        'title' => $it->title,
        'price' => (float) $it->unit_price,
        'desc'  => (string) ($it->description ?? ''),
        'qty'   => (int) ($it->quantity ?? 1),
    ])->values();
@endphp

<x-default-layout>

<style>
    :root {
        --pf-brand: #0f766e;
        --pf-brand-dark: #0b5a54;
        --pf-brand-soft: #e6f4f1;
        --pf-ink: #18272b;
        --pf-muted: #66767a;
        --pf-line: #e3e9e8;
        --pf-bg: #f5f8f7;
        --pf-card: #ffffff;
        --pf-danger: #c93c3c;
        --pf-warn: #b86a0b;
        --pf-radius: 14px;
    }

    .pf-page { color: var(--pf-ink); padding-bottom: 90px; }
    .pf-page h2.pf-title { font-size: 26px; font-weight: 700; margin-bottom: 2px; }
    .pf-page .pf-subtitle { color: var(--pf-muted); font-size: 14px; margin-bottom: 18px; }

    /* ---------- Step navigation ---------- */
    .pf-steps {
        position: sticky; top: 0; z-index: 20;
        display: flex; gap: 8px; overflow-x: auto;
        padding: 10px 0; margin-bottom: 18px;
        background: var(--pf-bg);
        scrollbar-width: none;
    }
    .pf-steps::-webkit-scrollbar { display: none; }
    .pf-step {
        display: flex; align-items: center; gap: 8px; white-space: nowrap;
        padding: 8px 14px; border-radius: 999px;
        background: #fff; border: 1px solid var(--pf-line);
        color: var(--pf-muted); font-size: 13px; font-weight: 600;
        text-decoration: none; transition: .15s;
    }
    .pf-step:hover { color: var(--pf-brand); border-color: var(--pf-brand); }
    .pf-step.active { background: var(--pf-brand); border-color: var(--pf-brand); color: #fff; }
    .pf-step .pf-count {
        min-width: 20px; height: 20px; padding: 0 6px; border-radius: 10px;
        background: var(--pf-brand-soft); color: var(--pf-brand);
        font-size: 11px; line-height: 20px; text-align: center; display: none;
    }
    .pf-step.has-items .pf-count { display: inline-block; }
    .pf-step.active .pf-count { background: rgba(255,255,255,.22); color: #fff; }

    /* ---------- Section card ---------- */
    .pf-card {
        background: var(--pf-card); border: 1px solid var(--pf-line);
        border-radius: var(--pf-radius); margin-bottom: 18px;
        scroll-margin-top: 70px;
    }
    .pf-card-head {
        display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
        padding: 16px 20px; border-bottom: 1px solid var(--pf-line);
    }
    .pf-card-head h5 { margin: 0; font-size: 17px; font-weight: 700; }
    .pf-card-head p { margin: 2px 0 0; font-size: 13px; color: var(--pf-muted); }
    .pf-card-body { padding: 20px; }

    .pf-search { position: relative; width: 100%; max-width: 300px; }
    .pf-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--pf-muted); font-size: 13px; }
    .pf-search input {
        width: 100%; padding: 9px 12px 9px 34px; font-size: 14px;
        border: 1px solid var(--pf-line); border-radius: 10px; background: var(--pf-bg);
    }
    .pf-search input:focus { outline: none; border-color: var(--pf-brand); background: #fff; box-shadow: 0 0 0 3px rgba(15,118,110,.12); }

    /* ---------- Pick list ---------- */
    .pf-list { max-height: 300px; overflow-y: auto; border: 1px solid var(--pf-line); border-radius: 12px; }
    .pf-item {
        display: flex; align-items: center; justify-content: space-between; gap: 14px;
        padding: 12px 16px; border-bottom: 1px solid var(--pf-line); background: #fff;
    }
    .pf-item:last-child { border-bottom: 0; }
    .pf-item:hover { background: #fbfdfc; }
    .pf-item .pf-item-title { font-weight: 600; font-size: 14px; }
    .pf-item .pf-item-meta { font-size: 12.5px; color: var(--pf-muted); margin-top: 2px; }
    .pf-item .pf-item-price { font-weight: 700; font-size: 14px; white-space: nowrap; }
    .pf-item .pf-item-right { display: flex; align-items: center; gap: 14px; flex-shrink: 0; }
    .pf-item.is-added { background: var(--pf-brand-soft); }

    .pf-add {
        min-width: 78px; padding: 6px 14px; border-radius: 9px; font-size: 13px; font-weight: 600;
        border: 1px solid var(--pf-brand); background: #fff; color: var(--pf-brand); cursor: pointer; transition: .15s;
    }
    .pf-add:hover { background: var(--pf-brand); color: #fff; }
    .pf-add.is-added { background: var(--pf-brand); color: #fff; }
    .pf-add.is-added:hover { background: var(--pf-danger); border-color: var(--pf-danger); }
    .pf-add.is-added:hover .lbl-added { display: none; }
    .pf-add .lbl-remove { display: none; }
    .pf-add.is-added:hover .lbl-remove { display: inline; }

    .pf-nores { padding: 22px; text-align: center; color: var(--pf-muted); font-size: 14px; }

    /* ---------- Selected tables ---------- */
    .pf-selected-title { font-size: 14px; font-weight: 700; margin: 20px 0 10px; display: flex; align-items: center; gap: 8px; }
    .pf-table { width: 100%; margin: 0; font-size: 14px; }
    .pf-table thead th {
        font-size: 12.5px; font-weight: 600; color: var(--pf-muted);
        background: var(--pf-bg); border-bottom: 1px solid var(--pf-line) !important; padding: 10px 12px;
    }
    .pf-table td { padding: 10px 12px; vertical-align: middle; border-color: var(--pf-line); }
    .pf-table tfoot td { background: var(--pf-bg); font-weight: 700; }
    .pf-table input.form-control { min-width: 70px; border-radius: 8px; }
    .pf-table input[readonly] { background: #f1f4f3; }
    .pf-table-wrap { border: 1px solid var(--pf-line); border-radius: 12px; overflow: hidden; }
    .pf-table-wrap .table-responsive { margin: 0; }

    .pf-empty {
        border: 1.5px dashed var(--pf-line); border-radius: 12px; padding: 22px;
        text-align: center; color: var(--pf-muted); font-size: 14px; background: #fcfdfd;
    }
    .pf-empty i { display: block; font-size: 22px; margin-bottom: 6px; color: #b5c3c1; }

    .pf-pill-note {
        display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12.5px; font-weight: 600;
        background: #fdeaea; color: var(--pf-danger);
    }
    .pf-pill-note:empty { display: none; }

    /* ---------- Package cards ---------- */
    .pkg-card {
        border: 2px solid var(--pf-line); border-radius: 12px; padding: 14px 10px; text-align: center;
        cursor: pointer; position: relative; background: #fff; transition: .15s; height: 100%;
    }
    .pkg-card:hover { border-color: var(--pf-brand); transform: translateY(-1px); }
    .pkg-card.auto { background: var(--pf-brand-soft); }
    .pkg-card.selected { background: var(--pf-brand); color: #fff; border-color: var(--pf-brand); }
    .pkg-card .tick {
        display: none; position: absolute; top: 8px; right: 8px; width: 22px; height: 22px; border-radius: 50%;
        background: #fff; color: var(--pf-brand); font-weight: 900; line-height: 22px; font-size: 12px;
    }
    .pkg-card.selected .tick { display: block; }
    .pkg-card .pkg-tag { font-size: 11.5px; font-weight: 600; opacity: .8; margin-bottom: 2px; }
    .pkg-card .pkg-persons { font-weight: 700; font-size: 16px; }
    .pkg-card .pkg-price { font-size: 14px; }
    .pf-hint { font-size: 12.5px; color: var(--pf-muted); margin-top: 10px; }

    /* ---------- Summary ---------- */
    .pf-summary { position: sticky; top: 70px; }
    .pf-summary-card { background: #fff; border: 1px solid var(--pf-line); border-radius: var(--pf-radius); overflow: hidden; }
    .pf-summary-head { padding: 16px 20px; font-weight: 700; font-size: 16px; border-bottom: 1px solid var(--pf-line); }
    .pf-summary-body { padding: 8px 20px 20px; }
    .summary-line {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 0; border-bottom: 1px dashed var(--pf-line); font-size: 14px;
    }
    .summary-line .label { color: var(--pf-muted); }
    .summary-line .label small { color: #9aa8aa; margin-left: 4px; }
    .summary-line .value { font-weight: 600; }
    .summary-line.discount .value { color: var(--pf-danger); }
    .summary-line.tax .value { color: var(--pf-warn); }
    .summary-line .adj-input { width: 120px; font-weight: 600; border-radius: 8px; }
    .summary-grand {
        display: flex; justify-content: space-between; align-items: center;
        margin-top: 14px; padding: 14px 16px; border-radius: 12px;
        background: var(--pf-brand); color: #fff; font-size: 17px; font-weight: 700;
    }
    .pf-submit {
        width: 100%; margin-top: 14px; padding: 12px; border-radius: 12px; font-weight: 700; font-size: 15px;
        background: var(--pf-ink); border: 0; color: #fff; transition: .15s;
    }
    .pf-submit:hover { background: #000; }

    /* ---------- Mobile bottom bar ---------- */
    .pf-bar {
        position: fixed; left: 0; right: 0; bottom: 0; z-index: 30;
        display: none; align-items: center; justify-content: space-between; gap: 12px;
        padding: 10px 16px; background: #fff; border-top: 1px solid var(--pf-line);
        box-shadow: 0 -6px 18px rgba(0,0,0,.06);
    }
    .pf-bar .pf-bar-total small { display: block; color: var(--pf-muted); font-size: 12px; }
    .pf-bar .pf-bar-total strong { font-size: 18px; color: var(--pf-brand); }
    .pf-bar .btn { border-radius: 10px; font-weight: 700; padding: 10px 18px; }
    @media (max-width: 991.98px) {
        .pf-bar { display: flex; }
        .pf-summary { position: static; }
        .pf-item { flex-direction: column; align-items: stretch; gap: 8px; }
        .pf-item .pf-item-right { justify-content: space-between; }
    }

    /* ---------- Toast ---------- */
    .pf-toast {
        position: fixed; left: 50%; bottom: 90px; transform: translate(-50%, 20px);
        background: var(--pf-ink); color: #fff; padding: 10px 18px; border-radius: 10px;
        font-size: 14px; opacity: 0; pointer-events: none; transition: .25s; z-index: 60;
    }
    .pf-toast.show { opacity: 1; transform: translate(-50%, 0); }

    .input-group .select2-container { width: 100% !important; }
    .input-group { flex-wrap: nowrap !important; }
    @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
</style>

<div class="container-xxl pf-page">
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
        <div>
            <h2 class="pf-title">Edit Proposal</h2>
            <div class="pf-subtitle">
                {{ $proposal->proposal_number }} · Update the details below. Your total updates automatically.
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('proposals.show', $proposal) }}" class="btn btn-sm btn-light">Back</a>
            <a href="{{ route('proposals.pdf', $proposal) }}" class="btn btn-sm btn-light-dark">PDF</a>
        </div>
    </div>

    {{-- Step navigation --}}
    <nav class="pf-steps" id="pfSteps">
        <a href="#sec-client"   class="pf-step active"><span>Client</span></a>
        <a href="#sec-rooms"    class="pf-step" data-count="rooms"><span>Rooms</span><span class="pf-count">0</span></a>
        <a href="#sec-spots"    class="pf-step" data-count="spots"><span>Spots</span><span class="pf-count">0</span></a>
        <a href="#sec-package"  class="pf-step" data-count="packages"><span>Package</span><span class="pf-count">0</span></a>
        <a href="#sec-services" class="pf-step" data-count="services"><span>Services</span><span class="pf-count">0</span></a>
    </nav>

    <form method="POST" action="{{ route('proposals.update', $proposal) }}" id="proposalForm">
        @csrf
        @method('PUT')

        <div class="row g-4">
            {{-- ================= LEFT: FORM SECTIONS ================= --}}
            <div class="col-lg-8">

                {{-- CLIENT --}}
                <section class="pf-card" id="sec-client">
                    <div class="pf-card-head">
                        <div>
                            <h5>Client details</h5>
                            <p>Who is this proposal for?</p>
                        </div>
                    </div>
                    <div class="pf-card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Customer name <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="flex-grow-1">
                                        <select id="changeCustomer" class="form-control" name="client_id" required
                                                data-control="select2" data-placeholder="Select customer">
                                            <option></option>
                                            @foreach ($customers as $c)
                                                <option value="{{ $c->id }}" @selected(old('client_id', $proposal->client_id) == $c->id)>
                                                    {{ $c->customer_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="button" class="btn btn-light-primary"
                                            data-bs-toggle="modal" data-bs-target="#add_customer_modal"
                                            title="Add new customer">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </div>
                                <div class="pf-hint">Not in the list? Use the + button to add a new customer.</div>
                                @error('client_id') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Proposal title</label>
                                <input class="form-control" name="proposal_title"
                                       value="{{ old('proposal_title', $proposal->proposal_title) }}"
                                       placeholder="e.g. Annual company retreat 2026">
                                @error('proposal_title') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="form-label fw-semibold">Intro text</label>
                            <textarea class="form-control" name="intro_text" rows="3">{{ old('intro_text', $defaultIntro ?? $proposal->intro_text) }}</textarea>
                            @error('intro_text') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mt-4">
                            <label class="form-label fw-semibold">Terms &amp; conditions</label>
                            <textarea class="form-control" name="terms_text" rows="3">{{ old('terms_text', $defaultTerms ?? $proposal->terms_text) }}</textarea>
                            @error('terms_text') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mt-4">
                            <label class="form-label fw-semibold">Notes <span class="text-muted fw-normal">(optional)</span></label>
                            <textarea class="form-control" name="notes_text" rows="2">{{ old('notes_text', $proposal->notes_text) }}</textarea>
                            @error('notes_text') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </section>

                {{-- ROOMS --}}
                <section class="pf-card" id="sec-rooms">
                    <div class="pf-card-head">
                        <div>
                            <h5>Rooms</h5>
                            <p>Search and tap Add to include a room.</p>
                        </div>
                        <div class="pf-search">
                            <i class="fa fa-search"></i>
                            <input type="text" id="roomSearch" placeholder="Search by name or number">
                        </div>
                    </div>
                    <div class="pf-card-body">
                        <div class="pf-list" id="roomListTable">
                            @foreach($rooms as $r)
                                <div class="pf-item room-row"
                                     data-id="{{ $r->id }}"
                                     data-name="{{ strtolower(($r->room_name ?? '') . ' ' . ($r->room_number ?? '')) }}"
                                     data-title="{{ $r->room_name ?? ('Room #'.$r->room_number) }}"
                                     data-price="{{ $r->price_per_night }}"
                                     data-capacity="{{ $r->capacity }}"
                                     data-number="{{ $r->room_number }}">
                                    <div>
                                        <div class="pf-item-title">{{ $r->room_name ?? ('Room #'.$r->room_number) }}</div>
                                        <div class="pf-item-meta">Room {{ $r->room_number }} · Sleeps {{ $r->capacity }}</div>
                                    </div>
                                    <div class="pf-item-right">
                                        <div class="pf-item-price">৳{{ number_format($r->price_per_night, 2) }} <span class="text-muted fw-normal small">/ night</span></div>
                                        <button type="button" class="pf-add add-room">
                                            <span class="lbl-added">Add</span><span class="lbl-remove">Remove</span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                            <div class="pf-nores d-none" data-nores="room-row">No rooms match your search.</div>
                        </div>

                        <div class="pf-selected-title">Selected rooms</div>
                        <div class="pf-empty" data-empty="rooms">
                            <i class="fa fa-bed"></i>No rooms added yet.
                        </div>
                        <div class="pf-table-wrap d-none" data-wrap="rooms">
                            <div class="table-responsive">
                                <table class="table pf-table align-middle" id="selectedRoomsTable">
                                    <thead>
                                    <tr>
                                        <th>Room</th>
                                        <th class="text-end" style="width:90px;">Qty</th>
                                        <th class="text-end" style="width:110px;">Nights</th>
                                        <th class="text-end" style="width:140px;">Unit price</th>
                                        <th class="text-end" style="width:130px;">Line total</th>
                                        <th class="text-end" style="width:90px;"></th>
                                    </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-end">Rooms total</td>
                                        <td class="text-end text-primary" id="roomsTotal">৳0.00</td>
                                        <td></td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        @error('rooms') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </section>

                {{-- SPOTS --}}
                <section class="pf-card" id="sec-spots">
                    <div class="pf-card-head">
                        <div>
                            <h5>Spots</h5>
                            <p>
                                Pick more than one spot to get an automatic discount.
                                <span id="spotDiscountNote" class="pf-pill-note ms-1"></span>
                            </p>
                        </div>
                        <div class="pf-search">
                            <i class="fa fa-search"></i>
                            <input type="text" id="spotSearch" placeholder="Search spots">
                        </div>
                    </div>
                    <div class="pf-card-body">
                        <div class="pf-list" id="spotListTable">
                            @foreach($spots as $s)
                                <div class="pf-item spot-row"
                                     data-id="{{ $s->id }}"
                                     data-name="{{ strtolower($s->title ?? '') }}"
                                     data-title="{{ $s->title }}"
                                     data-price="{{ $s->price }}"
                                     data-capacity="{{ $s->max_capacity }}"
                                     data-min-capacity="{{ $s->min_capacity }}">
                                    <div>
                                        <div class="pf-item-title">{{ $s->title }}</div>
                                        <div class="pf-item-meta">{{ $s->min_capacity }}–{{ $s->max_capacity }} guests · {{ $s->area_size }}</div>
                                    </div>
                                    <div class="pf-item-right">
                                        <div class="pf-item-price">৳{{ number_format($s->price, 2) }}</div>
                                        <button type="button" class="pf-add add-spot">
                                            <span class="lbl-added">Add</span><span class="lbl-remove">Remove</span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                            <div class="pf-nores d-none" data-nores="spot-row">No spots match your search.</div>
                        </div>

                        <div class="pf-selected-title">Selected spots</div>
                        <div class="pf-empty" data-empty="spots">
                            <i class="fa fa-map-marker-alt"></i>No spots added yet. Adding a spot unlocks packages and services.
                        </div>
                        <div class="pf-table-wrap d-none" data-wrap="spots">
                            <div class="table-responsive">
                                <table class="table pf-table align-middle" id="selectedSpotsTable">
                                    <thead>
                                    <tr>
                                        <th>Spot</th>
                                        <th class="text-end" style="width:90px;">Qty</th>
                                        <th class="text-end" style="width:140px;">Unit price (after discount)</th>
                                        <th class="text-end" style="width:130px;">Line total</th>
                                        <th class="text-end" style="width:90px;"></th>
                                    </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end">Spots total</td>
                                        <td class="text-end text-primary" id="spotsTotal">৳0.00</td>
                                        <td></td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        @error('spots') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </section>

                {{-- PACKAGE --}}
                <section class="pf-card" id="sec-package">
                    <div class="pf-card-head">
                        <div>
                            <h5>Package</h5>
                            <p>
                                We pick the minimum package from your spots' minimum guests. You can upgrade to a larger one.
                            </p>
                        </div>
                    </div>
                    <div class="pf-card-body">
                        <div class="fw-semibold small mb-3" id="spotTitleText"></div>

                        <div class="row g-3" id="packageCards">
                            <div class="pf-empty w-100"><i class="fa fa-box-open"></i>Add a spot to see packages.</div>
                        </div>
                        <div class="pf-hint">Tap the selected upgrade again to go back to the minimum package.</div>

                        <div class="pf-selected-title">Selected package</div>
                        <div class="pf-empty" data-empty="packages">
                            <i class="fa fa-box"></i>No package selected yet.
                        </div>
                        <div class="pf-table-wrap d-none" data-wrap="packages">
                            <div class="table-responsive">
                                <table class="table pf-table align-middle" id="selectedPackagesTable">
                                    <thead>
                                    <tr>
                                        <th>Package</th>
                                        <th class="text-end" style="width:90px;">Qty</th>
                                        <th class="text-end" style="width:140px;">Unit price</th>
                                        <th class="text-end" style="width:130px;">Line total</th>
                                        <th class="text-end" style="width:90px;">Type</th>
                                    </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end">Package total</td>
                                        <td class="text-end text-primary" id="packagesTotal">৳0.00</td>
                                        <td></td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        @error('packages') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </section>

                {{-- SERVICES --}}
                <section class="pf-card" id="sec-services">
                    <div class="pf-card-head">
                        <div>
                            <h5>Additional services</h5>
                            <p>Services linked to your spots are added automatically. You can add any other service too.</p>
                        </div>
                        <div class="pf-search">
                            <i class="fa fa-search"></i>
                            <input type="text" id="serviceSearch" placeholder="Search services">
                        </div>
                    </div>
                    <div class="pf-card-body">
                        <div class="pf-list" id="serviceListBody">
                            <div class="pf-nores">No services available.</div>
                        </div>

                        <div class="pf-selected-title">Selected services</div>
                        <div class="pf-empty" data-empty="services">
                            <i class="fa fa-concierge-bell"></i>No services added yet.
                        </div>
                        <div class="pf-table-wrap d-none" data-wrap="services">
                            <div class="table-responsive">
                                <table class="table pf-table align-middle" id="selectedServicesTable">
                                    <thead>
                                    <tr>
                                        <th>Service</th>
                                        <th class="text-end" style="width:90px;">Qty</th>
                                        <th class="text-end" style="width:140px;">Unit price</th>
                                        <th class="text-end" style="width:130px;">Line total</th>
                                        <th class="text-end" style="width:90px;"></th>
                                    </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end">Services total</td>
                                        <td class="text-end text-primary" id="servicesTotal">৳0.00</td>
                                        <td></td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        @error('services') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </section>
            </div>

            {{-- ================= RIGHT: STICKY SUMMARY ================= --}}
            <div class="col-lg-4">
                <aside class="pf-summary">
                    <div class="pf-summary-card">
                        <div class="pf-summary-head">Proposal summary</div>
                        <div class="pf-summary-body">
                            <div class="summary-line">
                                <span class="label">Rooms <small id="roomsCount">(0 items)</small></span>
                                <span class="value" id="sumRooms">৳0.00</span>
                            </div>
                            <div class="summary-line">
                                <span class="label">Spots <small id="spotsCount">(0 items)</small></span>
                                <span class="value" id="sumSpots">৳0.00</span>
                            </div>
                            <div class="summary-line">
                                <span class="label">Package <small id="packagesCount">(0 items)</small></span>
                                <span class="value" id="sumPackages">৳0.00</span>
                            </div>
                            <div class="summary-line">
                                <span class="label">Services <small id="servicesCount">(0 items)</small></span>
                                <span class="value" id="sumServices">৳0.00</span>
                            </div>

                            <div class="summary-line" style="border-bottom:2px solid var(--pf-line);">
                                <span class="label fw-semibold text-dark">Subtotal</span>
                                <span class="value" id="sumSubtotal">৳0.00</span>
                            </div>

                            <div class="summary-line discount">
                                <span class="label">Discount (৳)</span>
                                <span class="value d-flex align-items-center gap-2">
                                    <span>−</span>
                                    <input type="number" class="form-control form-control-sm text-end adj-input"
                                           name="discount" value="{{ old('discount', $proposal->discount ?? 0) }}" min="0" step="0.01">
                                </span>
                            </div>
                            @error('discount') <small class="text-danger d-block text-end">{{ $message }}</small> @enderror

                            <div class="summary-line tax">
                                <span class="label">Tax (৳)</span>
                                <span class="value d-flex align-items-center gap-2">
                                    <span>+</span>
                                    <input type="number" class="form-control form-control-sm text-end adj-input"
                                           name="tax" value="{{ old('tax', $proposal->tax ?? 0) }}" min="0" step="0.01">
                                </span>
                            </div>
                            @error('tax') <small class="text-danger d-block text-end">{{ $message }}</small> @enderror

                            <div class="summary-grand">
                                <span>Grand total</span>
                                <span id="sumGrand">৳0.00</span>
                            </div>

                            <button type="submit" class="pf-submit d-none d-lg-block">Update proposal</button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </form>
</div>

{{-- Mobile bottom bar --}}
<div class="pf-bar">
    <div class="pf-bar-total">
        <small>Grand total</small>
        <strong id="sumGrandBar">৳0.00</strong>
    </div>
    <button type="submit" form="proposalForm" class="btn btn-primary">Update proposal</button>
</div>

<div class="pf-toast" id="pfToast" role="status" aria-live="polite"></div>

{{-- =======================
    ADD NEW CUSTOMER MODAL
======================= --}}
<div class="modal fade" id="add_customer_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add customer</h2>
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
                                    <label class="required form-label">Customer type</label>
                                    <select class="form-select form-select-sm" data-control="select2"
                                            name="customer_type" required>
                                        <option value="">Select customer type</option>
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
                                           class="form-control form-control-sm mb-2" placeholder="Customer name"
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
                                    <label class="required form-label">Cell number</label>
                                    <input type="text" name="customer_mobile"
                                           class="form-control form-control-sm mb-2" placeholder="Mobile number"
                                           value="" required>
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="card-body pt-0 pb-3">
                                <div class="fv-row fv-plugins-icon-container">
                                    <label class="form-label">Email</label>
                                    <input type="text" name="customer_email"
                                           class="form-control form-control-sm mb-2" placeholder="Email address"
                                           value="">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="card-body pt-0 pb-3">
                                <div class="fv-row fv-plugins-icon-container">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="customer_address"
                                           class="form-control form-control-sm mb-2" placeholder="Customer address"
                                           value="">
                                    <div class="fv-plugins-message-container invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="card-body pt-0 pb-3">
                                <div class="fv-row fv-plugins-icon-container">
                                    <label class="form-label">Status</label>
                                    <select class="form-select form-select-sm" data-control="select2" name="status">
                                        <option value="">Select status</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Disabled</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center pt-5">
                        <button type="button" class="btn btn-sm btn-light me-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="new_card_submit" class="btn btn-sm btn-primary">
                            <span class="indicator-label">Save customer</span>
                            <span class="indicator-progress">Please wait...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    /* ================= DATA ================= */
    const spotsData    = @json($spots);
    const packagesData = @json($packages);
    const allServices  = @json($services);
    const MULTIPLE_SPOT_DISCOUNT = {{ $multipleSpotDiscountLimit }};

    const selected = {
        rooms: new Map(),
        spots: new Map(),
        packages: new Map(),
        services: new Map(),
    };

    // { type: 'auto' } | { type: 'manual', id }
    let tickedPackage = null;
    let initializing  = true; // edit load: auto rules are off until existing items are loaded
    const userRemovedServices = new Set(); // services the user removed manually (won't be auto-added again)
    const autoServices = new Set();        // services auto-added because they're linked to a selected spot

    /* ================= HELPERS ================= */
    function money(n){ return Number(n || 0).toFixed(2); }
    function round2(n){ return Math.round((Number(n) + Number.EPSILON) * 100) / 100; }

    const fmt = n => '৳' + Number(n || 0).toLocaleString('en-US', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    });

    let toastTimer;
    function toast(msg){
        if (initializing) return;
        const el = document.getElementById('pfToast');
        if (!el) return;
        el.textContent = msg;
        el.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.remove('show'), 1800);
    }

    function filterTable(inputId, rowClass, attr) {
        const q = (document.getElementById(inputId).value || '').toLowerCase().trim();
        let visible = 0;
        document.querySelectorAll('.' + rowClass).forEach(row => {
            const hay = (row.getAttribute(attr) || '');
            const show = hay.includes(q);
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        const nores = document.querySelector(`[data-nores="${rowClass}"]`);
        if (nores) nores.classList.toggle('d-none', visible > 0 || document.querySelectorAll('.' + rowClass).length === 0);
    }

    document.getElementById('roomSearch')?.addEventListener('input', () => filterTable('roomSearch','room-row','data-name'));
    document.getElementById('spotSearch')?.addEventListener('input', () => filterTable('spotSearch','spot-row','data-name'));
    document.getElementById('serviceSearch')?.addEventListener('input', () => filterTable('serviceSearch','service-row','data-name'));

    /* ================= SPOT DISCOUNT (multi spot) ================= */
    function spotDiscountPercent(){
        const n = selected.spots.size;
        if (n <= 1) return 0;
        return Math.min(n, 4) * MULTIPLE_SPOT_DISCOUNT;
    }

    function refreshSpotPrices(){
        const d = spotDiscountPercent();
        selected.spots.forEach((data, id) => {
            const tr = document.querySelector(`#selectedSpotsTable tbody tr[data-id="${id}"]`);
            if (!tr) return;
            const base = Number(data.price);
            tr.querySelector(`[name="spot_price[${id}]"]`).value = money(base - (base * d / 100));
            const badge = tr.querySelector('.spot-disc-badge');
            if (badge) {
                badge.innerHTML = d > 0
                    ? `<span class="text-decoration-line-through text-muted">${fmt(base)}</span> <span class="badge bg-danger">-${d}%</span>`
                    : '';
            }
            SPOT.recalcRow(tr);
        });
        const note = document.getElementById('spotDiscountNote');
        if (note) note.innerText = d > 0 ? `Multi-spot discount: ${d}%` : '';
    }

    /* ================= AUTO / MANUAL PACKAGE ================= */
    function totalMaxCapacity(){
        let t = 0;
        selected.spots.forEach(s => t += parseInt(s.max_capacity) || 0);
        return t;
    }

    // exact > next-higher > largest-lower
    function findPackageForCapacity(cap){
        if (!packagesData.length) return null;
        let pkg = packagesData.find(p => parseInt(p.persons) === cap);
        if (pkg) return pkg;

        const higher = packagesData.filter(p => parseInt(p.persons) >= cap);
        if (higher.length) return higher.reduce((m,p) => parseInt(p.persons) < parseInt(m.persons) ? p : m);

        const lower = packagesData.filter(p => parseInt(p.persons) <= cap);
        if (lower.length) return lower.reduce((m,p) => parseInt(p.persons) > parseInt(m.persons) ? p : m);

        return null;
    }

    function getAutoPackage(){
        if (selected.spots.size === 0) return null;
        let totalMin = 0;
        selected.spots.forEach(s => totalMin += parseInt(s.min_capacity) || 0);
        if (totalMin <= 0) return null;
        return findPackageForCapacity(totalMin);
    }

    function getEffectivePackage(){
        if (!tickedPackage) return null;
        if (tickedPackage.type === 'auto') return getAutoPackage();
        return packagesData.find(p => p.id === tickedPackage.id) || null;
    }

    function validateTickedPackage(){
        if (!tickedPackage || tickedPackage.type !== 'manual') return;
        const pkg = packagesData.find(p => p.id === tickedPackage.id);
        if (!pkg || parseInt(pkg.persons) > totalMaxCapacity()) tickedPackage = { type: 'auto' };
    }

    function syncPackageRow(){
        document.querySelector(PACKAGE.tableBodySel).innerHTML = '';
        PACKAGE.map.clear();
        const eff = getEffectivePackage();
        if (eff) {
            upsertSelectedRow(PACKAGE, {
                id: eff.id,
                title: eff.name,
                price: eff.price,
                persons: eff.persons,
                kind: tickedPackage.type
            });
        } else {
            updateSummary();
        }
    }

    function renderPackageCards(){
        const grid = document.getElementById('packageCards');
        grid.innerHTML = '';
        const title = document.getElementById('spotTitleText');

        if (selected.spots.size === 0) {
            tickedPackage = null;
            grid.innerHTML = `<div class="pf-empty w-100"><i class="fa fa-box-open"></i>Add a spot to see packages.</div>`;
            if (title) title.innerText = '';
            syncPackageRow();
            return;
        }

        if (!tickedPackage) tickedPackage = { type: 'auto' };
        validateTickedPackage();

        const autoPkg = getAutoPackage();
        const cap = totalMaxCapacity();

        if (autoPkg) {
            const isSel = tickedPackage.type === 'auto';
            grid.insertAdjacentHTML('beforeend', `
                <div class="col-6 col-md-3">
                    <div class="pkg-card auto ${isSel ? 'selected' : ''}" data-kind="auto">
                        <div class="pkg-tag">Minimum package</div>
                        <div class="pkg-persons">${autoPkg.persons} persons</div>
                        <div class="pkg-price">${fmt(autoPkg.price)}</div>
                        <span class="tick">✔</span>
                    </div>
                </div>`);
        }

        const minThreshold = autoPkg ? parseInt(autoPkg.persons) : 0;
        const upgrades = packagesData
            .filter(p => parseInt(p.persons) <= cap && parseInt(p.persons) > minThreshold)
            .sort((a,b) => parseInt(a.persons) - parseInt(b.persons));

        if (!autoPkg && upgrades.length === 0) {
            grid.insertAdjacentHTML('beforeend',
                `<div class="pf-empty w-100"><i class="fa fa-box-open"></i>No package available for this capacity.</div>`);
        }

        upgrades.forEach(p => {
            const isSel = tickedPackage.type === 'manual' && tickedPackage.id === p.id;
            grid.insertAdjacentHTML('beforeend', `
                <div class="col-6 col-md-3">
                    <div class="pkg-card ${isSel ? 'selected' : ''}" data-kind="manual" data-id="${p.id}">
                        <div class="pkg-tag">Upgrade</div>
                        <div class="pkg-persons">${p.persons} persons</div>
                        <div class="pkg-price">${fmt(p.price)}</div>
                        <span class="tick">✔</span>
                    </div>
                </div>`);
        });

        if (title) title.innerText =
            Array.from(selected.spots.values()).map(s => s.title).join(', ') + ` · Capacity: ${cap}`;

        grid.querySelectorAll('.pkg-card').forEach(card => {
            card.addEventListener('click', () => {
                if (card.dataset.kind === 'auto') {
                    tickedPackage = { type: 'auto' };
                } else {
                    const id = parseInt(card.dataset.id);
                    tickedPackage = (tickedPackage?.type === 'manual' && tickedPackage.id === id)
                        ? { type: 'auto' }
                        : { type: 'manual', id };
                }
                renderPackageCards();
                refreshServices();
                updateSummary();
            });
        });

        syncPackageRow();
    }

    /* ================= SERVICES (all services + tier price) ================= */
    // services linked to the currently selected spots (these get auto-added)
    function getIncludedServices(){
        if (selected.spots.size === 0) return [];
        const ids = Array.from(selected.spots.keys()).map(x => parseInt(x));
        return allServices.filter(sv =>
            sv.spots && sv.spots.some(sp => ids.includes(parseInt(sp.id)))
        );
    }

    function selectedPackageCapacity(){
        const eff = getEffectivePackage();
        return eff ? parseInt(eff.persons) : 0;
    }

    function getServiceDynamicPrice(service){
        const base = parseFloat(service.price || 0);
        if (!service.prices || service.prices.length === 0) return base;

        const capacity = selectedPackageCapacity();
        if (capacity === 0) return base;

        const P = service.prices;

        // 1) exact range
        const matched = P.find(p => capacity >= parseInt(p.min_person) && capacity <= parseInt(p.max_person));
        if (matched) return parseFloat(matched.price);

        // 2) above highest tier
        const highest = P.reduce((b,p) => parseInt(p.max_person) > parseInt(b.max_person) ? p : b);
        if (capacity > parseInt(highest.max_person)) return parseFloat(highest.price);

        // 3) below lowest tier
        const lowest = P.reduce((b,p) => parseInt(p.min_person) < parseInt(b.min_person) ? p : b);
        if (capacity < parseInt(lowest.min_person)) return parseFloat(lowest.price);

        // 4) gap -> nearest lower tier
        const lowers = P.filter(p => parseInt(p.max_person) < capacity);
        if (lowers.length) {
            const n = lowers.reduce((b,p) => parseInt(p.max_person) > parseInt(b.max_person) ? p : b);
            return parseFloat(n.price);
        }
        return base;
    }

    function addServiceFromList(sv){
        const s = allServices.find(x => x.id === sv.id);
        upsertSelectedRow(SERVICE, {
            id: s.id,
            title: s.title,
            price: getServiceDynamicPrice(s),
            desc: s.description || '',
            editable: parseInt(s.editable_status) === 1
        });
    }

    function renderServiceList(){
        const box = document.getElementById('serviceListBody');
        box.innerHTML = '';

        if (allServices.length === 0) {
            box.innerHTML = `<div class="pf-nores">No services available.</div>`;
            return;
        }

        const includedIds = new Set(getIncludedServices().map(s => String(s.id)));
        // included services first
        const list = [...allServices].sort((a, b) =>
            (includedIds.has(String(b.id)) ? 1 : 0) - (includedIds.has(String(a.id)) ? 1 : 0)
        );

        list.forEach(sv => {
            const price = getServiceDynamicPrice(sv);
            const included = includedIds.has(String(sv.id));
            const div = document.createElement('div');
            div.className = 'pf-item service-row';
            div.dataset.id = sv.id;
            div.dataset.name = (sv.title || '').toLowerCase();
            div.innerHTML = `
                <div>
                    <div class="pf-item-title">${sv.title}
                        ${included ? '<span class="badge bg-success ms-1">Included</span>' : ''}
                    </div>
                    ${sv.description ? `<div class="pf-item-meta">${sv.description}</div>` : ''}
                </div>
                <div class="pf-item-right">
                    <div class="pf-item-price">${fmt(price)}</div>
                    <button type="button" class="pf-add add-service">
                        <span class="lbl-added">Add</span><span class="lbl-remove">Remove</span>
                    </button>
                </div>`;
            div.querySelector('.add-service').addEventListener('click', () => {
                const key = String(sv.id);
                if (selected.services.has(key)) {
                    document.querySelector(`#selectedServicesTable tbody tr[data-id="${key}"] .remove-btn`)?.click();
                    toast('Service removed');
                } else {
                    userRemovedServices.delete(key);
                    autoServices.delete(key); // manually added, so keep even if spot is removed
                    addServiceFromList(sv);
                    toast('Service added');
                }
            });
            box.appendChild(div);
        });

        filterTable('serviceSearch','service-row','data-name');
    }

    // spot/package change: update selected services, auto-add linked ones, rebuild list
    function refreshServices(){
        const includedIds = new Set(getIncludedServices().map(s => String(s.id)));

        // drop auto-added services whose spot is no longer selected
        Array.from(autoServices).forEach(key => {
            if (includedIds.has(key)) return;
            autoServices.delete(key);
            if (selected.services.has(key)) {
                selected.services.delete(key);
                document.querySelector(`#selectedServicesTable tbody tr[data-id="${key}"]`)?.remove();
            }
        });

        // a service whose spot was removed shouldn't stay blocked by an old manual removal
        Array.from(userRemovedServices).forEach(key => {
            if (!includedIds.has(key)) userRemovedServices.delete(key);
        });

        // reprice selected services (package capacity may have changed)
        Array.from(selected.services.keys()).forEach(key => {
            const tr = document.querySelector(`#selectedServicesTable tbody tr[data-id="${key}"]`);
            if (!tr || tr.dataset.edited === '1') return; // don't override manual edits
            const sv = allServices.find(s => String(s.id) === String(key));
            if (!sv) return;
            tr.querySelector(`[name="service_price[${key}]"]`).value = money(getServiceDynamicPrice(sv));
            SERVICE.recalcRow(tr);
        });

        // auto-add services linked to the selected spots
        getIncludedServices().forEach(sv => {
            const key = String(sv.id);
            if (selected.services.has(key)) return;
            if (userRemovedServices.has(key)) return;
            autoServices.add(key);
            upsertSelectedRow(SERVICE, {
                id: sv.id,
                title: sv.title,
                price: getServiceDynamicPrice(sv),
                desc: sv.description || '',
                editable: parseInt(sv.editable_status) === 1
            });
        });

        renderServiceList(); // render last so Add/Added state is correct
    }

    /* ================= UI SYNC (empty states, counts, added buttons) ================= */
    const SECTIONS = {
        rooms:    '#selectedRoomsTable',
        spots:    '#selectedSpotsTable',
        packages: '#selectedPackagesTable',
        services: '#selectedServicesTable',
    };

    function syncUI(){
        Object.entries(SECTIONS).forEach(([key, sel]) => {
            const n = document.querySelectorAll(sel + ' tbody tr[data-id]').length;
            document.querySelector(`[data-wrap="${key}"]`)?.classList.toggle('d-none', n === 0);
            document.querySelector(`[data-empty="${key}"]`)?.classList.toggle('d-none', n > 0);

            const step = document.querySelector(`.pf-step[data-count="${key}"]`);
            if (step) {
                step.classList.toggle('has-items', n > 0);
                const c = step.querySelector('.pf-count');
                if (c) c.textContent = n;
            }
        });

        const mark = (rowSel, map) => {
            document.querySelectorAll(rowSel).forEach(row => {
                const on = map.has(String(row.dataset.id));
                row.classList.toggle('is-added', on);
                row.querySelector('.pf-add')?.classList.toggle('is-added', on);
                const lbl = row.querySelector('.lbl-added');
                if (lbl) lbl.textContent = on ? 'Added ✔' : 'Add';
            });
        };
        mark('.room-row', selected.rooms);
        mark('.spot-row', selected.spots);
        mark('.service-row', selected.services);
    }

    /* ================= SUMMARY ================= */
    function sumSection(tbodySel, p) {
        let total = 0, count = 0;
        document.querySelectorAll(tbodySel + ' tr').forEach(tr => {
            const id = tr.getAttribute('data-id');
            if (!id) return;
            const qty    = Number(tr.querySelector(`[name="${p.qty}[${id}]"]`)?.value || 1);
            const nights = p.nights ? Number(tr.querySelector(`[name="${p.nights}[${id}]"]`)?.value || 1) : 1;
            const price  = Number(tr.querySelector(`[name="${p.price}[${id}]"]`)?.value || 0);
            total += qty * nights * price;
            count++;
        });
        return { total, count };
    }

    function updateSummary() {
        refreshSpotPrices();
        const rooms    = sumSection('#selectedRoomsTable tbody',    { qty: 'room_qty',    nights: 'room_nights', price: 'room_price' });
        const spots    = sumSection('#selectedSpotsTable tbody',    { qty: 'spot_qty',    price: 'spot_price' });
        const packages = sumSection('#selectedPackagesTable tbody', { qty: 'package_qty', price: 'package_price' });
        const services = sumSection('#selectedServicesTable tbody', { qty: 'service_qty', price: 'service_price' });

        const subtotal = rooms.total + spots.total + packages.total + services.total;

        let discount = Number(document.querySelector('[name="discount"]')?.value || 0);
        const tax    = Number(document.querySelector('[name="tax"]')?.value || 0);
        discount = Math.min(Math.max(discount, 0), subtotal);

        const grand = round2(subtotal - discount + tax);

        const set = (id, val) => { const el = document.getElementById(id); if (el) el.innerText = val; };

        set('roomsTotal',    fmt(rooms.total));
        set('spotsTotal',    fmt(spots.total));
        set('packagesTotal', fmt(packages.total));
        set('servicesTotal', fmt(services.total));

        set('sumRooms',    fmt(rooms.total));
        set('sumSpots',    fmt(spots.total));
        set('sumPackages', fmt(packages.total));
        set('sumServices', fmt(services.total));

        const label = n => `(${n} ${n === 1 ? 'item' : 'items'})`;
        set('roomsCount',    label(rooms.count));
        set('spotsCount',    label(spots.count));
        set('packagesCount', label(packages.count));
        set('servicesCount', label(services.count));

        set('sumSubtotal', fmt(subtotal));
        set('sumGrand',    fmt(grand));
        set('sumGrandBar', fmt(grand));

        syncUI();
    }

    /* ================= SELECTED ROW HANDLING ================= */
    function upsertSelectedRow(type, data, preset = null) {
        const tableBody = document.querySelector(type.tableBodySel);
        const key = data.id.toString();

        if (type.map.has(key)) return;
        type.map.set(key, data);

        const tr = document.createElement('tr');
        tr.setAttribute('data-id', key);
        tr.innerHTML = type.renderRow(data);
        tableBody.appendChild(tr);

        if (preset) type.applyPreset?.(tr, preset);

        tr.querySelectorAll('input').forEach(inp => {
            inp.addEventListener('input', () => {
                if (inp.name && inp.name.includes('_price')) tr.dataset.edited = '1';
                type.recalcRow(tr);
                updateSummary();
            });
        });

        tr.querySelector('.remove-btn')?.addEventListener('click', () => {
            if (type === SERVICE) { userRemovedServices.add(key); autoServices.delete(key); }
            type.map.delete(key);
            tr.remove();
            if (type.afterChange) type.afterChange();
            updateSummary();
        });

        type.recalcRow(tr);
        if (type.afterChange) type.afterChange();
        updateSummary();
    }

    /* ================= TYPES ================= */
    const ROOM = {
        map: selected.rooms,
        tableBodySel: '#selectedRoomsTable tbody',
        renderRow: (d) => `
            <td>
                <strong>${d.title}</strong>
                <div class="text-muted small">Room ${d.number} · Sleeps ${d.capacity}</div>
                <input type="hidden" name="rooms[]" value="${d.id}">
            </td>
            <td class="text-end"><input type="number" class="form-control form-control-sm text-end" name="room_qty[${d.id}]" value="1" min="1"></td>
            <td class="text-end"><input type="number" class="form-control form-control-sm text-end" name="room_nights[${d.id}]" value="1" min="1"></td>
            <td class="text-end"><input type="number" class="form-control form-control-sm text-end" name="room_price[${d.id}]" value="${money(d.price)}" min="0" step="0.01"></td>
            <td class="text-end line-total">৳0.00</td>
            <td class="text-end"><button type="button" class="btn btn-sm btn-light-danger remove-btn">Remove</button></td>
        `,
        applyPreset: (tr, p) => {
            const id = tr.getAttribute('data-id');
            if (p.qty)    tr.querySelector(`[name="room_qty[${id}]"]`).value = p.qty;
            if (p.nights) tr.querySelector(`[name="room_nights[${id}]"]`).value = p.nights;
            if (p.price !== undefined) tr.querySelector(`[name="room_price[${id}]"]`).value = money(p.price);
        },
        recalcRow: (tr) => {
            const id = tr.getAttribute('data-id');
            const qty = Number(tr.querySelector(`[name="room_qty[${id}]"]`).value || 1);
            const nights = Number(tr.querySelector(`[name="room_nights[${id}]"]`).value || 1);
            const price = Number(tr.querySelector(`[name="room_price[${id}]"]`).value || 0);
            tr.querySelector('.line-total').innerText = fmt(qty * nights * price);
        }
    };

    const SPOT = {
        map: selected.spots,
        tableBodySel: '#selectedSpotsTable tbody',
        renderRow: (d) => `
            <td>
                <strong>${d.title}</strong>
                <div class="text-muted small">${d.min_capacity}–${d.max_capacity} guests</div>
                <div class="small spot-disc-badge"></div>
                <input type="hidden" name="spots[]" value="${d.id}">
            </td>
            <td class="text-end"><input type="number" class="form-control form-control-sm text-end" name="spot_qty[${d.id}]" value="1" min="1"></td>
            <td class="text-end"><input type="number" class="form-control form-control-sm text-end" name="spot_price[${d.id}]" value="${money(d.price)}" readonly></td>
            <td class="text-end line-total">৳0.00</td>
            <td class="text-end"><button type="button" class="btn btn-sm btn-light-danger remove-btn">Remove</button></td>
        `,
        applyPreset: (tr, p) => {
            const id = tr.getAttribute('data-id');
            if (p.qty) tr.querySelector(`[name="spot_qty[${id}]"]`).value = p.qty;
        },
        recalcRow: (tr) => {
            const id = tr.getAttribute('data-id');
            const qty = Number(tr.querySelector(`[name="spot_qty[${id}]"]`).value || 1);
            const price = Number(tr.querySelector(`[name="spot_price[${id}]"]`).value || 0);
            tr.querySelector('.line-total').innerText = fmt(qty * price);
        },
        // on spot add/remove: discount -> package (auto) -> services
        afterChange: () => {
            refreshSpotPrices();
            if (initializing) return; // edit load: don't touch package/services yet
            renderPackageCards();
            refreshServices();
        }
    };

    const PACKAGE = {
        map: selected.packages,
        tableBodySel: '#selectedPackagesTable tbody',
        renderRow: (d) => `
            <td>
                <strong>${d.title}</strong>
                <div class="text-muted small">Up to ${d.persons} persons</div>
                <input type="hidden" name="packages[]" value="${d.id}">
            </td>
            <td class="text-end"><input type="number" class="form-control form-control-sm text-end" name="package_qty[${d.id}]" value="1" min="1" readonly></td>
            <td class="text-end"><input type="number" class="form-control form-control-sm text-end" name="package_price[${d.id}]" value="${money(d.price)}" readonly></td>
            <td class="text-end line-total">৳0.00</td>
            <td class="text-end"><span class="badge ${d.kind === 'auto' ? 'bg-success' : 'bg-primary'}">${d.kind === 'auto' ? 'Auto' : 'Upgrade'}</span></td>
        `,
        recalcRow: (tr) => {
            const id = tr.getAttribute('data-id');
            const qty = Number(tr.querySelector(`[name="package_qty[${id}]"]`).value || 1);
            const price = Number(tr.querySelector(`[name="package_price[${id}]"]`).value || 0);
            tr.querySelector('.line-total').innerText = fmt(qty * price);
        }
    };

    const SERVICE = {
        map: selected.services,
        tableBodySel: '#selectedServicesTable tbody',
        renderRow: (d) => `
            <td>
                <strong>${d.title}</strong>
                ${d.desc ? `<div class="text-muted small">${d.desc}</div>` : ``}
                <input type="hidden" name="services[]" value="${d.id}">
            </td>
            <td class="text-end"><input type="number" class="form-control form-control-sm text-end" name="service_qty[${d.id}]" value="1" min="1"></td>
            <td class="text-end"><input type="number" class="form-control form-control-sm text-end" name="service_price[${d.id}]" value="${money(d.price)}" min="0" step="0.01" ${d.editable ? '' : 'readonly'}></td>
            <td class="text-end line-total">৳0.00</td>
            <td class="text-end"><button type="button" class="btn btn-sm btn-light-danger remove-btn">Remove</button></td>
        `,
        applyPreset: (tr, p) => {
            const id = tr.getAttribute('data-id');
            if (p.qty) tr.querySelector(`[name="service_qty[${id}]"]`).value = p.qty;
            if (p.price !== undefined) tr.querySelector(`[name="service_price[${id}]"]`).value = money(p.price);
        },
        recalcRow: (tr) => {
            const id = tr.getAttribute('data-id');
            const qty = Number(tr.querySelector(`[name="service_qty[${id}]"]`).value || 1);
            const price = Number(tr.querySelector(`[name="service_price[${id}]"]`).value || 0);
            tr.querySelector('.line-total').innerText = fmt(qty * price);
        }
    };

    function spotDataFromMaster(id){
        const s = spotsData.find(x => String(x.id) === String(id));
        if (!s) return null;
        return {
            id: String(s.id),
            title: s.title,
            price: parseFloat(s.price), // base price (discount is applied separately)
            max_capacity: parseInt(s.max_capacity) || 0,
            min_capacity: parseInt(s.min_capacity) || 0
        };
    }

    /* ================= ADD / REMOVE TOGGLE HANDLERS ================= */
    document.querySelectorAll('.add-room').forEach(btn => {
        btn.addEventListener('click', () => {
            const row = btn.closest('.room-row');
            const id = String(row.dataset.id);
            if (selected.rooms.has(id)) {
                document.querySelector(`#selectedRoomsTable tbody tr[data-id="${id}"] .remove-btn`)?.click();
                toast('Room removed');
                return;
            }
            upsertSelectedRow(ROOM, {
                id: row.dataset.id, title: row.dataset.title, price: row.dataset.price,
                capacity: row.dataset.capacity, number: row.dataset.number
            });
            toast('Room added');
        });
    });

    document.querySelectorAll('.add-spot').forEach(btn => {
        btn.addEventListener('click', () => {
            const row = btn.closest('.spot-row');
            const id = String(row.dataset.id);
            if (selected.spots.has(id)) {
                document.querySelector(`#selectedSpotsTable tbody tr[data-id="${id}"] .remove-btn`)?.click();
                toast('Spot removed');
                return;
            }
            const d = spotDataFromMaster(id);
            if (d) upsertSelectedRow(SPOT, d);
            toast('Spot added');
        });
    });

    /* ================= DISCOUNT / TAX ================= */
    document.querySelector('[name="discount"]')?.addEventListener('input', updateSummary);
    document.querySelector('[name="tax"]')?.addEventListener('input', updateSummary);

    /* ================= STEP NAV (scroll spy + smooth scroll) ================= */
    const stepLinks = Array.from(document.querySelectorAll('.pf-step'));
    stepLinks.forEach(a => a.addEventListener('click', e => {
        e.preventDefault();
        document.querySelector(a.getAttribute('href'))?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }));
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(entries => {
            entries.forEach(en => {
                if (!en.isIntersecting) return;
                stepLinks.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + en.target.id));
            });
        }, { rootMargin: '-30% 0px -60% 0px' });
        document.querySelectorAll('.pf-card[id]').forEach(s => io.observe(s));
    }

    /* ================= EDIT MODE: LOAD EXISTING ITEMS ================= */
    const presetRooms    = @json($selectedRoomsJs);
    const presetSpots    = @json($selectedSpotsJs);
    const presetPackages = @json($selectedPackagesJs);
    const presetServices = @json($selectedServicesJs);

    // rooms (saved qty / nights / price)
    presetRooms.forEach(d => upsertSelectedRow(ROOM, d, { qty: d.qty, nights: d.nights, price: d.price }));

    // spots (base price from master, discount recalculated)
    presetSpots.forEach(d => {
        const m = spotDataFromMaster(d.id);
        if (m) upsertSelectedRow(SPOT, m, { qty: d.qty });
    });

    // package: was it the auto (minimum) one or a manual upgrade?
    if (selected.spots.size > 0) {
        const savedPkgId = presetPackages.length ? parseInt(presetPackages[0].id) : null;
        const autoPkg = getAutoPackage();
        if (savedPkgId && autoPkg && parseInt(autoPkg.id) === savedPkgId) {
            tickedPackage = { type: 'auto' };
        } else if (savedPkgId) {
            tickedPackage = { type: 'manual', id: savedPkgId };
        } else {
            tickedPackage = { type: 'auto' };
        }
        renderPackageCards();
    }

    // services currently linked to the selected spots
    const linkedKeys = new Set(getIncludedServices().map(s => String(s.id)));
    const savedKeys  = new Set(presetServices.map(d => String(d.id)));

    // linked services that were saved without (user removed them earlier) stay removed
    linkedKeys.forEach(k => { if (!savedKeys.has(k)) userRemovedServices.add(k); });

    // saved services (with saved qty / price)
    presetServices.forEach(d => {
        const s = allServices.find(x => String(x.id) === String(d.id));
        upsertSelectedRow(SERVICE, {
            id: d.id,
            title: d.title,
            price: d.price,
            desc: d.desc || '',
            editable: s ? parseInt(s.editable_status) === 1 : false
        }, { qty: d.qty, price: d.price });

        const key = String(d.id);
        if (linkedKeys.has(key)) autoServices.add(key);

        // keep a manually overridden price from being replaced by tier price later
        if (s && parseInt(s.editable_status) === 1 &&
            Math.abs(Number(d.price) - getServiceDynamicPrice(s)) > 0.001) {
            const tr = document.querySelector(`#selectedServicesTable tbody tr[data-id="${key}"]`);
            if (tr) tr.dataset.edited = '1';
        }
    });

    renderServiceList();
    initializing = false; // from now on the normal rules apply
    updateSummary();
})();
</script>
</x-default-layout>