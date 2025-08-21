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
        Schema::create('service_cares', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_rekam_medis', 15);
            $table->string('nik', 16);
            $table->string('nama_lengkap', 100);
            $table->string('nomor_telepon', 15);
            $table->string('id_staff', 20);
            $table->string('nama_staff', 100);
            $table->enum('jenis_layanan', array('Reguler', 'Homecare'))->default('Reguler');
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->index(['nomor_rekam_medis', 'nik', 'nama_lengkap']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_cares', function(Blueprint $table) {
            $table->dropIndex(['nomor_rekam_medis', 'nik', 'nama_lengkap']);
        });
        Schema::dropIfExists('service_cares');
    }
};
