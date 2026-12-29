@extends('layouts.app')

@section('title', 'Tambah Data Dosen')

@section('content')
<h3>Form Tambah Data Dosen</h3>

<form action="#" method="POST">
    @csrf
    <table cellpadding="6">
        <tr>
            <td><label for="nidn">NIDN</label></td>
            <td>:</td>
            <td><input type="text" id="nidn" name="nidn" required></td>
        </tr>
        <tr>
            <td><label for="nama">Nama Dosen</label></td>
            <td>:</td>
            <td><input type="text" id="nama" name="nama" required></td>
        </tr>
        <tr>
            <td><label for="matkul">Mata Kuliah</label></td>
            <td>:</td>
            <td><input type="text" id="matkul" name="matkul" required></td>
        </tr>
        <tr>
            <td colspan="3">
                <button type="submit">Simpan</button>
                <a href="{{ route('dosen.index') }}">Batal</a>
            </td>
        </tr>
    </table>
</form>
@endsection