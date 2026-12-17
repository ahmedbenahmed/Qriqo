@extends('layouts.dash')
@section('title', 'الإعلانات')
@section('content')
<h1>الإعلانات</h1>
<p class="muted">تظهر الإعلانات في شريط متحرك أعلى القائمة. تاريخ الانتهاء اختياري: بعده يختفي الإعلان تلقائياً.</p>

<form class="card" action="/dashboard/announcements/add" method="post">
    @csrf
    <label>نص الإعلان</label>
    <input name="text" maxlength="200" required placeholder="مثال: خصم 20% على كافة الأصناف" />
    <div class="row" style="margin-top:12px">
        <div><label style="margin:0 0 4px">ينتهي في (اختياري)</label><input name="endsAt" type="date" dir="ltr" /></div>
        <button class="btn btn-primary" style="align-self:flex-end">+ إضافة إعلان</button>
    </div>
</form>

@if ($list->isEmpty())<div class="card"><p class="muted">لا توجد إعلانات بعد.</p></div>@endif
@foreach ($list as $a)
    <div class="card ann">
        <div class="row between">
            @if ($a->isLive())<span class="tag ok">ظاهر الآن</span>
            @elseif ($a->is_active)<span class="tag off">منتهي</span>
            @else<span class="tag off">متوقف</span>@endif
            <div class="row">
                <form action="/dashboard/announcements/toggle" method="post">@csrf<input type="hidden" name="id" value="{{ $a->id }}" /><button class="btn btn-ghost btn-sm">{{ $a->is_active ? 'إيقاف' : 'تفعيل' }}</button></form>
                <form action="/dashboard/announcements/delete" method="post" onsubmit="return confirm('حذف الإعلان؟')">@csrf<input type="hidden" name="id" value="{{ $a->id }}" /><button class="btn btn-danger btn-sm">حذف</button></form>
            </div>
        </div>
        <form action="/dashboard/announcements/save" method="post" class="row" style="margin-top:10px;flex-wrap:nowrap">
            @csrf
            <input type="hidden" name="id" value="{{ $a->id }}" />
            <input name="text" value="{{ $a->text }}" maxlength="200" required />
            <input name="endsAt" type="date" value="{{ $a->ends_at?->format('Y-m-d') }}" dir="ltr" style="width:auto" title="ينتهي في (اختياري)" />
            <button class="btn btn-ghost btn-sm">حفظ</button>
        </form>
    </div>
@endforeach
@endsection
