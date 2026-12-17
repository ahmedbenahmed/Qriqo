<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $r->name }}</title>
    @include('partials.icons')
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}" />
</head>
<body class="menu">
    <div class="auth"><div class="card auth-card center">
        <h1>{{ $r->name }}</h1>
        <p class="muted">القائمة غير متاحة حالياً. يرجى المحاولة لاحقاً.</p>
    </div></div>
</body>
</html>
