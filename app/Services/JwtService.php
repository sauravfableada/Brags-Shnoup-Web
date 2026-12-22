<?php

namespace App\Services;

class JwtService
{
    private static function base64url_encode(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function base64url_decode(string $data): string {
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', (4 - strlen($data) % 4) % 4));
    }

    public static function encode(array $payload): string {
        $secret = env('SHNOUP_JWT_SECRET', 'shnoup-jwt-secret-key-12345');
        $expiry = intval(env('SHNOUP_JWT_EXPIRY_SECONDS', 86400));
        $now    = time();

        $payload['iat'] = $now;
        $payload['exp'] = $now + $expiry;
        $payload['iss'] = url('/');

        $header = self::base64url_encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
        $body   = self::base64url_encode(json_encode($payload));

        $signature = self::base64url_encode(
            hash_hmac('sha256', "{$header}.{$body}", $secret, true)
        );

        return "{$header}.{$body}.{$signature}";
    }

    public static function decode(string $token): ?array {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return null;
        }

        [$header_b64, $body_b64, $sig_b64] = $parts;

        $header = json_decode(self::base64url_decode($header_b64), true);
        if (!$header || ($header['alg'] ?? '') !== 'HS256') {
            return null;
        }

        $secret = env('SHNOUP_JWT_SECRET', 'shnoup-jwt-secret-key-12345');
        $expected_sig = self::base64url_encode(
            hash_hmac('sha256', "{$header_b64}.{$body_b64}", $secret, true)
        );

        if (!hash_equals($expected_sig, $sig_b64)) {
            return null;
        }

        $payload = json_decode(self::base64url_decode($body_b64), true);
        if (!$payload) {
            return null;
        }

        if (isset($payload['exp']) && time() > $payload['exp']) {
            return null; // Expired
        }

        return $payload;
    }
}
