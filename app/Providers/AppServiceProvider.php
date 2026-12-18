<?php

declare(strict_types=1);

namespace App\Providers;

use App\Content\ActivityCatalog;
use App\View\Composers\NavigationComposer;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Cache\RateLimiting\Limit;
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
        // Emits nonce="…" for inline scripts when a CSP nonce is active for the request.
        Blade::directive('cspNonce', fn (): string => '<?php if ($__n = \Illuminate\Support\Facades\Vite::cspNonce()) { echo \'nonce="\'.e($__n).\'"\'; } ?>');

        Vite::prefetch(concurrency: 3);

        View::composer(['partials.header', 'partials.footer'], NavigationComposer::class);
    }

    /** Public form limits per client IP; admin login limits are defined with authentication. */
    private function configureRateLimits(): void
    {
        RateLimiter::for('enquiries', fn (Request $request) => [
            Limit::perMinute(3)->by('enq-m|'.$request->ip()),
            Limit::perHour(10)->by('enq-h|'.$request->ip()),
        ]);
        RateLimiter::for('applications', fn (Request $request) => [
            Limit::perMinute(2)->by('app-m|'.$request->ip()),
            Limit::perHour(6)->by('app-h|'.$request->ip()),
        ]);
    }
}
