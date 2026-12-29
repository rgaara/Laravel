@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <h3>Tambah Buku</h3>

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        @include('buku._form', ['submitLabel' => 'Simpan'])
    </form>
@endsection
