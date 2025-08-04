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
        Schema::create('dosens', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nidn')->unique();
            $table->integer('jurusan_id')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('no_hp')->nullable();
            $table->string('gelar')->nullable();
            $table->string('NIK')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->string('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('status')->nullable();
            $table->string('agama')->nullable();
            $table->string('ktp')->nullable();
            $table->string('gambar')->nullable();
            $table->text('alamat')->nullable();
            $table->text('jenjang_pendidikan')->nullable();
            $table->text('perguruan')->nullable();
            $table->text('program_studi')->nullable();
            $table->text('tahun_masuk')->nullable();
            $table->text('tahun_lulus')->nullable();
            $table->text('nomor_ijazah')->nullable();
            $table->text('tanggal_ijazah')->nullable();
            $table->text('nomor_transkip')->nullable();
            $table->text('tanggal_transkip')->nullable();
            $table->text('ipk')->nullable();
            $table->text('ijazah')->nullable();
            $table->text('transkip')->nullable();
            $table->text('kecamatan')->nullable();
            $table->text('kabupaten')->nullable();
            $table->text('rt_rw')->nullable();
            $table->text('kode_pos')->nullable();
            $table->string('jabatan')->nullable();
            $table->unsignedBigInteger('fakultas_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->foreign('fakultas_id')->references('id')->on('fakultas')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosens');
    }
};
