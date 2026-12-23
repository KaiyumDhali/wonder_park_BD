<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::table('employees')->where('user_id', 0)->update(['user_id' => null]);

        $duplicates = DB::table('employees')->whereNotNull('user_id')->groupBy('user_id')
            ->havingRaw('COUNT(*) > 1')->pluck('user_id');
        if ($duplicates->isNotEmpty()) {
            throw new RuntimeException('Ek user ekadhik employee-te ache, age thik korun. user_id: ' . $duplicates->implode(', '));
        }

        Schema::table('employees', fn (Blueprint $table) => $table->unique('user_id', 'employees_user_id_unique'));
    }

    public function down(): void
    {
        Schema::table('employees', fn (Blueprint $table) => $table->dropUnique('employees_user_id_unique'));
    }
};
