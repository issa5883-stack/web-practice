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
use App\Http\Middleware\StudentLoggedIn;
use App\Http\Middleware\AdminLoggedIn;


Route::get('/', function () {
    return redirect('/students');
});

Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');

Route::resource('course', CourseController::class);
route::get('/admin/login', [AdminController::class, 'loginform'])->name('admin.login');
route::post('/admin/login', [AdminController::class, 'login'])->name('adminlogin.submit');
route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

route::get('/enrollments',[EnrollementsController::class, 'create'])->name('enrollments.create');
route::post('/enrollments',[EnrollementsController::class, 'store'])->name('enrollments.store');
route::get('/enrollments/index',[EnrollementsController::class, 'index'])->name('enrollments.index');

// Sign up / Sign in
Route::get('/sign_up', [AuthController::class, 'showSignUp'])->name('sign_up');
Route::post('/sign_up', [AuthController::class, 'signUp'])->name('sign_up.submit');
Route::get('/login', [AuthController::class, 'showSignIn'])->name('login');
Route::post('/login', [AuthController::class, 'signIn'])->name('login.submit');
Route::get('/home', [AuthController::class, 'home'])->name('home')->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
// Users API
route::get('/users', [UserApiController::class, 'index'])->name('users.index');
Route::get('/prayer', [PrayerController::class, 'index'])->name('prayer');

// Course groups (A, B) with their days and time - admin only
Route::middleware(AdminLoggedIn::class)->group(function () {
    Route::get('/admin/groups', [CourseGroupController::class, 'index'])->name('admin.groups.index');
    Route::post('/admin/groups', [CourseGroupController::class, 'store'])->name('admin.groups.store');
    Route::delete('/admin/groups/{group}', [CourseGroupController::class, 'destroy'])->name('admin.groups.destroy');
});

// Student login (email + student ID)
Route::get('/student/login', [StudentAuthController::class, 'showLogin'])->name('student.login');
Route::post('/student/login', [StudentAuthController::class, 'login'])->name('student.login.submit');
Route::post('/student/logout', [StudentAuthController::class, 'logout'])->name('student.logout');

// Student: see my courses and choose a group (no time conflicts allowed)
Route::middleware(StudentLoggedIn::class)->group(function () {
    Route::get('/my-courses', [StudentScheduleController::class, 'index'])->name('my-courses.index');
    Route::post('/my-courses/{course}/group', [StudentScheduleController::class, 'chooseGroup'])->name('my-courses.choose');
});
