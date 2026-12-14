@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1 class="mb-2 text-2xl font-bold">Log in</h1>
    <p>Enter your account details to continue.</p>

    <form class="mt-4 w-full max-w-[400px]" action="{{ url('/login') }}" method="POST">
        @csrf

        <x-form-input
            name="email"
            label="Email"
            type="email"
            autocomplete="email"
            required
            autofocus
        />

        <div class="mb-4">
            <label class="mb-1 block" for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
                class="w-full max-w-[400px] border border-gray-300 bg-white p-1.5 focus:outline-2 focus:outline-offset-2 focus:outline-blue-700"
            >
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-sm text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400">Log in</button>
        <a href="{{ route('register') }}" class="ml-3 text-blue-700 hover:underline">Create an account</a>
    </form>
@endsection
