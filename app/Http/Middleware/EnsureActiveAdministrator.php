<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signs out accounts that were deactivated or lost their role, and enforces an
 * idle timeout for the administration area. Also marks responses as private and unindexed.
 */
final class EnsureActiveAdministrator
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $idleLimit = (int) config('admin.idle_timeout_minutes', 30) * 60;
        $last = (int) $request->session()->get('admin.last_activity', now()->timestamp);

        $reason = match (true) {
            $user === null => null,
            ! $user->is_active || $user->role_id === null => 'Your account is no longer active.',
            now()->timestamp - $last > $idleLimit => 'You were signed out after a period of inactivity.',
            default => null,
        };

        if ($reason !== null) {
            AuditLog::record('auth.forced_logout', $user, $reason);
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->with('status', $reason);
        }

        $request->session()->put('admin.last_activity', now()->timestamp);

        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
