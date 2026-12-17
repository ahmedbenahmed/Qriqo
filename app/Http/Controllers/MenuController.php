<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Category;
use App\Models\DiningTable;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Restaurant;
use App\Support\Pricing;
use Illuminate\Http\Request;

/** Public, anonymous customer-facing menu opened from the table QR code. */
class MenuController extends Controller
{
    public function show(Request $r, string $slug)
    {
        $rest = Restaurant::where('slug', strtolower($slug))->firstOrFail();
        if ($rest->is_suspended) return response()->view('menu.suspended', ['r' => $rest], 503);

        $table = null;
        if ($t = $r->query('t')) {
            $table = DiningTable::where('token', (string) $t)->where('restaurant_id', $rest->id)->first();
        }
        $cats = Category::where('restaurant_id', $rest->id)
            ->with(['items' => fn($q) => $q->where('is_available', true)->orderBy('id')])
            ->orderBy('sort_order')->get()->filter(fn($c) => $c->items->isNotEmpty())->values();

        $banners = Announcement::where('restaurant_id', $rest->id)->where('is_active', true)
            ->where(fn($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', today()->toDateString()))
            ->orderBy('sort_order')->orderBy('id')->pluck('text');

        return view('menu.show', ['r' => $rest, 'cats' => $cats, 'table' => $table, 'banners' => $banners]);
    }

    public function order(Request $r, string $slug)
    {
        $rest = Restaurant::where('slug', strtolower($slug))->first();
        if (!$rest) return response()->json(['error' => 'غير موجود'], 404);
        if ($rest->is_suspended) return response()->json(['error' => 'المطعم غير متاح حالياً'], 503);

        $table = DiningTable::where('token', (string) $r->json('token'))->where('restaurant_id', $rest->id)->first();
        if (!$table) return response()->json(['error' => 'رمز الطاولة غير صالح'], 400);

        $req = $r->json('items');
        if (!is_array($req) || count($req) === 0 || count($req) > 50) return response()->json(['error' => 'السلة فارغة'], 400);

        $ids = collect($req)->pluck('id')->map(fn($v) => (int) $v)->unique()->all();
        $items = MenuItem::with('category')->where('restaurant_id', $rest->id)->where('is_available', true)
            ->whereIn('id', $ids)->get()->keyBy('id');

        $lines = [];
        foreach ($req as $l) {
            $qty = (int) ($l['qty'] ?? 0);
            $mi = $items->get((int) ($l['id'] ?? 0));
            if (!$mi || $qty < 1 || $qty > 20) continue;
            // Price always comes from the database, never from the client.
            $price = Pricing::best($mi, $mi->category, $rest)['final'];
            $lines[] = ['name' => $mi->name, 'price' => $price, 'quantity' => $qty];
        }
        if (!$lines) return response()->json(['error' => 'الأصناف غير متاحة'], 400);

        $notes = trim((string) $r->json('notes'));
        $order = Order::create([
            'restaurant_id' => $rest->id, 'created_at' => now(), 'table_id' => $table->id, 'table_name' => $table->name,
            'notes' => $notes !== '' ? mb_substr($notes, 0, 500) : null,
            'total' => collect($lines)->sum(fn($l) => $l['price'] * $l['quantity']),
        ]);
        $order->lines()->createMany($lines);
        return response()->json(['ok' => true, 'orderId' => $order->id]);
    }
}
