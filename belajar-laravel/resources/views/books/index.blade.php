@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
    <body style="background-color: #998d1f;">
    <h2>Daftar Buku</h2>
    

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun Terbit</th>
            <th>Stok</th>
        </tr>
        @foreach($books as $book)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $book['title'] }}</td>
                <td>{{ $book['author'] }}</td>
                <td>{{ $book['year'] }}</td>
                <td>
                    @if($book['stock'] > 0)
                        Tersedia ({{ $book['stock'] }})
                    @else
                        Habis
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endsection