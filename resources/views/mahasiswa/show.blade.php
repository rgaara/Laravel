@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <h3>Detail Mahasiswa</h3>

    <table cellpadding="6">
        <tr><th align="left">NIM</th><td>{{ $mahasiswa->nim }}</td></tr>
        <tr><th align="left">Nama</th><td>{{ $mahasiswa->nama }}</td></tr>
        <tr><th align="left">Email</th><td>{{ $mahasiswa->email }}</td></tr>
        <tr><th align="left">Program Studi</th><td>{{ $mahasiswa->jurusan }}</td></tr>
        <tr><th align="left">IPK</th><td>{{ number_format($mahasiswa->ipk, 2) }}</td></tr>
    </table>

    <h4>Profil Mahasiswa</h4>
    @if ($mahasiswa->profilMahasiswa)
        <table cellpadding="6">
            <tr><th align="left">Tempat Lahir</th><td>{{ $mahasiswa->profilMahasiswa->tempat_lahir }}</td></tr>
            <tr><th align="left">Tanggal Lahir</th><td>{{ $mahasiswa->profilMahasiswa->tgl_lahir }}</td></tr>
            <tr><th align="left">No. Telepon</th><td>{{ $mahasiswa->profilMahasiswa->no_telepon }}</td></tr>
            <tr><th align="left">Nama Wali</th><td>{{ $mahasiswa->profilMahasiswa->nama_wali }}</td></tr>
        </table>
    @else
        <p>Profil mahasiswa belum diisi.</p>
    @endif

    <h4>{{ $mahasiswa->profilMahasiswa ? 'Ubah Profil' : 'Isi Profil' }}</h4>
    <form action="{{ route('mahasiswa.profil.update', $mahasiswa) }}" method="POST">
        @csrf
        @method('PATCH')
        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <p>
            <label for="tempat_lahir">Tempat Lahir</label><br>
            <input id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $mahasiswa->profilMahasiswa->tempat_lahir ?? '') }}" required>
        </p>
        <p>
            <label for="tgl_lahir">Tanggal Lahir</label><br>
            <input type="date" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir', $mahasiswa->profilMahasiswa->tgl_lahir ?? '') }}" required>
        </p>
        <p>
            <label for="no_telepon">No. Telepon</label><br>
            <input type="tel" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $mahasiswa->profilMahasiswa->no_telepon ?? '') }}" required>
        </p>
        <p>
            <label for="nama_wali">Nama Wali</label><br>
            <input id="nama_wali" name="nama_wali" value="{{ old('nama_wali', $mahasiswa->profilMahasiswa->nama_wali ?? '') }}" required>
        </p>
        <button type="submit">Simpan Profil</button>
    </form>

    <h4>Mata Kuliah KRS</h4>
    @forelse ($mahasiswa->matakuliah as $mataKuliah)
        <p>{{ $mataKuliah->kode_mk }} - {{ $mataKuliah->nama_mk }} ({{ $mataKuliah->sks }} SKS)</p>
    @empty
        <p>Belum ada mata kuliah yang dipilih.</p>
    @endforelse
    <p>
        <a href="{{ route('mahasiswa.krs', $mahasiswa) }}">Atur KRS</a>
        <a href="{{ route('mahasiswa.index') }}">Kembali ke daftar mahasiswa</a>
    </p>
@endsection
