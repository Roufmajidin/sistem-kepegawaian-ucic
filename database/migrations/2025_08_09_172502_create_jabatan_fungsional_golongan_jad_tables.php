<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Jabatan Fungsional
        Schema::create('jabatan_fungsional', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // Seed data awal
        DB::table('jabatan_fungsional')->insert([
            ['name' => 'Asisten Ahli'],
            ['name' => 'Lektor'],
            ['name' => 'Lektor Kepala'],
            ['name' => 'Guru Besar'],
        ]);

        // Tabel Golongan
        Schema::create('golongan', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // Seed data awal
        DB::table('golongan')->insert([
            ['name' => 'III/a'],
            ['name' => 'III/b'],
            ['name' => 'III/c'],
            ['name' => 'III/d'],
            ['name' => 'IV/a'],
            ['name' => 'IV/b'],
            ['name' => 'IV/c'],
            ['name' => 'IV/d'],
            ['name' => 'IV/e'],
        ]);

        // Tabel JAD
        Schema::create('jad', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jabatan_fungsional_id')->constrained('jabatan_fungsional')->onDelete('cascade');
            $table->string('tmt_jabatan')->nullable();
            $table->foreignId('golongan_id')->constrained('golongan')->onDelete('cascade');
            $table->string('tmt_golongan')->nullable();
            $table->string('url_file_pendukung')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jad');
        Schema::dropIfExists('golongan');
        Schema::dropIfExists('jabatan_fungsional');
    }
};
