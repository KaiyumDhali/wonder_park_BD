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
        return DB::table('staff_requisition_items')->where('staff_requisition_id', $this->id)->orderBy('id')->get();
    }

    public function getNumberAttribute(): string
    {
        return 'REQ-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
