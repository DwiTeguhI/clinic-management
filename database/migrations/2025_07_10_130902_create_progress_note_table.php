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
        Schema::create('progress_note', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');

            $table->dateTime('tanggal_pencatatan');
            $table->enum('jenis_catatan', array('Penerimaan', 'Berjalan', 'Dipulangkan', 'Konsultasi'));
            $table->text('subjektif')->nullable();
            $table->text('objektif')->nullable();
            $table->text('penilaian')->nullable();
            $table->text('rencana')->nullable();
            $table->text('catatan_tambahan')->nullable();

            $table->string('ditulis_oleh', 100);
            $table->timestamp('ditulis_tanggal')->default(DB::raw('CURRENT_TIMESTAMP'));

            $table->foreign('service_id')->references('id')->on('service_cares')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('progress_note', function(Blueprint $table) {
            $table->dropForeign(['service_id']);
        });
        Schema::dropIfExists('progress_note');
    }
};
