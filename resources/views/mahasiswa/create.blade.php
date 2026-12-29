
@extends('layouts.app')

@section('title', 'Tambah Data Mahasiswa')

@section('content')
<h3>Form Tambah Mahasiswa</h3>

@if ($errors->any())
    <div style="color: red; margin-bottom: 15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf

    <table cellpadding="6">
        <tr>
            <td><label for="nim">NIM</label></td>
            <td>:</td>
            <td>
                <input type="text" id="nim" name="nim"
                    value="{{ old('nim') }}" required>
            </td>
        </tr>

        <tr>
            <td><label for="nama">Nama Lengkap</label></td>
            <td>:</td>
            <td>
                <input type="text" id="nama" name="nama"
                    value="{{ old('nama') }}" required>
            </td>
        </tr>

        <tr>
            <td><label for="email">Email</label></td>
            <td>:</td>
            <td>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}" required>
            </td>
        </tr>

        <tr>
            <td><label for="ipk">IPK</label></td>
            <td>:</td>
            <td>
                <input type="number" id="ipk" name="ipk"
                    value="{{ old('ipk') }}" min="0" max="4" step="0.01" required>
            </td>
        </tr>

        <tr>
            <td><label for="jurusan">Program Studi</label></td>
            <td>:</td>
            <td>
                <select id="jurusan" name="jurusan" required>
                    <option value="">-- Pilih Program Studi --</option>

                    <option value="Informatika"
                        {{ old('jurusan') == 'Informatika' ? 'selected' : '' }}>
                        Informatika
                    </option>

                    <option value="Sistem Informasi"
                        {{ old('jurusan') == 'Sistem Informasi' ? 'selected' : '' }}>
                        Sistem Informasi
                    </option>

                    <option value="Teknik Elektro"
                        {{ old('jurusan') == 'Teknik Elektro' ? 'selected' : '' }}>
                        Teknik Elektro
                    </option>
                </select>
            </td>
        </tr>

        <tr>
            <td colspan="3">
                <button type="submit">Simpan</button>
                <a href="{{ route('mahasiswa.index') }}">Batal</a>
            </td>
        </tr>
    </table>
</form>
@endsection