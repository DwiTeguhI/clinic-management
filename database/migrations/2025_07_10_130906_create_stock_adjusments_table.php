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
        Schema::create('stock_adjusments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventory_id');

            $table->enum('jenis_penyesuaian', array('Tambah', 'Kurang', 'Kadaluarsa'));
            $table->integer('jumlah_penyesuaian');
            $table->text('catatan')->nullable();
            $table->string('disesuaikan_oleh', 100);
            $table->timestamp('disesuaikan_tanggal')->default(DB::raw('CURRENT_TIMESTAMP'));

            $table->foreign('inventory_id')->references('id')->on('inventory')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_adjusments', function(Blueprint $table) {
            $table->dropForeign(['inventory_id']);
        });
        Schema::dropIfExists('stock_adjusments');
    }
};
