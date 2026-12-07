@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h2>Login</h2>

    @if(session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <p>Email<br>
            <input type="email" name="email" value="{{ old('email') }}">
        </p>
        <p>Password<br>
            <input type="password" name="password">
        </p>

        <button type="submit">Login</button>
    </form>
@endsection