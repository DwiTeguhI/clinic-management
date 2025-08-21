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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');

            $table->string('nama_obat', 100);
            $table->string('kekuatan_dosis', 50);
            $table->string('bentuk_dosis', 30);
            $table->string('ferkuensi', 50);
            $table->integer('kuantitas');
            $table->integer('waktu_pemakaian');
            $table->text('intruksi_khusus')->nullable();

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
        Schema::table('prescriptions', function(Blueprint $table) {
            $table->dropForeign(['service_id']);
        });
        Schema::dropIfExists('prescriptions');
    }
};
