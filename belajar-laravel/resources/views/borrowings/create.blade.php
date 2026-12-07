@extends('layouts.app')

@section('title', 'Peminjaman Baru')

@section('content')
    <h2>Peminjaman Baru</h2>

    @include('partials.errors')

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <p>Anggota<br>
            <select name="member_id">
                <option value="">-- Pilih anggota --</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                        {{ $member->member_code }} - {{ $member->name }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>Pilih buku dan isi jumlah yang dipinjam (kosongkan atau 0 jika tidak dipinjam):</p>

        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Jumlah Dipinjam</th>
            </tr>
            @foreach($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->category?->name ?? '-' }}</td>
                    <td>{{ $book->stock }}</td>
                    <td>
                        @if($book->stock > 0)
                            <input type="number" name="quantities[{{ $book->id }}]"
                                   min="0" max="{{ $book->stock }}"
                                   value="{{ old('quantities.' . $book->id, 0) }}">
                        @else
                            Habis
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>

        <p>
            <button type="submit">Simpan Peminjaman</button>
            <a href="{{ route('borrowings.index') }}">Batal</a>
        </p>
    </form>
@endsection