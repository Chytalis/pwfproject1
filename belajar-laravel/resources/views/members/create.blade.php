@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
    <h2>Tambah Anggota</h2>

    @include('partials.errors')

    <form action="{{ route('members.store') }}" method="POST">
        @csrf

        <p>Nama<br><input type="text" name="name" value="{{ old('name') }}"></p>
        <p>Kode Anggota<br><input type="text" name="member_code" value="{{ old('member_code') }}"></p>
        <p>Telepon<br><input type="text" name="phone" value="{{ old('phone') }}"></p>
        <p>Alamat<br><input type="text" name="address" value="{{ old('address') }}"></p>

        <button type="submit">Simpan</button>
        <a href="{{ route('members.index') }}">Batal</a>
    </form>
@endsection