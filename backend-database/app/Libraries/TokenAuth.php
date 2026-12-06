<?php

namespace App\Libraries;

/**
 * Stateless HMAC-SHA256 Bearer token helper for Customer & Admin sessions (NFR04).
 */
class TokenAuth
{
    private static function secret(): string
    {
        return getenv('auth.tokenSecret') ?: 'basket-bazar-group59-secret-key-2026';
    }

    public static function issue(array $payload, int $ttlSeconds = 86400 * 7): string
    {
        $payload['exp'] = time() + $ttlSeconds;
        $encoded = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');
        $sig = hash_hmac('sha256', $encoded, self::secret());
        return $encoded . '.' . $sig;
    }

    public static function verify(?string $bearerHeader): ?array
    {
        if (!$bearerHeader) {
            return null;
        }
        $token = preg_replace('/^Bearer\s+/i', '', trim($bearerHeader));
        $parts = explode('.', $token);
        if (count($parts) !== 2) {
            return null;
        }
        [$encoded, $sig] = $parts;
        $expected = hash_hmac('sha256', $encoded, self::secret());
        if (!hash_equals($expected, $sig)) {
            return null;
        }
        $json = base64_decode(strtr($encoded, '-_', '+/'));
        $data = json_decode($json, true);
        if (!is_array($data) || ($data['exp'] ?? 0) < time()) {
            return null;
        }
        return $data;
    }
}
