@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h1 class="mb-2 text-2xl font-bold">Create Course</h1>

    <form class="w-full max-w-[400px]" action="{{ route('courses.store') }}" method="POST">
        @csrf

        @include('course._form')

        <button type="submit" class="mt-3 inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-sm text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400">Create Course</button>
        <a href="{{ route('courses.index') }}" class="text-blue-700 underline">Cancel</a>
    </form>
@endsection
