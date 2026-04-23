@extends('layouts.app')

@section('content')
    <h2>Create Account</h2>
    <p>Register a new administrator account.</p>
    <form method="POST" action="{{ route('register.post') }}">
        @csrf

        <label>
            Name
            <input type="text" name="name" value="{{ old('name') }}" required autofocus>
        </label>

        <label>
            Username
            <input type="text" name="username" value="{{ old('username') }}" required>
        </label>

        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>

        <label>
            Password
            <input type="password" name="password" required>
        </label>

        <label>
            Confirm Password
            <input type="password" name="password_confirmation" required>
        </label>

        <button type="submit" class="button">Register</button>
    </form>

    <p>
        Already have an account? <a href="{{ route('login') }}">Log in</a>.
    </p>
@endsection
