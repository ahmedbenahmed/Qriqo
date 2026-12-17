@extends('layouts.dash')
@section('title', 'نظرة عامة')
@section('content')
<h1>مرحباً، {{ $restaurant->name }} 👋</h1>
<div class="stats">
    <div class="stat"><b>{{ $newOrders }}</b><span>طلبات جديدة</span></div>
    <div class="stat"><b>{{ $todayOrders }}</b><span>طلبات اليوم</span></div>
    <div class="stat"><b>{{ $items }}</b><span>الأصناف</span></div>
    <div class="stat"><b>{{ $tables }}</b><span>الطاولات</span></div>
</div>
<div class="card">
    <h3>رابط قائمتك</h3>
    <p><a dir="ltr" href="{{ $menuUrl }}" target="_blank">{{ $menuUrl }}</a></p>
    <div class="row">
        <a class="btn btn-primary" href="/dashboard/items/form">+ إضافة صنف</a>
        <a class="btn btn-ghost" href="/dashboard/tables">إدارة الطاولات و QR</a>
        <a class="btn btn-ghost" href="/dashboard/print">طباعة رموز QR</a>
    </div>
</div>
@endsection
