@extends('layouts.app')
@section('title', 'تسجيل الدخول')
@section('content')
<section class="auth">
    <form class="card auth-card" method="post" action="/account/login">
        @csrf
        <h1>تسجيل الدخول</h1>
        @include('partials.flash')
        @include('partials.errors')

        <label>البريد الإلكتروني</label>
        <input name="email" type="email" dir="ltr" value="{{ old('email') }}" />

        <label>كلمة المرور</label>
        <input name="password" type="password" dir="ltr" />

        <button class="btn btn-primary btn-block">دخول</button>
        <p class="center small">ليس لديك حساب؟ <a href="/account/register">أنشئ حساباً</a></p>
        <hr class="sep" />
        <a class="btn btn-ghost btn-block" href="/admin/login">🛡️ الدخول كمشرف</a>
    </form>
</section>
@endsection
