<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

/**
 * Student login using email + student ID (from the students table).
 */
class StudentAuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        if (session()->has('student_login_id')) {
            return redirect()->route('my-courses.index');
        }

        return view('students.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'      => 'required|email',
            'student_id' => 'required|string',
        ]);

        $student = Student::where('email', $request->email)
            ->where('student_id', $request->student_id)
            ->first();

        if (! $student) {
            return back()->withErrors(['email' => 'Email or student ID is wrong'])->onlyInput('email');
        }

        $request->session()->regenerate();
        session()->forget('admin_id'); // admin or student, never both
        session(['student_login_id' => $student->id]);

        return redirect()->route('my-courses.index');
    }

    public function logout(Request $request)
    {
        session()->forget('student_login_id');
        $request->session()->regenerate();

        return redirect()->route('student.login');
    }
}
