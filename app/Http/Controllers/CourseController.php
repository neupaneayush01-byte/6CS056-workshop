<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Display courses belonging to the logged-in user.
    // Admins can see all courses.
    public function index()
    {
        $user = auth()->user();

        $courses = $user->role === 'admin'
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    // Search courses using Fetch API.
    public function search(Request $request)
    {
        $search = $request->input('search', '');

        $user = $request->user();

        // Admin can search all courses.
        if ($user->role === 'admin') {
            $query = Course::query();
        } else {
            // Normal users can search only their own courses.
            $query = $user->courses();
        }

        // Search by course name.
        $query->where('name', 'like', '%' . $search . '%');

        $courses = $query->latest()->get();

        return response()->json($courses);
    }

    // Display the course creation form.
    public function create()
    {
        return view('course.create');
    }

    // Store a new course and automatically assign its owner.
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $course = $request->user()
            ->courses()
            ->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    // Display a course only if the user is authorized.
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    // Display the edit form only if the user is authorized.
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    // Update a course only if the user is authorized.
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    // Delete a course only if the user is authorized.
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    // Validation rules for course data.
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => [
                'required',
                Rule::in(['Easy', 'Medium', 'Hard']),
            ],
            'is_active' => 'required|boolean',
        ];
    }
}
