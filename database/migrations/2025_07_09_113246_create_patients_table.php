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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('userid')->nullable();

            $table->string('nomor_rekam_medis', 15)->unique();
            $table->string('nik', 16)->unique();

            $table->string('nama_lengkap', 100);
            $table->date('tanggal_lahir');
            $table->enum('gelar', array('Tn', 'Ny', 'Nn'));
            $table->string('agama', 50)->nullable();
            $table->enum('status_perkawinan', array('Belum Menikah', 'Menikah', 'Cerai Hidup', 'Cerai Mati'));
            $table->string('tingkat_pendidikan', 30);
            $table->enum('jenis_kelamin', array('L', 'P'));
            $table->enum('golongan_darah', array('A', 'B', 'AB', 'O', 'Tidak diketahui'));

            $table->string('nomor_telepon', 15);
            $table->string('email', 100);
            $table->boolean('status_aktif')->default(true);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->foreign('userid')->references('id')->on('users')->onUpdate('cascade')->nullOnDelete();
            $table->index(['nomor_rekam_medis', 'nik', 'nama_lengkap']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function(Blueprint $table) {
            $table->dropIndex(['nomor_rekam_medis', 'nik', 'nama_lengkap']);
            $table->dropForeign(['userid']);
        });
        Schema::dropIfExists('patients');
    }
};
