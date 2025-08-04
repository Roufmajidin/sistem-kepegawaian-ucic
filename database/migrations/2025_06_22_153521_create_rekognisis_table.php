<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rekognisis', function (Blueprint $table) {
        $table->id();
        $table->integer('user_id')->nullable();
        $table->string('bidang_rekognisi');
        $table->string('instansi_rekognisi');
        $table->string('kegiatan_rekognisi');
        $table->string('masa_berlaku')->nullable();
        $table->string('bukti_rekognisi')->nullable();
        $table->string('skala_rekognisi');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekognisis');
    }
};
