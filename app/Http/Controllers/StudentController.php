<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Return only the Student page.
    // Student records will be loaded using Fetch API.
    public function index()
    {
        return view('student.list');
    }

    // Return student data using Fetch API.
    public function data(Request $request)
    {
        // Get search term.
        $search = $request->input('search', '');

        // Get requested page.
        $page = max(1, (int) $request->input('page', 1));

        // Number of students per page.
        $perPage = 10;

        // Create student query.
        $query = Student::query();

        // Apply search condition.
        if ($search !== '') {
            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');

            });
        }

        // Count matching students.
        $totalStudents = (clone $query)->count();

        // Calculate last page.
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Make sure requested page does not exceed last page.
        $page = min($page, $lastPage);

        // Retrieve students using pagination.
        $students = $query
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return JSON response.
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    // Display student creation form.
    public function create()
    {
        return view('student.create');
    }

    // Store student.
    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Display student details.
    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student,
        ]);
    }

    // Display edit form.
    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    // Update student.
    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // Delete student.
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Validation rules.
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],

            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
