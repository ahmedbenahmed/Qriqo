<?php

namespace App\Support;

/** Turns a handle or URL typed by the owner into a safe https link. */
class Social
{
    public static function normalize(?string $input, string $baseUrl, bool $tiktokAt = false): ?string
    {
        $input = trim((string) $input);
        if ($input === '') return null;
        if (preg_match('#^[a-z][a-z0-9+.-]*://#i', $input)) {
            return self::httpUrl($input);
        }
        if (str_contains($input, '.') && str_contains($input, '/')) {
            return self::httpUrl('https://' . $input);
        }
        if (!preg_match('/^@?[A-Za-z0-9._]{1,60}$/', $input)) return null;
        return $baseUrl . ($tiktokAt ? '@' : '') . ltrim($input, '@');
    }

    public static function website(?string $input): ?string
    {
        $input = trim((string) $input);
        if ($input === '') return null;
        if (!str_contains($input, '://')) $input = 'https://' . $input;
        return self::httpUrl($input);
    }

    public static function whatsapp(?string $input): ?string
    {
        $input = trim((string) $input);
        if ($input === '') return null;
        if (stripos($input, 'http') === 0) return self::httpUrl($input);
        $digits = preg_replace('/\D+/', '', $input);
        $len = strlen($digits);
        return ($len >= 8 && $len <= 15) ? 'https://wa.me/' . $digits : null;
    }

    private static function httpUrl(string $url): ?string
    {
        $p = parse_url($url);
        if (!$p || !isset($p['scheme'], $p['host']) || !in_array(strtolower($p['scheme']), ['http', 'https'], true)) return null;
        return $url;
    }
}
