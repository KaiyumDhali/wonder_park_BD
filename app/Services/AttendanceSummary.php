<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

// Monthly / yearly attendance summary.
// Ratio = present / working days. Working days theke weekend, holiday ar approved leave bad.
class AttendanceSummary
{
    public function report(Carbon $from, Carbon $to, ?int $employeeId = null): array
    {
        $today = Carbon::today();
        $to = $to->copy()->min($today);
        if ($from->gt($to)) {
            return [];
        }

        $employees = DB::table('employees')->where('status', 1)
            ->when($employeeId, fn ($q) => $q->where('id', $employeeId))
            ->get(['id', 'employee_code', 'employee_name', 'department_id', 'designation_id', 'posting_date', 'work_time_id']);
        $ids = $employees->pluck('id')->all();
        $range = [$from->toDateString(), $to->toDateString()];

        $departments = DB::table('emp_departments')->pluck('department_name', 'id');
        $designations = DB::table('emp_designations')->pluck('designation_name', 'id');
        $joined = DB::table('emp_postings')->whereIn('employee_id', $ids)
            ->groupBy('employee_id')->selectRaw('employee_id, MIN(joining_date) as d')->pluck('d', 'employee_id');
        $weekends = DB::table('weekend_days')->pluck('weekend_day')->all();
        $holidays = $this->dates(DB::table('holidays')->where('date', '<=', $range[1])->where('end_date', '>=', $range[0])
            ->get(['date as s', 'end_date as e']), $from, $to);
        $leaves = DB::table('employee_leave_entries')->whereIn('employee_id', $ids)->where('final_status', 1)
            ->where('leave_start_date', '<=', $range[1])->where('leave_end_date', '>=', $range[0])
            ->get(['employee_id', 'leave_start_date as s', 'leave_end_date as e'])->groupBy('employee_id');
        $manual = DB::table('employee_delayin_earlyouts')->whereIn('employee_id', $ids)
            ->whereIn('status', ['out_of_office', 'absences'])
            ->whereBetween('date', [$from->copy()->subDay()->toDateString(), $range[1]])
            ->get(['employee_id', 'date', 'status'])->groupBy('employee_id');

        $shifts = DB::table('work_times')->get()->keyBy('id');
        $nightOffs = (new ShiftAttendance())->manual($ids, $from, $to);
        $assigns = DB::table('duty_assigns')->whereIn('employee_id', $ids)
            ->where('from_date', '<=', $range[1])
            ->where('to_date', '>=', $from->copy()->subDay()->toDateString())
            ->get()->groupBy('employee_id');
        $punches = DB::table('attendances')->whereIn('employee_id', $ids)
            ->whereBetween('date_time_record', [$from->copy()->subDays(2), $to->copy()->addDays(3)])
            ->orderBy('date_time_record')->get(['employee_id', 'date_time_record'])->groupBy('employee_id');
        // Jader shift nai tader late hisab
        $lateTime = DB::table('late_times')->orderByDesc('id')->value('late_time');

        $rows = [];
        foreach ($employees as $e) {
            $start = collect([$joined[$e->id] ?? null, $e->posting_date])->filter()->min();
            $begin = $start && $start > $range[0] ? Carbon::parse($start) : $from->copy();

            $row = [
                'code' => $e->employee_code,
                'name' => $e->employee_name,
                'department' => $departments[$e->department_id] ?? '',
                'designation' => $designations[$e->designation_id] ?? '',
                'working' => 0, 'present' => 0, 'absent' => 0, 'late' => 0,
                'leave' => 0, 'holiday' => 0, 'weekend' => 0, 'night_off' => 0, 'extra' => 0,
                'ratio' => null, 'rank' => null, 'months' => [],
            ];

            if ($begin->lte($to)) {
                $marked = $manual->get($e->id, collect())->pluck('status', 'date');
                $days = $this->days($begin, $to, $punches->get($e->id, collect())->pluck('date_time_record')->all(),
                    $assigns->get($e->id, collect()), $shifts, $e->work_time_id, $marked->all(), $nightOffs[$e->id] ?? []);
                $onLeave = $this->dates($leaves->get($e->id, collect()), $begin, $to);

                foreach ($days as $date => $day) {
                    $status = $marked[$date] ?? null;
                    $came = $status !== 'absences' && ($day['in'] || $status === 'out_of_office');
                    $off = isset($onLeave[$date]) ? 'leave'
                        : (isset($holidays[$date]) ? 'holiday'
                        : (in_array(Carbon::parse($date)->format('l'), $weekends, true) ? 'weekend'
                        : ($day['night_off'] ? 'night_off' : null)));

                    if ($off) {
                        $row[$off]++;
                        $row['extra'] += $came ? 1 : 0;
                        continue;
                    }
                    // Aj ekhono punch na porle absent dhora hobe na
                    if (!$came && !$status && $date === $today->toDateString()) {
                        continue;
                    }

                    $late = false;
                    if ($came && $day['in']) {
                        $late = $day['shift'] ? $day['late']
                            : ($lateTime && $day['in']->format('H:i:s') > $lateTime);
                    }

                    $row['working']++;
                    $row['present'] += $came ? 1 : 0;
                    $row['absent'] += $came ? 0 : 1;
                    $row['late'] += $late ? 1 : 0;

                    $month = substr($date, 0, 7);
                    $row['months'][$month] ??= ['working' => 0, 'present' => 0];
                    $row['months'][$month]['working']++;
                    $row['months'][$month]['present'] += $came ? 1 : 0;
                }
            }

            if ($row['working']) {
                $row['ratio'] = round($row['present'] * 100 / $row['working'], 2);
            }
            foreach ($row['months'] as $month => $m) {
                $row['months'][$month] = round($m['present'] * 100 / $m['working'], 2);
            }
            $rows[] = $row;
        }

        return $this->rank($rows);
    }

    // Best ratio upore, soman hole kom late age. Ratio o late soman hole eki rank
    public function rank(array $rows): array
    {
        usort($rows, fn ($a, $b) => [$b['ratio'] ?? -1, $a['late'], $a['name']] <=> [$a['ratio'] ?? -1, $b['late'], $b['name']]);

        $previous = null;
        $rank = 0;
        foreach ($rows as $i => &$row) {
            if ($row['ratio'] === null) {
                continue;
            }
            $key = $row['ratio'] . '|' . $row['late'];
            $rank = $key === $previous ? $rank : $i + 1;
            $previous = $key;
            $row['rank'] = $rank;
        }

        return $rows;
    }

    // Month dhore hisab, jate yearly report slow na hoy
    private function days(Carbon $from, Carbon $to, array $punches, $assigns, $shifts, $defaultId, array $marked, array $manual): array
    {
        $service = new ShiftAttendance();
        $shiftFor = function (string $date) use ($assigns, $shifts, $defaultId) {
            $assign = $assigns->first(fn ($a) => $a->from_date <= $date && $a->to_date >= $date);

            return $shifts->get($assign->work_time_id ?? $defaultId);
        };

        $days = [];
        for ($start = $from->copy()->startOfDay(); $start->lte($to); $start = $end->copy()->addDay()->startOfDay()) {
            $end = $start->copy()->endOfMonth()->startOfDay()->min($to);
            $min = $start->copy()->subDays(2)->toDateTimeString();
            $max = $end->copy()->addDays(3)->toDateTimeString();
            $slice = array_values(array_filter($punches, fn ($p) => $p >= $min && $p <= $max));
            $days += $service->build($slice, $shiftFor, $start, $end, $marked, $manual);
        }

        return $days;
    }

    private function dates($ranges, Carbon $from, Carbon $to): array
    {
        $dates = [];
        foreach ($ranges as $r) {
            $day = Carbon::parse($r->s)->startOfDay()->max($from);
            $last = Carbon::parse($r->e)->startOfDay()->min($to);
            for (; $day->lte($last); $day->addDay()) {
                $dates[$day->toDateString()] = true;
            }
        }

        return $dates;
    }
}
