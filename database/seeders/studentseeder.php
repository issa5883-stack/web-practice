<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'student_id' => '123456',
                'name'       => 'John Doe',
                'email'      => 'john@example.com',
                'college'    => 'Engineering',
            ],
            [
                'student_id' => '789012',
                'name'       => 'Jane Smith',
                'email'      => 'jane@example.com',
                'college'    => 'Business',
            ],
            [
                'student_id' => '5634',
                'name'       => 'sara',
                'email'      => 'sara@gmail.com',
                'college'    => 'limu',
            ],
            [
                'student_id' => '2345',
                'name'       => 'mohamed',
                'email'      => 'mohamed@gmail.com',
                'college'    => 'limu',
            ],
        ];

        foreach ($students as $student) {
            // Safe to run again: a student who already exists is not added twice
            Student::firstOrCreate(['student_id' => $student['student_id']], $student);
        }

        $this->seedResults();
    }

    /**
     * Put sara and mohamed in a group of the "database" course, with grades,
     * so they appear in My Results.
     */
    private function seedResults(): void
    {
        $course = Course::firstOrCreate(['course_code' => '2552'], [
            'course_name'        => 'database',
            'course_description' => 'database',
            'course_semester'    => 4,
            'prerequisite'       => true,
        ]);

        $results = [
            // student_id => group, day, midterm (max 40), final (max 60)
            '5634' => ['group' => 'A', 'day' => 'Sunday', 'midterm' => 13, 'final' => 56],
            '2345' => ['group' => 'B', 'day' => 'Monday', 'midterm' => 31, 'final' => 50],
        ];

        foreach ($results as $studentId => $result) {
            $group = $course->groups()->firstOrCreate(['name' => $result['group']], [
                'days'       => [$result['day']],
                'start_time' => '08:00',
                'end_time'   => '10:00',
            ]);

            $student = Student::where('student_id', (string) $studentId)->firstOrFail();

            // Do not change the group or grades of a student who is already enrolled
            if (! $student->courses()->where('courses.id', $course->id)->exists()) {
                $student->courses()->attach($course->id, [
                    'course_group_id' => $group->id,
                    'midterm'         => $result['midterm'],
                    'final'           => $result['final'],
                ]);
            }
        }
    }
}