<?php

namespace App\Support;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Restaurant;
use Carbon\CarbonInterface;

class Pricing
{
    /** A discount counts only if > 0 and its optional end day (inclusive) has not passed. */
    public static function active(int $pct, ?CarbonInterface $endsAt, bool $enabled = true): int
    {
        return $enabled && $pct > 0 && ($endsAt === null || $endsAt->copy()->startOfDay()->gte(today())) ? min($pct, 100) : 0;
    }

    /** Best active discount among the item, its category and the whole restaurant (no stacking). */
    public static function for(MenuItem $item, Category $cat, Restaurant $r): int
    {
        return max(
            self::of($item), self::of($cat), self::of($r),
        );
    }

    /** Active discount % of a restaurant, category or item (0 if none, ended or switched off). */
    public static function of(object $m): int
    {
        return self::active((int) $m->discount_percent, $m->discount_ends_at, (bool) ($m->discount_enabled ?? true));
    }

    /** True when the model carries a percent or fixed-amount discount (whatever its state). */
    public static function has(object $m): bool
    {
        return (int) $m->discount_percent > 0 || (float) ($m->discount_amount ?? 0) > 0;
    }

    /** True when it carries a discount that is switched on and not past its end day. */
    public static function live(object $m): bool
    {
        return self::has($m) && ($m->discount_enabled ?? true)
            && ($m->discount_ends_at === null || $m->discount_ends_at->copy()->startOfDay()->gte(today()));
    }

    /** 'active' | 'ended' | 'disabled' | 'none' */
    public static function status(object $m): string
    {
        if (!self::has($m)) return 'none';
        if (!($m->discount_enabled ?? true)) return 'disabled';
        return self::live($m) ? 'active' : 'ended';
    }

    /**
     * Best (lowest) price among the item's, its category's and the restaurant's live discounts (no stacking).
     * @return array{final: float, pct: int, amt: float} pct/amt describe the winning discount (both 0 = none)
     */
    public static function best(MenuItem $item, Category $cat, Restaurant $r): array
    {
        $price = (float) $item->price;
        $out = ['final' => round($price, 2), 'pct' => 0, 'amt' => 0.0];
        foreach ([$item, $cat, $r] as $m) {
            if (!self::live($m)) continue;
            $amt = (float) ($m->discount_amount ?? 0);
            $pct = $amt > 0 ? 0 : min((int) $m->discount_percent, 100);
            $f = $amt > 0 ? max(0.0, round($price - $amt, 2)) : self::final($price, $pct);
            if ($f < $out['final']) $out = ['final' => $f, 'pct' => $pct, 'amt' => $amt];
        }
        return $out;
    }

    public static function final(float|string $price, int $pct): float
    {
        $price = (float) $price;
        return $pct <= 0 ? $price : round($price * (100 - $pct) / 100, 2, PHP_ROUND_HALF_UP);
    }

    /** "12.5" instead of "12.50", like the original 0.## format. */
    public static function fmt(float|string $n): string
    {
        return rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
    }
}
