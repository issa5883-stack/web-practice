<?php

namespace App\Http\Middleware;

use App\Models\Student;
use Closure;
use Illuminate\Http\Request;

/**
 * Only lets the request pass if a student is logged in.
 * A logged-in admin is sent back to the admin pages.
 */
class StudentLoggedIn
{
    public function handle(Request $request, Closure $next)
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard')->with('error', 'This page is for students only.');
        }

        $id = session('student_login_id');

        if (! $id || ! Student::whereKey($id)->exists()) {
            session()->forget('student_login_id');
            return redirect()->route('student.login')->withErrors(['login' => 'Please log in as a student to open this page.']);
        }

    
        return $next($request);
    }
}
