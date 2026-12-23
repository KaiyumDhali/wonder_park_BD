@php
    $options = \App\Services\AlternativeEmployee::options((int) $entry->employee_id, $entry->leave_start_date, $entry->leave_end_date);
    $current = $entry->alternative_employee_id;
@endphp
<select class="form-select form-select-sm" name="alternative_employee_id" style="min-width: 160px">
    <option value="">-- Select --</option>
    @if ($current && !$options->has((int) $current))
        <option value="{{ $current }}" selected>{{ \App\Models\Employee::whereKey($current)->value('employee_name') }} (not available)</option>
    @endif
    @foreach ($options as $id => $name)
        <option value="{{ $id }}" @selected((int) $current === (int) $id)>{{ $name }}</option>
    @endforeach
</select>
