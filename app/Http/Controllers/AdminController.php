<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function loginform()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        if (session()->has('student_login_id')) {
            return redirect()->route('my-courses.index');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            $request->session()->regenerate();
            session()->forget('student_login_id'); // admin or student, never both
            session(['admin_id' => $admin->id]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'email or password is wrong'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        session()->forget('admin_id');
        $request->session()->regenerate();
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $admin = Admin::find(session('admin_id'));

        if (! $admin) {
            return redirect()->route('admin.login');
        }

        $courses = Course::with('groups')->orderBy('course_name')->get();

        return view('admin.dashboard', compact('admin', 'courses'));
    }
}
