@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h2>Dashboard</h2>
    <p>Selamat datang di Sistem Informasi Perpustakaan.</p>

    <ul>
        <li>Jumlah kategori: {{ $totalCategories }}</li>
        <li>Jumlah buku: {{ $totalBooks }}</li>
        <li>Jumlah anggota: {{ $totalMembers }}</li>
        <li>Jumlah transaksi peminjaman: {{ $totalBorrowings }}</li>
        <li>Transaksi yang masih berjalan: {{ $activeBorrowings }}</li>
    </ul>
@endsection