<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekognisi extends Model
{
    //

    protected $fillable = [
        'user_id',
        'bidang_rekognisi',
        'instansi_rekognisi',
        'kegiatan_rekognisi',
        'masa_berlaku',
        'bukti_rekognisi',
        'skala_rekognisi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
