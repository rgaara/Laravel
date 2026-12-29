<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;

// Rute mengembalikan string teks langsung
Route::get('/halo', function () {
    return 'Selamat datang di Praktikum Teknologi Web - Framework Laravel!';
});

// Rute mengembalikan data array dalam format JSON otomatis
Route::get('/info-kampus', function () {
    return [
        'universitas' => 'Universitas Jenderal Achmad Yani',
        'fakultas' => 'Fakultas Sains dan Informatika',
        'jurusan' => 'Informatika',
        'tahun' => 2024
    ];
});

// Parameter Wajib
Route::get('/mahasiswa/{nim}', function ($nim) {
    return "Profil Mahasiswa dengan NIM: " . htmlspecialchars($nim);
})->whereNumber('nim'); // Constraint agar hanya menerima angka

// Parameter Opsional dengan nilai default
Route::get('/salam/{nama?}', function ($nama = 'Mahasiswa') {
    return "Halo, Selamat Belajar " . htmlspecialchars($nama) . "!";
});

Route::get('/tentang-laboratorium-web', function () {
    return 'Halaman Resmi Laboratorium Komputer dan Teknologi Web.';
})->name('lab.about');

// Uji pemanggilan named route menggunakan helper route()
Route::get('/uji-redirect', function () {
    return redirect()->route('lab.about');
});

Route::prefix('akademik')->name('akademik.')->group(function () {
    Route::get('/jadwal', function () {
        return "Jadwal Perkuliahan Semester Berjalan";
    })->name('jadwal');

    Route::get('/krs', function () {
        return "Halaman Pengisian Kartu Rencana Studi (KRS)";
    })->name('krs');

    Route::get('/nilai', function () {
        return "Kartu Hasil Studi (KHS) dan Transkrip Nilai";
    })->name('nilai');
});

Route::get('/katalog/{kategori}/{id_buku}', function ($kategori, $id_buku) { 
    return "Kategori Buku: " .($kategori) . " | ID Buku: " .($id_buku); 
})->where('id_buku', '[0-9]+');

Route::prefix('pustakawan')->name('pustakawan.')->group(function () { 
    Route::get('/dashboard', function () { 
        return "Halaman Dashboard Pustakawan"; 
        })->name('dashboard'); 
        
    Route::get('/sirkulasi', function () { 
        return "Halaman Sirkulasi Peminjaman & Pengembalian Buku"; 
        })->name('sirkulasi'); 
        
    Route::get('/laporan', function () { 
        return "Halaman Laporan Perpustakaan"; 
        })->name('laporan'); 
});

Route::resource('buku', BukuController::class);

Route::fallback(function () { 
    return "Maaf, halaman perpustakaan yang Anda cari tidak ditemukan. Silakan periksa kembali URL Anda."; 
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
->middleware('cek.login')
->name('mahasiswa.index');
Route::get('/mahasiswa/{mahasiswa}/detail', [MahasiswaController::class, 'show'])
->name('mahasiswa.show');
Route::patch('/mahasiswa/{mahasiswa}/profil', [MahasiswaController::class, 'updateProfile'])
->name('mahasiswa.profil.update');
Route::get('/mahasiswa/{mahasiswa}/krs', [MahasiswaController::class, 'krs'])
->name('mahasiswa.krs');
Route::post('/mahasiswa/{mahasiswa}/krs', [MahasiswaController::class, 'simpanKrs'])
->name('mahasiswa.krs.simpan');
Route::get('/mahasiswa/tambah', [MahasiswaController::class, 'create'])
->name('mahasiswa.create');
Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
->name('mahasiswa.store');

Route::get('/dosen', [DosenController::class, 'index'])
->name('dosen.index');
Route::get('/dosen/tambah', [DosenController::class, 'create'])
->name('dosen.create');

Route::middleware(['admin'])->prefix('admin')->group(function () {
    route::get('/dashboard', function(){
        return view('admin.dashboard'); 
    });
    Route::get('/kelola-pengguna', [AdminController::class, 'users']);
});

Route::middleware(['cek.login'])->group(function (){
    Route::get('/logout', [LoginController::class, 'logout']);
});

Route::get('/login', [LoginController::class, 'showLogin']);
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout']);