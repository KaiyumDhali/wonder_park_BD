<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>{{ $r->number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2, h4 { text-align: center; margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        .grid th, .grid td { border: 1px solid #888; padding: 5px; }
        .grid th { background: #e9ecef; }
        .info td { padding: 3px 0; vertical-align: top; }
        .right { text-align: right; }
        .sign td { text-align: center; padding-top: 70px; width: 33%; }
        .line { border-top: 1px solid #000; display: inline-block; width: 140px; padding-top: 3px; }
    </style>
</head>
<body>
    <h2>Wonder Park &amp; Eco Resort</h2>
    <h4>REQUISITION FORM</h4>
    <table class="info">
        <tr><td><b>Requisition No:</b> {{ $r->number }}</td><td class="right"><b>Date:</b> {{ $r->created_at->format('d M Y') }}</td></tr>
        <tr><td><b>Name:</b> {{ $r->employee?->employee_name }} ({{ $r->employee?->employee_code }})</td><td class="right"><b>Required date:</b> {{ $r->required_date->format('d M Y') }}</td></tr>
        <tr><td><b>Department:</b> {{ $r->employee?->empDepartment?->department_name ?? '-' }}</td><td class="right"><b>Priority:</b> {{ ucfirst($r->priority) }}</td></tr>
        <tr><td><b>Designation:</b> {{ $r->employee?->empDesignation?->designation_name ?? '-' }}</td><td class="right"><b>Status:</b> {{ ucfirst($r->status) }}</td></tr>
    </table>
    <p><b>Subject:</b> {{ $r->subject }}</p>
    @if ($r->purpose)<p><b>Purpose:</b> {{ $r->purpose }}</p>@endif
    <table class="grid">
        <tr><th>SL</th><th>Item description</th><th>Qty</th><th>Unit</th><th>Rate</th><th>Amount</th></tr>
        @foreach ($items as $i)
            <tr><td>{{ $loop->iteration }}</td><td>{{ $i->item }}</td><td class="right">{{ $i->qty }}</td><td>{{ $i->unit }}</td><td class="right">{{ number_format($i->rate, 2) }}</td><td class="right">{{ number_format($i->amount, 2) }}</td></tr>
        @endforeach
        <tr><th colspan="5" class="right">Total</th><th class="right">{{ number_format($r->total, 2) }}</th></tr>
    </table>
    <table class="sign">
        <tr>
            <td><span class="line">Requested by</span><br>{{ $r->employee?->employee_name }}</td>
            <td><span class="line">Checked by</span></td>
            <td><span class="line">Approved by</span><br>@if ($r->status === 'approved'){{ $r->approver?->name }}<br>{{ $r->approved_at?->format('d M Y') }}@endif</td>
        </tr>
    </table>
</body>
</html>
