<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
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
            'category_id' => [
                'required', 'exists:categories,id',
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
            'exists'       => ':attribute yang dipilih tidak tersedia.',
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
            'title'       => 'Judul buku',
            'author'      => 'Nama penulis',
            'year'        => 'Tahun terbit',
            'stock'       => 'Stok',
            'category_id' => 'Kategori',
        ];
    }

    public function index()
    {
        $books = Book::with('category')->get();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('books.create', compact('categories'));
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
        $book->load('category');
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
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