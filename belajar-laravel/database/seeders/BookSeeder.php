<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'Pemrograman PHP',                'author' => 'Budi Raharjo',     'year' => 2020, 'stock' => 5, 'category' => 'Pemrograman'],
            ['title' => 'Laravel untuk Pemula',           'author' => 'Sandhika Galih',   'year' => 2022, 'stock' => 3, 'category' => 'Pemrograman'],
            ['title' => 'Basis Data',                     'author' => 'Fathansyah',       'year' => 2018, 'stock' => 0, 'category' => 'Basis Data'],
            ['title' => 'Algoritma dan Pemrograman',      'author' => 'Rinaldi Munir',    'year' => 2016, 'stock' => 7, 'category' => 'Algoritma'],
            ['title' => 'Pemrograman Berorientasi Objek', 'author' => 'Rosa A.S.',        'year' => 2019, 'stock' => 2, 'category' => 'Pemrograman'],
            ['title' => 'Jaringan Komputer',              'author' => 'Andrew Tanenbaum', 'year' => 2021, 'stock' => 4, 'category' => 'Jaringan Komputer'],
            ['title' => 'Sistem Informasi Manajemen',     'author' => 'Jogiyanto',        'year' => 2017, 'stock' => 0, 'category' => 'Sistem Informasi'],
            ['title' => 'Keamanan Informasi',             'author' => 'Budi Rahardjo',    'year' => 2023, 'stock' => 6, 'category' => 'Sistem Informasi'],
        ];

        foreach ($books as $data) {
            $category = Category::where('name', $data['category'])->first();
            unset($data['category']);

            Book::create($data + ['category_id' => $category?->id]);
        }
    }
}