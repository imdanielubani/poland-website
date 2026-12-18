<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/**
 * Lightweight automated-submission checks for public forms: an encrypted render
 * timestamp (rejects instant or replayed-stale submissions) and a hidden honeypot field.
 */
final class FormGuard
{
    public const HONEYPOT = 'website';

    public const TOKEN = 'form_token';

    private const MIN_SECONDS = 3;

    private const MAX_SECONDS = 7200;

    public static function token(): string
    {
        return Crypt::encryptString((string) time());
    }

    public static function passes(?string $token, ?string $honeypot): bool
    {
        if ($honeypot !== null && $honeypot !== '') {
            return false;
        }
        if ($token === null || $token === '') {
            return false;
        }
        try {
            $renderedAt = (int) Crypt::decryptString($token);
        } catch (DecryptException) {
            return false;
        }
        $elapsed = time() - $renderedAt;

        return $elapsed >= self::MIN_SECONDS && $elapsed <= self::MAX_SECONDS;
    }

    /** Keyed hash of an IP address: lets abuse be correlated without storing the address itself. */
    public static function hashIp(?string $ip): ?string
    {
        return $ip ? hash_hmac('sha256', $ip, (string) config('app.key')) : null;
    }
}
