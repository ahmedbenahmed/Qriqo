<?php

namespace App\Http\Middleware;

use App\Models\Restaurant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

/** Restaurant-owner session guard. Also signs out owners whose restaurant was suspended (unless a super admin is impersonating). */
class OwnerAuth
{
    public function handle(Request $request, Closure $next)
    {
        $o = $request->session()->get('owner');
        if (!$o || (isset($o['expires']) && $o['expires'] < time())) {
            $request->session()->forget('owner');
            return redirect('/account/login');
        }
        if (empty($o['impersonator']) && Restaurant::whereKey($o['rid'])->where('is_suspended', true)->exists()) {
            $request->session()->forget('owner');
            return redirect('/account/login')->with('err', 'تم إيقاف هذا الحساب. تواصل مع الدعم.');
        }
        \App\Models\Order::prune();
        View::share('owner', $o);
        return $next($request);
    }
}
