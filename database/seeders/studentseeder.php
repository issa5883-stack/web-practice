<?php

namespace Database\Seeders;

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
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}