<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex,nofollow" />
    <title>@yield('title', 'المشرف') — قائمتي</title>
    @include('partials.icons')
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}" />
</head>
<body class="adminpage">
    <header class="admin-bar">
        <span class="brand">🛡️ لوحة المشرف العام</span>
        @if (session('admin'))
            <form action="/admin/logout" method="post" class="row">
                @csrf
                <span class="muted small">{{ session('admin.email') }}</span>
                <button class="btn btn-ghost btn-sm">تسجيل الخروج</button>
            </form>
        @endif
    </header>
    <main class="admin-main">
        @include('partials.flash')
        @yield('content')
    </main>
</body>
</html>
