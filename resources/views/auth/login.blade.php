@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1 class="mb-2 text-2xl font-bold">Log in</h1>
    <p>Enter your account details to continue.</p>

    <form class="mx-auto mt-5 w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-sm" action="{{ url('/login') }}" method="POST">
        @csrf

        <x-form-input
            name="email"
            label="Email"
            type="email"
            autocomplete="email"
            required
            autofocus
        />

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium text-slate-700" for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Log in</button>
        <a href="{{ route('register') }}" class="ml-3 text-blue-700 hover:underline">Create an account</a>
    </form>
@endsection
