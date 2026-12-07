<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index()
    {
        // Jika bukan admin, Laravel otomatis menolak dengan 403
        Gate::authorize('manage-users');

        $users = User::all();

        return view('users.index', compact('users'));
    }
}