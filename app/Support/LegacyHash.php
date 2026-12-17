<?php

namespace App\Support;

use Illuminate\Support\Facades\Hash;

/**
 * Verifies passwords stored by the previous ASP.NET Core app (Identity v3 PBKDF2 format),
 * so existing accounts keep working. A successful check lets the caller re-hash with bcrypt.
 */
class LegacyHash
{
    public static function isLegacy(string $hash): bool
    {
        return !str_starts_with($hash, '$2y$') && !str_starts_with($hash, '$argon');
    }

    public static function check(string $password, string $stored): bool
    {
        if (!self::isLegacy($stored)) return Hash::check($password, $stored);

        $raw = base64_decode($stored, true);
        if ($raw === false || strlen($raw) < 13 || ord($raw[0]) !== 1) return false;
        $u = fn(int $o) => unpack('N', substr($raw, $o, 4))[1];
        $prf = $u(1); $iter = $u(5); $saltLen = $u(9);
        $salt = substr($raw, 13, $saltLen);
        $subkey = substr($raw, 13 + $saltLen);
        $algo = [0 => 'sha1', 1 => 'sha256', 2 => 'sha512'][$prf] ?? null;
        if ($algo === null || $subkey === '') return false;
        $calc = hash_pbkdf2($algo, $password, $salt, $iter, strlen($subkey), true);
        return hash_equals($subkey, $calc);
    }
}
