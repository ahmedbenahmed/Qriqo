@php use App\Support\Pricing; $groups = $items->groupBy('category_id'); @endphp
@extends('layouts.dash')
@section('title', 'الأصناف')
@section('content')
<div class="row between"><h1>الأصناف</h1><a class="btn btn-primary" href="/dashboard/items/form">+ صنف جديد</a></div>
@if ($items->isEmpty())<div class="card"><p class="muted">لا توجد أصناف بعد. أضف أول صنف!</p></div>@endif
@foreach ($groups as $g)
    @php $cat = $g->first()->category; $catPct = Pricing::of($cat); @endphp
    <div class="card cat-card">
        <div class="cat-head">
            <h2>{{ $cat->name }}</h2>
            <span class="muted">{{ $g->count() }} صنف</span>
            @if ($catPct > 0)<span class="tag ok">خصم التصنيف <span class="ltr">{{ $catPct }}%</span></span>@endif
        </div>
        <table class="tbl">
            @foreach ($g as $i)
                @php $bp = Pricing::best($i, $cat, $rest); $pct = $bp['pct']; $on = $bp['final'] < (float) $i->price; @endphp
                <tr>
                    <td class="w-img">@if ($i->image_path)<img class="thumb" src="{{ $i->image_path }}" alt="" />@else<span class="noimg">🍽️</span>@endif</td>
                    <td><b>{{ $i->name }}</b>@if ($i->is_featured)<span class="tag feat" title="ضمن اختيارنا لكم">⭐ مميز</span>@endif</td>
                    <td>
                        @if ($on)<s class="muted">{{ Pricing::fmt($i->price) }}</s> <b>{{ Pricing::fmt($bp['final']) }}</b> <span class="tag ok ltr">@if ($bp['amt'] > 0)-{{ Pricing::fmt($bp['amt']) }} <span class="sar" role="img" aria-label="ريال"></span>@else-{{ $pct }}%@endif</span>
                        @else{{ Pricing::fmt($i->price) }}@endif
                    </td>
                    <td>@if ($i->is_available)<span class="tag ok">متاح</span>@else<span class="tag off">غير متاح</span>@endif</td>
                    <td class="end">
                        <form action="/dashboard/items/featured" method="post" class="inline">
                            @csrf
                            <input type="hidden" name="id" value="{{ $i->id }}" />
                            <button class="btn btn-ghost btn-sm btn-star{{ $i->is_featured ? ' on' : '' }}" aria-pressed="{{ $i->is_featured ? 'true' : 'false' }}" title="{{ $i->is_featured ? 'إزالة من اختيارنا لكم' : 'إضافة إلى اختيارنا لكم' }}">{{ $i->is_featured ? '★' : '☆' }}</button>
                        </form>
                        <a class="btn btn-ghost btn-sm" href="/dashboard/items/form/{{ $i->id }}">تعديل</a>
                        <form action="/dashboard/items/delete" method="post" class="inline" onsubmit="return confirm('حذف الصنف؟')">
                            @csrf
                            <input type="hidden" name="id" value="{{ $i->id }}" />
                            <button class="btn btn-danger btn-sm">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endforeach
@endsection
