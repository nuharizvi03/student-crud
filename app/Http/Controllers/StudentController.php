<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Display a listing of students
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // Show form to create a new student
    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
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
        throw $e; // rethrow unexpected
    }

    return response()->json([
        'message' => 'Student created successfully',
        'student' => $student
    ], 201);
}



    // Show details of a single student
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // Show form to edit an existing student
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Update student in database
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'roll_number' => 'required|string|unique:students,roll_number,' . $student->id,
            'class' => 'required|string|max:50',
            'section' => 'required|string|max:10',
            'email' => 'required|email|unique:students,email,' . $student->id,
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully.');
    }

    // Delete student from database
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')
                         ->with('success', 'Student deleted successfully.');
    }
}
