<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FakultasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('fakultas')->insert([
            [
                'name' => 'Fakultas Teknologi Informasi',
                'akreditasi' => 'A',
                'jurusan' => json_encode(['Informatika', 'Sistem Informasi', 'Teknik Komputer']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Fakultas Ekonomi dan Bisnis',
                'akreditasi' => 'B',
                'jurusan' => json_encode(['Manajemen', 'Akuntansi', 'Ekonomi Pembangunan']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
