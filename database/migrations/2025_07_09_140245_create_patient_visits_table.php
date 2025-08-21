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
        Schema::create('patient_visits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');

            $table->string('nomor_kedatangan', 20)->unique();
            $table->dateTime('tanggal_kedatangan');

            $table->text('alasan_kunjungan')->nullable();
            $table->text('catatan_konsultasi')->nullable();
            $table->enum('status', array('Menunggu', 'Sedang Berjalan', 'Selesai', 'Dibatalkan'));
            
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->foreign('service_id')->references('id')->on('service_cares')->onUpdate('cascade')->onDelete('cascade');
            $table->index(['nomor_kedatangan', 'tanggal_kedatangan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_visits', function(Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropIndex(['nomor_kedatangan', 'tanggal_kedatangan']);
        });
        Schema::dropIfExists('patient_visits');
    }
};
