@extends('layouts.dash')
@section('title', 'الخصومات')
@section('content')
@php
    use App\Support\Pricing;
    $statusTag = ['active' => ['ok', 'فعّال'], 'ended' => ['off', 'منتهي'], 'disabled' => ['off', 'معطّل']];
@endphp
<h1>الخصومات</h1>
<p class="muted">كل الخصومات في مكان واحد: عدّل النسبة أو التاريخ، عطّل الخصم مؤقتاً دون حذفه، أو احذفه. الخصم إما نسبة % أو مبلغ ثابت بالريال. إذا اجتمع أكثر من خصم على صنف يُطبَّق الأفضل للعميل فقط ولا تُجمع.</p>

@include('partials.errors')

<form class="card" action="/dashboard/discounts/save" method="post">
    @csrf
    <h3>+ إضافة خصم</h3>
    <div class="row" style="gap:12px;align-items:flex-end">
        <div>
            <label style="margin:0 0 4px">يُطبَّق على</label>
            <select name="scope" id="dscope" style="width:auto">
                <option value="all">كل الأصناف</option>
                <option value="category">تصنيف</option>
                <option value="item">صنف واحد</option>
            </select>
        </div>
        <div id="dcat" hidden>
            <label style="margin:0 0 4px">التصنيف</label>
            <select name="id" disabled style="width:auto">@foreach ($cats as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
        </div>
        <div id="ditem" hidden>
            <label style="margin:0 0 4px">الصنف</label>
            <div class="combo">
                <input type="search" id="dsearch" placeholder="ابحث عن صنف…" autocomplete="off" style="width:240px" disabled />
                <input type="hidden" name="id" id="ditemid" disabled />
                <ul class="combo-list" id="dlist" hidden>@foreach ($items as $i)<li data-id="{{ $i->id }}" data-label="{{ $i->name }} — {{ $i->category->name }}"><b>{{ $i->name }}</b> <span class="muted">{{ $i->category->name }}</span></li>@endforeach</ul>
            </div>
        </div>
        <div>
            <label style="margin:0 0 4px">نوع الخصم</label>
            <select name="kind" id="dkind" style="width:auto"><option value="percent">نسبة %</option><option value="fixed">مبلغ ثابت (ريال)</option></select>
        </div>
        <div id="dpercent"><label style="margin:0 0 4px">النسبة %</label><input name="percent" type="number" min="1" max="90" required class="narrow" dir="ltr" placeholder="20" /></div>
        <div id="damount" hidden><label style="margin:0 0 4px">المبلغ <span class="sar" role="img" aria-label="ريال"></span></label><input name="amount" type="number" min="0.01" step="0.01" class="narrow" dir="ltr" placeholder="5" disabled /></div>
        <div><label style="margin:0 0 4px">ينتهي في (اختياري)</label><input name="ends_at" type="date" dir="ltr" /></div>
        <button class="btn btn-primary">إضافة</button>
    </div>
</form>
<script>
(() => {
  const search = document.getElementById('dsearch'), itemId = document.getElementById('ditemid'), list = document.getElementById('dlist');
  const opts = [...list.children];
  const show = () => {
    const v = search.value.trim();
    let n = 0;
    opts.forEach(o => { const hit = !v || o.dataset.label.includes(v); o.hidden = !hit; if (hit) n++; });
    list.hidden = search.disabled || n === 0;
  };
  // The typed text must match a real item; the form is blocked until one is chosen.
  const pick = () => {
    const v = search.value.trim();
    const exact = opts.find(o => o.dataset.label === v);
    const part = v ? opts.filter(o => o.dataset.label.includes(v)) : [];
    const o = exact || (part.length === 1 ? part[0] : null);
    itemId.value = o ? o.dataset.id : '';
    search.setCustomValidity(search.disabled || o ? '' : 'اختر صنفاً من القائمة');
  };
  search.addEventListener('input', () => { pick(); show(); });
  search.addEventListener('focus', show);
  list.addEventListener('mousedown', e => {
    const o = e.target.closest('li'); if (!o) return;
    e.preventDefault(); search.value = o.dataset.label; list.hidden = true; pick();
  });
  document.addEventListener('click', e => { if (!e.target.closest('.combo')) list.hidden = true; });
  const scope = document.getElementById('dscope'), cat = document.getElementById('dcat'), item = document.getElementById('ditem');
  const sync = () => {
    cat.hidden = scope.value !== 'category'; item.hidden = scope.value !== 'item';
    cat.querySelector('select').disabled = cat.hidden; item.querySelectorAll('input').forEach(i => i.disabled = item.hidden); pick();
  };
  scope.onchange = sync; sync();
  const kind = document.getElementById('dkind'), pc = document.getElementById('dpercent'), am = document.getElementById('damount');
  const sk = () => {
    const f = kind.value === 'fixed';
    pc.hidden = f; am.hidden = !f;
    const p = pc.querySelector('input'), a = am.querySelector('input');
    p.disabled = f; p.required = !f; a.disabled = !f; a.required = f;
  };
  kind.onchange = sk; sk();
})();
</script>

<div class="card" style="overflow-x:auto">
    @if ($rows->isEmpty())<p class="muted">لا توجد خصومات بعد. أضف أول خصم من النموذج أعلاه.</p>@endif
    @if ($rows->isNotEmpty())
    <table class="tbl">
        <thead><tr><th>النوع</th><th>الهدف</th><th>الخصم والتاريخ</th><th>الحالة</th><th></th></tr></thead>
        @foreach ($rows as $row)
            @php $m = $row['m']; $st = Pricing::status($m); @endphp
            <tr style="{{ $st === 'active' ? '' : 'opacity:.7' }}">
                <td><span class="tag">{{ $row['label'] }}</span></td>
                <td><b>{{ $row['target'] }}</b></td>
                <td>
                    <form action="/dashboard/discounts/save" method="post" class="row" style="gap:6px;flex-wrap:nowrap">
                        @csrf
                        <input type="hidden" name="mode" value="edit" />
                        <input type="hidden" name="scope" value="{{ $row['scope'] }}" />
                        <input type="hidden" name="id" value="{{ $row['id'] }}" />
                        @if ($m->discount_amount > 0)
                            <input type="hidden" name="kind" value="fixed" />
                            <input name="amount" type="number" min="0.01" step="0.01" value="{{ Pricing::fmt($m->discount_amount) }}" class="narrow" dir="ltr" title="مبلغ الخصم" required />
                            <span class="sar" role="img" aria-label="ريال"></span>
                        @else
                            <input name="percent" type="number" min="1" max="90" value="{{ $m->discount_percent }}" class="narrow" dir="ltr" title="نسبة الخصم %" required />
                            <span>%</span>
                        @endif
                        <input name="ends_at" type="date" value="{{ $m->discount_ends_at?->format('Y-m-d') }}" dir="ltr" style="width:auto" title="ينتهي في (اختياري)" />
                        <button class="btn btn-ghost btn-sm">حفظ التعديل</button>
                    </form>
                </td>
                <td><span class="tag {{ $statusTag[$st][0] }}">{{ $statusTag[$st][1] }}</span></td>
                <td class="end">
                    <div class="row" style="gap:6px;flex-wrap:nowrap">
                        <form action="/dashboard/discounts/toggle" method="post">
                            @csrf
                            <input type="hidden" name="scope" value="{{ $row['scope'] }}" /><input type="hidden" name="id" value="{{ $row['id'] }}" />
                            <button class="btn btn-ghost btn-sm">{{ $m->discount_enabled ? 'تعطيل' : 'تفعيل' }}</button>
                        </form>
                        <form action="/dashboard/discounts/delete" method="post" onsubmit="return confirm('حذف هذا الخصم؟')">
                            @csrf
                            <input type="hidden" name="scope" value="{{ $row['scope'] }}" /><input type="hidden" name="id" value="{{ $row['id'] }}" />
                            <button class="btn btn-danger btn-sm">حذف</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </table>
    @endif
</div>
@endsection
