<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // GET /api/courses
    public function index()
    {
        return Course::all();
    }

    // POST /api/courses
    public function store(Request $request)
    {
        return Course::create($request->all());
    }

    // GET /api/courses/1
    public function show(Course $course)
    {
        return $course;
    }

    // PUT /api/courses/1
    public function update(Request $request, Course $course)
    {
        $course->update($request->all());
        return $course;
    }

    // DELETE /api/courses/1
    public function destroy(Course $course)
    {
        $course->delete();
        return response()->json(['message' => 'deleted']);
    }
}
