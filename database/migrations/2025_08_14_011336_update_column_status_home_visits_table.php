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
            $table->dropColumn(['status']);
            $table->enum('status', array('Pengajuan', 'Dikonfirmasi', 'Menunggu', 'Sedang Berjalan', 'Selesai', 'Dibatalkan', 'Ditolak'))->after('catatan_konsultasi');
            $table->text('catatan_status')->nullable()->after('status');
            $table->unsignedBigInteger('schedule_id')->nullable()->after('service_id');

            $table->foreign('schedule_id')->references('id')->on('shift_schedules')->onUpdate('cascade')->nullOnDelete();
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
