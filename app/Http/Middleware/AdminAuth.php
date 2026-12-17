<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

/** Super-admin session guard (separate session key from restaurant owners). */
class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        $a = $request->session()->get('admin');
        if (!$a) return redirect('/admin/login');
        View::share('adminUser', $a);
        return $next($request);
    }
}
