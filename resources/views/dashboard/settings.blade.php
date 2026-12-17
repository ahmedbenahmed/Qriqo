@extends('layouts.dash')
@section('title', 'الإعدادات')
@section('content')
<h1>إعدادات المطعم</h1>
<form class="card form" method="post" action="/dashboard/settings" enctype="multipart/form-data">
    @csrf
    @include('partials.errors')
    <label>اسم المطعم</label>
    <input name="name" value="{{ old('name', $r->name) }}" />
    <label>وصف قصير</label>
    <textarea name="description" rows="2">{{ old('description', $r->description) }}</textarea>
    <div class="cols">
        <div><label>لون الهوية</label><input name="primary_color" type="color" class="color" value="{{ old('primary_color', $r->primary_color) }}" /></div>
        <div><label>الهاتف</label><input name="phone" dir="ltr" value="{{ old('phone', $r->phone) }}" /></div>
    </div>
    <h3 style="margin-top:22px">خصم على كل الأصناف</h3>
    <p class="muted small">نسبة مئوية (0 = بدون خصم). إذا كان للتصنيف خصم أعلى يُطبَّق الأعلى، ولا تُجمع الخصومات.</p>
    <div class="cols">
        <div><label>نسبة الخصم %</label><input name="discount_percent" type="number" min="0" max="90" dir="ltr" value="{{ old('discount_percent', $r->discount_percent) }}" /></div>
        <div><label>ينتهي في (اختياري)</label><input name="discount_ends_at" type="date" dir="ltr" value="{{ old('discount_ends_at', $r->discount_ends_at?->format('Y-m-d')) }}" /></div>
    </div>
    <h3 style="margin-top:22px">حسابات التواصل الاجتماعي</h3>
    <p class="muted small">أدخل اسم المستخدم أو الرابط الكامل. اترك الحقل فارغاً لإخفائه.</p>
    <div class="cols">
        <div><label>إنستغرام</label><input name="instagram" dir="ltr" placeholder="alwaha_rest" value="{{ old('instagram', $r->instagram) }}" /></div>
        <div><label>سناب شات</label><input name="snapchat" dir="ltr" placeholder="alwaha" value="{{ old('snapchat', $r->snapchat) }}" /></div>
        <div><label>تيك توك</label><input name="tiktok" dir="ltr" placeholder="alwaha" value="{{ old('tiktok', $r->tiktok) }}" /></div>
        <div><label>X (تويتر)</label><input name="x_twitter" dir="ltr" placeholder="alwaha" value="{{ old('x_twitter', $r->x_twitter) }}" /></div>
        <div><label>واتساب</label><input name="whatsapp" dir="ltr" placeholder="966500000000" value="{{ old('whatsapp', $r->whatsapp) }}" /></div>
        <div><label>الموقع الإلكتروني</label><input name="website" dir="ltr" placeholder="www.example.com" value="{{ old('website', $r->website) }}" /></div>
    </div>
    <label>الشعار</label>
    @if ($r->logo_path)<img class="thumb" src="{{ $r->logo_path }}" alt="" />@endif
    <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" />
    <p class="muted small">رابط المطعم: <b dir="ltr">/m/{{ $r->slug }}</b> (لا يمكن تغييره)</p>
    <button class="btn btn-primary">حفظ</button>
</form>
@endsection
