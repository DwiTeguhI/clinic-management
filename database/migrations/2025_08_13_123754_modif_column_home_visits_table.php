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
        Schema::table('home_visits', function (Blueprint $table) {
            $table->dropColumn(['waktu_kunjungan', 'status_kunjungan', 'jenis_registrasi', 'jenis_pembayaran']);
            $table->text('catatan_konsultasi')->nullable()->after('tanggal_kunjungan');
            $table->enum('status', array('Menunggu', 'Sedang Berjalan', 'Selesai', 'Dibatalkan'))->after('catatan_konsultasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_visits', function (Blueprint $table) {
            //
        });
    }
};
