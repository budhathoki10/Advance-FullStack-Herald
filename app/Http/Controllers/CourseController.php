<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->with('user')->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

    // this means that if the user is an admin, it will retrieve all courses from the database and order them by the latest created_at timestamp. If the user is not an admin, it will retrieve only the courses associated with that user and order them by the latest created_at timestamp. The resulting collection of courses is then passed to the view for rendering.
    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $course = $request->user()->courses()->create(
            $request->validate($this->rules()),
        );

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'is_active' => 'boolean',
        ];
    }
}
