<?php

namespace App\Service;

class AdminPassword
{
    public static function hash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function verify(string $password, string $storedHash, string $legacySalt = ''): bool
    {
        if (self::isModernHash($storedHash)) {
            return password_verify($password, $storedHash);
        }

        $legacyHash = md5(md5(trim($password) . $legacySalt));

        return hash_equals($storedHash, $legacyHash);
    }

    public static function needsRehash(string $storedHash): bool
    {
        return ! self::isModernHash($storedHash)
            || password_needs_rehash($storedHash, PASSWORD_DEFAULT);
    }

    private static function isModernHash(string $storedHash): bool
    {
        return password_get_info($storedHash)['algoName'] !== 'unknown';
    }
}