<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $fillable = [
        'nim',
        'nama',
        'email',
        'ipk',
        'jurusan',
        'alamat'
    ];

    public function jurusan()
    {
        return $this -> belongsTo(Jurusan::class, 'jurusan_id', 'id');
    }

    public function matakuliah()
    {
        return $this->belongsToMany(MataKuliah::class, 'mahasiswa_mata_kuliah', 'mahasiswa_id', 'mata_kuliah_id')
            ->withPivot('nilai_huruf');
    }

    public function profilMahasiswa()
    {
        return $this->hasOne(ProfilMahasiswa::class);
    }
}