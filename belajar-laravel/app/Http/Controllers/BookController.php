<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // READ - daftar buku
    public function index()
    {
        $books = Book::all();

        return view('books.index', compact('books'));
    }

    // CREATE - tampilkan form tambah
    public function create()
    {
        return view('books.create');
    }

    // STORE - simpan data baru
    public function store(Request $request)
    {
        Book::create([
            'title'  => $request->title,
            'author' => $request->author,
            'year'   => $request->year,
            'stock'  => $request->stock,
        ]);

        return redirect()->route('books.index');
    }

    // READ - detail buku (Route Model Binding)
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    // UPDATE - tampilkan form edit
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // UPDATE - simpan perubahan
    public function update(Request $request, Book $book)
    {
        $book->update([
            'title'  => $request->title,
            'author' => $request->author,
            'year'   => $request->year,
            'stock'  => $request->stock,
        ]);

        return redirect()->route('books.index');
    }

    // DELETE - hapus data
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index');
    }
}