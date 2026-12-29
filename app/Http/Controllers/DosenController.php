<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    // Menampilkan daftar dosen pengampu mata kuliah
    public function index()
    {
        $daftar_dosen = [
            ['nidn' => '0412088001', 'nama' => 'Dr. Ahmad Fauzi, M.T.', 'matkul' => 'Pemrograman Web Lanjut'],
            ['nidn' => '0415058502', 'nama' => 'Siti Aminah, S.T., M.Kom.', 'matkul' => 'Basis Data Lanjut'],
            ['nidn' => '0420109003', 'nama' => 'Budi Santoso, M.Sc.', 'matkul' => 'Kecerdasan Buatan'],
        ];

        return view('dosen.index', compact('daftar_dosen'));
    }

    // Menampilkan form tambah dosen
    public function create()
    {
        return view('dosen.create');
    }
}