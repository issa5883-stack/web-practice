<?php

namespace App\Http\Middleware;

use App\Models\Student;
use Closure;
use Illuminate\Http\Request;

/**
 * Only lets the request pass if a student is logged in.
 */
class StudentLoggedIn
{
    public function handle(Request $request, Closure $next)
    {
        $id = session('student_login_id');

        if (! $id || ! Student::whereKey($id)->exists()) {
            session()->forget('student_login_id');
            return redirect()->route('student.login');
        }

        return $next($request);
    }
}
