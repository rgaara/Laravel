@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
    <h3>Detail Buku</h3>

    <table cellpadding="6">
        <tr><th align="left">Judul</th><td>{{ $buku->judul }}</td></tr>
        <tr><th align="left">Pengarang</th><td>{{ $buku->pengarang }}</td></tr>
        <tr><th align="left">Penerbit</th><td>{{ $buku->penerbit }}</td></tr>
        <tr><th align="left">Tahun Terbit</th><td>{{ $buku->tahun_terbit }}</td></tr>
        <tr><th align="left">Stok</th><td>{{ $buku->stok }}</td></tr>
    </table>

    <p>
        <a href="{{ route('buku.edit', $buku) }}">Edit</a>
        <a href="{{ route('buku.index') }}">Kembali ke daftar</a>
    </p>
@endsection
