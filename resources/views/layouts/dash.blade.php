<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'لوحة التحكم') — قائمتي</title>
    @include('partials.icons')
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}" />
</head>
@php
        $newOrders = \App\Models\Order::where('restaurant_id', $owner['rid'])->where('status', \App\Models\Order::NEW)->count();
        $rest = \App\Models\Restaurant::whereKey($owner['rid'])->first(['name', 'primary_color']);
        $rname = $owner['rname'] ?? $rest?->name;
        $themeColor = $rest?->primary_color;
@endphp
<body class="dash" style="{{ \App\Support\Theme::style($themeColor) }}">
    @php $on = fn(...$p) => request()->is(...$p) ? 'on' : ''; @endphp
    <aside class="side" id="side">
        <a class="brand" href="/"><img class="brand-ico" src="/img/qriqo-icon.svg" alt="" width="30" height="30" /> قائمتي</a>
        <button type="button" class="side-toggle" aria-label="القائمة" aria-controls="side" aria-expanded="false" onclick="var s=document.getElementById('side');this.setAttribute('aria-expanded',s.classList.toggle('open'))">
            <svg class="bars" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg class="x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
        <div class="side-rest">
            <span class="side-av">{{ mb_substr($rname, 0, 1) }}</span>
            <div><b>{{ $rname }}</b><a href="/m/{{ $owner['slug'] }}" target="_blank"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg> عرض القائمة</a></div>
        </div>
        <nav>
            <span class="side-h">الرئيسية</span>
            <a class="{{ request()->is('dashboard') ? 'on' : '' }}" href="/dashboard"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7.5" height="9" rx="2"/><rect x="13.5" y="3" width="7.5" height="5.5" rx="2"/><rect x="13.5" y="11.5" width="7.5" height="9.5" rx="2"/><rect x="3" y="15" width="7.5" height="6" rx="2"/></svg><span>نظرة عامة</span></a>
            <a class="{{ $on('dashboard/orders') }}" href="/dashboard/orders"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h10a2 2 0 0 1 2 2v16l-3-2-2 2-2-2-2 2-2-2-3 2V5a2 2 0 0 1 2-2z"/><path d="M9 8h6M9 12h6"/></svg><span>الطلبات</span>@if ($newOrders > 0)<em class="side-badge">{{ $newOrders }}</em>@endif</a>
            <span class="side-h">القائمة</span>
            <a class="{{ $on('dashboard/items*') }}" href="/dashboard/items"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3v8a2 2 0 0 0 2 2v8M11 3v6M5 3v6"/><path d="M17 21V3c-2 1-3 4-3 7s1 4 3 4"/></svg><span>الأصناف</span></a>
            <a class="{{ $on('dashboard/categories') }}" href="/dashboard/categories"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 3 8l9 5 9-5-9-5z"/><path d="m3 13 9 5 9-5"/></svg><span>التصنيفات</span></a>
            <span class="side-h">العروض</span>
            <a class="{{ $on('dashboard/discounts') }}" href="/dashboard/discounts"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9-9-9z"/><circle cx="8" cy="8" r="1.3"/></svg><span>الخصومات</span></a>
            <a class="{{ $on('dashboard/announcements') }}" href="/dashboard/announcements"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10v4a1 1 0 0 0 1 1h2l6 4V5L7 9H5a1 1 0 0 0-1 1z"/><path d="M17 9a4 4 0 0 1 0 6"/></svg><span>الإعلانات</span></a>
            <span class="side-h">المطعم</span>
            <a class="{{ $on('dashboard/tables*', 'dashboard/print') }}" href="/dashboard/tables"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h3M20 17v4"/></svg><span>الطاولات و QR</span></a>
            <a class="{{ $on('dashboard/settings') }}" href="/dashboard/settings"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/></svg><span>الإعدادات</span></a>
        </nav>
        <form action="/account/logout" method="post" class="side-out">
            @csrf
            <span class="side-mail">{{ $owner['email'] }}</span>
            <button class="side-logout"><svg class="ni" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg><span>تسجيل الخروج</span></button>
        </form>
    </aside>
    <main class="main">
        @if (!empty($owner['impersonator']))
            <form action="/account/stop-impersonation" method="post" class="imp-bar">
                @csrf
                <span>🛡️ أنت تتصفح لوحة «{{ $owner['rname'] ?? '' }}» كمشرف ({{ $owner['impersonator'] }})</span>
                <button class="btn btn-white btn-sm">العودة إلى لوحة المشرف</button>
            </form>
        @endif
        @include('partials.flash')
        @yield('content')
    </main>
</body>
</html>
