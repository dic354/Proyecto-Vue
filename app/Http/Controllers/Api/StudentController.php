<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // GET /api/students
    public function index()
    {
        return Student::with('course')->get();
    }

    // POST /api/students
    public function store(Request $request)
    {
        return Student::create($request->all());
    }

    // GET /api/students/1
    public function show(Student $student)
    {
        return $student->load('course');
    }

    // PUT /api/students/1
    public function update(Request $request, Student $student)
    {
        $student->update($request->all());
        return $student;
    }

    // DELETE /api/students/1
    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(['message' => 'deleted']);
    }
}
