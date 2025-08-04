<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Dosen;

class DetailDosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                                           //
                                           // Ambil beberapa dosen sebagai contoh (ubah sesuai data kamu)
        $dosen1 = Dosen::first();          // Dosen pertama
        $dosen2 = Dosen::skip(1)->first(); // Dosen kedua

        DB::table('detail_dosen')->insert([
            [
                'dosen_id'    => $dosen1 ? $dosen1->id : null,
                'judul_paper' => 'Pengembangan Aplikasi Mobile',
                'link_paper'  => 'https://example.com/paper1',
                'kategori'    => 'Teknologi Informasi',
                'file'    => '/lokal',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'dosen_id'    => $dosen2 ? $dosen2->id : null,
                'judul_paper' => 'Manajemen Keuangan Modern',
                'link_paper'  => 'https://example.com/paper2',
                'kategori'    => 'Ekonomi',
                'file'    => '/lokal',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            // Tambah data lain jika perlu
        ]);
    }
}
