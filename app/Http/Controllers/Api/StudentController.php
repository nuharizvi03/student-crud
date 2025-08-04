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
            // 'id' => 'required|integer',
            'name' => 'required|string',
            'roll_number' => 'required|string',
            'class' => 'required|string',
            'section' => 'required|string',
            'email' => 'required|email',
            // no 'id' here
        ]);


        $student = \App\Models\Student::create($request->all());

    return response()->json([
        'message' => 'Student created successfully',
        'data' => $student
    ], 201);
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
