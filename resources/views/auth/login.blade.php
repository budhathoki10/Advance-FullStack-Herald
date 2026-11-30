@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Log in</h1>
    <p>Enter your account details to continue.</p>

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <x-form-input
            name="email"
            label="Email"
            type="email"
            autocomplete="email"
            required
            autofocus
        />

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
            >
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn">Log in</button>
        <a href="{{ route('register') }}">Create an account</a>
    </form>
@endsection
