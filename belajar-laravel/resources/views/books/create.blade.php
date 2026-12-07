@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <h2>Tambah Buku</h2>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <p>Judul<br><input type="text" name="title"></p>
        <p>Penulis<br><input type="text" name="author"></p>
        <p>Tahun Terbit<br><input type="number" name="year"></p>
        <p>Stok<br><input type="number" name="stock"></p>

        <button type="submit">Simpan</button>
        <a href="{{ route('books.index') }}">Batal</a>
    </form>
@endsection