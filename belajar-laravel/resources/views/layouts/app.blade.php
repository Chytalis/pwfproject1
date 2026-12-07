<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
</head>
<body>
    <header>
        <h1>Library System</h1>
        <nav>
    <a href="{{ route('dashboard') }}">Dashboard</a> |
    <a href="{{ route('categories.index') }}">Kategori</a> |
    <a href="{{ route('books.index') }}">Buku</a> |
    <a href="{{ route('members.index') }}">Anggota</a> |
    <a href="{{ route('borrowings.index') }}">Peminjaman</a>

    @can('manage-users')
        | <a href="{{ route('users.index') }}">Kelola Pengguna</a>
    @endcan

    @auth
        | <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @else
        | <a href="{{ route('login') }}">Login</a>
    @endauth
</nav>
        <hr>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <hr>
        <p>Library System</p>
    </footer>
</body>
</html>