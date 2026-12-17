@extends('layouts.admin')
@section('title', 'المطاعم')
@section('content')
<div class="stats">
    <div class="stat"><b>{{ $totalRestaurants }}</b><span>المطاعم</span></div>
    <div class="stat"><b>{{ $active }}</b><span>نشطة</span></div>
    <div class="stat"><b>{{ $pro }}</b><span>خطط مدفوعة</span></div>
    <div class="stat"><b>{{ $totalOrders }}</b><span>إجمالي الطلبات</span></div>
</div>

<form class="card row" method="get" action="/admin">
    <input name="q" value="{{ $q }}" placeholder="بحث باسم المطعم أو الرابط أو بريد المالك" />
    <button class="btn btn-primary">بحث</button>
    @if ($q !== '')<a class="btn btn-ghost" href="/admin">مسح</a>@endif
</form>

<div class="card" style="overflow-x:auto">
    @if ($rows->isEmpty())<p class="muted">لا توجد نتائج.</p>@endif
    <table class="tbl admin-tbl">
        <thead><tr><th>المطعم</th><th>المالك</th><th>الإحصاءات</th><th>الخطة</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        @foreach ($rows as $r)
            <tr class="{{ $r->is_suspended ? 'susp' : '' }}">
                <td>
                    <b>{{ $r->name }}</b><br />
                    <a class="small" dir="ltr" href="/m/{{ $r->slug }}" target="_blank">/m/{{ $r->slug }}</a><br />
                    <span class="muted small">{{ $r->created_at->format('Y-m-d') }}</span>
                    <form action="/admin/impersonate" method="post" style="margin-top:6px">
                        @csrf
                        <input type="hidden" name="id" value="{{ $r->id }}" />
                        <button class="btn btn-primary btn-sm">👁️ دخول كمالك</button>
                    </form>
                </td>
                <td dir="ltr" class="small">{{ $r->owner_email }}</td>
                <td class="small muted">{{ $r->items_count }} صنف · {{ $r->tables_count }} طاولة · {{ $r->orders_count }} طلب</td>
                <td>
                    <form action="/admin/plan" method="post" class="row" style="flex-wrap:nowrap;gap:6px">
                        @csrf
                        <input type="hidden" name="id" value="{{ $r->id }}" />
                        <select name="plan" style="width:auto" onchange="this.form.submit()">
                            @foreach ($plans as $p)<option value="{{ $p }}" @selected($p === $r->plan)>{{ $p }}</option>@endforeach
                        </select>
                    </form>
                </td>
                <td>@if ($r->is_suspended)<span class="tag off">موقوف</span>@else<span class="tag ok">نشط</span>@endif</td>
                <td>
                    <div class="row" style="flex-wrap:nowrap;gap:6px">
                        <form action="/admin/suspend" method="post" onsubmit="return confirm('{{ $r->is_suspended ? 'تفعيل' : 'إيقاف' }} هذا المطعم؟')">
                            @csrf
                            <input type="hidden" name="id" value="{{ $r->id }}" />
                            <input type="hidden" name="suspended" value="{{ $r->is_suspended ? 0 : 1 }}" />
                            <button class="btn {{ $r->is_suspended ? 'btn-primary' : 'btn-danger' }} btn-sm">{{ $r->is_suspended ? 'تفعيل' : 'إيقاف' }}</button>
                        </form>
                        <form action="/admin/reset-password" method="post" class="row" style="flex-wrap:nowrap;gap:6px">
                            @csrf
                            <input type="hidden" name="id" value="{{ $r->id }}" />
                            <input name="password" type="text" minlength="8" placeholder="كلمة مرور جديدة" dir="ltr" autocomplete="off" style="width:150px" required />
                            <button class="btn btn-ghost btn-sm">إعادة تعيين</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
