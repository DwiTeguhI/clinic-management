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
        Schema::create('medical_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');

            $table->text('keluhan_utama');
            $table->text('riwayat_penyakit_sekarang');
            $table->text('riwayat_penyakit_lampau')->nullable();
            $table->text('riwayat_alergi')->nullable();

            $table->string('direkam_oleh', 100);
            $table->timestamp('direkam_tanggal')->default(DB::raw('CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_history', function(Blueprint $table) {
            $table->dropForeign(['service_id']);
        });
        Schema::dropIfExists('medical_history');
    }
};
