<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    //
    protected $fillable = [
        'dosen_id',
        'jenis_kegiatan',
        'tanggal_diselenggarakan',
        'keterangan',
        'dekan_status',
        'rektor_status',
        'updated_dekan',
        'updated_rektor',
        'pengajuan_date', // ✅ tambahkan ini

    ];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
}
