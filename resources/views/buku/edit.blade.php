@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <h3>Edit Buku</h3>

    <form action="{{ route('buku.update', $buku) }}" method="POST">
        @csrf
        @method('PUT')
        @include('buku._form', ['submitLabel' => 'Simpan Perubahan'])
    </form>
@endsection
