@extends('layouts.app')

@section('title', 'KRS Mahasiswa')

@section('content')
    <h3>KRS - {{ $mahasiswa->nama }} ({{ $mahasiswa->nim }})</h3>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswa.krs.simpan', $mahasiswa) }}" method="POST">
        @csrf
        @forelse ($daftar_mata_kuliah as $mataKuliah)
            <p>
                <label>
                    <input type="checkbox" name="mata_kuliah_ids[]" value="{{ $mataKuliah->id }}"
                        {{ in_array($mataKuliah->id, $mata_kuliah_terpilih) || in_array($mataKuliah->id, old('mata_kuliah_ids', [])) ? 'checked' : '' }}>
                    {{ $mataKuliah->kode_mk }} - {{ $mataKuliah->nama_mk }}
                    ({{ $mataKuliah->sks }} SKS, Semester {{ $mataKuliah->semester }})
                </label>
            </p>
        @empty
            <p>Belum ada data mata kuliah.</p>
        @endforelse

        @if ($daftar_mata_kuliah->isNotEmpty())
            <button type="submit">Simpan KRS</button>
        @endif
        <a href="{{ route('mahasiswa.show', $mahasiswa) }}">Kembali ke detail</a>
    </form>
@endsection
