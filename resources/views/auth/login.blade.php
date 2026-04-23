@extends('layouts.app')

@section('content')
    <h2>Admin Sign In</h2>
    <p>Log in with your username or email and password.</p>
    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <label>
            Username or Email
            <input type="text" name="login" value="{{ old('login') }}" required autofocus>
        </label>

        <label>
            Password
            <input type="password" name="password" required>
        </label>

        <button type="submit" class="button">Log In</button>
    </form>

    <p>
        Don't have an account? <a href="{{ route('register') }}">Register here</a>.
    </p>
@endsection
