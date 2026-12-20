<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Course;
use App\Models\Student;
use Database\Seeders\StudentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/** Admin pages are for admins only, student pages are for students only. */
class AreaAccessTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;
    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(StudentSeeder::class);
        $this->admin = Admin::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => Hash::make('secret')]);
        $this->student = Student::where('student_id', '5634')->sole();
        Http::fake(['*' => Http::response([])]);
    }

    /** Calls every route that uses the middleware and checks where it redirects. */
    private function assertAllRedirect(string $middleware, string $to): void
    {
        $count = 0;
        foreach (Route::getRoutes() as $route) {
            if (in_array($middleware, $route->gatherMiddleware(), true) && ! str_ends_with($route->uri(), 'logout')) {
                $this->call($route->methods()[0], preg_replace('/\{\w+\}/', (string) Course::first()->id, $route->uri()))
                    ->assertRedirect(route($to));
                $count++;
            }
        }
        $this->assertGreaterThan(1, $count);
    }

    public function test_student_cannot_use_any_admin_route(): void
    {
        $this->withSession(['student_login_id' => $this->student->id]);

        $this->assertAllRedirect('admin', 'my-courses.index');
        $this->get('/admin/login')->assertRedirect(route('my-courses.index'));
        $this->get('/')->assertRedirect(route('my-courses.index'));
        $this->followingRedirects()->get('/admin/grades')->assertSee('This page is for admins only.');
    }

    public function test_admin_cannot_use_any_student_route(): void
    {
        $this->withSession(['admin_id' => $this->admin->id]);

        $this->assertAllRedirect('student', 'admin.dashboard');
        $this->get('/student/login')->assertRedirect(route('admin.dashboard'));
        $this->followingRedirects()->get('/my-results')->assertSee('This page is for students only.');
    }

    public function test_visitor_cannot_use_either(): void
    {
        $this->assertAllRedirect('admin', 'admin.login');
        $this->assertAllRedirect('student', 'student.login');
    }

    public function test_logging_in_as_one_ends_the_other(): void
    {
        $this->withSession(['student_login_id' => $this->student->id])
            ->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'secret'])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('admin_id')->assertSessionMissing('student_login_id');

        $this->post('/student/login', ['email' => 'sara@gmail.com', 'student_id' => '5634'])
            ->assertRedirect(route('my-courses.index'))
            ->assertSessionHas('student_login_id')->assertSessionMissing('admin_id');
    }

    public function test_public_menu_shows_only_your_own_area(): void
    {
        $this->get('/users')->assertSee('Student login')->assertSee('Admin login');

        $this->withSession(['student_login_id' => $this->student->id])
            ->get('/users')->assertSee('Student area')->assertDontSee('Admin');

        $this->flushSession();
        $this->withSession(['admin_id' => $this->admin->id])
            ->get('/users')->assertSee('Admin area')->assertDontSee('Student');
    }
}
