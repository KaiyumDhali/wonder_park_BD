<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff_requisitions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('employee_id')->index();
            $t->string('subject');
            $t->text('purpose')->nullable();
            $t->date('required_date');
            $t->string('priority', 10)->default('medium');
            $t->decimal('total', 14, 2)->default(0);
            $t->string('status', 10)->default('pending')->index();
            $t->string('remarks')->nullable();
            $t->unsignedBigInteger('approved_by')->nullable();
            $t->dateTime('approved_at')->nullable();
            $t->unsignedBigInteger('task_id')->nullable();
            $t->timestamps();
        });
        Schema::create('staff_requisition_items', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('staff_requisition_id')->index();
            $t->string('item');
            $t->decimal('qty', 12, 2);
            $t->string('unit', 30)->nullable();
            $t->decimal('rate', 12, 2)->default(0);
            $t->decimal('amount', 14, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_requisition_items');
        Schema::dropIfExists('staff_requisitions');
    }
};
