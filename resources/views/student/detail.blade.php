<x-layouts.app title="Student Details">
<h1 class="mb-6 text-3xl font-bold">Student Details</h1>
<div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2">
<p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">ID:</strong> {{ $student->id }}</p>
<p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Name:</strong> {{ $student->name }}</p>
<p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Email:</strong> {{ $student->email }}</p>
<p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Phone:</strong> {{ $student->phone }}</p>
<p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Address:</strong> {{ $student->address }}</p>
<p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Date of Birth:</strong> {{ $student->date_of_birth?->format('d M Y') }}
</p>
<p class="rounded-lg border border-slate-100 bg-white p-4"><strong class="text-slate-500">Age:</strong> {{ $student->age ?? 'Not available' }}</p>
</div>
<div class="flex flex-wrap gap-3"><a href="{{ route('students.edit', $student) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Edit Student</a>
<a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 text-slate-700 hover:bg-slate-100">Back to Students</a></div>
</x-layouts.app>