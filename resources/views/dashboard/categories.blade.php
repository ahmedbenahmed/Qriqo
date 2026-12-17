@extends('layouts.dash')
@section('title', 'التصنيفات')
@section('content')
<h1>التصنيفات</h1>
<form class="card row" action="/dashboard/categories/add" method="post">
    @csrf
    <input name="name" placeholder="اسم التصنيف الجديد (مثال: المقبلات)" required maxlength="100" />
    <button class="btn btn-primary">+ إضافة</button>
</form>
<div class="card">
    @if ($cats->isEmpty())<p class="muted">لا توجد تصنيفات بعد.</p>@endif
    <table class="tbl">
        @foreach ($cats as $c)
            <tr>
                <td>{{ $c->name }}</td>
                <td class="muted">{{ $c->items_count }} صنف</td>
                <td>
                    <form action="/dashboard/categories/discount" method="post" class="row" style="gap:6px;flex-wrap:nowrap">
                        @csrf
                        <input type="hidden" name="id" value="{{ $c->id }}" />
                        <input name="percent" type="number" min="0" max="90" value="{{ $c->discount_percent }}" class="narrow" dir="ltr" title="نسبة الخصم %" />
                        <span>%</span>
                        <input name="endsAt" type="date" value="{{ $c->discount_ends_at?->format('Y-m-d') }}" title="ينتهي في (اختياري)" dir="ltr" style="width:auto" />
                        <button class="btn btn-ghost btn-sm">حفظ الخصم</button>
                        @if (\App\Support\Pricing::live($c))<span class="tag ok">خصم @if ($c->discount_amount > 0){{ \App\Support\Pricing::fmt($c->discount_amount) }} <span class="sar" role="img" aria-label="ريال"></span>@else{{ $c->discount_percent }}%@endif</span>@elseif (\App\Support\Pricing::has($c))<span class="tag off">{{ $c->discount_enabled ? 'منتهي' : 'معطّل' }}</span>@endif
                    </form>
                </td>
                <td class="end">
                    <form action="/dashboard/categories/delete" method="post" onsubmit="return confirm('حذف التصنيف وكل أصنافه؟')">
                        @csrf
                        <input type="hidden" name="id" value="{{ $c->id }}" />
                        <button class="btn btn-danger btn-sm">حذف</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
