@php
    use App\Support\Pricing;
    $canOrder = $table !== null;
    $S = 'fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"';
    $digits = preg_replace('/[^\d+]/', '', (string) $r->phone);
    $phoneUrl = strlen($digits) >= 5 ? 'tel:' . $digits : null;
    $links = array_values(array_filter([
        ['إنستغرام', $r->instagram, 'ig', "<g $S><rect x=\"3\" y=\"3\" width=\"18\" height=\"18\" rx=\"5\"/><circle cx=\"12\" cy=\"12\" r=\"4\"/><circle cx=\"17.4\" cy=\"6.6\" r=\".6\" fill=\"currentColor\"/></g>"],
        ['سناب شات', $r->snapchat, 'sc', "<path $S d=\"M12 3c-3 0-4.5 2.1-4.5 4.6v2.1c-.7.3-1.7.5-2.5.5.4 1 1.4 1.4 2.3 1.6-.3 1-1 1.8-2.3 2.3.8.6 2 .8 3 .9.2.5.5.9 1 .9.8 0 1.2-.7 3-.7s2.2.7 3 .7c.5 0 .8-.4 1-.9 1-.1 2.2-.3 3-.9-1.3-.5-2-1.3-2.3-2.3.9-.2 1.9-.6 2.3-1.6-.8 0-1.8-.2-2.5-.5V7.600C16.500 5.100 15 3 12 3z\"/>"],
        ['تيك توك', $r->tiktok, 'tt', "<path $S d=\"M14 3v11.5a3.6 3.6 0 1 1-3.600-3.600M14 3c.3 2.600 2.100 4.300 5 4.600\"/>"],
        ['X', $r->x_twitter, 'xt', '<path fill="currentColor" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>'],
        ['واتساب', $r->whatsapp, 'wa', "<g $S><path d=\"M3 21l1.700-4A9 9 0 1 1 8 19.700z\"/><path d=\"M9.200 8.800c.2 3 2.800 5.600 6 6l1-1.400-1.900-1-.9.800c-.8-.4-1.500-1.100-1.900-1.900l.8-.9-1-1.900z\"/></g>"],
        ['اتصال', $phoneUrl, 'ph', "<path $S d=\"M5 4h3.500l1.800 4.500-2.300 1.500a11 11 0 0 0 6 6l1.500-2.300L20 15.500V19a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z\"/>"],
        ['الموقع الإلكتروني', $r->website, 'web', "<g $S><circle cx=\"12\" cy=\"12\" r=\"9\"/><path d=\"M3 12h18M12 3c3.200 3.300 3.200 14.700 0 18M12 3c-3.200 3.300-3.200 14.700 0 18\"/></g>"],
    ], fn($l) => !empty($l[1])));
    $featured = $cats->flatMap(fn($c) => $c->items->map(fn($i) => ['cat' => $c, 'item' => $i]))->filter(fn($x) => $x['item']->is_featured)->take(6)->values();
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $r->name }} — القائمة</title>
    @include('partials.icons')
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}" />
</head>
<body class="menu" style="--brand:{{ $r->primary_color }}">
    @if ($banners->count() > 0)
        <div class="ticker" role="region" aria-label="إعلانات">
            <div class="tick-track" id="tickTrack">
                @for ($g = 0; $g < 2; $g++)
                    <div class="tick-group" aria-hidden="{{ $g == 1 ? 'true' : 'false' }}">
                        @foreach ($banners as $a)<span class="tick-item">📢 {{ $a }}</span>@endforeach
                    </div>
                @endfor
            </div>
        </div>
        <script>
        (() => {
          const t = document.getElementById('tickTrack');
          const g = t.firstElementChild;
          const set = () => t.style.setProperty('--tick-dur', Math.max(12, g.offsetWidth / 55) + 's');
          set(); addEventListener('resize', set);
        })();
        </script>
    @endif
    <header class="m-head">
        @if ($r->logo_path)<img class="m-logo" src="{{ $r->logo_path }}" alt="" />@endif
        <h1>{{ $r->name }}</h1>
        @if (count($links) > 0)
            <div class="m-social">
                @foreach ($links as $l)
                    <a class="{{ $l[2] }}" href="{{ $l[1] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $l[0] }}" title="{{ $l[0] }}"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">{!! $l[3] !!}</svg></a>
                @endforeach
            </div>
        @endif
        @if ($r->description)<p>{{ $r->description }}</p>@endif
        @if ($canOrder)<span class="m-table">🪑 {{ $table->name }}</span>
        @else<span class="m-table off">للاطلاع فقط — امسح رمز الطاولة للطلب</span>@endif
    </header>

    @if ($featured->count() > 0)
        <section class="feat-sec">
            <h2 class="feat-title"><span>اختيارنا لكم</span></h2>
            <div class="feat-grid">
                @foreach ($featured as $x)
                    @php $fb = Pricing::best($x['item'], $x['cat'], $r); $ffinal = $fb['final']; $fon = $ffinal < (float) $x['item']->price; @endphp
                    <article class="feat-card">
                        <div class="feat-img">
                            @if ($x['item']->image_path)<img src="{{ $x['item']->image_path }}" alt="{{ $x['item']->name }}" loading="lazy" />@else<span class="feat-noimg">🍽️</span>@endif
                            <span class="feat-star">★</span>
                            @if ($canOrder)<button class="add feat-add" aria-label="أضف {{ $x['item']->name }}" data-id="{{ $x['item']->id }}" data-name="{{ $x['item']->name }}" data-price="{{ number_format($ffinal, 2, '.', '') }}">+</button>@endif
                        </div>
                        <div class="feat-body">
                            <h3>{{ $x['item']->name }}</h3>
                            <div class="feat-price">
                                @if ($fon)<s>{{ Pricing::fmt($x['item']->price) }}</s>@endif
                                <b>{{ Pricing::fmt($ffinal) }} <span class="sar" role="img" aria-label="ريال"></span></b>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <nav class="m-chips" id="chips">
        @foreach ($cats as $c)<a href="#cat-{{ $c->id }}">{{ $c->name }}</a>@endforeach
    </nav>

    <main class="m-main">
        @if ($cats->isEmpty())<p class="center muted">القائمة قيد الإعداد.</p>@endif
        @foreach ($cats as $c)
            <section id="cat-{{ $c->id }}">
                <h2>{{ $c->name }}</h2>
                @foreach ($c->items as $i)
                    @php $bp = Pricing::best($i, $c, $r); $pct = $bp['pct']; $final = $bp['final']; $on = $final < (float) $i->price; @endphp
                    <article class="m-item">
                        @if ($i->image_path)<img src="{{ $i->image_path }}" alt="{{ $i->name }}" loading="lazy" />@endif
                        <div class="m-info">
                            <h3>{{ $i->name }}</h3>
                            @if ($i->description)<p>{{ $i->description }}</p>@endif
                            <div class="m-buy">
                                <span class="m-price">
                                    @if ($on)<s>{{ Pricing::fmt($i->price) }}</s> <span class="m-off">@if ($bp['amt'] > 0)-{{ Pricing::fmt($bp['amt']) }} <span class="sar" role="img" aria-label="ريال"></span>@else-{{ $pct }}%@endif</span>@endif
                                    <b>{{ Pricing::fmt($final) }} <span class="sar" role="img" aria-label="ريال"></span></b>
                                </span>
                                @if ($canOrder)<button class="add" data-id="{{ $i->id }}" data-name="{{ $i->name }}" data-price="{{ number_format($final, 2, '.', '') }}">+ أضف</button>@endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
        @endforeach
    </main>

    @if ($canOrder)
        <button id="cartBar" class="cart-bar" hidden><span id="cartCount"></span><b>عرض السلة</b><span id="cartTotal"></span></button>
        <div id="sheet" class="sheet" hidden>
            <div class="sheet-in">
                <div class="row between"><h2>طلبك</h2><button id="closeSheet" class="x">✕</button></div>
                <div id="lines"></div>
                <textarea id="notes" rows="2" maxlength="500" placeholder="ملاحظات (اختياري)"></textarea>
                <div class="row between"><b>الإجمالي</b><b id="sheetTotal"></b></div>
                <button id="send" class="send">إرسال الطلب</button>
                <p id="msg" class="center small"></p>
            </div>
        </div>
        <script>
        (() => {
          const token = @json($table->token);
          const url = @json('/m/' . $r->slug . '/order');
          const cart = new Map(); // id -> {name, price, qty}
          const $ = id => document.getElementById(id);
          const fmt = n => (Math.round(n * 100) / 100) + ' <span class="sar" role="img" aria-label="ريال"></span>';
          const total = () => [...cart.values()].reduce((s, l) => s + l.price * l.qty, 0);
          const count = () => [...cart.values()].reduce((s, l) => s + l.qty, 0);

          function render() {
            $('cartBar').hidden = count() === 0;
            $('cartCount').textContent = count() + ' أصناف';
            $('cartTotal').innerHTML = fmt(total());
            $('sheetTotal').innerHTML = fmt(total());
            const box = $('lines'); box.innerHTML = '';
            for (const [id, l] of cart) {
              const row = document.createElement('div'); row.className = 'line';
              const name = document.createElement('span'); name.textContent = l.name;
              const ctl = document.createElement('span'); ctl.className = 'qty';
              const minus = document.createElement('button'); minus.textContent = '−'; minus.onclick = () => change(id, -1);
              const q = document.createElement('b'); q.textContent = l.qty;
              const plus = document.createElement('button'); plus.textContent = '+'; plus.onclick = () => change(id, 1);
              ctl.append(minus, q, plus);
              row.append(name, ctl); box.append(row);
            }
            if (count() === 0) $('sheet').hidden = true;
          }
          function change(id, d) {
            const l = cart.get(id); if (!l) return;
            l.qty = Math.min(20, l.qty + d);
            if (l.qty <= 0) cart.delete(id);
            render();
          }
          document.querySelectorAll('.add').forEach(b => b.onclick = () => {
            const id = +b.dataset.id, l = cart.get(id);
            if (l) l.qty = Math.min(20, l.qty + 1);
            else cart.set(id, { name: b.dataset.name, price: parseFloat(b.dataset.price), qty: 1 });
            render();
          });
          $('cartBar').onclick = () => { $('msg').textContent = ''; $('sheet').hidden = false; };
          $('closeSheet').onclick = () => $('sheet').hidden = true;
          $('send').onclick = async () => {
            const btn = $('send'); btn.disabled = true; $('msg').textContent = '';
            try {
              const res = await fetch(url, {
                method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ token, notes: $('notes').value, items: [...cart].map(([id, l]) => ({ id, qty: l.qty })) })
              });
              const data = await res.json().catch(() => ({}));
              if (!res.ok) throw new Error(data.error || 'تعذر إرسال الطلب');
              cart.clear(); $('notes').value = ''; render();
              $('sheet').hidden = false;
              $('lines').innerHTML = '<div class="done">✅ تم استلام طلبك رقم ' + data.orderId + '<br>سيصلك قريباً</div>';
              $('cartBar').hidden = true;
              setTimeout(() => { $('sheet').hidden = true; }, 3500);
            } catch (e) { $('msg').textContent = e.message; }
            btn.disabled = false;
          };
        })();
        </script>
    @endif
    <script>
    (() => {
      const chips = [...document.querySelectorAll('#chips a')];
      const secs = chips.map(a => document.querySelector(a.getAttribute('href')));
      if (!chips.length) return;
      const bar = document.getElementById('chips');
      // Scroll only the chip row sideways. (scrollIntoView also scrolled the page vertically and made it impossible to reach the top.)
      const centerChip = c => {
        if (bar.scrollWidth <= bar.clientWidth) return;
        const b = bar.getBoundingClientRect(), r = c.getBoundingClientRect();
        bar.scrollBy({ left: (r.left + r.width / 2) - (b.left + b.width / 2), behavior: 'smooth' });
      };
      const select = i => chips.forEach((c, j) => {
        c.classList.toggle('on', i === j);
        if (i === j) centerChip(c);
      });
      const update = () => {
        let cur = 0;
        secs.forEach((s, i) => { if (s.getBoundingClientRect().top <= 90) cur = i; });
        if (window.innerHeight + window.scrollY >= document.body.scrollHeight - 4) cur = secs.length - 1;
        select(cur);
      };
      chips.forEach((c, i) => c.addEventListener('click', () => select(i)));
      addEventListener('scroll', update, { passive: true });
      update();
    })();
    </script>
</body>
</html>
