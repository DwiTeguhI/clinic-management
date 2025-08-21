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
        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');

            $table->string('sampel_type', 100)->nullable();
            $table->string('tes_kode', 50);
            $table->string('tes_nama', 255);
            $table->string('nilai', 255)->nullable();
            $table->string('unit', 50)->nullable();
            $table->string('rentang_referensi', 100)->nullable();
            $table->enum('status', array('Tertunda', 'Pendahuluan', 'Final', 'Dikoreksi'))
                ->default('Tertunda');

            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            $table->foreign('order_id')->references('id')->on('lab_orders')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lab_results', function(Blueprint $table) {
            $table->dropForeign(['order_id']);
        });
        Schema::dropIfExists('lab_results');
    }
};
