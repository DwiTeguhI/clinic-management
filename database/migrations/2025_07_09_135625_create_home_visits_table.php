<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('home_visits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');

            $table->date('tanggal_kunjungan');
            $table->time('waktu_kunjungan');
            $table->enum('status_kunjungan', array('Terdaftar', 'Sedang berjalan', 'Selesai', 'Dibatalkan'));
            $table->enum('jenis_registrasi', array('Baru', 'Lama'));
            $table->enum('jenis_pembayaran', array('Tunai', 'BPJS', 'Asuransi', 'Perusahaan'));
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->foreign('service_id')->references('id')->on('service_cares')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_visits', function(Blueprint $table) {
            $table->dropForeign(['service_id']);
        });
        Schema::dropIfExists('home_visits');
    }
};
