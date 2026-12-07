<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function viewAny(User $user): bool
    {
        return true;                         // semua user login boleh melihat daftar buku
    }

    public function view(User $user, Book $book): bool
    {
        return true;                         // dan melihat detail satu buku
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'petugas']);
    }

    public function update(User $user, Book $book): bool
    {
        return in_array($user->role, ['admin', 'petugas']);
    }

    public function delete(User $user, Book $book): bool
    {
        return $user->role === 'admin';      // hanya admin yang boleh menghapus
    }

    public function restore(User $user, Book $book): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, Book $book): bool
    {
        return $user->role === 'admin';
    }
}