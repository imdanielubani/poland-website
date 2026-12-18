<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Emits nonce="…" for inline scripts when a CSP nonce is active for the request.
        Blade::directive('cspNonce', fn (): string => '<?php if ($__n = \Illuminate\Support\Facades\Vite::cspNonce()) { echo \'nonce="\'.e($__n).\'"\'; } ?>');

        Vite::prefetch(concurrency: 3);
    }
}
