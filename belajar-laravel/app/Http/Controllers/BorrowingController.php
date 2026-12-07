<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    // Riwayat peminjaman
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'user', 'details.book'])
            ->latest()
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    // Form peminjaman
    public function create()
    {
        $members = Member::orderBy('name')->get();
        $books   = Book::orderBy('title')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    // Simpan transaksi peminjaman
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'member_id'    => 'required|exists:members,id',
            'quantities'   => 'required|array',
            'quantities.*' => 'nullable|integer|min:0',
        ], [
            'member_id.required'  => 'Anggota harus dipilih.',
            'member_id.exists'    => 'Anggota tidak ditemukan.',
            'quantities.required' => 'Pilih minimal satu buku.',
            'quantities.*.integer' => 'Jumlah buku harus berupa angka.',
        ]);

        // Ambil hanya buku yang jumlahnya > 0
        $items = collect($request->quantities)
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);

        if ($items->isEmpty()) {
            return back()
                ->withErrors(['quantities' => 'Pilih minimal satu buku dengan jumlah lebih dari 0.'])
                ->withInput();
        }

        $books = Book::whereIn('id', $items->keys())->get()->keyBy('id');

        // Aturan bisnis: stok harus mencukupi (stok 0 otomatis ditolak)
        foreach ($items as $bookId => $qty) {
            $book = $books->get($bookId);

            if (! $book) {
                return back()->withErrors(['quantities' => 'Buku tidak ditemukan.'])->withInput();
            }

            if ($book->stock < $qty) {
                return back()
                    ->withErrors(['quantities' => "Stok buku \"{$book->title}\" tidak mencukupi (stok: {$book->stock})."])
                    ->withInput();
            }
        }

        // Simpan transaksi, detail, dan kurangi stok sebagai satu kesatuan
        DB::transaction(function () use ($request, $items, $books) {
            $borrowing = Borrowing::create([
                'user_id'        => auth()->id(),
                'member_id'      => $request->member_id,
                'borrowing_date' => now()->toDateString(),
                'due_date'       => now()->addDays(7)->toDateString(),
                'status'         => 'borrowed',
            ]);

            foreach ($items as $bookId => $qty) {
                $borrowing->details()->create([
                    'book_id'  => $bookId,
                    'quantity' => $qty,
                ]);

                $books->get($bookId)->decrement('stock', $qty);
            }
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Peminjaman berhasil disimpan.');
    }

    // Proses pengembalian
    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return back()->withErrors(['return' => 'Transaksi ini sudah dikembalikan.']);
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update([
                'return_date' => now()->toDateString(),
                'status'      => 'returned',
            ]);

            foreach ($borrowing->details as $detail) {
                $detail->book->increment('stock', $detail->quantity);
            }
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Buku berhasil dikembalikan dan stok diperbarui.');
    }
}