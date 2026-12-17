<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Restaurant;
use App\Models\User;
use App\Support\LegacyHash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    private const RESERVED = ['admin', 'account', 'dashboard', 'home', 'm', 'api', 'www'];

    public function registerForm() { return view('account.register'); }

    public function register(Request $r)
    {
        $slug = strtolower(trim((string) $r->input('slug')));
        $email = strtolower(trim((string) $r->input('email')));
        $r->merge(['slug' => $slug, 'email' => $email]);

        $r->validate([
            'restaurant_name' => 'required|string|max:100',
            'slug' => ['required', 'regex:/^[a-z0-9][a-z0-9-]{2,39}$/', 'not_in:' . implode(',', self::RESERVED), 'unique:restaurants,slug'],
            'email' => 'required|email|max:200|unique:users,email',
            'password' => 'required|min:6',
        ], [
            'restaurant_name.required' => 'اسم المطعم مطلوب',
            'slug.required' => 'رابط المطعم مطلوب',
            'slug.regex' => 'الرابط: 3-40 حرفاً إنجليزياً صغيراً أو أرقام أو شرطة (-)',
            'slug.not_in' => 'الرابط: 3-40 حرفاً إنجليزياً صغيراً أو أرقام أو شرطة (-)',
            'slug.unique' => 'هذا الرابط مستخدم، اختر رابطاً آخر',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'بريد إلكتروني غير صالح',
            'email.unique' => 'هذا البريد مسجل مسبقاً',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور 6 أحرف على الأقل',
        ]);

        $user = DB::transaction(function () use ($r, $slug, $email) {
            $rest = Restaurant::create(['name' => trim($r->input('restaurant_name')), 'slug' => $slug]);
            $user = User::create(['email' => $email, 'password' => Hash::make($r->input('password')), 'restaurant_id' => $rest->id]);
            // Starter data so the new owner sees something immediately.
            Category::create(['restaurant_id' => $rest->id, 'name' => 'الأطباق الرئيسية', 'sort_order' => 1]);
            Category::create(['restaurant_id' => $rest->id, 'name' => 'المشروبات', 'sort_order' => 2]);
            DiningTable::create(['restaurant_id' => $rest->id, 'name' => 'طاولة 1', 'token' => Str::lower(Str::random(32))]);
            return $user->load('restaurant');
        });

        $this->signIn($r, $user);
        return redirect('/dashboard');
    }

    public function loginForm() { return view('account.login'); }

    public function login(Request $r)
    {
        $r->validate(['email' => 'required', 'password' => 'required'], [
            'email.required' => 'البريد الإلكتروني مطلوب', 'password.required' => 'كلمة المرور مطلوبة',
        ]);
        $user = User::with('restaurant')->where('email', strtolower(trim($r->input('email'))))->first();
        if (!$user || !LegacyHash::check($r->input('password'), $user->password)) {
            return back()->withInput($r->only('email'))->withErrors(['login' => 'البريد أو كلمة المرور غير صحيحة']);
        }
        if ($user->restaurant->is_suspended) {
            return back()->withInput($r->only('email'))->withErrors(['login' => 'تم إيقاف هذا الحساب. تواصل مع الدعم.']);
        }
        // Upgrade hashes imported from the previous app to bcrypt.
        if (LegacyHash::isLegacy($user->password)) {
            $user->update(['password' => Hash::make($r->input('password'))]);
        }
        $this->signIn($r, $user);
        return redirect('/dashboard');
    }

    public function logout(Request $r)
    {
        $r->session()->forget('owner');
        $r->session()->regenerateToken();
        return redirect('/');
    }

    /** Ends an admin "enter as owner" session and returns to the admin panel. */
    public function stopImpersonation(Request $r)
    {
        $was = !empty($r->session()->get('owner.impersonator'));
        $r->session()->forget('owner');
        return redirect($was ? '/admin' : '/');
    }

    private function signIn(Request $r, User $u): void
    {
        $r->session()->regenerate();
        $r->session()->put('owner', [
            'id' => $u->id, 'email' => $u->email, 'rid' => $u->restaurant_id, 'slug' => $u->restaurant->slug,
        ]);
    }
}
