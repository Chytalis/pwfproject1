@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')
    <h2>Data Anggota</h2>

    @include('partials.errors')

    <p><a href="{{ route('members.create') }}">+ Tambah Anggota</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th>Jumlah Peminjaman</th>
        </tr>
        @foreach($members as $member)
            <tr>
                <td>{{ $member->id }}</td>
                <td>{{ $member->member_code }}</td>
                <td>{{ $member->name }}</td>
                <td>{{ $member->phone }}</td>
                <td>{{ $member->address }}</td>
                <td>{{ $member->borrowings_count }}</td>
            </tr>
        @endforeach
    </table>
@endsection