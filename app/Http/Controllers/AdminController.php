<?php

namespace App\Http\Controllers;

use App\Models\AdminUser;
use App\Models\Restaurant;
use App\Models\User;
use App\Support\LegacyHash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

/** Platform-owner area. Its own session key ("admin"), separate from restaurant owners. */
class AdminController extends Controller
{
    private const PLANS = ['Free', 'Pro', 'Chain'];

    public function loginForm() { return view('admin.login'); }

    public function login(Request $r)
    {
        $r->validate(['email' => 'required', 'password' => 'required']);
        $email = strtolower(trim($r->input('email')));
        $key = 'admin-login:' . $r->ip() . '|' . $email;

        // Brute-force guard: 5 failures per IP+email -> locked for 10 minutes.
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['login' => 'محاولات كثيرة. حاول بعد 10 دقائق.']);
        }
        $admin = AdminUser::where('email', $email)->first();
        if (!$admin || !LegacyHash::check($r->input('password'), $admin->password)) {
            RateLimiter::hit($key, 600);
            return back()->withErrors(['login' => 'البيانات غير صحيحة']);
        }
        RateLimiter::clear($key);
        if (LegacyHash::isLegacy($admin->password)) $admin->update(['password' => Hash::make($r->input('password'))]);
        $r->session()->regenerate();
        $r->session()->put('admin', ['id' => $admin->id, 'email' => $admin->email]);
        return redirect('/admin');
    }

    public function logout(Request $r)
    {
        $r->session()->forget('admin');
        return redirect('/admin/login');
    }

    public function index(Request $r)
    {
        $q = trim((string) $r->query('q'));
        $query = Restaurant::query();
        if ($q !== '') {
            $like = '%' . addcslashes($q, '\\%_') . '%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)->orWhere('slug', 'like', $like)
                  ->orWhereIn('id', User::where('email', 'like', $like)->select('restaurant_id'));
            });
        }
        $rows = $query->withCount(['items', 'tables', 'orders'])
            ->addSelect(['owner_email' => User::select('email')->whereColumn('restaurant_id', 'restaurants.id')->limit(1)])
            ->orderByDesc('id')->get();

        return view('admin.index', [
            'rows' => $rows, 'q' => $q, 'plans' => self::PLANS,
            'totalRestaurants' => Restaurant::count(),
            'active' => Restaurant::where('is_suspended', false)->count(),
            'pro' => Restaurant::where('plan', '!=', 'Free')->count(),
            'totalOrders' => \App\Models\Order::count(),
        ]);
    }

    public function suspend(Request $r)
    {
        $rest = Restaurant::find((int) $r->input('id'));
        if ($rest) {
            $s = $r->boolean('suspended');
            $rest->update(['is_suspended' => $s]);
            return back()->with('ok', $s ? "تم إيقاف «{$rest->name}»" : "تم تفعيل «{$rest->name}»");
        }
        return back();
    }

    public function setPlan(Request $r)
    {
        $rest = Restaurant::find((int) $r->input('id'));
        $plan = (string) $r->input('plan');
        if ($rest && in_array($plan, self::PLANS, true)) {
            $rest->update(['plan' => $plan]);
            return back()->with('ok', "تم تغيير خطة «{$rest->name}» إلى {$plan}");
        }
        return back();
    }

    /** Signs the admin into the owner's dashboard (temporary, marked as impersonation). */
    public function impersonate(Request $r)
    {
        $u = User::with('restaurant')->where('restaurant_id', (int) $r->input('id'))->first();
        if (!$u) return back()->with('err', 'لا يوجد مالك لهذا المطعم');
        $adminEmail = $r->session()->get('admin.email');
        Log::warning("Super admin {$adminEmail} entered restaurant {$u->restaurant->slug} (id {$u->restaurant_id}) as owner {$u->email}");
        $r->session()->put('owner', [
            'id' => $u->id, 'email' => $u->email, 'rid' => $u->restaurant_id, 'slug' => $u->restaurant->slug,
            'impersonator' => $adminEmail, 'rname' => $u->restaurant->name, 'expires' => time() + 7200,
        ]);
        return redirect('/dashboard');
    }

    public function resetPassword(Request $r)
    {
        $pw = (string) $r->input('password');
        if (strlen($pw) < 8) return back()->with('err', 'كلمة المرور الجديدة 8 أحرف على الأقل');
        $u = User::where('restaurant_id', (int) $r->input('id'))->first();
        if ($u) {
            $u->update(['password' => Hash::make($pw)]);
            return back()->with('ok', "تمت إعادة تعيين كلمة مرور {$u->email}");
        }
        return back();
    }
}
