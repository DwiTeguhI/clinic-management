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
        Schema::table('discharge_summary', function (Blueprint $table) {
            //
            $table->dropColumn([
                'dipulangkan_tanggal',
                'performa_prosedur',
                'kursus_rumah_sakit',
                'kondisi_saat_dipulangkan',
                'intruksi_selanjutnya',
                'lokasi_dipulangkan'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('discharge_summary', function (Blueprint $table) {
            //
        });
    }
};
