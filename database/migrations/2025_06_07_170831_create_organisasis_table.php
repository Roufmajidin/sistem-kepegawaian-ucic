<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
    {
        Schema::create('organisasi', function (Blueprint $table) {
            $table->id();
            $table->integer('dosen_id')->nullable();
            $table->string('nama_organisasi');
            $table->date('tanggal_masuk');
            $table->date('tanggal_selesai')->nullable();
            $table->string('jabatan');
            $table->integer('skala_id')->nullable();
            $table->string('file'); // path ke file
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organisasi');
    }
};
