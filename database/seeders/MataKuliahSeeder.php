<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {   
        DB::table('mata_kuliah')->insert([
            [
                'kode_mk' => 'IF101',
                'nama_mk' => 'Algoritma dan Pemrograman',
                'sks' => 3,
                'semester' => 1,
                'deskripsi' => 'Mempelajari dasar algoritma dan pemrograman komputer.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF102',
                'nama_mk' => 'Matematika Diskrit',
                'sks' => 3,
                'semester' => 1,
                'deskripsi' => 'Mempelajari logika matematika, himpunan, dan relasi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF201',
                'nama_mk' => 'Struktur Data',
                'sks' => 3,
                'semester' => 2,
                'deskripsi' => 'Mempelajari struktur dan pengelolaan data dalam pemrograman.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF202',
                'nama_mk' => 'Basis Data',
                'sks' => 3,
                'semester' => 2,
                'deskripsi' => 'Mempelajari perancangan dan pengelolaan database.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_mk' => 'IF203',
                'nama_mk' => 'Pemrograman Web',
                'sks' => 3,
                'semester' => 2,
                'deskripsi' => 'Mempelajari pembuatan aplikasi berbasis website.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}