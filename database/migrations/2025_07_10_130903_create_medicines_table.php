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
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 200);
            $table->string('nama_generik', 200);
            $table->string('nama_brand', 200);
            $table->enum('bentuk_dosis', array('Tablet', 'Kapsul', 'Sirup', 'Suntik', 'Krim', 'Salep', 'Inhaler', 'Lain'));
            $table->string('kekuatan_dosis', 50);
            $table->string('unit', 20);
            $table->text('deskripsi');
            $table->text('efek_samping');
            $table->text('kontraindikasi')->nullable();
            $table->text('kondisi_penyimpanan');
            $table->boolean('menggunakan_resep')->default(true);

            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->index(['nama', 'nama_generik']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medicines', function(Blueprint $table) {
            $table->dropIndex(['nama', 'nama_generik']);
        });
        Schema::dropIfExists('medicines');
    }
};
