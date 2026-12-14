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
                  
                    <h6 class="">Present Report for The Date {{ $data['start_date'] }} to
                        {{ $data['end_date'] }} </h6>
                </td>
            </tr>
        </tbody>
    </table>

    @php
        // Department wise group; jei department-e kono record nai seta ashbei na
        $groupedAbsent = collect($absentSearch)->groupBy('department_name');
    @endphp

    <table class="table table-bordered table-sm pt-3">
        @if ($groupedAbsent->isNotEmpty())
            <thead class="bg-secondary text-white">
                <tr class="text-uppercase">
                    <th scope="col">Employee ID</th>
                    <th scope="col">Employee Name</th>
                    <th scope="col">Designation</th>
                    <th scope="col">Section</th>
                    <th scope="col">Line</th>
                    <th scope="col">Date</th>
                    <th class="min-w-50px"> IN Time</th>
                    <th class="min-w-50px"> OUT Time</th>
                    <th scope="col">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($groupedAbsent as $departmentName => $departmentRows)
                    <tr class="dept-row">
                        <th scope="row" colspan="9">
                            {{ $departmentName }} ({{ $departmentRows->count() }})
                        </th>
                    </tr>
                    @foreach ($departmentRows as $absent)
                        <tr>
                            <td>{{ $absent->employee_code }}</td>
                            <td>{{ $absent->employee_name }}</td>
                            <td>{{ $absent->designation_name }}</td>
                            <td>{{ $absent->section_name }}</td>
                            <td>{{ $absent->line_name }}</td>
                            <td>{{ $absent->_date }}</td>
                            <td>{{ $absent->InTime }}</td>
                            <td>{{ $absent->OutTime }}</td>
                            <td style="color: {{ $absent->remarks === 'absences' ? 'red' : ($absent->remarks === 'out_of_office' ? 'green' : '') }}">
                                {{ $absent->remarks === 'absences' ? 'Absent' : ($absent->remarks === 'out_of_office' ? 'Out Of Office' : '') }}
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        @else
            <tr class="text-center">
                <td colspan="9">No Statistics History Found !!!</td>
            </tr>
        @endif
    </table>

</body>

</html>