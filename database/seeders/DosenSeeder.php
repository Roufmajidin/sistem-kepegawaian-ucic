<?php
namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Fakultas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $fakultas = Fakultas::all();
    Dosen::truncate();

    $jurusanCounter = 1; // Untuk menghitung jurusan_id manual

    foreach ($fakultas as $fk) {
        $jurusanList = $fk->jurusan;

         $slugFakultas = Str::slug($fk->nama);
    if (empty($slugFakultas)) {
        $slugFakultas = 'fakultas' . $fk->id;
    }

    // Buat Dekan hanya 1 per fakultas
    $dekanName = 'dekan_' . $slugFakultas;
    $dekanEmail = $dekanName . '@cic.ac.id';

    $dekanUser = User::firstOrCreate(
        ['email' => $dekanEmail],
        [
            'name'     => 'Dekan ' . $fk->nama,
            'password' => bcrypt('password'),
            'role'     => 'dekan',
        ]
    );

        // Buat data dekan di dosen juga
        Dosen::create([
            'nama'        => 'Dekan ' . $fk->nama,
            'nidn'        => 'DKN-' . rand(100000, 999999),
            'email'       => $dekanUser->email,
            'no_hp'       => '0800' . rand(10000000, 99999999),
            'jabatan'     => 'Dekan',
            'fakultas_id' => $fk->id,
            'jurusan_id'  => null, // Karena dekan biasanya di fakultas, bukan jurusan spesifik
            'user_id'     => $dekanUser->id,
        ]);

        foreach ($jurusanList as $jurusan) {
            // Buat Kaprodi
            $kaprodiName = 'kaprodi_' . Str::slug($jurusan);
            $kaprodiUser = User::firstOrCreate(
                ['email' => $kaprodiName . '@cic.ac.id'],
                [
                    'name'     => 'Kaprodi ' . $jurusan,
                    'password' => bcrypt('password'),
                    'role'     => 'kaprodi',
                ]
            );

            Dosen::create([
                'nama'        => 'Kaprodi ' . $jurusan,
                'nidn'        => 'KPD-' . rand(100000, 999999),
                'email'       => $kaprodiUser->email,
                'no_hp'       => '0812' . rand(10000000, 99999999),
                'jabatan'     => 'Kaprodi',
                'fakultas_id' => $fk->id,
                'jurusan_id'  => $jurusanCounter,
                'user_id'     => $kaprodiUser->id,
            ]);

            // Buat 3 Dosen
            for ($i = 1; $i <= 3; $i++) {
                $dosenName = Str::slug($jurusan) . '_dosen' . $i;
                $user      = User::firstOrCreate(
                    ['email' => $dosenName . '@cic.ac.id'],
                    [
                        'name'     => 'Dosen ' . $jurusan . ' ' . $i,
                        'password' => bcrypt('password'),
                        'role'     => 'dosen',
                    ]
                );

                Dosen::create([
                    'nama'        => 'Dosen ' . $jurusan . ' ' . $i,
                    'nidn'        => 'DSN-' . rand(100000, 999999),
                    'email'       => $user->email,
                    'no_hp'       => '0821' . rand(10000000, 99999999),
                    'jabatan'     => 'Dosen',
                    'fakultas_id' => $fk->id,
                    'jurusan_id'  => $jurusanCounter,
                    'user_id'     => $user->id,
                ]);
            }

            // Buat Tendik
            $tendikName = Str::slug($jurusan) . '_tendik';
            $tendikUser = User::firstOrCreate(
                ['email' => $tendikName . '@cic.ac.id'],
                [
                    'name'     => 'Tendik ' . $jurusan,
                    'password' => bcrypt('password'),
                    'role'     => 'tendik',
                ]
            );

            Dosen::create([
                'nama'        => 'Tendik ' . $jurusan,
                'nidn'        => 'TND-' . rand(100000, 999999),
                'email'       => $tendikUser->email,
                'no_hp'       => '0831' . rand(10000000, 99999999),
                'jabatan'     => 'Tendik',
                'fakultas_id' => $fk->id,
                'jurusan_id'  => $jurusanCounter,
                'user_id'     => $tendikUser->id,
            ]);

            $jurusanCounter++; // Naikkan index jurusan setiap loop
        }
    }
}

}
