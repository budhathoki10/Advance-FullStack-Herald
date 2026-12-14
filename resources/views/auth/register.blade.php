@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1 class="mb-2 text-2xl font-bold">Create an account</h1>
    <p>User registration form.</p>

    <form class="mx-auto mt-5 w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-sm" action="{{ url('/register') }}" method="POST">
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

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium text-slate-700" for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
                minlength="8"
                required
                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label class="mb-1 block text-sm font-medium text-slate-700" for="password_confirmation">Confirm password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
                minlength="8"
                required
                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Register</button>
    </form>
@endsection
