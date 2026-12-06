<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseGroup;
use App\Models\Student;
use Illuminate\Http\Request;

/**
 * The logged-in student sees his courses and chooses a group for each one.
 * The student is the one who logged in with email + student ID (see StudentAuthController).
 */
class StudentScheduleController extends Controller
{
    public function index()
    {
        $student = $this->currentStudent();
        $courses = $student->courses()->with('groups')->get();

        // The group the student chose in each course: [course_id => CourseGroup]
        $chosen = [];
        foreach ($courses as $course) {
            $group = $course->groups->firstWhere('id', $course->pivot->course_group_id);
            if ($group) {
                $group->setRelation('course', $course);
                $chosen[$course->id] = $group;
            }
        }

        // For every group, which chosen group (in ANOTHER course) it conflicts with
        $conflicts = [];
        foreach ($courses as $course) {
            foreach ($course->groups as $group) {
                foreach ($chosen as $courseId => $other) {
                    if ($courseId !== $course->id && $group->conflictsWith($other)) {
                        $conflicts[$group->id] = $other;
                        break;
                    }
                }
            }
        }

        // Weekly schedule: one row per (day, group), sorted by day then start time
        $schedule = collect($chosen)
            ->flatMap(fn ($g) => collect($g->sortedDays())->map(fn ($day) => ['day' => $day, 'group' => $g]))
            ->sortBy(fn ($row) => array_search($row['day'], CourseGroup::DAYS) . $row['group']->start())
            ->values();

        return view('students.my-courses', compact('student', 'courses', 'chosen', 'conflicts', 'schedule'));
    }

    public function chooseGroup(Request $request, Course $course)
    {
        $student = $this->currentStudent();

        $request->validate([
            'course_group_id' => 'required|exists:course_groups,id',
        ]);

        // The student must be enrolled in this course
        $enrolled = $student->courses()->where('courses.id', $course->id)->exists();
        if (! $enrolled) {
            return back()->with('error', 'You are not enrolled in this course.');
        }

        // The group must belong to this course
        $group = CourseGroup::where('course_id', $course->id)->findOrFail($request->course_group_id);

        // Groups the student already chose in his OTHER courses
        $otherGroupIds = $student->courses()
            ->where('courses.id', '!=', $course->id)
            ->whereNotNull('course_student.course_group_id')
            ->pluck('course_student.course_group_id');

        $otherGroups = CourseGroup::with('course')->whereIn('id', $otherGroupIds)->get();

        foreach ($otherGroups as $other) {
            if ($group->conflictsWith($other)) {
                return back()->with('error',
                    "Time conflict: {$course->course_name} ({$group->label()}) conflicts with "
                    . "{$other->course->course_name} ({$other->label()})."
                );
            }
        }

        $student->courses()->updateExistingPivot($course->id, ['course_group_id' => $group->id]);

        return back()->with('success', "You chose group {$group->name} for {$course->course_name}.");
    }

    private function currentStudent(): Student
    {
        // The StudentLoggedIn middleware already made sure this exists
        return Student::findOrFail(session('student_login_id'));
    }
}
