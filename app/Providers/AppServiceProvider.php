<?php

declare(strict_types=1);

namespace App\Providers;

use App\Content\ActivityCatalog;
use App\View\Composers\NavigationComposer;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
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
        // Emits nonce="…" for inline scripts when a CSP nonce is active for the request.
        Blade::directive('cspNonce', fn (): string => '<?php if ($__n = \Illuminate\Support\Facades\Vite::cspNonce()) { echo \'nonce="\'.e($__n).\'"\'; } ?>');

        Vite::prefetch(concurrency: 3);

        View::composer(['partials.header', 'partials.footer'], NavigationComposer::class);
    }
}
