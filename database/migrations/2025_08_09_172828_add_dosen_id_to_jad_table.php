<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jad', function (Blueprint $table) {
            $table->unsignedBigInteger('dosen_id')->after('id');

            // Jika ingin ada relasi ke tabel dosen
            // $table->foreign('dosen_id')->references('id')->on('dosen')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('jad', function (Blueprint $table) {
            $table->dropForeign(['dosen_id']);
            $table->dropColumn('dosen_id');
        });
    }
};
