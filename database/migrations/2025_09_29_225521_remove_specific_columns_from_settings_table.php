<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['absensi_start_time', 'absensi_end_time', 'izin_cuti_deadline']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->time('absensi_start_time')->nullable();
            $table->time('absensi_end_time')->nullable();
            $table->time('izin_cuti_deadline')->nullable();
        });
    }
};
