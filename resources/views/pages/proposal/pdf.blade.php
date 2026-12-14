@php
    $allFacilities = collect($facilities ?? [])->merge($spotFacilities ?? []);
    $customer = $proposal->customer;

    // Section totals: controller theke ashle seta use hobe, na ashle line_total theke calculate hobe
    $roomsTotal    = $roomsTotal    ?? $rooms->sum('line_total');
    $spotsTotal    = $spotsTotal    ?? $spots->sum('line_total');
    $packagesTotal = $packagesTotal ?? $packages->sum('line_total');
    $servicesTotal = $servicesTotal ?? $services->sum('line_total');

    $subtotal = $proposal->subtotal ?? ($roomsTotal + $spotsTotal + $packagesTotal + $servicesTotal);
    $discount = $proposal->discount ?? 0;
    $tax      = $proposal->tax ?? 0;
    $total    = $proposal->total ?? ($subtotal - $discount + $tax);
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Proposal</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color:#111; }
        .page { padding: 18px; }

        /* Header */
        .header { width: 100%; border-bottom: 2px solid #222; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 18px; font-weight: 700; }
        .brand-sub { font-size: 11px; color:#666; margin-top: 2px; }
        .meta { font-size: 11px; color:#444; }
        .meta strong { color:#111; }

        /* Sections */
        h2 { margin: 0; font-size: 18px; }
        h3 { margin: 0 0 6px 0; font-size: 14px; }
        .section { margin-top: 14px; }
        .muted { color: #666; }
        .pre { white-space: pre-wrap; line-height: 1.5; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; vertical-align: top; }
        th { background: #f2f2f2; font-weight: 700; font-size: 11px; }
        td { font-size: 11px; }
        .right { text-align: right; }
        .nowrap { white-space: nowrap; }

        /* Section total row */
        .section-total td { background: #f7f7f7; font-weight: 700; border-top: 2px solid #999; }

        /* Summary box */
        .summary { width: 55%; margin-left: auto; margin-top: 8px; border: 1px solid #ddd; }
        .summary td { border: none; border-bottom: 1px solid #eee; padding: 7px 10px; font-size: 12px; }
        .summary tr:last-child td { border-bottom: none; }
        .summary .lbl { text-align: left; color:#444; }
        .summary .amt { text-align: right; white-space: nowrap; font-weight: 700; }
        .summary .sub td { border-top: 1px solid #999; background: #fafafa; }
        .summary .grand td { background: #222; color: #fff; font-size: 14px; font-weight: 700; padding: 10px; }

        /* Lists */
        ul { margin: 6px 0 0 16px; padding: 0; }
        li { margin: 3px 0; }

        /* ===== Page break control (dompdf) ===== */
        tr { page-break-inside: avoid; }                 /* row majhkhane kete jabe na */
        thead { display: table-header-group; }           /* notun page e table header repeat */
        h3 { page-break-after: avoid; }                  /* heading ekla page er shesh e porbe na */
        .keep-together { page-break-inside: avoid; }     /* ei block ta bhenge duto page e jabe na */
        .pre-line { line-height: 1.5; margin: 0 0 4px 0; }

        /* Footer signature */
        .sign { margin-top: 22px; }
        .sign td { border: none; padding: 10px 0; }
        .line { border-top: 1px solid #111; width: 75%; margin-top: 30px; }
    </style>
</head>
<body>
<div class="page">

    {{-- ===== Header ===== --}}
    <div class="header">
        <table style="border:none;">
            <tr>
                <td style="border:none; width:60%;">
                    <div class="brand">{{ $company?->company_name ?? config('app.name') }}</div>
                    <div class="brand-sub">
                        Address: {{ $company?->company_address ?? 'N/A' }} •
                        Phone: {{ $company?->company_phone ?? 'N/A' }} •
                        Email: {{ $company?->company_email ?? 'N/A' }}
                    </div>
                </td>
                <td style="border:none; width:40%;" class="meta right">
                    <div style="margin-top:6px;">
                        <strong>Proposal ID:</strong> #{{ $proposal->proposal_number }}<br>
                        <strong>Date:</strong> {{ $proposal->created_at->format('d M Y') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ===== Title + Client ===== --}}
    <table style="border:none;">
        <tr>
            <td style="border:none; width:60%;">
                <h2>{{ $proposal->proposal_title ?? 'Service Proposal' }}</h2>
                <div class="muted" style="margin-top:4px;">
                    Prepared for: <strong>{{ $customer?->customer_name ?? 'N/A' }}</strong><br>
                    @php
                        $cEmail = $customer?->customer_email ?? $proposal->client_email;
                        $cPhone = $customer?->customer_mobile ?? $proposal->client_phone;
                        $cAddr  = $customer?->customer_address ?? null;
                    @endphp
                    @if($cEmail) Email: {{ $cEmail }}<br>@endif
                    @if($cPhone) Phone: {{ $cPhone }}<br>@endif
                    @if($cAddr) Address: {{ $cAddr }}<br>@endif
                </div>
            </td>
            <td style="border:none; width:40%;" class="right"></td>
        </tr>
    </table>

    {{-- ===== Introduction ===== --}}
    @if($proposal->intro_text)
        <div class="section">
            <h3>Introduction</h3>
            <div class="pre">{{ $proposal->intro_text }}</div>
        </div>
    @endif

    {{-- ===== Scope ===== --}}
    <div class="section">
        <h3>Scope of Offer</h3>
        <div class="muted">The following items are included in this proposal based on your selection.</div>

        <ul>
            @if($rooms->count()) <li><strong>Rooms:</strong> {{ $rooms->count() }} item(s)</li> @endif
            @if($spots->count()) <li><strong>Spots:</strong> {{ $spots->count() }} item(s)</li> @endif
            @if($packages->count()) <li><strong>Packages:</strong> {{ $packages->count() }} item(s)</li> @endif
            @if($services->count()) <li><strong>Additional Services:</strong> {{ $services->count() }} item(s)</li> @endif
        </ul>
    </div>

    {{-- ===== Rooms Table ===== --}}
    @if($rooms->count())
        <div class="section">
            <h3>Rooms</h3>
            <table>
                <thead>
                <tr>
                    <th>Item</th>
                    <th class="right nowrap">Qty</th>
                    <th class="right nowrap">Nights</th>
                    <th class="right nowrap">Unit Price</th>
                    <th class="right nowrap">Total</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rooms as $it)
                    <tr>
                        <td><strong>Room No: {{ $it->room->room_number ?? ($it->title ?? 'N/A') }}</strong></td>
                        <td class="right">{{ $it->quantity }}</td>
                        <td class="right">{{ $it->nights }}</td>
                        <td class="right">{{ number_format($it->unit_price, 2) }}</td>
                        <td class="right">{{ number_format($it->line_total, 2) }}</td>
                    </tr>
                @endforeach
                <tr class="section-total">
                    <td colspan="4" class="right">Rooms Total</td>
                    <td class="right nowrap">{{ number_format($roomsTotal, 2) }}</td>
                </tr>
                </tbody>
            </table>
        </div>
    @endif

    {{-- ===== Spots Table ===== --}}
    @if($spots->count())
        <div class="section">
            <h3>Spots</h3>
            <table>
                <thead>
                <tr>
                    <th>Item</th>
                    <th class="right nowrap">Qty</th>
                    <th class="right nowrap">Unit Price</th>
                    <th class="right nowrap">Total</th>
                </tr>
                </thead>
                <tbody>
                @foreach($spots as $it)
                    <tr>
                        <td>
                            <strong>{{ $it->title }}</strong>
                            @php
                                $desc = $it->description ?? '';
                                $looksLikeHtml = $desc !== strip_tags($desc);
                            @endphp
                            @if($desc)
                                <div class="muted">
                                    @if($looksLikeHtml)
                                        {!! $desc !!}
                                    @else
                                        {!! nl2br(e($desc)) !!}
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="right">{{ $it->quantity }}</td>
                        <td class="right">{{ number_format($it->unit_price, 2) }}</td>
                        <td class="right">{{ number_format($it->line_total, 2) }}</td>
                    </tr>
                @endforeach
                <tr class="section-total">
                    <td colspan="3" class="right">Spots Total</td>
                    <td class="right nowrap">{{ number_format($spotsTotal, 2) }}</td>
                </tr>
                </tbody>
            </table>
        </div>
    @endif

    {{-- ===== Packages Table ===== --}}
    @if($packages->count())
        <div class="section">
            <h3>Packages</h3>
            <table>
                <thead>
                <tr>
                    <th>Item</th>
                    <th class="right nowrap">Qty</th>
                    <th class="right nowrap">Unit Price</th>
                    <th class="right nowrap">Total</th>
                </tr>
                </thead>
                <tbody>
                @foreach($packages as $it)
                    <tr>
                        <td>
                            <strong>{{ $it->title }}</strong>
                            @if($it->description)<div class="muted">{{ $it->description }}</div>@endif
                        </td>
                        <td class="right">{{ $it->quantity }}</td>
                        <td class="right">{{ number_format($it->unit_price, 2) }}</td>
                        <td class="right">{{ number_format($it->line_total, 2) }}</td>
                    </tr>
                @endforeach
                <tr class="section-total">
                    <td colspan="3" class="right">Packages Total</td>
                    <td class="right nowrap">{{ number_format($packagesTotal, 2) }}</td>
                </tr>
                </tbody>
            </table>
        </div>
    @endif

    {{-- ===== Services Table ===== --}}
    @if($services->count())
        <div class="section">
            <h3>Additional Services</h3>
            <table>
                <thead>
                <tr>
                    <th>Item</th>
                    <th class="right nowrap">Qty</th>
                    <th class="right nowrap">Unit Price</th>
                    <th class="right nowrap">Total</th>
                </tr>
                </thead>
                <tbody>
                @foreach($services as $it)
                    <tr>
                        <td>
                            <strong>{{ $it->title }}</strong>
                            @if($it->description)<div class="muted">{{ $it->description }}</div>@endif
                        </td>
                        <td class="right">{{ $it->quantity }}</td>
                        <td class="right">{{ number_format($it->unit_price, 2) }}</td>
                        <td class="right">{{ number_format($it->line_total, 2) }}</td>
                    </tr>
                @endforeach
                <tr class="section-total">
                    <td colspan="3" class="right">Additional Services Total</td>
                    <td class="right nowrap">{{ number_format($servicesTotal, 2) }}</td>
                </tr>
                </tbody>
            </table>
        </div>
    @endif

    {{-- ===== Facilities ===== --}}
    @if($allFacilities->count())
        <div class="section">
            <h3>Facilities Included</h3>
            <ul>
                @foreach($allFacilities as $it)
                    <li>
                        {{ $it->title ?? '' }}
                        @if(($it->item_type ?? null) === 'spot_facility' && !empty($it->description))
                            <small class="muted">({{ $it->description }})</small>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ===== Pricing Summary ===== --}}
    <div class="section">
        <h3>Pricing Summary (BDT)</h3>

        <table class="summary">
            @if($roomsTotal > 0)
                <tr><td class="lbl">Rooms Total</td><td class="amt">{{ number_format($roomsTotal, 2) }}</td></tr>
            @endif
            @if($spotsTotal > 0)
                <tr><td class="lbl">Spots Total</td><td class="amt">{{ number_format($spotsTotal, 2) }}</td></tr>
            @endif
            @if($packagesTotal > 0)
                <tr><td class="lbl">Packages Total</td><td class="amt">{{ number_format($packagesTotal, 2) }}</td></tr>
            @endif
            @if($servicesTotal > 0)
                <tr><td class="lbl">Additional Services Total</td><td class="amt">{{ number_format($servicesTotal, 2) }}</td></tr>
            @endif

            <tr class="sub">
                <td class="lbl"><strong>Subtotal</strong></td>
                <td class="amt">{{ number_format($subtotal, 2) }}</td>
            </tr>

            <tr>
                <td class="lbl">Discount</td>
                <td class="amt">- {{ number_format($discount, 2) }}</td>
            </tr>

            <tr>
                 <td class="text-end">
        <small style="font-size:11px; color:#555;">(Including 15% VAT)</small>
    </td>
    <td class="amt"></td>
            </tr>

            <tr class="grand">
                <td class="lbl" style="color:#fff;">Total Payable</td>
                <td class="amt">{{ number_format($total, 2) }}</td>
            </tr>
        </table>

        <div class="muted" style="margin-top:6px;">
            * Prices are subject to availability and may change based on final confirmation.
        </div>
    </div>

    {{-- ===== Terms / Notes / Signatures =====
         Signature kokhono ekla last page e jabe na: shesh content (Notes, ba Terms er shesh line)
         signature er sathe ek-i .keep-together block e thake. --}}
    @php
        $termsLines = filled($proposal->terms_text)
            ? array_values(array_filter(preg_split('/\r\n|\r|\n/', $proposal->terms_text), fn($l) => trim($l) !== ''))
            : [];
        $hasNotes = filled($proposal->notes_text);

        $termsHead = $termsLines;      // signature er block er baire thakbe
        $termsTail = [];               // signature er sathe thakbe
        $termsTailWithHeading = false;

        if (!$hasNotes && count($termsLines)) {
            if (count($termsLines) >= 2) {
                $termsTail = [array_pop($termsHead)];
            } else {
                $termsHead = [];
                $termsTail = $termsLines;
                $termsTailWithHeading = true;
            }
        }
    @endphp

    @if(count($termsHead))
        <div class="section">
            <h3>Terms &amp; Conditions</h3>
            @foreach($termsHead as $line)
                <div class="pre-line">{{ $line }}</div>
            @endforeach
        </div>
    @endif

    <div class="keep-together section">

        @if($termsTailWithHeading)
            <h3>Terms &amp; Conditions</h3>
        @endif
        @foreach($termsTail as $line)
            <div class="pre-line">{{ $line }}</div>
        @endforeach

        @if($hasNotes)
            <h3>Notes</h3>
            <div class="pre">{{ $proposal->notes_text }}</div>
        @endif

        {{-- Signatures --}}
        <div class="sign">
            <table style="border:none; width:100%;">
                <tr>
                    <td style="border:none; width:50%;">
                        <div class="line"></div>
                        Authorized Signature
                    </td>
                    <td style="border:none; width:50%; text-align:right;">
                        <div class="line" style="margin-left:auto;"></div>
                        Client Signature
                    </td>
                </tr>
            </table>
        </div>
    </div>

</div>
</body>
</html>