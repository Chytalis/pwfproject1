@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
    <body style="background-color: #998d1f;">
    <h2>Detail Buku</h2>
    <p>Detail Buku ID: {{ $id }}</p>

    @if($stock > 0)
        <p>Buku tersedia.</p>
    @else
        <p>Buku sedang habis.</p>
    @endif

    <p><a href="/books">Kembali ke daftar buku</a></p>
@endsection