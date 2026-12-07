<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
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

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}