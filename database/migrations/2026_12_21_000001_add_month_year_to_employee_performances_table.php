<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('employee_performances')) {
            return;
        }

        Schema::table('employee_performances', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_performances', 'performance_month')) {
                $table->unsignedTinyInteger('performance_month')->nullable()->after('performance_date');
            }
            if (!Schema::hasColumn('employee_performances', 'performance_year')) {
                $table->unsignedSmallInteger('performance_year')->nullable()->after('performance_month');
            }
        });

        // Old rows: month/year ber kore nei performance_date theke
        DB::statement('UPDATE employee_performances
            SET performance_month = MONTH(performance_date), performance_year = YEAR(performance_date)
            WHERE performance_date IS NOT NULL AND (performance_month IS NULL OR performance_year IS NULL)');

        // Ek employee + ek type + ek month e ekta-i entry (duplicate thakle shudhu normal index, data delete kora hobe na)
        $hasDuplicate = DB::table('employee_performances')
            ->select('employee_id', 'performance_id', 'performance_month', 'performance_year')
            ->groupBy('employee_id', 'performance_id', 'performance_month', 'performance_year')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        Schema::table('employee_performances', function (Blueprint $table) use ($hasDuplicate) {
            if ($hasDuplicate) {
                $table->index(['employee_id', 'performance_year', 'performance_month'], 'emp_perf_emp_year_month_idx');
            } else {
                $table->unique(['employee_id', 'performance_id', 'performance_month', 'performance_year'], 'emp_perf_unique_month');
                $table->index(['performance_year', 'performance_month'], 'emp_perf_year_month_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employee_performances', function (Blueprint $table) {
            foreach (['emp_perf_unique_month', 'emp_perf_year_month_idx', 'emp_perf_emp_year_month_idx'] as $idx) {
                try { $table->dropIndex($idx); } catch (\Throwable $e) {}
            }
            $table->dropColumn(['performance_month', 'performance_year']);
        });
    }
};
