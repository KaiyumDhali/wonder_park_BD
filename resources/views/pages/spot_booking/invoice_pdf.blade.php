<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Invoice {{ $invoiceSummary['invoice'] }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <style>
        .double-underline {
            border-bottom: 4px double;
        }

        .page-break {
            page-break-before: always;
        }

        .page-header {
            display: block;
            position: fixed;
            top: 0;
            width: 100%;
            text-align: center;
            margin-top: -40px;
        }
    </style>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            margin: 0;
            color: #000;
            line-height: 1.3;
        }

        h2, h3, h4 {
            margin: 0 0 6px;
            font-weight: bold;
        }

        h2 { font-size: 16px; }
        h3 { font-size: 13px; }
        h4 { font-size: 12px; margin-top: 4px; margin-bottom: 3px; }

        th {
            background: #f2f2f2;
            font-weight: bold;
            font-size: 10.5px;
        }

        td {
            font-size: 10.5px;
        }

        .text-end { text-align: right; }
        .text-center { text-align: center; }

        /* ===== Data tables ===== */
        .tbl {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .tbl th,
        .tbl td {
            border: 1px solid #444;
            padding: 2px 6px;
        }

        .tbl th { background: #f2f2f2; }

        .no-border td {
            border: none;
            padding: 3px 4px;
        }

        /* ===== Summary box ===== */
        .summary-box {
            width: 45%;
            margin-left: auto;
            border: 1px solid #444;
            padding: 6px;
            padding-top: 10px;
        }

        .summary-box table {
            margin: 0;
        }

        .summary-box td {
            border: none;
            padding: 2px 4px;
            font-size: 10.5px;
        }

        .grand {
            font-size: 12px;
            font-weight: bold;
            border-top: 2px solid #000;
            padding-top: 4px;
        }

        .paid { color: #0a7d00; font-weight: bold; }
        .due  { color: #b00000; font-weight: bold; }

        /* ===== Pages ===== */
        .page {
            padding: 18px 25px;
            box-sizing: border-box;
        }

        .terms-page {
            padding: 18px 25px;
            page-break-before: always;
        }

        /* ===== Signature: sits just below each section ===== */
        .signature-inline {
            margin-top: 85px;
            page-break-inside: avoid;
        }

        .signature-inline table {
            width: 100%;
            border: none;
        }

        .signature-inline td {
            border: none;
            padding: 0;
            text-align: center;
            vertical-align: bottom;
        }

        .signature-line {
            border-top: 1px solid #000;
            width: 80%;
            margin: 45px auto 3px;
        }

        /* Summary + status + signature stay together */
        .keep-together {
            page-break-inside: avoid;
        }

        ul, ol {
            margin: 4px 0 0 16px;
            padding: 0;
            font-size: 10.5px;
        }

        li {
            margin-bottom: 4px;
        }
    </style>
</head>

<body style="font-size:12px">
    @include('pages.pdf.partials.header_pdf')

    <div class="text-center">
        <h5 class="pb-0 mb-0 pt-0 pdf_title">Zone Booking Invoice</h5>
    </div>

    <table class="no-border" style="width:100%;">
        <tr>
            <!-- LEFT SIDE -->
            <td style="width:50%; text-align:left; vertical-align:top;">
                <strong>Invoice No:</strong> {{ $invoiceSummary['invoice'] }}<br>
                <strong>Date:</strong>
                {{ \Carbon\Carbon::parse($invoiceSummary['date'])->format('d M Y') }}
            </td>

            <!-- RIGHT SIDE -->
            <td style="width:50%; text-align:right; vertical-align:top;">
                
                <strong>Customer:</strong> {{ $invoiceSummary['customer_name'] ?? 'N/A' }}<br>
                <strong>Mobile:</strong> {{ $invoiceSummary['customer_mobile'] ?? 'N/A' }}<br>
                <strong>Organaization:</strong> {{ $invoiceSummary['organization_name'] ?? 'N/A' }}
            </td>
        </tr>
    </table>


    <!-- ================= SPOT TABLE ================= -->
    <h4>Spot Details</h4>
    <table class="tbl">
        <thead>
            <tr>
                <th style="width:40%; text-align:left;">Spot</th>
                <th style="width:10%; text-align:center;">Qty</th>
                <th style="width:15%; text-align:right;">Price</th>
                <th style="width:15%; text-align:right;">Discount</th>
                <th style="width:20%; text-align:right;">Net Amount</th>
            </tr>
        </thead>

        @php
            $priceTotal = 0;
            $discountTotal = 0;
        @endphp

        <tbody>
            @foreach($bookings as $row)
                @if($row->spot_id)
                    @php
                        $price    = (float) $row->total_price;
                        $percent  = (float) ($row->spot_discount_percent ?? 0);
                        $discount = ($price * $percent) / 100;
                        $net      = $price - $discount;

                        $priceTotal    += $price;
                        $discountTotal += $discount;
                    @endphp
                    <tr>
                        <td>{{ $row->spot_title }}</td>
                        <td style="text-align:center;">1</td>
                        <td style="text-align:right;">{{ number_format($price, 2) }}</td>
                        <td style="text-align:right; color:#b02a37;">
                            -{{ number_format($discount, 2) }}
                            <small>({{ $percent }}%)</small>
                        </td>
                        <td style="text-align:right;">{{ number_format($net, 2) }}</td>
                    </tr>
                @endif
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <th colspan="2" style="text-align:right;">Total</th>
                <th style="text-align:right;">{{ number_format($priceTotal, 2) }}</th>
                <th style="text-align:right; color:#b02a37;">-{{ number_format($discountTotal, 2) }}</th>
                <th style="text-align:right;">{{ number_format($priceTotal - $discountTotal, 2) }}</th>
            </tr>
        </tfoot>
    </table>


    @php
        $hasPackage = $bookings->contains(function ($row) {
            return $row->package_name;
        });
    @endphp

    <!-- ================= ROOM TABLE ================= -->
    @if($roomBookings->count())
        <h4>Room Details</h4>
        <table class="tbl">
            <thead>
                <tr>
                    <!-- <th style="width:35%; text-align:left;">Room</th> -->
                    <th style="width:15%; text-align:center;">Room No</th>
                    <th style="width:15%; text-align:center;">Nights</th>
                    <th style="width:15%; text-align:right;">Price/Night</th>
                    <th style="width:20%; text-align:right;">Total</th>
                </tr>
            </thead>

            @php $roomPriceTotal = 0; @endphp

            <tbody>
                @foreach($roomBookings as $room)
                    @php $roomPriceTotal += $room->total_amount; @endphp
                    <tr>
                        <!-- <td>{{ $room->room_name }}</td> -->
                        <td style="text-align:center;">{{ $room->room_number }}</td>
                        <td style="text-align:center;">{{ $room->total_days ?? 1 }}</td>
                        <td style="text-align:right;">{{ number_format($room->price_per_night, 2) }}</td>
                        <td style="text-align:right;">{{ number_format($room->total_amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="3" style="text-align:right;">Total</th>
                    <th style="text-align:right;">{{ number_format($roomPriceTotal, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    @endif

    <!-- ================= PACKAGE TABLE ================= -->
    @if($hasPackage)
        <h4>Guest Package Details</h4>
        <table class="tbl">
            <thead>
                <tr>
                    <th style="width:50%; text-align:left;">Package</th>
                    <th style="width:15%; text-align:center;">Persons</th>
                    <th style="width:15%; text-align:right;">Price</th>
                    <th style="width:20%; text-align:right;">Total</th>
                </tr>
            </thead>

            @php $packagePriceTotal = 0; @endphp

            <tbody>
                @foreach ($bookings as $row)
                    @if($row->package_name)
                        @php $packagePriceTotal += $row->package_price; @endphp
                        <tr>
                            <td>{{ $row->package_name }}</td>
                            <td style="text-align:center;">{{ $row->package_persons }}</td>
                            <td style="text-align:right;">{{ number_format($row->package_price, 2) }}</td>
                            <td style="text-align:right;">{{ number_format($row->total_price, 2) }}</td>
                        </tr>
                    @endif
                @endforeach
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="2" class="text-end">Total</th>
                    <th class="text-end">{{ number_format($packagePriceTotal, 2) }}</th>
                    <th class="text-end text-primary">{{ number_format($invoiceSummary['package_total'], 2) }}</th>
                </tr>
            </tfoot>
        </table>
    @endif

    <!-- ================= SERVICES TABLE ================= -->
    @if($services->count())
        <h4>Additional Services</h4>
        <table class="tbl">
            <thead>
                <tr>
                    <th style="width:50%; text-align:left;">Service</th>
                    <th style="width:15%; text-align:center;">Qty</th>
                    <th style="width:15%; text-align:right;">Price</th>
                    <th style="width:20%; text-align:right;">Total</th>
                </tr>
            </thead>

            @php $ServicePriceTotal = 0; @endphp

            <tbody>
                @foreach ($services as $service)
                    @php $ServicePriceTotal += $service->price; @endphp
                    <tr>
                        <td>{{ $service->service_title }}</td>
                        <td style="text-align:center;">{{ $service->quantity }}</td>
                        <td style="text-align:right;">{{ number_format($service->price, 2) }}</td>
                        <td style="text-align:right;">{{ number_format($service->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="2" class="text-end">Total</th>
                    <th class="text-end">{{ number_format($ServicePriceTotal, 2) }}</th>
                    <th class="text-end text-primary">{{ number_format($invoiceSummary['service_total'], 2) }}</th>
                </tr>
            </tfoot>
        </table>
    @endif


    <!-- ================= SUMMARY BOX ================= -->
    <div class="keep-together">
    <div class="summary-box" style="margin-top:6px; text-align:right;">
        <table class="no-border" style="width:100%;">
            <tr>
                <td class="text-end">Sub Total</td>
                <td class="text-end text-primary">
                    {{ number_format($invoiceSummary['sub_total'], 2) }}
                </td>
            </tr>

            <tr>
                <td class="text-end">Discount</td>
                <td class="text-end">
                    -{{ number_format($discountAmount = $invoiceSummary['discount_percent'] * $invoiceSummary['sub_total'] / 100, 2) }}
                </td>
            </tr>

            <tr>
                <td class="text-end">After Discount</td>
                <td class="text-end">
                    {{ number_format($afterdiscountAmount = $invoiceSummary['sub_total'] - $invoiceSummary['discount_percent'] * $invoiceSummary['sub_total'] / 100, 2) }}
                </td>
            </tr>

            <tr>
                <td class="text-end">Invoice Adjustment Discount</td>
                <td class="text-end">
                    -{{ number_format($invoiceSummary['invoice_adjustment_discount'], 2) }}
                </td>
            </tr>

            <tr>
                <td colspan="2" style="padding:4px 0;">
                    <div style="width:65%; margin-left:auto; border-top:1px solid #000;"></div>
                </td>
            </tr>

            <tr>
    <td class="text-end">
        Net Total<br>
        <small style="font-size:9px; color:#555;">(Including 15% VAT)</small>
    </td>
    <td class="text-end" style="vertical-align:top;">
        {{ number_format($invoiceSummary['net_total'], 2) }}
    </td>
</tr>

            <tr>
                <td class="text-end paid">Received</td>
                <td class="text-end paid">{{ number_format($invoiceSummary['received_amount'], 2) }}</td>
            </tr>

            <!-- BORDER BETWEEN RECEIVED & DUE -->
            <tr>
                <td colspan="2" style="padding:4px 0;">
                    <div style="width:100%; margin-left:auto; border-top:2px solid #000;"></div>
                </td>
            </tr>

            <tr>
                <td class="text-end due">Due Amount</td>
                <td class="text-end due">{{ number_format($invoiceSummary['due_amount'], 2) }}</td>
            </tr>
        </table>
    </div>

    <p class="text-end" style="margin-top:6px; margin-bottom:0;">
        Status:
        @if ($invoiceSummary['due_amount'] == 0)
            <span class="paid">PAID</span>
        @else
            <span class="due">PARTIALLY PAID</span>
        @endif
    </p>


    <div class="signature-inline">
        <table>
            <tr>
                <td width="50%">
                    <div class="signature-line"></div>
                    Customer Signature With Date
                </td>
                <td width="50%">
                    <div class="signature-line"></div>
                    Manager Signature With Date
                </td>
            </tr>
        </table>
    </div>
    </div><!-- /keep-together -->


    <!-- ================= PAGE 2 : FACILITIES + SIGNATURE ================= -->
    @if($allFacilities->count())
        <div class="terms-page">
            <h4 style="border-bottom:1px solid #000; padding-bottom:5px;">Included Facilities</h4>
            <ul>
                @foreach($allFacilities as $fac)
                    <li>{{ $fac }}</li>
                @endforeach
            </ul>

            <div class="signature-inline">
                <table>
                    <tr>
                        <td width="50%">
                            <div class="signature-line"></div>
                            Customer Signature With Date
                        </td>
                        <td width="50%">
                            <div class="signature-line"></div>
                            Manager Signature With Date
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    @endif


    <!-- ================= PAGE 3 : TERMS + SIGNATURE ================= -->
    @if ($terms->count())
        <div class="terms-page">
            <h4 style="border-bottom:1px solid #000; padding-bottom:5px;">Terms &amp; Conditions</h4>
            <ol style="font-size:12px;">
                @foreach ($terms as $term)
                    <li style="margin-bottom:6px;">
                        <strong>{{ $term->term_title }}</strong><br>
                        {{ $term->term_description }}
                    </li>
                @endforeach
            </ol>

            <div class="signature-inline">
                <table>
                    <tr>
                        <td width="50%">
                            <div class="signature-line"></div>
                            Customer Signature With Date
                        </td>
                        <td width="50%">
                            <div class="signature-line"></div>
                            Manager Signature With Date
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    @endif

</body>
</html>