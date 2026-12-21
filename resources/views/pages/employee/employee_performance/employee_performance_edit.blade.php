<x-default-layout>
    <style>
        .table> :not(caption)>*>* { padding: 0.3rem !important; }
    </style>

    <div class="col-xl-12 py-10">
        <div class="card card-flush h-lg-100">
            <div class="card-header pt-7">
                <div class="card-title"><h3>Employee Performance Edit</h3></div>
            </div>
            <div class="card-body pt-5">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div class="row mb-5">
                    <div class="col-md-3">
                        <label class="fs-6 fw-semibold form-label mt-0">Employee</label>
                        <input type="text" class="form-control form-control-sm form-control-solid" readonly
                            value="{{ optional($employee)->employee_name }}">
                    </div>
                    <div class="col-md-3">
                        <label class="fs-6 fw-semibold form-label mt-0">Month</label>
                        <input type="text" class="form-control form-control-sm form-control-solid" readonly
                            value="{{ sprintf('%04d-%02d', $row->performance_year, $row->performance_month) }}">
                    </div>
                </div>

                <form method="POST" action="{{ route('employee_performance.update', $row->id) }}">
                    @csrf
                    @method('PUT')
                    @include('pages.employee.employee_performance._marks')

                    <div class="fv-row mb-7 mt-8">
                        <a href="{{ route('employee_performance.index') }}" class="btn btn-sm btn-success me-5">Cancel</a>
                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-default-layout>

<script type="text/javascript">
    function recalcTotal() {
        var $table = $('#marksTable');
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
    $(recalcTotal);
</script>
