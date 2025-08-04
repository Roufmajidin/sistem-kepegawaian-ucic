<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    //
    protected $table    = "dosens";
    protected $fillable = [
        'nama', 'gelar_depan','gelar_belakang',  'nidn', 'email', 'no_hp', 'alamat', 'jabatan', 'fakultas_id', 'user_id', 'unit_kerja'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
      public function fakultas()
    {
        return $this->belongsTo(Fakultas::class);
    }
}
