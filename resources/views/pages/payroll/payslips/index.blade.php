<x-default-layout>
    <style>
        .table> :not(caption)>*>* {
            padding: 0.3rem !important;
        }
    </style>

    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h3>Payslip</h3>
            </div>
        </div>
    </div>

    <div class="col-xl-12 py-3">
        <div class="card">
            <div class="card-body py-4">
                <div class="row align-items-end">
                    <div class="col-md-2">
                        <label class="form-label fs-6 fw-semibold required">Select Month</label>
                        <input type="month" id="payslip_month" class="form-control form-control-sm"
                            value="{{ date('Y-m') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fs-6 fw-semibold">Company</label>
                        <select id="payslip_branch" class="form-select form-select-sm">
                            <option value="0">All Company</option>
                            @foreach ($allEmpBranch as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fs-6 fw-semibold">Search</label>
                        <input type="text" id="payslip_search" class="form-control form-control-sm"
                            placeholder="Employee code / name">
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="button" id="payslip_search_btn" class="btn btn-sm btn-primary">Show</button>
                        <a href="#" target="_blank" id="payslip_all_pdf"
                            class="btn btn-sm btn-light-primary d-none">All Payslips (PDF)</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-12 py-3">
        <div class="card card-flush">
            <div class="card-body py-3">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-6 gy-5 mb-0">
                        <thead>
                            <tr class="text-start fs-6 text-uppercase gs-0">
                                <th>Code</th>
                                <th>Employee Name</th>
                                <th class="text-end">Basic</th>
                                <th class="text-end">Income</th>
                                <th class="text-end">Deduction</th>
                                <th class="text-end">Net Payable</th>
                                <th class="text-center">Present</th>
                                <th class="text-center">Absent</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700" id="payslip_rows"></tbody>
                    </table>
                </div>
                <div class="text-center text-muted py-3" id="payslip_msg"></div>
            </div>
        </div>
    </div>

   
</x-default-layout>


 <script>
        (function() {
            const listUrl = "{{ route('payslips_list', ['month' => ':m', 'branch' => ':b']) }}";
            const monthPdfUrl = "{{ route('payslips_month_pdf', ['month' => ':m', 'branch' => ':b']) }}";
            const pdfUrl = "{{ route('payslips_pdf', ['monthlySalary' => ':id']) }}";
            let allRows = [];

            const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [c]));
            const fmt = v => (parseFloat(v) || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            function render() {
                const q = $('#payslip_search').val().trim().toLowerCase();
                const rows = allRows.filter(r => !q ||
                    String(r.employee_code).toLowerCase().includes(q) ||
                    String(r.employee_name).toLowerCase().includes(q));

                $('#payslip_rows').html(rows.map(r => `
                    <tr>
                        <td>${esc(r.employee_code)}</td>
                        <td>${esc(r.employee_name)}</td>
                        <td class="text-end">${fmt(r.basic_salary)}</td>
                        <td class="text-end">${fmt(r.income)}</td>
                        <td class="text-end">${fmt(r.deduction)}</td>
                        <td class="text-end"><b>${fmt(r.net_payble)}</b></td>
                        <td class="text-center">${esc(r.present_days)}</td>
                        <td class="text-center">${esc(r.absent_days)}</td>
                        <td><span class="badge badge-light-${r.status == 1 ? 'success' : 'warning'}">${r.status == 1 ? 'Approved' : 'Pending'}</span></td>
                        <td><a target="_blank" class="btn btn-sm btn-warning px-3 py-1"
                               href="${pdfUrl.replace(':id', r.id)}">Payslip</a></td>
                    </tr>`).join(''));

                $('#payslip_msg').text(rows.length ? '' : 'No payslip found. Generate the salary sheet for this month first.');
            }

            function load() {
                const month = $('#payslip_month').val();
                const branch = $('#payslip_branch').val() || 0;
                if (!month) {
                    $('#payslip_msg').text('Please select a month');
                    return;
                }
                $.getJSON(listUrl.replace(':m', month).replace(':b', branch), function(data) {
                    allRows = data || [];
                    $('#payslip_all_pdf')
                        .attr('href', monthPdfUrl.replace(':m', month).replace(':b', branch))
                        .toggleClass('d-none', allRows.length === 0);
                    render();
                }).fail(function() {
                    allRows = [];
                    $('#payslip_rows').empty();
                    $('#payslip_all_pdf').addClass('d-none');
                    $('#payslip_msg').text('Could not load payslips.');
                });
            }

            $('#payslip_search_btn').on('click', load);
            $('#payslip_month, #payslip_branch').on('change', load);
            $('#payslip_search').on('input', render);
            load();
        })();
    </script>