<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organisasi extends Model
{
    //
    protected $table = 'organisasi';
    protected $fillable = [
        'dosen_id',
        'nama_organisasi',
        'jabatan',
        'tanggal_masuk',
        'tanggal_selesai',
        'skala_id',
        'file',
    ];

    // Relasi ke dosen
    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    // Relasi ke skala
    // public function skala()
    // {
    //     return $this->belongsTo(Skala::class);
    // }
}
