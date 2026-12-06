<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;

/**
 * Only lets the request pass if an admin is logged in.
 */
class AdminLoggedIn
{
    public function handle(Request $request, Closure $next)
    {
        $id = session('admin_id');

        if (! $id || ! Admin::whereKey($id)->exists()) {
            session()->forget('admin_id');
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
