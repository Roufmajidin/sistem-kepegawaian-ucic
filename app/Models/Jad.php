<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jad extends Model
{
    use HasFactory;

    protected $table = 'jad';

    protected $fillable = [
        'dosen_id',
        'jabatan_fungsional_id',
        'tmt_jabatan',
        'golongan_id',
        'tmt_golongan',
        'url_file_pendukung',
    ];

    // Relasi ke Dosen
    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    // Relasi ke Jabatan Fungsional
    public function jabatanFungsional()
    {
        return $this->belongsTo(JabatanFungsional::class);
    }

    // Relasi ke Golongan
    public function golongan()
    {
        return $this->belongsTo(Golongan::class);
    }
}
