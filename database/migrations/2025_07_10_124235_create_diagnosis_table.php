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
        Schema::create('diagnosis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');
            
            $table->text('detil_diagnosa');
            $table->enum('kepastian_diagnosa', array('Terkonfirmasi', 'Diduga', 'Dipertimbangkan'));

            $table->string('diagnosa_oleh', 100);
            $table->timestamp('diagnosa_tanggal')->default(DB::raw('CURRENT_TIMESTAMP'));

            $table->foreign('service_id')->references('id')->on('service_cares')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('diagnosis', function(Blueprint $table) {
            $table->dropForeign(['service_id']);
        });
        Schema::dropIfExists('diagnosis');
    }
};
