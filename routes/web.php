<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EnrollementsController;
use App\Http\Controllers\UserApiController;
use App\Http\Controllers\PrayerController;
use App\Http\Controllers\CourseGroupController;
use App\Http\Controllers\StudentScheduleController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\GradeController;


Route::get('/', function () {
    return session()->has('student_login_id') && ! session()->has('admin_id')
        ? redirect()->route('my-courses.index')
        : redirect('/students');
});

/*
|--------------------------------------------------------------------------
| Public pages (no login needed)
|--------------------------------------------------------------------------
*/

// Admin login
Route::get('/admin/login', [AdminController::class, 'loginform'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('adminlogin.submit');

// Student login (email + student ID)
Route::get('/student/login', [StudentAuthController::class, 'showLogin'])->name('student.login');
Route::post('/student/login', [StudentAuthController::class, 'login'])->name('student.login.submit');

// Sign up / Sign in (users)
Route::get('/sign_up', [AuthController::class, 'showSignUp'])->name('sign_up');
Route::post('/sign_up', [AuthController::class, 'signUp'])->name('sign_up.submit');
Route::get('/login', [AuthController::class, 'showSignIn'])->name('login');
Route::post('/login', [AuthController::class, 'signIn'])->name('login.submit');
Route::get('/home', [AuthController::class, 'home'])->name('home')->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Users API
Route::get('/users', [UserApiController::class, 'index'])->name('users.index');
Route::get('/prayer', [PrayerController::class, 'index'])->name('prayer');

/*
|--------------------------------------------------------------------------
| Admin pages - middleware "admin" (App\Http\Middleware\AdminLoggedIn)
| Not logged in as admin -> redirected to /admin/login
|--------------------------------------------------------------------------
*/
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

    // Students
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
    Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
    Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');

    // Courses
    Route::resource('course', CourseController::class);

    // Enrollments
    Route::get('/enrollments', [EnrollementsController::class, 'create'])->name('enrollments.create');
    Route::post('/enrollments', [EnrollementsController::class, 'store'])->name('enrollments.store');
    Route::get('/enrollments/index', [EnrollementsController::class, 'index'])->name('enrollments.index');

    // Course groups (A, B) with their days and time
    Route::get('/admin/groups', [CourseGroupController::class, 'index'])->name('admin.groups.index');
    Route::post('/admin/groups', [CourseGroupController::class, 'store'])->name('admin.groups.store');
    Route::delete('/admin/groups/{group}', [CourseGroupController::class, 'destroy'])->name('admin.groups.destroy');

    // Grades: midterm (max 40) + final (max 60)
    Route::get('/admin/grades', [GradeController::class, 'index'])->name('admin.grades.index');
    Route::put('/admin/grades/{course}', [GradeController::class, 'update'])->name('admin.grades.update');
});

/*
|--------------------------------------------------------------------------
| Student pages - middleware "student" (App\Http\Middleware\StudentLoggedIn)
| Not logged in as student -> redirected to /student/login
|--------------------------------------------------------------------------
*/
Route::middleware('student')->group(function () {
    Route::post('/student/logout', [StudentAuthController::class, 'logout'])->name('student.logout');

    // See my courses and choose a group (no time conflicts allowed)
    Route::get('/my-courses', [StudentScheduleController::class, 'index'])->name('my-courses.index');
    Route::post('/my-courses/{course}/group', [StudentScheduleController::class, 'chooseGroup'])->name('my-courses.choose');

    // My grades in each course
    Route::get('/my-results', [GradeController::class, 'results'])->name('my-results');
});
