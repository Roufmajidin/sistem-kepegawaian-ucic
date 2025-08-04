<?php

namespace App\Http\Controllers;

use App\Models\Skala;
use Illuminate\Http\Request;

class SkalaController extends Controller
{
    public function seedDefaultData()
    {
        // Data untuk seminar/pelatihan
        $seminarPelatihan = [
            'Wilayah/Provinsi',
            'Nasional',
            'Internasional',
        ];

        // Data untuk rekognisi
        $rekognisi = [
            'Pendidikan',
            'Profesional',
        ];

        // Simpan data seminar/pelatihan ke tabel skala
        foreach ($seminarPelatihan as $namaSkala) {
            Skala::create([
                'nama_skala' => $namaSkala,
                'kategori' => 'seminar/pelatihan',
                'jenis' => 'seminar/pelatihan',
            ]);
        }

        // Simpan data rekognisi ke tabel skala
        foreach ($rekognisi as $namaSkala) {
            Skala::create([
                'nama_skala' => $namaSkala,
                'kategori' => 'rekognisi',
                'jenis' => 'rekognisi',
            ]);
        }

        return response()->json(['message' => 'Data skala berhasil ditambahkan.']);
    }
}
