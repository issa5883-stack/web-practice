<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Course;
use App\Models\Student;
use Database\Seeders\StudentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;
    private Student $student;
    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
        $this->course = Course::create(['course_name' => 'Math', 'course_code' => 'M1', 'course_description' => 'd', 'course_semester' => 1]);
        $this->student = $this->makeStudent('S1');
        $this->course->students()->attach($this->student->id);
    }

    private function makeStudent(string $id): Student
    {
        return Student::create(['student_id' => $id, 'name' => "Student $id", 'email' => "$id@example.com", 'college' => 'IT']);
    }

    private function save(array $grades)
    {
        return $this->withSession(['admin_id' => $this->admin->id])
            ->from('/admin/grades?course=' . $this->course->id)
            ->put(route('admin.grades.update', $this->course), ['grades' => $grades]);
    }

    public function test_maximum_grades_are_saved_and_total_is_shown(): void
    {
        $this->save([$this->student->id => ['midterm' => '40', 'final' => '60']])->assertSessionHasNoErrors();

        $this->get('/admin/grades?course=' . $this->course->id)->assertOk()->assertSee('<td class="total">100</td>', false);
        $this->get('/admin/dashboard')->assertOk()->assertSee('/admin/grades');

        $this->flushSession();
        $this->withSession(['student_login_id' => $this->student->id])
            ->get('/my-results')->assertOk()->assertSee('<td class="total">100</td>', false);
        $this->get('/my-courses')->assertOk()->assertSee('/my-results');
    }

    public function test_grades_out_of_range_are_rejected(): void
    {
        $id = $this->student->id;

        foreach ([['midterm', '40.01'], ['final', '60.01'], ['midterm', '-1'], ['final', 'abc']] as [$field, $value]) {
            $this->save([$id => [$field => $value]])->assertSessionHasErrors("grades.$id.$field");
        }
        $this->assertDatabaseHas('course_student', ['student_id' => $id, 'midterm' => null, 'final' => null]);

        $this->followingRedirects()->save([$id => ['midterm' => '41', 'final' => '50']])
            ->assertSee('The midterm grade cannot be more than 40.')->assertSee('value="41"', false);
    }

    public function test_total_waits_for_both_grades(): void
    {
        $this->save([$this->student->id => ['midterm' => '0', 'final' => '']])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('course_student', ['student_id' => $this->student->id, 'midterm' => 0, 'final' => null]);
        $this->get('/admin/grades?course=' . $this->course->id)->assertSee('<td class="total">—</td>', false);
    }

    public function test_student_not_enrolled_gets_no_grade(): void
    {
        $other = $this->makeStudent('S2');
        $this->save([$other->id => ['midterm' => '10', 'final' => '10']]);

        $this->assertDatabaseMissing('course_student', ['student_id' => $other->id]);
    }

    public function test_seeded_students_see_their_group_and_total(): void
    {
        $this->seed(StudentSeeder::class);
        $this->seed(StudentSeeder::class); // running it twice must not fail or duplicate

        $this->assertDatabaseCount('course_groups', 2);
        foreach (['5634' => ['A', 69], '2345' => ['B', 81]] as $studentId => [$group, $total]) {
            $student = Student::where('student_id', (string) $studentId)->sole();
            $this->assertSame(1, $student->courses()->count());
            $this->withSession(['student_login_id' => $student->id])->get('/my-results')
                ->assertSee("<td>$group</td>", false)
                ->assertSee("<td class=\"total\">$total</td>", false);
        }
    }

    public function test_admin_sees_the_group_of_each_student(): void
    {
        $this->seed(StudentSeeder::class);
        $course = Course::where('course_code', '2552')->sole();
        $course->students()->attach($this->student->id); // enrolled, no group chosen

        $this->withSession(['admin_id' => $this->admin->id])->get('/admin/grades?course=' . $course->id)
            ->assertSeeInOrder(['<th>Group</th>', '<td>Student S1</td>', '<td>—</td>',
                '<td>mohamed</td>', '<td>B</td>', '<td>sara</td>', '<td>A</td>'], false);
    }

    public function test_login_is_required(): void
    {
        $this->get('/admin/grades')->assertRedirect(route('admin.login'));
        $this->put(route('admin.grades.update', $this->course))->assertRedirect(route('admin.login'));
        $this->get('/my-results')->assertRedirect(route('student.login'));
    }
}
