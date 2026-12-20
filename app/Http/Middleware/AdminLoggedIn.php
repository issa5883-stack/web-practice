<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;

/**
 * Only lets the request pass if an admin is logged in.
 * A logged-in student is sent back to the student pages.
 */
class AdminLoggedIn
{
    public function handle(Request $request, Closure $next)
    {
        $id = session('admin_id');

        if (! $id || ! Admin::whereKey($id)->exists()) {
            session()->forget('admin_id');

            if (session()->has('student_login_id')) {
                return redirect()->route('my-courses.index')->with('error', 'This page is for admins only.');
            }

            return redirect()->route('admin.login')->withErrors(['login' => 'Please log in as admin to open this page.']);
        }

        return $next($request);
    }
}
