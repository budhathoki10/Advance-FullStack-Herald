@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <h1 class="mb-6 text-3xl font-bold">Course Details</h1>
<div class="mb-4 space-y-3">

    <p ><strong class="font-bold">ID:</strong> {{ $course->id }}</p>
    <p ><strong class="font-bold">Name:</strong> {{ $course->name }}</p>
    <p ><strong class="font-bold">Description:</strong> {{ $course->description }}</p>
    <p ><strong class="font-bold">Duration:</strong> {{ $course->duration }} weeks</p>
    <p ><strong class="font-bold">Fee:</strong> {{ number_format($course->fee, 2) }}</p>
    <p ><strong class="font-bold">Difficulty:</strong> {{ $course->difficulty }}</p>
    <p ><strong class="font-bold">Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

    </div>
<div class="flex flex-wrap gap-3"><a href="{{ route('courses.edit', $course) }}" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-sm text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400">Edit Course</a>
    <a href="{{ route('courses.index') }}" class="text-blue-700 underline">Back to Courses</a></div>
@endsection
