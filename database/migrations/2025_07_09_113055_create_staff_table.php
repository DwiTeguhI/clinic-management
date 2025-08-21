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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('userid');
            $table->string('nama_lengkap', 100);
            $table->string('nomor_sip', 30)->nullable();
            $table->string('spesialis', 50)->nullable();
            $table->string('jabatan', 50)->nullable();
            $table->string('departemen', 50)->nullable();
            $table->string('nomor_telepon', 15);
            $table->boolean('status_aktif')->default(true);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));

            $table->foreign('userid')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff', function(Blueprint $table) {
            $table->dropForeign(['userid']);
        });
        Schema::dropIfExists('staff');
    }
};
