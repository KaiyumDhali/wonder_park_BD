<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{$data['company_name']}}</title>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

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

    @php
        // Department wise group; jei department-e employee nai seta ashbei na
        $groupedEmployees = collect($employeesSearch)->groupBy('department_name');
    @endphp

    <table class="table table-bordered table-sm pt-3 ">
        @if ($groupedEmployees->isNotEmpty())
            <thead class="bg-secondary">
                <tr class="text-uppercase text-white">
                    <th scope="col">Code</th>
                    <th scope="col">Employee Name</th>
                    <th scope="col">Employee Type </th>
                    <th scope="col">Department</th>
                    <th scope="col">Section</th>
                    <th scope="col">Line</th>
                    <th scope="col">Designation</th>
                    <th scope="col">Salary Section</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($groupedEmployees as $departmentName => $departmentEmployees)
                    <tr class="dept-row">
                        <th scope="row" colspan="8">
                            {{ $departmentName }} ({{ $departmentEmployees->count() }})
                        </th>
                    </tr>
                    @foreach ($departmentEmployees as $employee)
                        <tr>
                            <td>{{ $employee->employee_code }}</td>
                            <td>{{ $employee->employee_name }}</td>
                            <td>{{ $employee->type_name }}</td>
                            <td>{{ $employee->department_name }}</td>
                            <td>{{ $employee->section_name }}</td>
                            <td>{{ $employee->line_name }}</td>
                            <td>{{ $employee->designation_name }}</td>
                            <td>{{ $employee->salary_section_name }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        @else
            <tr class="text-center">
                <td colspan="8">No Statistics History Found !!!</td>
            </tr>
        @endif
    </table>

</body>

</html>