@extends('layouts.dash')
@section('title', $item->exists ? 'تعديل صنف' : 'صنف جديد')
@section('content')
<h1>{{ $item->exists ? 'تعديل صنف' : 'صنف جديد' }}</h1>
@if ($cats->isEmpty())<div class="alert err">أضف تصنيفاً أولاً من صفحة <a href="/dashboard/categories">التصنيفات</a>.</div>@endif
<form class="card form" method="post" action="/dashboard/items/form" enctype="multipart/form-data">
    @csrf
    @include('partials.errors')
    <input type="hidden" name="id" value="{{ $item->id ?? 0 }}" />
    <label>اسم الصنف</label>
    <input name="name" value="{{ old('name', $item->name) }}" />
    <label>الوصف</label>
    <textarea name="description" rows="2">{{ old('description', $item->description) }}</textarea>
    <div class="cols">
        <div><label>السعر</label><input name="price" type="number" step="0.01" min="0" dir="ltr" value="{{ old('price', $item->exists ? \App\Support\Pricing::fmt($item->price) : '0') }}" /></div>
        <div>
            <label>التصنيف</label>
            <select name="category_id">
                <option value="0">— اختر —</option>
                @foreach ($cats as $c)<option value="{{ $c->id }}" @selected((int) old('category_id', $item->category_id) === $c->id)>{{ $c->name }}</option>@endforeach
            </select>
        </div>
    </div>
    <div class="cols">
        <div><label>خصم على هذا الصنف %</label><input name="discount_percent" type="number" min="0" max="90" dir="ltr" value="{{ old('discount_percent', $item->discount_percent ?? 0) }}" /></div>
        <div><label>ينتهي في (اختياري)</label><input name="discount_ends_at" type="date" dir="ltr" value="{{ old('discount_ends_at', $item->discount_ends_at?->format('Y-m-d')) }}" /></div>
    </div>
    <label>الصورة</label>
    @if ($item->image_path)<img class="thumb" src="{{ $item->image_path }}" alt="" />@endif
    <input type="file" name="image" accept="image/png,image/jpeg,image/webp" />
    <label class="check"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $item->is_available ?? true)) /> متاح للطلب</label>
    <label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $item->is_featured)) /> ⭐ ضمن «اختيارنا لكم» (حتى 6 أصناف تظهر أعلى القائمة)</label>
    <div class="row">
        <button class="btn btn-primary">حفظ</button>
        <a class="btn btn-ghost" href="/dashboard/items">إلغاء</a>
    </div>
</form>
@endsection
