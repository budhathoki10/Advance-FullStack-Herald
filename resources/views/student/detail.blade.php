<x-layouts.app title="Student Details">
<h1 class="mb-6 text-3xl font-bold">Student Details</h1>
<div class="mb-4 space-y-3">
<p ><strong class="font-bold">ID:</strong> {{ $student->id }}</p>
<p ><strong class="font-bold">Name:</strong> {{ $student->name }}</p>
<p ><strong class="font-bold">Email:</strong> {{ $student->email }}</p>
<p ><strong class="font-bold">Phone:</strong> {{ $student->phone }}</p>
<p ><strong class="font-bold">Address:</strong> {{ $student->address }}</p>
<p ><strong class="font-bold">Date of Birth:</strong> {{ $student->date_of_birth?->format('d M Y') }}
</p>
<p ><strong class="font-bold">Age:</strong> {{ $student->age ?? 'Not available' }}</p>
</div>
<div class="flex flex-wrap gap-3"><a href="{{ route('students.edit', $student) }}" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-sm text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400">Edit Student</a>
<a href="{{ route('students.index') }}" class="text-blue-700 underline">Back to Students</a></div>
</x-layouts.app>