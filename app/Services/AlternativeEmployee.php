<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeLeaveEntry;

// Leave-er somoy ke kaj samlabe: eki department-er active employee, je oi date-e approved leave-e nei
class AlternativeEmployee
{
    public static function options(int $employeeId, ?string $start = null, ?string $end = null)
    {
        $department = Employee::whereKey($employeeId)->value('department_id');

        $onLeave = $start && $end
            ? EmployeeLeaveEntry::where('final_status', 1)->where('leave_start_date', '<=', $end)
                ->where('leave_end_date', '>=', $start)->pluck('employee_id')->all()
            : [];

        return Employee::where('status', 1)->where('id', '!=', $employeeId)->whereNotIn('id', $onLeave)
            ->when($department, fn ($q) => $q->where('department_id', $department))
            ->orderBy('employee_name')->pluck('employee_name', 'id');
    }

    public static function allowed($id, int $employeeId, ?string $start, ?string $end): bool
    {
        return !$id || self::options($employeeId, $start, $end)->has((int) $id);
    }
}
