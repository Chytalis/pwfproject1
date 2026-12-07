<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
        CategorySeeder::class,
        BookSeeder::class,
        ]);

    User::create([
    'name'     => 'User',
    'email'    => 'test@example.com',
    'password' => 'password',   // otomatis di-hash oleh cast 'hashed' di model User
]);
    }
}
