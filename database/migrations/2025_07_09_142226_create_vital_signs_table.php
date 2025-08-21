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
        Schema::create('vital_signs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');

            $table->decimal('suhu', 4, 1);
            $table->integer('detak_jantung_bpm');
            $table->decimal('berat_badan', 5, 2);
            $table->integer('nadi');
            
            $table->string('direkam_oleh', 100);
            $table->timestamp('direkam_tanggal')->default(DB::raw('CURRENT_TIMESTAMP'));

            $table->foreign('service_id')->references('id')->on('service_cares')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vital_signs', function(Blueprint $table) {
            $table->dropForeign(['service_id']);
        });
        Schema::dropIfExists('vital_signs');
    }
};
