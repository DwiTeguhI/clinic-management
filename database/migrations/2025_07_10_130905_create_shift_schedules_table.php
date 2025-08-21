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
        Schema::create('shift_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('shift_id');
            
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->text('catatan')->nullable();
            $table->enum('status', array('Terjadwal', 'Terkonfirmasi', 'Dibatalkan', 'Selesai'))->default('Terjadwal');
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->foreign('shift_id')->references('id')->on('staff_shifts')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shift_schedules', function(Blueprint $table) {
            $table->dropForeign(['shift_id']);
        });
        Schema::dropIfExists('shift_schedules');
    }
};
