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
        Schema::create('setting_document', function (Blueprint $table) {
            $table->id();
            $table->string('type', 255);
            $table->text('doc_info1')->nullable();
            $table->text('doc_info2')->nullable();
            $table->text('doc_info3')->nullable();
            $table->text('doc_info4')->nullable();
            $table->text('doc_info5')->nullable();
            $table->text('doc_info6')->nullable();
            $table->text('doc_info7')->nullable();
            $table->text('doc_info8')->nullable();
            $table->text('doc_info9')->nullable();
            $table->text('doc_info10')->nullable();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setting_document');
    }
};
