<x-default-layout>
    <style>
        .table> :not(caption)>*>* { padding: 0.3rem !important; }
    </style>

    <div class="col-xl-12 py-10">
        <div class="card card-flush h-lg-100">
            <div class="card-header pt-7">
                <div class="card-title"><h3>Employee Performance Add</h3></div>
            </div>
            <div class="card-body pt-5">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form id="performanceForm" method="POST" action="{{ route('employee_performance.store') }}">
                    @csrf
                    <div class="row mb-5">
                        <div class="col-md-3">
                            <label class="fs-6 fw-semibold form-label mt-0"><span class="required">Select Employee Branch</span></label>
                            <select id="changeBranch" name="branch_id" class="form-select form-select-sm" required>
                                <option value="" selected disabled>Select Employee Branch</option>
                                @foreach ($allEmpBranch as $key => $value)
                                    <option value="{{ $key }}" @selected(old('branch_id') == $key)>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fs-6 fw-semibold form-label mt-0"><span class="required">Select Employee</span></label>
                            <select id="selectEmployee" name="employee_id" class="form-select form-select-sm" required>
                                <option value="" selected disabled>Select Employee</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fs-6 fw-semibold form-label mt-0"><span class="required">Month</span></label>
                            <input type="month" id="performanceMonth" name="performance_month"
                                class="form-control form-control-sm" value="{{ old('performance_month', now()->format('Y-m')) }}" required>
                        </div>
                    </div>

                    <div id="existingAlert" class="alert alert-warning d-none">
                        Ei employee er ei mase already performance entry deya ache.
                        <a id="existingLink" href="#" class="fw-bold">Edit korun</a>
                    </div>

                    <div id="performanceList" class="d-none"></div>

                    <div class="fv-row mb-7 mt-8 d-none" id="save">
                        <a href="{{ route('employee_performance.index') }}" class="btn btn-sm btn-success me-5">Cancel</a>
                        <button type="submit" id="saveBtn" class="btn btn-sm btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-default-layout>

<script type="text/javascript">
    function recalcTotal() {
        var $table = $('#marksTable');
        if (!$table.length) return;
        var max = parseFloat($table.data('max')) || 10, total = 0, count = 0;
        $table.find('.mark-input').each(function () {
            var v = parseFloat($(this).val());
            if (!isNaN(v)) total += v;
            count++;
        });
        var possible = count * max;
        $('#totalMark').text(total);
        $('#totalPercent').text(possible ? (total / possible * 100).toFixed(2) : 0);
    }
    $(document).on('input', '.mark-input', recalcTotal);

    $('#changeBranch').on('change', function () {
        $('#selectEmployee').empty().append('<option value="" selected disabled>Select Employee</option>');
        $('#performanceList, #save, #existingAlert').addClass('d-none');
        var url = '{{ route('employeePerformanceBranchDetails', ':id') }}'.replace(':id', $(this).val());
        $.getJSON(url, function (data) {
            $.each(data, function (k, v) {
                $('#selectEmployee').append('<option value="' + v.id + '">' + v.employee_name + '</option>');
            });
        });
    });

    function loadMarks() {
        var employeeID = $('#selectEmployee').val(), month = $('#performanceMonth').val();
        if (!employeeID || !month) return;
        var url = '{{ route('employeePerformancType', ':id') }}'.replace(':id', employeeID);
        $.getJSON(url, {month: month}, function (res) {
            if (res.edit_url) {
                $('#existingLink').attr('href', res.edit_url);
                $('#existingAlert').removeClass('d-none');
                $('#performanceList, #save').addClass('d-none');
                return;
            }
            $('#existingAlert').addClass('d-none');
            if (!res.count) {
                $('#performanceList').removeClass('d-none').html('<div class="alert alert-danger">Kono active Performance Type nei. Age Performance Type add korun.</div>');
                $('#save').addClass('d-none');
                return;
            }
            $('#performanceList').removeClass('d-none').html(res.html);
            $('#save').removeClass('d-none');
            recalcTotal();
        });
    }
    $('#selectEmployee, #performanceMonth').on('change', loadMarks);
</script>
