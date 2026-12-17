@extends('layouts.app')
@section('title', 'إنشاء حساب')
@section('content')
<section class="auth">
    <form class="card auth-card" method="post" action="/account/register">
        @csrf
        <h1>أنشئ حساب مطعمك</h1>
        <p class="muted">مجاناً، بدون بطاقة ائتمان</p>
        @include('partials.errors')

        <label>اسم المطعم</label>
        <input name="restaurant_name" value="{{ old('restaurant_name') }}" placeholder="مثال: مطعم النخيل" />

        <label>رابط المطعم (إنجليزي)</label>
        <div class="slug"><span dir="ltr">/m/</span><input name="slug" dir="ltr" value="{{ old('slug') }}" placeholder="alnakheel" /></div>

        <label>البريد الإلكتروني</label>
        <input name="email" type="email" dir="ltr" value="{{ old('email') }}" />

        <label>كلمة المرور</label>
        <input name="password" type="password" dir="ltr" />

        <button class="btn btn-primary btn-block">إنشاء الحساب</button>
        <p class="center small">لديك حساب؟ <a href="/account/login">تسجيل الدخول</a></p>
    </form>
</section>
@endsection
