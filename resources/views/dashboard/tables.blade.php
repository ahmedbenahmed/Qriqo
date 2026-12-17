@extends('layouts.dash')
@section('title', 'الطاولات و QR')
@section('content')
<div class="row between"><h1>الطاولات ورموز QR</h1><a class="btn btn-primary" href="/dashboard/print" target="_blank">🖨️ طباعة كل الرموز</a></div>
<form class="card row" action="/dashboard/tables/add" method="post">
    @csrf
    <input name="name" placeholder="اسم الطاولة (مثال: طاولة)" required maxlength="50" />
    <input name="count" type="number" min="1" max="100" value="1" class="narrow" title="العدد" />
    <button class="btn btn-primary">+ إضافة</button>
    <span class="muted small">عند إدخال عدد أكبر من 1 تُرقَّم الطاولات تلقائياً.</span>
</form>
<div class="qr-grid">
    @foreach ($tables as $t)
        <div class="card qr-item">
            <b>{{ $t->name }}</b>
            <img src="/dashboard/tables/{{ $t->id }}/qr" alt="QR {{ $t->name }}" width="180" height="180" />
            <a class="small" dir="ltr" target="_blank" href="{{ $base }}/m/{{ $slug }}?t={{ $t->token }}">فتح الرابط</a>
            <div class="row">
                <a class="btn btn-ghost btn-sm" download="qr-{{ $t->id }}.png" href="/dashboard/tables/{{ $t->id }}/qr">تحميل PNG</a>
                <form action="/dashboard/tables/delete" method="post" onsubmit="return confirm('حذف الطاولة؟ سيتوقف رمزها عن العمل.')">
                    @csrf
                    <input type="hidden" name="id" value="{{ $t->id }}" />
                    <button class="btn btn-danger btn-sm">حذف</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
