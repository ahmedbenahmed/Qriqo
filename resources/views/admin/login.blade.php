@extends('layouts.admin')
@section('title', 'دخول المشرف')
@section('content')
<section class="auth" style="min-height:70vh;background:none">
    <form class="card auth-card" method="post" action="/admin/login">
        @csrf
        <h1>دخول المشرف العام</h1>
        @include('partials.errors')
        <label>البريد الإلكتروني</label>
        <input name="email" type="email" dir="ltr" autocomplete="username" value="{{ old('email') }}" />
        <label>كلمة المرور</label>
        <input name="password" type="password" dir="ltr" autocomplete="current-password" />
        <button class="btn btn-primary btn-block">دخول</button>
    </form>
</section>
@endsection
