<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class PendidikanDosen extends Model
{
    protected $fillable = [
        'dosen_id',
        'jenjang_pendidikan',
        'nama_perguruan',
        'program_studi',
        'tahun_masuk',
        'tahun_lulus',
        'no_ijazah',
        'tanggal_ijazah',
        'no_transkip',
        'tanggal_transkip',
        'ipk',
        'ijazah',
        'transkip',
    ];

    /**
     * Relasi ke model Dosen
     */
    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
}
