<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::when($request->search, function ($query, $search) {
            $query->where('course_name', 'like', "%{$search}%");
        })->get();

        return view('course.index', compact('courses'));
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_name'        => 'required|string|max:255',
            'course_code'        => 'required|string|max:255',
            'course_description' => 'required|string|max:255',
            'course_semester'    => 'required|integer',
            'prerequisite'       => 'nullable|boolean',
            'pdf'                => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')->store('courses', 'public');
        }

        Course::create($data);

        return redirect()->route('course.index');
    }

    public function edit(Course $course)
    {
        return view('course.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'course_name'        => 'required|string|max:255',
            'course_code'        => 'required|string|max:255',
            'course_description' => 'required|string|max:255',
            'course_semester'    => 'required|integer',
            'prerequisite'       => 'nullable|boolean',
            'pdf'                => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if ($request->hasFile('pdf')) {
            // delete the old PDF, then save the new one
            if ($course->pdf) {
                Storage::disk('public')->delete($course->pdf);
            }
            $data['pdf'] = $request->file('pdf')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('course.index')->with('success', 'Course updated');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('course.index');
    }
}