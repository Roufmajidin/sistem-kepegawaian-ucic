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
        Schema::create('pendidikan_dosens', function (Blueprint $table) {
            $table->id();
            $table->integer('dosen_id')->nullable(); // relasi ke tabel dosens
            $table->string('jenjang_pendidikan');
            $table->string('nama_perguruan');
            $table->string('program_studi');
            $table->year('tahun_masuk')->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->string('no_ijazah')->nullable();
            $table->date('tanggal_ijazah')->nullable();
            $table->string('no_transkip')->nullable();
            $table->date('tanggal_transkip')->nullable();
            $table->decimal('ipk', 4, 2)->nullable(); // format IPK 4.00
            $table->string('ijazah')->nullable(); // path file
            $table->string('transkip')->nullable(); // path file
            $table->timestamps();

            // Foreign Key
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendidikan_dosens');
    }
};
