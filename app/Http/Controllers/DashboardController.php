<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Category;
use App\Models\DiningTable;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Restaurant;
use App\Support\Pricing;
use App\Support\Social;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    private function rid(Request $r): int { return (int) $r->session()->get('owner.rid'); }
    private function restaurant(Request $r): Restaurant { return Restaurant::findOrFail($this->rid($r)); }

    /** Base URL encoded in QR codes (PUBLIC_BASE_URL in .env, else the current host). */
    private function baseUrl(Request $r): string
    {
        return config('menumaker.public_base_url') ?: $r->getSchemeAndHttpHost();
    }

    private function date(?string $v): ?Carbon
    {
        return $v ? Carbon::parse($v)->startOfDay() : null;
    }

    private function saveImage(UploadedFile $f, int $rid): string
    {
        $dir = public_path('uploads/' . $rid);
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $name = Str::lower(Str::random(32)) . '.' . strtolower($f->getClientOriginalExtension() ?: $f->extension());
        $f->move($dir, $name);
        return "/uploads/{$rid}/{$name}";
    }

    private function imageRules(): array { return ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048']; }

    // ---------- Overview ----------
    public function index(Request $r)
    {
        $rid = $this->rid($r);
        return view('dashboard.index', [
            'restaurant' => $this->restaurant($r),
            'items' => MenuItem::where('restaurant_id', $rid)->count(),
            'tables' => DiningTable::where('restaurant_id', $rid)->count(),
            'newOrders' => Order::where('restaurant_id', $rid)->where('status', Order::NEW)->count(),
            'todayOrders' => Order::where('restaurant_id', $rid)->where('created_at', '>=', today())->count(),
            'menuUrl' => $this->baseUrl($r) . '/m/' . $r->session()->get('owner.slug'),
        ]);
    }

    // ---------- Settings ----------
    public function settings(Request $r) { return view('dashboard.settings', ['r' => $this->restaurant($r)]); }

    public function saveSettings(Request $r)
    {
        $rest = $this->restaurant($r);
        $r->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'primary_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'phone' => 'nullable|string|max:30',
            'discount_percent' => 'nullable|integer|min:0|max:90',
            'discount_ends_at' => 'nullable|date',
            'logo' => $this->imageRules(),
        ], [
            'name.required' => 'اسم المطعم مطلوب', 'primary_color.regex' => 'لون غير صالح',
            'discount_percent.max' => 'الخصم من 0 إلى 90', 'discount_percent.min' => 'الخصم من 0 إلى 90',
            'logo.*' => 'الشعار: صورة JPG/PNG/WEBP بحجم أقل من 2MB',
        ]);

        $errors = [];
        $check = function (?string $raw, callable $f, string $label) use (&$errors) {
            $v = $f($raw);
            if (trim((string) $raw) !== '' && $v === null) $errors['social_' . $label] = "رابط {$label} غير صالح";
            return $v;
        };
        $ig = $check($r->input('instagram'), fn($s) => Social::normalize($s, 'https://instagram.com/'), 'إنستغرام');
        $sc = $check($r->input('snapchat'), fn($s) => Social::normalize($s, 'https://snapchat.com/add/'), 'سناب شات');
        $tt = $check($r->input('tiktok'), fn($s) => Social::normalize($s, 'https://tiktok.com/', true), 'تيك توك');
        $xt = $check($r->input('x_twitter'), fn($s) => Social::normalize($s, 'https://x.com/'), 'X');
        $wa = $check($r->input('whatsapp'), fn($s) => Social::whatsapp($s), 'واتساب');
        $web = $check($r->input('website'), fn($s) => Social::website($s), 'الموقع');
        if ($errors) return back()->withInput()->withErrors($errors);

        $pct = (int) $r->input('discount_percent', 0);
        $rest->fill([
            'name' => trim($r->input('name')),
            'description' => ($d = trim((string) $r->input('description'))) !== '' ? $d : null,
            'primary_color' => $r->input('primary_color'),
            'phone' => ($p = trim((string) $r->input('phone'))) !== '' ? $p : null,
            'discount_percent' => $pct,
            'discount_amount' => $pct > 0 ? 0 : $rest->discount_amount,
            'discount_ends_at' => $pct > 0 ? $this->date($r->input('discount_ends_at')) : ($rest->discount_amount > 0 ? $rest->discount_ends_at : null),
            'instagram' => $ig, 'snapchat' => $sc, 'tiktok' => $tt, 'x_twitter' => $xt, 'whatsapp' => $wa, 'website' => $web,
        ]);
        if ($r->hasFile('logo')) $rest->logo_path = $this->saveImage($r->file('logo'), $rest->id);
        $rest->save();
        return redirect('/dashboard/settings')->with('ok', 'تم حفظ الإعدادات');
    }

    // ---------- Categories ----------
    public function categories(Request $r)
    {
        return view('dashboard.categories', [
            'cats' => Category::where('restaurant_id', $this->rid($r))->withCount('items')->orderBy('sort_order')->get(),
        ]);
    }

    public function addCategory(Request $r)
    {
        $name = trim((string) $r->input('name'));
        if ($name !== '') {
            $rid = $this->rid($r);
            $max = (int) Category::where('restaurant_id', $rid)->max('sort_order');
            Category::create(['restaurant_id' => $rid, 'name' => Str::limit($name, 100, ''), 'sort_order' => $max + 1]);
        }
        return redirect('/dashboard/categories');
    }

    public function setCategoryDiscount(Request $r)
    {
        $c = Category::where('id', (int) $r->input('id'))->where('restaurant_id', $this->rid($r))->first();
        if ($c) {
            $pct = max(0, min(90, (int) $r->input('percent')));
            $keepAmt = $pct == 0 && $c->discount_amount > 0;
            $c->update(['discount_percent' => $pct, 'discount_amount' => $pct > 0 ? 0 : $c->discount_amount, 'discount_enabled' => $keepAmt ? $c->discount_enabled : true, 'discount_ends_at' => $pct > 0 ? $this->date($r->input('endsAt')) : ($keepAmt ? $c->discount_ends_at : null)]);
            session()->flash('ok', 'تم حفظ الخصم');
        }
        return redirect('/dashboard/categories');
    }

    public function deleteCategory(Request $r)
    {
        Category::where('id', (int) $r->input('id'))->where('restaurant_id', $this->rid($r))->delete();
        return redirect('/dashboard/categories');
    }

    // ---------- Discounts (all discounts in one place) ----------
    /** Finds the restaurant / category / item that carries a discount, scoped to the signed-in restaurant. */
    private function discountTarget(Request $r, string $scope, int $id)
    {
        $rid = $this->rid($r);
        return match ($scope) {
            'all' => Restaurant::find($rid),
            'category' => Category::where('id', $id)->where('restaurant_id', $rid)->first(),
            'item' => MenuItem::where('id', $id)->where('restaurant_id', $rid)->first(),
            default => null,
        };
    }

    public function discounts(Request $r)
    {
        $rid = $this->rid($r);
        $rest = $this->restaurant($r);
        $rows = collect();
        if (Pricing::has($rest)) $rows->push(['scope' => 'all', 'id' => $rest->id, 'label' => 'كل الأصناف', 'target' => $rest->name, 'm' => $rest]);
        foreach (Category::where('restaurant_id', $rid)->where(fn($q) => $q->where('discount_percent', '>', 0)->orWhere('discount_amount', '>', 0))->orderBy('sort_order')->get() as $c) {
            $rows->push(['scope' => 'category', 'id' => $c->id, 'label' => 'تصنيف', 'target' => $c->name, 'm' => $c]);
        }
        foreach (MenuItem::where('restaurant_id', $rid)->where(fn($q) => $q->where('discount_percent', '>', 0)->orWhere('discount_amount', '>', 0))->with('category')->orderBy('name')->get() as $i) {
            $rows->push(['scope' => 'item', 'id' => $i->id, 'label' => 'صنف', 'target' => $i->name . ' (' . $i->category->name . ')', 'm' => $i]);
        }
        return view('dashboard.discounts', [
            'rows' => $rows,
            'cats' => Category::where('restaurant_id', $rid)->orderBy('sort_order')->get(),
            'items' => MenuItem::where('restaurant_id', $rid)->with('category')->orderBy('name')->get(),
        ]);
    }

    /** Adds a discount, or edits the percent / end date of an existing one (mode=edit keeps its on/off state). */
    public function saveDiscount(Request $r)
    {
        $go = redirect('/dashboard/discounts');
        $fixed = $r->input('kind') === 'fixed';
        $r->validate($fixed
            ? ['amount' => 'required|numeric|min:0.01|max:100000', 'ends_at' => 'nullable|date']
            : ['percent' => 'required|integer|min:1|max:90', 'ends_at' => 'nullable|date'], [
            'percent.*' => 'نسبة الخصم من 1 إلى 90', 'amount.*' => 'مبلغ الخصم غير صالح', 'ends_at.date' => 'تاريخ غير صالح',
        ]);
        $m = $this->discountTarget($r, (string) $r->input('scope'), (int) $r->input('id'));
        if (!$m) return $go->with('err', 'اختر ما سيُطبَّق عليه الخصم');
        $m->discount_percent = $fixed ? 0 : (int) $r->input('percent');
        $m->discount_amount = $fixed ? round((float) $r->input('amount'), 2) : 0;
        $m->discount_ends_at = $this->date($r->input('ends_at'));
        if ($r->input('mode') !== 'edit') $m->discount_enabled = true;
        $m->save();
        return $go->with('ok', $r->input('mode') === 'edit' ? 'تم تعديل الخصم' : 'تمت إضافة الخصم');
    }

    public function toggleDiscount(Request $r)
    {
        $m = $this->discountTarget($r, (string) $r->input('scope'), (int) $r->input('id'));
        if ($m && Pricing::has($m)) {
            $m->update(['discount_enabled' => !$m->discount_enabled]);
            session()->flash('ok', $m->discount_enabled ? 'تم تفعيل الخصم' : 'تم تعطيل الخصم');
        }
        return redirect('/dashboard/discounts');
    }

    public function deleteDiscount(Request $r)
    {
        $m = $this->discountTarget($r, (string) $r->input('scope'), (int) $r->input('id'));
        if ($m) {
            $m->update(['discount_percent' => 0, 'discount_amount' => 0, 'discount_ends_at' => null, 'discount_enabled' => true]);
            session()->flash('ok', 'تم حذف الخصم');
        }
        return redirect('/dashboard/discounts');
    }

    // ---------- Announcements ----------
    public function announcements(Request $r)
    {
        return view('dashboard.announcements', [
            'list' => Announcement::where('restaurant_id', $this->rid($r))->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function addAnnouncement(Request $r)
    {
        $rid = $this->rid($r);
        $text = trim((string) $r->input('text'));
        $go = redirect('/dashboard/announcements');
        if ($text === '' || mb_strlen($text) > 200) return $go->with('err', 'نص الإعلان مطلوب (حتى 200 حرف)');
        if (Announcement::where('restaurant_id', $rid)->count() >= config('menumaker.max_announcements')) {
            return $go->with('err', 'الحد الأقصى 10 إعلانات. احذف إعلاناً قديماً أولاً.');
        }
        $max = (int) Announcement::where('restaurant_id', $rid)->max('sort_order');
        Announcement::create(['restaurant_id' => $rid, 'text' => $text, 'ends_at' => $this->date($r->input('endsAt')), 'sort_order' => $max + 1]);
        return $go->with('ok', 'تمت إضافة الإعلان');
    }

    public function saveAnnouncement(Request $r)
    {
        $a = Announcement::where('id', (int) $r->input('id'))->where('restaurant_id', $this->rid($r))->first();
        $text = trim((string) $r->input('text'));
        $go = redirect('/dashboard/announcements');
        if (!$a) return $go;
        if ($text === '' || mb_strlen($text) > 200) return $go->with('err', 'نص الإعلان مطلوب (حتى 200 حرف)');
        $a->update(['text' => $text, 'ends_at' => $this->date($r->input('endsAt'))]);
        return $go->with('ok', 'تم حفظ الإعلان');
    }

    public function toggleAnnouncement(Request $r)
    {
        $a = Announcement::where('id', (int) $r->input('id'))->where('restaurant_id', $this->rid($r))->first();
        if ($a) $a->update(['is_active' => !$a->is_active]);
        return redirect('/dashboard/announcements');
    }

    public function deleteAnnouncement(Request $r)
    {
        Announcement::where('id', (int) $r->input('id'))->where('restaurant_id', $this->rid($r))->delete();
        return redirect('/dashboard/announcements');
    }

    // ---------- Items ----------
    public function items(Request $r)
    {
        $rid = $this->rid($r);
        $items = MenuItem::where('restaurant_id', $rid)->with('category')->get()
            ->sortBy([fn($a, $b) => $a->category->sort_order <=> $b->category->sort_order, fn($a, $b) => strcmp($a->name, $b->name)]);
        return view('dashboard.items', ['rest' => $this->restaurant($r), 'items' => $items]);
    }

    public function itemForm(Request $r, ?int $id = null)
    {
        $item = $id ? MenuItem::where('id', $id)->where('restaurant_id', $this->rid($r))->firstOrFail() : new MenuItem(['is_available' => true]);
        return view('dashboard.item-form', ['item' => $item, 'cats' => Category::where('restaurant_id', $this->rid($r))->orderBy('sort_order')->get()]);
    }

    public function saveItem(Request $r)
    {
        $rid = $this->rid($r);
        $id = (int) $r->input('id');
        $max = config('menumaker.max_featured');
        $r->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:600',
            'price' => 'required|numeric|min:0|max:100000',
            'category_id' => ['required', 'integer', function ($a, $v, $fail) use ($rid) {
                if (!Category::where('id', $v)->where('restaurant_id', $rid)->exists()) $fail('اختر التصنيف');
            }],
            'discount_percent' => 'nullable|integer|min:0|max:90',
            'discount_ends_at' => 'nullable|date',
            'image' => $this->imageRules(),
        ], [
            'name.required' => 'اسم الصنف مطلوب', 'price.*' => 'السعر غير صالح', 'category_id.*' => 'اختر التصنيف',
            'discount_percent.*' => 'الخصم من 0 إلى 90', 'image.*' => 'الصورة: JPG/PNG/WEBP بحجم أقل من 2MB',
        ]);

        $errors = [];
        $featured = $r->boolean('is_featured');
        if ($featured && MenuItem::where('restaurant_id', $rid)->where('is_featured', true)->where('id', '!=', $id)->count() >= $max) {
            $errors['is_featured'] = "الحد الأقصى {$max} أصناف في «اختيارنا لكم». أزل التمييز عن صنف آخر أولاً.";
        }
        if ($id === 0) {
            $plan = $this->restaurant($r)->plan;
            $lim = config("menumaker.limits.{$plan}");
            if ($lim && MenuItem::where('restaurant_id', $rid)->count() >= $lim['items']) {
                $errors['plan'] = "الخطة المجانية تسمح بـ {$lim['items']} صنفاً فقط. رقِّ حسابك لإضافة المزيد.";
            }
        }
        if ($errors) return back()->withInput()->withErrors($errors);

        $item = $id ? MenuItem::where('id', $id)->where('restaurant_id', $rid)->firstOrFail() : new MenuItem(['restaurant_id' => $rid]);
        $pct = (int) $r->input('discount_percent', 0);
        $item->fill([
            'name' => trim($r->input('name')),
            'description' => ($d = trim((string) $r->input('description'))) !== '' ? $d : null,
            'price' => $r->input('price'),
            'category_id' => (int) $r->input('category_id'),
            'is_available' => $r->boolean('is_available'),
            'is_featured' => $featured,
            'discount_percent' => $pct,
            'discount_amount' => $pct > 0 ? 0 : (float) $item->discount_amount,
            'discount_ends_at' => $pct > 0 ? $this->date($r->input('discount_ends_at')) : ($item->discount_amount > 0 ? $item->discount_ends_at : null),
        ]);
        if ($r->hasFile('image')) $item->image_path = $this->saveImage($r->file('image'), $rid);
        $item->save();
        return redirect('/dashboard/items');
    }

    public function toggleFeatured(Request $r)
    {
        $rid = $this->rid($r);
        $i = MenuItem::where('id', (int) $r->input('id'))->where('restaurant_id', $rid)->first();
        $go = redirect('/dashboard/items');
        if (!$i) return $go;
        $max = config('menumaker.max_featured');
        if (!$i->is_featured && MenuItem::where('restaurant_id', $rid)->where('is_featured', true)->count() >= $max) {
            return $go->with('err', "الحد الأقصى {$max} أصناف في «اختيارنا لكم». أزل التمييز عن صنف آخر أولاً.");
        }
        $i->update(['is_featured' => !$i->is_featured]);
        return $go;
    }

    public function deleteItem(Request $r)
    {
        MenuItem::where('id', (int) $r->input('id'))->where('restaurant_id', $this->rid($r))->delete();
        return redirect('/dashboard/items');
    }

    // ---------- Tables & QR ----------
    public function tables(Request $r)
    {
        return view('dashboard.tables', [
            'tables' => DiningTable::where('restaurant_id', $this->rid($r))->orderBy('id')->get(),
            'base' => $this->baseUrl($r), 'slug' => $r->session()->get('owner.slug'),
        ]);
    }

    public function addTable(Request $r)
    {
        $name = trim((string) $r->input('name'));
        $go = redirect('/dashboard/tables');
        if ($name === '') return $go;
        $rid = $this->rid($r);
        $count = max(1, min(100, (int) $r->input('count', 1)));
        $existing = DiningTable::where('restaurant_id', $rid)->count();
        $lim = config('menumaker.limits.' . $this->restaurant($r)->plan);
        if ($lim && $existing + $count > $lim['tables']) {
            return $go->with('err', "الخطة المجانية تسمح بـ {$lim['tables']} طاولات فقط. رقِّ حسابك لإضافة المزيد.");
        }
        $name = Str::limit($name, 50, '');
        for ($n = 1; $n <= $count; $n++) {
            DiningTable::create([
                'restaurant_id' => $rid, 'token' => Str::lower(Str::random(32)),
                'name' => $count === 1 ? $name : "{$name} " . ($existing + $n),
            ]);
        }
        return $go;
    }

    public function deleteTable(Request $r)
    {
        // orders.table_id is nulled by the foreign key (nullOnDelete); order history stays.
        DiningTable::where('id', (int) $r->input('id'))->where('restaurant_id', $this->rid($r))->delete();
        return redirect('/dashboard/tables');
    }

    /** PNG QR code that opens the public menu bound to this table. */
    public function qr(Request $r, int $id)
    {
        $t = DiningTable::where('id', $id)->where('restaurant_id', $this->rid($r))->firstOrFail();
        $url = $this->baseUrl($r) . '/m/' . $r->session()->get('owner.slug') . '?t=' . $t->token;
        $qr = new QrCode(data: $url, errorCorrectionLevel: ErrorCorrectionLevel::Quartile, size: 600, margin: 12);
        return response((new PngWriter())->write($qr)->getString(), 200, ['Content-Type' => 'image/png', 'Cache-Control' => 'private, max-age=3600']);
    }

    public function printPage(Request $r)
    {
        return view('dashboard.print', [
            'r' => $this->restaurant($r),
            'tables' => DiningTable::where('restaurant_id', $this->rid($r))->orderBy('id')->get(),
        ]);
    }

    // ---------- Orders ----------
    public function orders(Request $r)
    {
        return view('dashboard.orders', [
            'orders' => Order::where('restaurant_id', $this->rid($r))->with('lines')->orderByDesc('id')->limit(60)->get(),
        ]);
    }

    public function setOrderStatus(Request $r)
    {
        $status = (int) $r->input('status');
        $o = Order::where('id', (int) $r->input('id'))->where('restaurant_id', $this->rid($r))->first();
        // Only a new order can be accepted or cancelled.
        if ($o && $o->status === Order::NEW && in_array($status, [Order::ACCEPTED, Order::CANCELLED], true)) {
            $o->update(['status' => $status]);
            session()->flash('ok', $status === Order::ACCEPTED ? 'تم قبول الطلب' : 'تم إلغاء الطلب');
        }
        return redirect('/dashboard/orders');
    }
}
