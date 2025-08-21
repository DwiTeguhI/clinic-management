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
        Schema::table('staff_shifts', function (Blueprint $table) {
            $table->dropColumn(['waktu_mulai', 'waktu_selesai', 'jenis_shift']);
            $table->time('waktu_mulai')->nullable()->after('tanggal_shift');
            $table->time('waktu_selesai')->nullable()->after('waktu_mulai');
            $table->enum('jenis_shift', array('Hanya Klinik', 'Kunjungan Rumah', 'Libur'))->after('waktu_selesai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_shifts', function (Blueprint $table) {
            //
        });
    }
};
