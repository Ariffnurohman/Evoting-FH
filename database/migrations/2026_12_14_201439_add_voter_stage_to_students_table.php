<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (! Schema::hasColumn('students', 'voter_stage')) {
                $table->enum('voter_stage', ['dps', 'dpt', 'non_pemilih'])
                    ->default('dps')
                    ->after('student_status');
            }
        });

        // Sinkronisasi data lama: mahasiswa aktif otomatis menjadi DPT
        DB::table('students')
            ->where('student_status', 'active')
            ->update(['voter_stage' => 'dpt']);

        DB::table('students')
            ->where('student_status', '!=', 'active')
            ->update(['voter_stage' => 'non_pemilih']);
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'voter_stage')) {
                $table->dropColumn('voter_stage');
            }
        });
    }
};