@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <body style="background-color: #2f875b;">
    <h2>{{ $title }}</h2>
    <p>{{ $description }}</p>

    <ul>
        <li>Jumlah buku: {{ $totalBooks }}</li>
        <li>Jumlah member: {{ $totalMembers }}</li>
        <li>Jumlah kategori: {{ $totalCategories }}</li>
    </ul>
@endsection