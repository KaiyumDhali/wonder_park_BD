<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Perfume PLC.</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> --}}


    <style>
        @page {
            size: a4 landscape;
        }

        .title_head {
            /* padding-right: 30% !important; */
        }

        /* Report-friendly colors (print / PDF safe) */
        .report-head th {
            background-color: #343a40;   /* dark gray */
            color: #ffffff;
        }

        .dept-row th {
            background-color: #e9ecef;   /* light gray */
            color: #212529;
            border-top: 2px solid #343a40;
            text-align: left;
            padding-left: 8px;
            text-transform: uppercase;
        }
    </style>
</head>

<body style="font-size:10px">
    @include('pages.pdf.partials.header_pdf')
    <table class="table table-borderless table-sm m-0">
        <tbody class="text-center">
            <tr>

                <td>

                    <h6 class="">Attendance Report for The Date {{ $data['start_date'] }} to
                        {{ $data['end_date'] }} </h6>
                </td>
            </tr>
        </tbody>
    </table>

    @php
        // Department wise group; jei department-e kono record nai seta ashbei na
        $groupedAttendances = collect($dailyAttendances)->groupBy('department_name');
    @endphp

    <table class="table table-bordered table-sm pt-3">
        @if ($groupedAttendances->isNotEmpty())
            <thead class="text-white  bg-secondary">
                <tr class="text-uppercase">
                    <th scope="col">Employee ID</th>
                    <th scope="col">Employee Name</th>
                    <th scope="col">Department</th>
                    <th scope="col">Designation</th>
                    <th scope="col">Date</th>
                    <th scope="col">Day</th>
                    <th scope="col">Time In</th>
                    <th scope="col">Time Out</th>
                    <th class="min-w-130px">Time ( <span style="color:#ff6b6b">Late</span> / <span>Early</span> )</th>
                    <th scope="col">Work Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($groupedAttendances as $departmentName => $departmentRows)
                    <tr class="dept-row">
                        <th scope="row" colspan="10">
                            {{ $departmentName }} ({{ $departmentRows->count() }})
                        </th>
                    </tr>
                    @foreach ($departmentRows as $dailyAttendance)
                        <?php
                        if ($dailyAttendance->LateTime == null) {
                            $lateTimeInSeconds = $dailyAttendance->LateTime;
                        } else {
                            $lateTimeInSeconds = strtotime($dailyAttendance->LateTime) - strtotime('00:00:00');
                        }
                        ?>
                        <tr>
                            <td>{{ $dailyAttendance->ID }}</td>
                            <td>{{ $dailyAttendance->EmployeeName }}</td>
                            <td>{{ $dailyAttendance->department_name }}</td>
                            <td>{{ $dailyAttendance->designation_name }}</td>
                            <td>{{ $dailyAttendance->_date }}</td>
                            <td>{{ $dailyAttendance->Day }}</td>
                            <td style="color: {{ $dailyAttendance->InTime === 'Absent' ? 'red' : ($dailyAttendance->InTime === 'Out Of Office' ? 'green' : '') }}">
                                {{ $dailyAttendance->InTime }}
                            </td>
                            <td>{{ $dailyAttendance->OutTime }}</td>
                            <td style="color: {{ $lateTimeInSeconds < 0 ? 'red' : 'green' }}">
                                {{ $dailyAttendance->LateTime }}
                            </td>
                            <td>{{ $dailyAttendance->WorkTime }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>

        @else
            <tr class="text-center">
                <td colspan="10">No Statistics History Found !!!</td>
            </tr>
        @endif
    </table>

</body>

</html>