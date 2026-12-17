<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'قائمتي') — قائمتي</title>
    @include('partials.icons')
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}" />
</head>
<body>
    <header class="nav">
        <div class="wrap nav-in">
            <a class="brand" href="/"><img class="brand-ico" src="/img/qriqo-icon.svg" alt="" width="30" height="30" /> قائمتي</a>
            <nav class="nav-links">
                <a href="/#features">المميزات</a>
                <a href="/#how">كيف يعمل</a>
                <a href="/#pricing">الأسعار</a>
            </nav>
            <div class="nav-cta">
                @if (session('owner'))
                    <a class="btn btn-primary" href="/dashboard">لوحة التحكم</a>
                @else
                    <a class="btn btn-ghost" href="/account/login">دخول</a>
                    <a class="btn btn-primary" href="/account/register">ابدأ مجاناً</a>
                @endif
            </div>
        </div>
    </header>

    @yield('content')

    <footer class="footer">
        <div class="wrap">© {{ date('Y') }} قائمتي — منصة القوائم الرقمية للمطاعم والمقاهي · <a class="foot-admin" href="/admin/login">دخول المشرف</a></div>
    </footer>
</body>
</html>
