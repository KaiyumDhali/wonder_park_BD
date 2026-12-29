<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('staff_requisition_items', fn (Blueprint $t) => $t->unsignedBigInteger('task_id')->nullable()->index());

        // age requisition theke toiri task-gulo item-e boshano
        DB::statement('UPDATE staff_requisition_items i JOIN staff_requisitions r ON r.id = i.staff_requisition_id SET i.task_id = r.task_id WHERE r.task_id IS NOT NULL');
    }

    public function down(): void
    {
        Schema::table('staff_requisition_items', fn (Blueprint $t) => $t->dropColumn('task_id'));
    }
};
