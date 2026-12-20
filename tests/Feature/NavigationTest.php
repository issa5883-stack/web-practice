<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\StudentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    private function assertActive(string $url, string $label): void
    {
        $html = $this->get($url)->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'class="main-nav"'), $url);
        $this->assertSame(1, substr_count($html, 'aria-current="page"'), $url);
        $this->assertMatchesRegularExpression('/aria-current="page"\s*>' . $label . '</', $html, $url);
    }

    public function test_every_admin_page_has_the_menu(): void
    {
        $this->seed(StudentSeeder::class);
        $admin = Admin::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'x']);
        $this->withSession(['admin_id' => $admin->id]);
        $student = Student::first()->id;
        $course = Course::first()->id;

        foreach ([
            '/admin/dashboard' => 'Dashboard',
            '/students' => 'Students', '/students/create' => 'Students', "/students/$student/edit" => 'Students',
            '/course' => 'Courses', '/course/create' => 'Courses', "/course/$course/edit" => 'Courses',
            '/enrollments' => 'Enrollments', '/enrollments/index' => 'Enrollments',
            '/admin/groups' => 'Groups', "/admin/grades?course=$course" => 'Grades',
        ] as $url => $label) {
            $this->assertActive($url, $label);
        }
    }

    public function test_every_student_page_has_the_menu(): void
    {
        $this->seed(StudentSeeder::class);
        $this->withSession(['student_login_id' => Student::first()->id]);

        $this->assertActive('/my-courses', 'My courses');
        $this->assertActive('/my-results', 'My results');
    }

    public function test_home_users_and_prayer_have_the_menu(): void
    {
        Http::fake([
            'jsonplaceholder.typicode.com/*' => Http::response([]),
            'api.aladhan.com/*' => Http::response(null, 500),
        ]);

        // Visitor: no logout button
        $this->assertActive('/users', 'Users');
        $this->assertActive('/prayer', 'Prayer times');
        $this->get('/users')->assertSee('Sign in')->assertDontSee('Logout');

        $this->actingAs(User::factory()->create());
        $this->assertActive('/home', 'Home');
        $this->assertActive('/users', 'Users');
        $this->get('/prayer')->assertSee('action="' . route('logout') . '"', false);
    }

    public function test_login_pages_link_to_each_other(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee(route('student.login'));
        $this->get('/student/login')->assertOk()->assertSee(route('admin.login'));
    }
}
