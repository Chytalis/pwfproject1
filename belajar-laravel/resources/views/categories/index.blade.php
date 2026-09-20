@extends('layouts.app')

@section('title', 'Kategori Buku')

@section('content')
    <body style="background-color: #bf2e57;">
    <h2>Kategori Buku</h2>

    <ul>
        @foreach($categories as $category)
            <li>{{ $category }}</li>
        @endforeach
    </ul>
@endsection