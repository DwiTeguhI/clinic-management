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
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('medicine_id');
            $table->string('nomor_batch', 50);
            $table->date('tanggal_pembuatan');
            $table->date('kadaluarsa');
            $table->integer('jumlah_stok')->default(0);
            $table->integer('minimal_stok')->default(10);
            $table->decimal('harga_unit', 10, 2);
            $table->date('tanggal_pembelian');
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->foreign('medicine_id')->references('id')->on('medicines')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory', function(Blueprint $table) {
            $table->dropForeign(['medicine_id']);
        });
        Schema::dropIfExists('inventory');
    }
};
