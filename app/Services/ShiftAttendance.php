<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Shift onujayi duty-date wise attendance. Report, salary ar late list eki hisab use kore.
class ShiftAttendance
{
    private array $cache = [];

    // Jader default shift ba date assign ache, shudhu tader hisab shift onujayi
    public function ids(Carbon $from, Carbon $to): array
    {
        if (!Schema::hasTable('duty_assigns')) {
            return [];
        }

        return DB::table('employees')->whereNotNull('work_time_id')->pluck('id')
            ->merge(DB::table('duty_assigns')->where('from_date', '<=', $to->toDateString())
                ->where('to_date', '>=', $from->copy()->subDay()->toDateString())->pluck('employee_id'))
            ->merge(Schema::hasTable('night_offs') ? DB::table('night_offs')
                ->whereBetween('date', [$from->toDateString(), $to->toDateString()])->pluck('employee_id') : [])
            ->map(fn ($id) => (int) $id)->unique()->values()->all();
    }

    public function applies(int $employeeId, Carbon $from, Carbon $to): bool
    {
        return in_array($employeeId, $this->ids($from, $to), true);
    }

    public function cached(int $employeeId, Carbon $from, Carbon $to): array
    {
        return $this->cache["$employeeId|{$from->toDateString()}|{$to->toDateString()}"]
            ??= $this->days($employeeId, $from, $to);
    }

    // Purono report er row gulote In, Out, Late ar Work time shift onujayi boshay
    public function overlay(iterable $rows, callable $idOf, Carbon $from, Carbon $to, string $format): void
    {
        foreach ($rows as $row) {
            $id = $idOf($row);
            $day = $id ? ($this->cached($id, $from, $to)[substr($row->_date, 0, 10)] ?? null) : null;
            if (!$day || (!$day['shift'] && !$day['night_off'])) {
                continue; // oi din kono shift nai: ager hisab
            }
            ['in' => $in, 'out' => $out] = $day;
            $current = (string) ($row->InTime ?? '');
            // Leave, holiday, weekend er lekha thakbe
            $isTime = $current === '' || in_array($current, ['Absent', 'A']) || preg_match('/^\d{1,2}:\d{2}/', $current);
            if ($isTime) {
                $row->InTime = $in ? $in->format($format)
                    : ($day['night_off'] ? 'Night Off' : ($current === 'A' ? 'A' : 'Absent'));
            }
            $row->OutTime = $out?->format($format);
            if (property_exists($row, 'LateTime')) {
                $row->LateTime = $isTime && $in && !$day['night_off'] ? $this->diff($in, $day['lateAt']) : null;
                $row->WorkTime = $in && $out ? $this->diff($in, $out) : null;
            }
        }
    }

    // MySQL TIMEDIFF er moto: to - from, late hole minus
    private function diff(Carbon $from, Carbon $to): string
    {
        $seconds = $to->getTimestamp() - $from->getTimestamp();

        return ($seconds < 0 ? '-' : '') . gmdate('H:i:s', abs($seconds));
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

        $marked = DB::table('employee_delayin_earlyouts')->where('employee_id', $employeeId)
            ->whereIn('status', ['out_of_office', 'absences'])
            ->whereBetween('date', [$from->copy()->subDay()->toDateString(), $to->toDateString()])
            ->get(['date', 'status'])->mapWithKeys(fn ($m) => [substr($m->date, 0, 10) => $m->status])->all();

        return $this->build($punches, function (string $date) use ($assigns, $shifts, $defaultId) {
            $assign = $assigns->first(fn ($a) => $a->from_date <= $date && $a->to_date >= $date);

            return $shifts->get($assign->work_time_id ?? $defaultId);
        }, $from, $to, $marked, $this->manual([$employeeId], $from, $to)[$employeeId] ?? []);
    }

    // Manually set kora Night Off: [employee_id => [date => true (dewa) | false (batil)]]
    public function manual(array $employeeIds, Carbon $from, Carbon $to): array
    {
        if (!Schema::hasTable('night_offs')) {
            return [];
        }
        $result = [];
        $rows = DB::table('night_offs')->whereIn('employee_id', $employeeIds)
            ->whereBetween('date', [$from->copy()->subDay()->toDateString(), $to->toDateString()])->get();
        foreach ($rows as $r) {
            $result[(int) $r->employee_id][substr($r->date, 0, 10)] = (bool) $r->is_off;
        }

        return $result;
    }

    // Night Off din gulo (weekend, holiday, leave bade). Egulo working day na
    public function nightOffDates(int $employeeId, Carbon $from, Carbon $to): array
    {
        if (!$this->applies($employeeId, $from, $to)) {
            return [];
        }
        $weekends = DB::table('weekend_days')->pluck('weekend_day')->map(fn ($d) => strtolower(trim($d)))->all();
        $holidays = DB::table('holidays')->where('date', '<=', $to->toDateString())
            ->where('end_date', '>=', $from->toDateString())->get(['date', 'end_date']);
        $leaves = DB::table('employee_leave_entries')->where('employee_id', $employeeId)->where('final_status', 1)
            ->where('leave_start_date', '<=', $to->toDateString())
            ->where('leave_end_date', '>=', $from->toDateString())->get(['leave_start_date', 'leave_end_date']);

        $dates = [];
        foreach ($this->cached($employeeId, $from, $to) as $date => $day) {
            $off = in_array(strtolower(Carbon::parse($date)->format('l')), $weekends, true)
                || $holidays->contains(fn ($h) => substr($h->date, 0, 10) <= $date && substr($h->end_date, 0, 10) >= $date)
                || $leaves->contains(fn ($l) => substr($l->leave_start_date, 0, 10) <= $date && substr($l->leave_end_date, 0, 10) >= $date);
            if ($day['night_off'] && !$off) {
                $dates[$date] = true;
            }
        }

        return $dates;
    }

    // Raat 12 tar pore shesh howa shift
    private function crossesMidnight($shift): bool
    {
        return $shift && $shift->end_time <= $shift->start_time;
    }

    // $marked = [date => out_of_office | absences], $manual = [date => bool] (na thakle auto)
    public function build(array $punches, callable $shiftFor, Carbon $from, Carbon $to, array $marked = [], array $manual = []): array
    {
        $punches = collect($punches)->map(fn ($t) => Carbon::parse($t))->sort()->values();
        $last = null; // ager duty te use howa shesh punch
        $days = [];
        $workedNight = false; // ager din night duty korse kina

        // ager rater punch alada korte ek din age theke shuru
        for ($day = $from->copy()->subDay(); $day->lte($to); $day->addDay()) {
            $date = $day->toDateString();
            $shift = $shiftFor($date);
            $open = $day->copy()->startOfDay();
            $close = $day->copy()->endOfDay();
            $start = $end = $lateAt = null;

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
            if ($shift) {
                $lateAt = Carbon::parse("$date " . ($shift->late_time ?? $shift->start_time));
                if ($end->toDateString() !== $date && $lateAt->lt($open)) {
                    $lateAt->addDay();
                }
                $late = $in && $in->gt($lateAt);
                $early = $out && $out->lt($end);
            }
            // Night theke day shift e ferar din "Night Off"
            $night = $this->crossesMidnight($shift);
            $status = $marked[$date] ?? null;
            $nightOff = $status !== 'absences' && ($manual[$date] ?? ($workedNight && !$night));
            if ($nightOff) {
                $late = $early = false;
            }
            $workedNight = $night && $status !== 'absences' && ($in || $status === 'out_of_office');

            if ($day->gte($from)) {
                $days[$date] = compact('shift', 'in', 'out', 'late', 'early', 'lateAt', 'end') + ['night_off' => $nightOff];
            }
        }

        return $days;
    }
}
