<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <title>طباعة رموز QR — {{ $r->name }}</title>
    @include('partials.icons')
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}" />
</head>
<body class="printpage" style="--brand:{{ $r->primary_color }}">
    <div class="no-print bar"><button class="btn btn-primary" onclick="window.print()">🖨️ طباعة</button></div>
    <div class="print-grid">
        @foreach ($tables as $t)
            <div class="tent">
                @if ($r->logo_path)<img class="logo" src="{{ $r->logo_path }}" alt="" />@endif
                <h2>{{ $r->name }}</h2>
                <img class="qr" src="/dashboard/tables/{{ $t->id }}/qr" alt="" />
                <p class="scan">امسح الرمز لعرض القائمة والطلب</p>
                <div class="tname">{{ $t->name }}</div>
            </div>
        @endforeach
    </div>
</body>
</html>
