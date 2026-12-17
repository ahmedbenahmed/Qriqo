@php
    use App\Models\Order;
@endphp
@extends('layouts.dash')
@section('title', 'الطلبات')
@section('content')
<div class="row between"><h1>الطلبات</h1><span class="muted small">تتحدث الصفحة تلقائياً كل 20 ثانية · تُحذف الطلبات تلقائياً بعد ساعتين</span></div>
@if ($orders->isEmpty())<div class="card"><p class="muted">لا توجد طلبات بعد.</p></div>@endif
<div class="orders">
    @foreach ($orders as $o)
        @php $acc = $o->isAccepted(); $new = $o->status === Order::NEW; @endphp
        <div class="card order {{ $new ? 'st-New' : ($acc ? 'st-Accepted' : 'st-Cancelled') }}">
            <div class="row between">
                <b>#{{ $o->id }} · {{ $o->table_name }}</b>
                <span class="tag st">{{ $new ? 'جديد' : ($acc ? 'مقبول' : 'ملغي') }}</span>
            </div>
            <div class="muted small">{{ $o->created_at->format('Y-m-d H:i') }}</div>
            <ul>
                @foreach ($o->lines as $l)<li>{{ $l->quantity }} × {{ $l->name }} <span class="muted">{{ \App\Support\Pricing::fmt($l->price * $l->quantity) }}</span></li>@endforeach
            </ul>
            @if ($o->notes)<p class="note">📝 {{ $o->notes }}</p>@endif
            <div class="row between">
                <b>الإجمالي: {{ \App\Support\Pricing::fmt($o->total) }} <span class="sar" role="img" aria-label="ريال"></span></b>
                <div class="row">
                    @if ($new)
                        <form action="/dashboard/orders/status" method="post">@csrf<input type="hidden" name="id" value="{{ $o->id }}" /><input type="hidden" name="status" value="{{ Order::ACCEPTED }}" /><button class="btn btn-primary btn-sm">قبول</button></form>
                        <form action="/dashboard/orders/status" method="post">@csrf<input type="hidden" name="id" value="{{ $o->id }}" /><input type="hidden" name="status" value="{{ Order::CANCELLED }}" /><button class="btn btn-danger btn-sm">إلغاء</button></form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
<script>setTimeout(() => location.reload(), 20000);</script>
@endsection
