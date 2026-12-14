<x-layouts.app title="Edit Student">
    <h1 class="mb-2 text-2xl font-bold">Edit Student</h1>

    <form class="w-full max-w-[400px]" action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <x-students.form :student="$student" />

        <button type="submit" class="mt-3 inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-sm text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-400">Update Student</button>
        <a href="{{ route('students.show', $student) }}" class="text-blue-700 underline">Cancel</a>
    </form>
</x-layouts.app>
