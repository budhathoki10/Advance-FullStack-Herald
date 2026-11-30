@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Create an account</h1>
    <p>User registration form.</p>

    <form action="{{ url('/register') }}" method="POST">
        @csrf

        <x-form-input
            name="name"
            label="Name"
            autocomplete="name"
            required
            autofocus
        />

        <x-form-input
            name="email"
            label="Email"
            type="email"
            autocomplete="email"
            required
        />

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
                minlength="8"
                required
            >
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
                minlength="8"
                required
            >
        </div>

        <button type="submit" class="btn">Register</button>
    </form>
@endsection
