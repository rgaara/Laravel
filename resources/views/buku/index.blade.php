@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
    <h3>Daftar Buku</h3>

    <p><a href="{{ route('buku.create') }}">+ Tambah Buku</a></p>

    <form action="{{ route('buku.index') }}" method="GET">
        <label for="keyword">Cari judul buku:</label>
        <input type="search" id="keyword" name="keyword" value="{{ request('keyword') }}">
        <button type="submit">Cari</button>
        @if (request()->filled('keyword'))
            <a href="{{ route('buku.index') }}">Reset</a>
        @endif
    </form>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr bgcolor="#E2E8F0">
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar_buku as $buku)
                <tr>
                    <td>{{ $buku->judul }}</td>
                    <td>{{ $buku->pengarang }}</td>
                    <td>{{ $buku->penerbit }}</td>
                    <td>{{ $buku->tahun_terbit }}</td>
                    <td>{{ $buku->stok }}</td>
                    <td>
                        <a href="{{ route('buku.show', $buku) }}">Detail</a>
                        <a href="{{ route('buku.edit', $buku) }}">Edit</a>
                        <form action="{{ route('buku.destroy', $buku) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" align="center">Tidak ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $daftar_buku->links() }}
@endsection
