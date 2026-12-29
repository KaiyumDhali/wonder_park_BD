<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StaffRequisition extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['required_date' => 'date', 'approved_at' => 'datetime'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        // delete ba cancel howa task-er item abar free
        return DB::table('staff_requisition_items as i')
            ->leftJoin('tasks as t', fn ($join) => $join->on('t.id', '=', 'i.task_id')->where('t.status', '!=', 'cancelled'))
            ->where('i.staff_requisition_id', $this->id)->orderBy('i.id')
            ->get(['i.id', 'i.item', 'i.qty', 'i.unit', 'i.rate', 'i.amount', 't.id as task_id', 't.title as task_title',
                't.status as task_status', 't.budget as task_budget', 't.actual_cost as task_spent']);
    }

    public function getNumberAttribute(): string
    {
        return 'REQ-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
