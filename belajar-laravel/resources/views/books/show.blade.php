@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
    <h2>Detail Buku</h2>
    <p>ID: {{ $book->id }}</p>
    <p>Judul: {{ $book->title }}</p>
    <p>Penulis: {{ $book->author }}</p>
    <p>Kategori: {{ $book->category?->name ?? 'Belum ada kategori' }}</p>
    <p>Tahun Terbit: {{ $book->year }}</p>
    <p>Stok: {{ $book->stock }}</p>

    <p>
        <a href="{{ route('books.edit', $book) }}">Edit</a> |
        <a href="{{ route('books.index') }}">Kembali ke daftar buku</a>
    </p>
@endsection