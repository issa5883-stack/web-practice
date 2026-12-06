<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class EnrollementsController extends Controller
{
    public function create()
    {
        $students = Student::all();
        $courses = Course::all();
        return view('Enrollments.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        $course = Course::findOrFail($request->course_id);
        $course->students()->syncWithoutDetaching($request->student_ids);

        return redirect()->back()->with('success', 'Students enrolled successfully.');
    }
    public function index()
    {
        $students = Student::all();
        $courses = Course::with('students')->get();
        return view('Enrollments.index', compact('students', 'courses'));
    }
}
