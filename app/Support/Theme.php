<?php

namespace App\Support;

/** Builds the dashboard theme (CSS variables) from a restaurant's identity colour ("لون الهوية"). */
class Theme
{
    public static function rgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    public static function hex(array $c): string
    {
        return sprintf('#%02x%02x%02x', ...array_map(fn($v) => max(0, min(255, (int) round($v))), $c));
    }

    /** Mixes $a with $b; $t is the share of $b (0..1). */
    public static function mix(array $a, array $b, float $t): array
    {
        return [$a[0] + ($b[0] - $a[0]) * $t, $a[1] + ($b[1] - $a[1]) * $t, $a[2] + ($b[2] - $a[2]) * $t];
    }

    /** Relative brightness 0..1. */
    public static function luma(array $c): float
    {
        return (0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2]) / 255;
    }

    public static function style(?string $color): string
    {
        $color = preg_match('/^#[0-9a-fA-F]{6}$/', (string) $color) ? $color : '#e85d04';
        $b = self::rgb($color);
        $white = [255, 255, 255];
        $black = [0, 0, 0];
        // Sidebar: the identity colour itself when it is dark enough for white text, otherwise a darkened version of it.
        $side = self::luma($b) < 0.42 ? $b : self::mix($b, $black, 0.62);
        // Accent shown on the sidebar (icons, avatar, badge): the identity colour lightened until it reads on the sidebar.
        $accent = self::luma($b) > 0.55 ? $b : self::mix($b, $white, self::luma($b) < 0.25 ? 0.7 : 0.45);
        // Primary buttons / links on the white page must stay readable: darken very light colours.
        $page = self::luma($b) > 0.72 ? self::mix($b, $black, 0.45) : $b;
        return sprintf('--brand:%s;--brand-d:%s;--side:%s;--side-accent:%s;', self::hex($page), self::hex(self::mix($page, $black, 0.18)), self::hex($side), self::hex($accent));
    }
}
