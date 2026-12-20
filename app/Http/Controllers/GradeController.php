<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Admin: enter midterm (max 40) and final (max 60) for the students of a course.
 * Student: see his own results.
 */
class GradeController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::orderBy('course_name')->get();
        $course = $courses->firstWhere('id', (int) $request->query('course'));
        $students = $course ? $course->students()->orderBy('name')->get() : collect();

        return view('admin.grades', compact('courses', 'course', 'students'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'grades'           => ['required', 'array'],
            'grades.*'         => ['array'],
            'grades.*.midterm' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:' . Enrollment::MIDTERM_MAX],
            'grades.*.final'   => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:' . Enrollment::FINAL_MAX],
        ], [
            'grades.*.midterm.max' => 'The midterm grade cannot be more than :max.',
            'grades.*.final.max'   => 'The final grade cannot be more than :max.',
            'grades.*.*.min'       => 'The grade cannot be less than 0.',
            'grades.*.*.numeric'   => 'The grade must be a number.',
            'grades.*.*.decimal'   => 'The grade can have at most 2 decimal places.',
        ]);

        $grades = $request->input('grades');

        DB::transaction(function () use ($course, $grades) {
            // Only students enrolled in this course can get a grade
            foreach ($course->students()->get() as $student) {
                if (isset($grades[$student->id])) {
                    $course->students()->updateExistingPivot($student->id, [
                        'midterm' => $grades[$student->id]['midterm'] ?? null,
                        'final'   => $grades[$student->id]['final'] ?? null,
                    ]);
                }
            }
        });

        return redirect()->route('admin.grades.index', ['course' => $course->id])
            ->with('success', "Grades of {$course->course_name} saved.");
    }

    public function results()
    {
        // The StudentLoggedIn middleware already made sure this exists
        $student = Student::findOrFail(session('student_login_id'));
        $courses = $student->courses()->with('groups')->orderBy('course_name')->get();

        return view('students.results', compact('student', 'courses'));
    }
}
