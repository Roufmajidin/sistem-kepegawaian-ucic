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
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dosen_id');
            $table->string('jenis_kegiatan');
            $table->date('tanggal_diselenggarakan');
            $table->text('keterangan')->nullable();
            $table->string('dekan_status')->default('pending'); // pending / disetujui / ditolak
            $table->string('rektor_status')->default('pending');
            $table->timestamp('updated_dekan')->nullable();
            $table->timestamp('updated_rektor')->nullable();
            $table->timestamps();

            $table->foreign('dosen_id')->references('id')->on('dosens')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
