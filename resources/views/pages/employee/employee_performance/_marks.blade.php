{{-- Performance mark table: protita type e 0 - {{ $max }} mark --}}
<div class="table-responsive">
    <table class="table table-bordered align-middle fs-6" id="marksTable" data-max="{{ $max }}">
        <thead>
            <tr class="fw-bold text-uppercase fs-7">
                <th style="width:50px">#</th>
                <th>Performance Type</th>
                <th style="width:180px">Mark (0 - {{ $max }})</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($types as $i => $type)
                @php
                    $val = old('marks.' . $type->id, $marks->has($type->id) ? (float) $marks->get($type->id) : '');
                    $rem = old('remarks.' . $type->id, $remarks->get($type->id));
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        {{ $type->performance_name }}
                        @if ($type->status != 1) <span class="badge badge-light-danger ms-2">Inactive</span> @endif
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm mark-input"
                            name="marks[{{ $type->id }}]" min="0" max="{{ $max }}" step="0.5"
                            value="{{ $val }}" required>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" maxlength="255"
                            name="remarks[{{ $type->id }}]" value="{{ $rem }}" placeholder="Remark">
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="fw-bold bg-light">
                <td colspan="2" class="text-end">Total</td>
                <td><span id="totalMark">0</span> / {{ $types->count() * $max }}</td>
                <td>Percentage: <span id="totalPercent" class="badge badge-light-primary fs-6">0</span> %</td>
            </tr>
        </tfoot>
    </table>
</div>
