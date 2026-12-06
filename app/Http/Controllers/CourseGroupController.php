<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseGroup;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Admin only: one page to add groups to courses.
 * Steps: choose course -> choose days -> write time -> write group name.
 */
class CourseGroupController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::with('groups')->orderBy('course_name')->get();
        $days = CourseGroup::DAYS;
        $selectedCourse = old('course_id', $request->query('course'));

        return view('admin.groups', compact('courses', 'days', 'selectedCourse'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id'  => ['required', 'exists:courses,id'],
            'days'       => ['required', 'array', 'min:1'],
            'days.*'     => [Rule::in(CourseGroup::DAYS)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i', 'after:start_time'],
            'name'       => ['required', 'string', 'max:5',
                             Rule::unique('course_groups')->where('course_id', $request->course_id)],
        ], [
            'course_id.required' => 'Choose a course.',
            'days.required'      => 'Choose at least one day.',
            'end_time.after'     => 'The end time must be after the start time.',
            'name.unique'        => 'This course already has a group with this name.',
        ]);

        $data['name'] = strtoupper($data['name']);
        $data['days'] = array_values(array_unique($data['days']));
        $group = CourseGroup::create($data);

        return redirect()->route('admin.groups.index', ['course' => $group->course_id])
            ->with('success', "Group {$group->name} added to {$group->course->course_name}.");
    }

    public function destroy(CourseGroup $group)
    {
        $group->delete();

        return back()->with('success', "Group {$group->name} of {$group->course->course_name} deleted.");
    }
}
