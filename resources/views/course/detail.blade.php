@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <h1 class="mb-6 text-3xl font-bold">Course Details</h1>
<div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2">

    <p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">ID:</strong> {{ $course->id }}</p>
    <p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Name:</strong> {{ $course->name }}</p>
    <p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Description:</strong> {{ $course->description }}</p>
    <p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Duration:</strong> {{ $course->duration }} weeks</p>
    <p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Fee:</strong> {{ number_format($course->fee, 2) }}</p>
    <p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Difficulty:</strong> {{ $course->difficulty }}</p>
    <p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

    </div>
<div class="flex flex-wrap gap-3"><a href="{{ route('courses.edit', $course) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Edit Course</a>
    <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-slate-700 hover:bg-slate-100">Back to Courses</a></div>
@endsection
