<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Attendance Summary - {{ $period }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; }
        h2, h4, p { text-align: center; margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 3px 4px; text-align: center; }
        th { background: #e9ecef; }
        tr { page-break-inside: avoid; }
        .left { text-align: left; }
    </style>
</head>
<body>
    <h2>Wonder Park &amp; Eco Resort</h2>
    <h4>Attendance Summary Report - {{ $period }}</h4>
    @if ($from->lte($to))
        <p>{{ $from->format('d M Y') }} to {{ $to->format('d M Y') }}</p>
    @endif

    <table>
        <thead><tr>
            <th>Rank</th><th class="left">Employee</th><th class="left">Department</th><th>Working</th><th>Present</th><th>Absent</th>
            <th>Late</th><th>Leave</th><th>Holiday</th><th>Weekend</th><th>Night Off</th><th>Extra</th><th>Attendance %</th>
        </tr></thead>
        <tbody>
            @forelse ($rows as $r)
                <tr>
                    <td>{{ $r['rank'] ?? '-' }}</td>
                    <td class="left">{{ $r['code'] }} - {{ $r['name'] }}</td>
                    <td class="left">{{ $r['department'] }}</td>
                    <td>{{ $r['working'] }}</td><td>{{ $r['present'] }}</td><td>{{ $r['absent'] }}</td>
                    <td>{{ $r['late'] }}</td><td>{{ $r['leave'] }}</td><td>{{ $r['holiday'] }}</td>
                    <td>{{ $r['weekend'] }}</td><td>{{ $r['night_off'] }}</td><td>{{ $r['extra'] }}</td>
                    <td><b>{{ $r['ratio'] === null ? '-' : number_format($r['ratio'], 2) . '%' }}</b></td>
                </tr>
            @empty
                <tr><td colspan="13">No data found</td></tr>
            @endforelse
        </tbody>
    </table>

    @if ($type === 'yearly' && $rows)
        <h4 style="margin-top: 14px">Month wise attendance %</h4>
        <table>
            <thead><tr><th class="left">Employee</th>
                @foreach (range(1, 12) as $m) <th>{{ date('M', mktime(0, 0, 0, $m, 1)) }}</th> @endforeach
            </tr></thead>
            <tbody>
                @foreach ($rows as $r)
                    <tr><td class="left">{{ $r['name'] }}</td>
                        @foreach (range(1, 12) as $m) <td>{{ $r['months'][sprintf('%d-%02d', $year, $m)] ?? '-' }}</td> @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
