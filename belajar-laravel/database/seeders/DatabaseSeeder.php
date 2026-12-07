<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            BookSeeder::class,
            MemberSeeder::class,
        ]);

        User::create([
            'name'     => 'Admin Perpustakaan',
            'email'    => 'admin@example.com',
            'password' => 'password',
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Petugas Perpustakaan',
            'email'    => 'petugas@example.com',
            'password' => 'password',
            'role'     => 'petugas',
        ]);
    }
}