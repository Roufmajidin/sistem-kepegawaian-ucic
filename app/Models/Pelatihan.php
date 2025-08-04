<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelatihan extends Model
{
     protected $table = 'detail_dosen'; // pastikan nama tabel sama dengan di database

    protected $fillable = [
        'dosen_id',
        'judul_paper',
        'link_paper',
        'skala_id',
        'kategori',
        'file',
        'no_sertifikat',
        'penyelenggara',
        'tanggal_penyelenggara',
        'masa_berlaku',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke dosen (jika ada tabel `dosens`)
    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
}
