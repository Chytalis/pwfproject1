<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /**
     * Aturan validasi (dipakai untuk store dan update).
     * Pada update, judul milik buku itu sendiri dikecualikan dari cek unique.
     */
    private function rules(?Book $book = null): array
    {
        return [
            'title' => [
                'required', 'string', 'min:3', 'max:255',
                Rule::unique('books', 'title')->ignore($book?->id),
            ],
            'author' => [
                'required', 'string', 'min:3', 'max:100',
                'regex:/^[\pL\s.,\'-]+$/u',
            ],
            'year' => [
                'required', 'integer', 'digits:4', 'min:1900', 'max:' . date('Y'),
            ],
            'stock' => [
                'required', 'integer', 'min:0', 'max:1000',
            ],
        ];
    }

    private function messages(): array
    {
        return [
            'required'     => ':attribute wajib diisi.',
            'string'       => ':attribute harus berupa teks.',
            'integer'      => ':attribute harus berupa bilangan bulat.',
            'digits'       => ':attribute harus terdiri dari :digits digit.',
            'unique'       => ':attribute sudah terdaftar, gunakan yang lain.',
            'min.string'   => ':attribute minimal :min karakter.',
            'max.string'   => ':attribute maksimal :max karakter.',
            'min.numeric'  => ':attribute tidak boleh kurang dari :min.',
            'max.numeric'  => ':attribute tidak boleh lebih dari :max.',
            'author.regex' => 'Nama penulis hanya boleh berisi huruf, spasi, titik, koma, apostrof, dan tanda hubung.',
        ];
    }

    private function attributes(): array
    {
        return [
            'title'  => 'Judul buku',
            'author' => 'Nama penulis',
            'year'   => 'Tahun terbit',
            'stock'  => 'Stok',
        ];
    }

    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes()
        );

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate(
            $this->rules($book),
            $this->messages(),
            $this->attributes()
        );

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}