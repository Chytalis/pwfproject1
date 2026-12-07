@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')
    <h2>Riwayat Peminjaman</h2>

    @include('partials.errors')

    <p><a href="{{ route('borrowings.create') }}">+ Peminjaman Baru</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Anggota</th>
            <th>Petugas</th>
            <th>Buku</th>
            <th>Tgl Pinjam</th>
            <th>Jatuh Tempo</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @forelse($borrowings as $borrowing)
            <tr>
                <td>{{ $borrowing->id }}</td>
                <td>{{ $borrowing->member->name }}</td>
                <td>{{ $borrowing->user->name }}</td>
                <td>
                    @foreach($borrowing->details as $detail)
                        {{ $detail->book->title }} ({{ $detail->quantity }})<br>
                    @endforeach
                </td>
                <td>{{ $borrowing->borrowing_date->format('d-m-Y') }}</td>
                <td>{{ $borrowing->due_date->format('d-m-Y') }}</td>
                <td>{{ $borrowing->return_date?->format('d-m-Y') ?? '-' }}</td>
                <td>{{ $borrowing->status }}</td>
                <td>
                    @if($borrowing->status === 'borrowed')
                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST"
                              onsubmit="return confirm('Proses pengembalian buku?')">
                            @csrf
                            <button type="submit">Kembalikan</button>
                        </form>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="9">Belum ada transaksi peminjaman.</td></tr>
        @endforelse
    </table>
@endsection