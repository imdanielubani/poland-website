<?php

declare(strict_types=1);

namespace App\Providers;

use App\Content\ActivityCatalog;
use App\View\Composers\NavigationComposer;
use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ActivityCatalog::class);
        $this->app->singleton(\App\Content\PageContent::class);
    }

    public function boot(): void
    {
        $this->configureRateLimits();
        $this->configurePasswords();

        // Role-based access: every ability is a permission slug (see RolesAndPermissionsSeeder).
        Gate::before(fn (User $user, string $ability) => $user->hasPermission($ability) ?: null);
        // Emits nonce="…" for inline scripts when a CSP nonce is active for the request.
        Blade::directive('cspNonce', fn (): string => '<?php if ($__n = \Illuminate\Support\Facades\Vite::cspNonce()) { echo \'nonce="\'.e($__n).\'"\'; } ?>');

        Vite::prefetch(concurrency: 3);

        // Generated links and redirects always use HTTPS in production (HTTP is redirected by the web server).
        if (config('security.force_https')) {
            URL::forceScheme('https');
        }

        View::composer(['partials.header', 'partials.footer'], NavigationComposer::class);
    }

    /** Rate limits for public forms and the administration sign-in and security endpoints. */
    private function configureRateLimits(): void
    {
        RateLimiter::for('enquiries', fn (Request $request) => [
            Limit::perMinute(3)->by('enq-m|'.$request->ip()),
            Limit::perHour(10)->by('enq-h|'.$request->ip()),
        ]);
        RateLimiter::for('admin-auth', fn (Request $request) => Limit::perMinute(10)->by('adm-auth|'.$request->ip()));
        RateLimiter::for('admin-reset', fn (Request $request) => [
            Limit::perMinute(3)->by('adm-reset-m|'.$request->ip()),
            Limit::perHour(10)->by('adm-reset-h|'.$request->ip()),
        ]);
        RateLimiter::for('admin-sensitive', fn (Request $request) => Limit::perMinute(6)->by('adm-sens|'.($request->user()?->getKey() ?? $request->ip())));
        RateLimiter::for('applications', fn (Request $request) => [
            Limit::perMinute(2)->by('app-m|'.$request->ip()),
            Limit::perHour(6)->by('app-h|'.$request->ip()),
        ]);
    }

    private function configurePasswords(): void
    {
        Password::defaults(function () {
            $rule = Password::min((int) config('admin.password_min', 14))->letters()->mixedCase()->numbers()->symbols();

            // Breached-password check (k-anonymity range query) only where outbound calls are expected.
            return $this->app->isProduction() ? $rule->uncompromised() : $rule;
        });

        ResetPassword::createUrlUsing(fn ($user, string $token) => route('admin.password.reset', ['token' => $token, 'email' => $user->email]));
    }
}
