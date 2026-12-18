<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

/**
 * Time-based one-time passwords (RFC 6238) for administrator accounts.
 * Secrets and recovery codes are stored encrypted (see User casts).
 */
final class TwoFactor
{
    private const RECOVERY_CODES = 8;

    public function __construct(private readonly Google2FA $engine) {}

    public function generateSecret(): string
    {
        return $this->engine->generateSecretKey(32);
    }

    /** @return list<string> */
    public function generateRecoveryCodes(): array
    {
        return Collection::times(self::RECOVERY_CODES, fn () => Str::upper(Str::random(5).'-'.Str::random(5)))->all();
    }

    public function qrSvg(User $user, string $secret): string
    {
        $uri = $this->engine->getQRCodeUrl(config('app.name'), $user->email, $secret);
        $writer = new Writer(new ImageRenderer(new RendererStyle(192, 1), new SvgImageBackEnd));

        return $writer->writeString($uri);
    }

    /**
     * Verifies a 6-digit code, allowing one step of clock drift, and refuses
     * reuse of the same code within its validity window (replay protection).
     */
    public function verify(User $user, string $secret, string $code): bool
    {
        $code = preg_replace('/\s+/', '', $code) ?? '';
        if (! preg_match('/^\d{6}$/', $code)) {
            return false;
        }
        $replayKey = 'totp-used|'.$user->getKey().'|'.$code;
        if (Cache::has($replayKey)) {
            return false;
        }
        if (! $this->engine->verifyKey($secret, $code, 1)) {
            return false;
        }
        Cache::put($replayKey, true, now()->addSeconds(90));

        return true;
    }

    /** Consumes a recovery code if valid; each code works once. */
    public function useRecoveryCode(User $user, string $code): bool
    {
        $codes = collect($user->two_factor_recovery_codes ?? []);
        $match = $codes->first(fn (string $c) => hash_equals($c, Str::upper(trim($code))));
        if ($match === null) {
            return false;
        }
        $user->forceFill(['two_factor_recovery_codes' => $codes->reject(fn ($c) => $c === $match)->values()->all()])->save();

        return true;
    }
}
