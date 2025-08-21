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
        Schema::create('staff_shifts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('staff_id')->nullable();

            $table->date('tanggal_shift');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->enum('jenis_shift', array('Hanya Klinik', 'Kunjungan Rumah'));
            $table->text('catatan')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->foreign('staff_id')->references('id')->on('staff')->onUpdate('cascade')->nullOnDelete();
            $table->index(['tanggal_shift']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_shifts', function(Blueprint $table) {
            $table->dropIndex(['tanggal_shift']);
            $table->dropForeign(['staff_id']);
        });
        Schema::dropIfExists('staff_shifts');
    }
};
