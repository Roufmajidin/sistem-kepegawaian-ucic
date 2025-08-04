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
        Schema::create('detail_dosen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dosen_id'); // FK ke dosen
            $table->string('judul_paper');
            $table->string('link_paper')->nullable();
            $table->string('kategori')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();

            // Foreign key constraint
            // $table->foreign('dosen_id')->references('id')->on('dosen')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_dosen');
    }
};
