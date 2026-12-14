<x-layouts.app title="Edit Student">
    <h1 class="mb-2 text-2xl font-bold">Edit Student</h1>

    <form class="mx-auto w-full max-w-2xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8" action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <x-students.form :student="$student" />

        <button type="submit" class="mt-3 inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Update Student</button>
        <a href="{{ route('students.show', $student) }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2 font-medium text-slate-700 hover:bg-slate-100">Cancel</a>
    </form>
</x-layouts.app>
