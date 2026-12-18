<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds a nonce-based Content Security Policy and the standard hardening headers.
 *
 * script-src: only same-origin bundles and inline scripts carrying the per-request nonce.
 * 'unsafe-eval' is required by the Alpine.js expression evaluator (see docs/SECURITY.md).
 * style-src keeps 'unsafe-inline' because the motion library and Blade views set
 * inline style attributes (CSS custom properties, transforms); no external styles are allowed.
 */
final class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = Vite::useCspNonce();

        /** @var Response $response */
        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'DENY');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=(), interest-cohort=()');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $headers->remove('X-Powered-By');

        if ($request->isSecure() && config('security.hsts.enabled')) {
            $headers->set('Strict-Transport-Security', $this->hsts());
        }

        // Responses that define their own policy (e.g. sandboxed file downloads) keep it.
        if (config('security.csp.enabled') && ! $headers->has('Content-Security-Policy')) {
            $name = config('security.csp.report_only') ? 'Content-Security-Policy-Report-Only' : 'Content-Security-Policy';
            $headers->set($name, $this->policy($nonce, $request));
        }

        return $response;
    }

    private function policy(string $nonce, Request $request): string
    {
        $dev = $this->viteDevServer();

        $directives = [
            'default-src' => ["'self'"],
            'script-src' => ["'self'", "'nonce-{$nonce}'", "'unsafe-eval'", ...$dev],
            'style-src' => ["'self'", "'unsafe-inline'", ...$dev],
            'img-src' => ["'self'", 'data:', 'blob:'],
            'font-src' => ["'self'", 'data:', ...$dev],
            'connect-src' => ["'self'", ...$dev, ...array_map(fn (string $o): string => preg_replace('#^http#', 'ws', $o), $dev)],
            'media-src' => ["'self'"],
            'object-src' => ["'none'"],
            'frame-src' => ["'none'"],
            'frame-ancestors' => ["'none'"],
            'base-uri' => ["'self'"],
            'form-action' => ["'self'"],
            'manifest-src' => ["'self'"],
            'worker-src' => ["'self'", 'blob:'],
        ];

        $policy = collect($directives)->map(fn (array $v, string $k): string => $k.' '.implode(' ', array_unique($v)))->implode('; ');

        return $request->isSecure() ? $policy.'; upgrade-insecure-requests' : $policy;
    }

    /** @return list<string> Vite dev server origin while `npm run dev` is running locally. */
    private function viteDevServer(): array
    {
        $hot = public_path('hot');

        if (! app()->isLocal() || ! is_file($hot)) {
            return [];
        }

        $url = rtrim((string) file_get_contents($hot));

        return preg_match('#^https?://[^/\s]+#', $url, $m) ? [$m[0]] : [];
    }

    private function hsts(): string
    {
        $value = 'max-age='.max(0, (int) config('security.hsts.max_age'));

        if (config('security.hsts.include_subdomains')) {
            $value .= '; includeSubDomains';
        }

        if (config('security.hsts.preload')) {
            $value .= '; preload';
        }

        return $value;
    }
}
