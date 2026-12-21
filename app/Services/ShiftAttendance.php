<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Shift onujayi duty-date wise attendance. Report, salary ar late list eki hisab use kore.
class ShiftAttendance
{
    public function hasNightDuty(int $employeeId, Carbon $from, Carbon $to): bool
    {
        if (!Schema::hasTable('duty_assigns')) {
            return false;
        }

        return DB::table('employees as e')->join('work_times as w', 'w.id', '=', 'e.work_time_id')
                ->where('e.id', $employeeId)->where('w.is_night', 1)->exists()
            || DB::table('duty_assigns as d')->join('work_times as w', 'w.id', '=', 'd.work_time_id')
                ->where('d.employee_id', $employeeId)->where('w.is_night', 1)
                ->where('d.from_date', '<=', $to->toDateString())
                ->where('d.to_date', '>=', $from->toDateString())->exists();
    }

    public function days(int $employeeId, Carbon $from, Carbon $to): array
    {
        $defaultId = DB::table('employees')->where('id', $employeeId)->value('work_time_id');
        $shifts = DB::table('work_times')->get()->keyBy('id');
        $assigns = DB::table('duty_assigns')->where('employee_id', $employeeId)
            ->where('from_date', '<=', $to->toDateString())
            ->where('to_date', '>=', $from->copy()->subDay()->toDateString())->get();
        $punches = DB::table('attendances')->where('employee_id', $employeeId)
            ->whereBetween('date_time_record', [$from->copy()->subDays(2), $to->copy()->addDays(3)])
            ->orderBy('date_time_record')->pluck('date_time_record')->all();

        return $this->build($punches, function (string $date) use ($assigns, $shifts, $defaultId) {
            $assign = $assigns->first(fn ($a) => $a->from_date <= $date && $a->to_date >= $date);

            return $shifts->get($assign->work_time_id ?? $defaultId);
        }, $from, $to);
    }

    public function build(array $punches, callable $shiftFor, Carbon $from, Carbon $to): array
    {
        $punches = collect($punches)->map(fn ($t) => Carbon::parse($t))->sort()->values();
        $last = null; // ager duty te use howa shesh punch
        $days = [];

        // ager rater punch alada korte ek din age theke shuru
        for ($day = $from->copy()->subDay(); $day->lte($to); $day->addDay()) {
            $date = $day->toDateString();
            $shift = $shiftFor($date);
            $open = $day->copy()->startOfDay();
            $close = $day->copy()->endOfDay();
            $start = $end = null;

            if ($shift) {
                $start = Carbon::parse("$date {$shift->start_time}");
                $end = Carbon::parse("$date {$shift->end_time}");
                if ($end->lte($start)) {
                    $end->addDay(); // raat par howa duty
                }
                $open = $start->copy()->subHours(4);
                $close = $end->copy()->addHours(6);
            }

            $used = $punches->filter(fn ($t) => $t->between($open, $close) && (!$last || $t->gt($last)))->values();
            $in = $used->first();
            $out = null;
            $late = $early = false;

            if ($in) {
                $last = $used->last();
                $out = abs($last->getTimestamp() - $in->getTimestamp()) >= 60 ? $last : null;
            }
            if ($in && $shift) {
                $lateAt = Carbon::parse("$date " . ($shift->late_time ?? $shift->start_time));
                if ($end->toDateString() !== $date && $lateAt->lt($open)) {
                    $lateAt->addDay();
                }
                $late = $in->gt($lateAt);
                $early = $out && $out->lt($end);
            }
            if ($day->gte($from)) {
                $days[$date] = compact('shift', 'in', 'out', 'late', 'early');
            }
        }

        return $days;
    }
}
