<?php

namespace App\Http\Controllers;

class BookController extends Controller
{
    public function index()
    {
        $books = [
            ['title' => 'Pemrograman PHP',                'author' => 'Budi Raharjo',     'year' => 2020, 'stock' => 5],
            ['title' => 'Laravel untuk Pemula',           'author' => 'Sandhika Galih',   'year' => 2022, 'stock' => 3],
            ['title' => 'Basis Data',                     'author' => 'Fathansyah',       'year' => 2018, 'stock' => 0],
            ['title' => 'Algoritma dan Pemrograman',      'author' => 'Rinaldi Munir',    'year' => 2016, 'stock' => 7],
            ['title' => 'Pemrograman Berorientasi Objek', 'author' => 'Rosa A.S.',        'year' => 2019, 'stock' => 2],
            ['title' => 'Jaringan Komputer',              'author' => 'Andrew Tanenbaum', 'year' => 2021, 'stock' => 4],
            ['title' => 'Sistem Informasi Manajemen',     'author' => 'Jogiyanto',        'year' => 2017, 'stock' => 0],
            ['title' => 'Keamanan Informasi',             'author' => 'Budi Rahardjo',    'year' => 2023, 'stock' => 6],
        ];

        return view('books.index', compact('books'));
    }

    public function show($id)
    {
        $stock = 7;

        return view('books.show', compact('id', 'stock'));
    }
}