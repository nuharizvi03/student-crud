<?php

namespace App\Http\Controllers\Api;

use App\Models\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class StudentController extends Controller
{
    public function index()
    {
        // return all students
        return response()->json(Student::all());
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'roll_number' => 'required',
        'class' => 'required',
        'section' => 'required',
        'name' => 'required',
        'email' => 'required|email|unique:students,email',
    ]);

    $student = Student::create($validated);

    return response()->json([
        'message' => 'Student created successfully',
        'student' => $student
    ], 201);  // <-- Make sure status is 201 Created
}


    public function show($id)
    {
        return response()->json(Student::findOrFail($id));
    }

    public function update(Request $request, $id)
{
    \Log::info("Update called for student id: $id");
    $student = Student::findOrFail($id);

    $request->validate([
        'id' => 'sometimes|required|integer',
        'name' => 'sometimes|required|string',
        'roll_number' => 'sometimes|required|string',
        'class' => 'sometimes|required|string',
        'section' => 'sometimes|required|string',
        'email' => 'sometimes|required|email',
    ]);

    $student->update($request->except('id'));

    return response()->json([
        'message' => 'Student updated successfully',
        'data' => $student
    ]);
}

    public function destroy($id)
{
    $student = Student::findOrFail($id);
    $student->delete();

    return response()->json([
        'message' => 'Student deleted successfully'
    ], 204);  // 204 No Content means success with no response body
}

}
