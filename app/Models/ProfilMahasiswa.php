<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilMahasiswa extends Model
{
    protected $table = 'profil_mahasiswas';

    protected $fillable = [
        'tempat_lahir',
        'tgl_lahir',
        'no_telepon',
        'nama_wali'
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}
