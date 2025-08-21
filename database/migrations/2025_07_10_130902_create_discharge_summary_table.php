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
        Schema::create('discharge_summary', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');

            $table->dateTime('dipulangkan_tanggal');
            $table->text('diagnosa_awal');
            $table->text('diagnosa_akhir');
            $table->text('performa_prosedur')->nullable();
            $table->text('kursus_rumah_sakit')->nullable();
            $table->string('kondisi_saat_dipulangkan', 100);
            $table->text('intruksi_selanjutnya');
            $table->text('lokasi_dipulangkan')->nullable();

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
        Schema::table('discharge_summary', function(Blueprint $table) {
            $table->dropForeign(['service_id']);
        });
        Schema::dropIfExists('discharge_summary');
    }
};
