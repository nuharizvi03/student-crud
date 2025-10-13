<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;

class StudentController extends Controller
{
    // Display a listing of students
    public function index(): View
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // Show form to create a new student
    public function create(): View
    {
        return view('students.create');
    }

    // Store a new student in the database
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'roll_number' => 'required|string|unique:students,roll_number',
            'class'       => 'required|string',
            'section'     => 'required|string',
            'name'        => 'required|string',
            'email'       => 'required|email|unique:students,email',
        ]);

        try {
            $student = Student::create($validated);
        } catch (QueryException $e) {
            if ($e->errorInfo[1] === 1062) { // duplicate entry
                return response()->json([
                    'message' => 'A student with that roll number or email already exists.'
                ], 422);
            }
            throw $e;
        }

        return response()->json([
            'message' => 'Student created successfully',
            'student' => $student
        ], 201);
    }

    // Show details of a single student
    public function show(Student $student): View
    {
        return view('students.show', compact('student'));
    }

    // Show form to edit an existing student
    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    // Update a student in the database
    public function update(Request $request, Student $student): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'roll_number' => 'required|string|unique:students,roll_number,' . $student->id,
            'class' => 'required|string|max:50',
            'section' => 'required|string|max:10',
            'email' => 'required|email|unique:students,email,' . $student->id,
        ]);

        $student->update($request->only(['roll_number','class','section','name','email']));

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    // Delete a student from the database
    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();
        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
