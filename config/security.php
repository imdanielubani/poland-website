<?php

return [

    /*
    | HTTP security headers applied to every web response by
    | App\Http\Middleware\SecurityHeaders.
    */

    'force_https' => (bool) env('FORCE_HTTPS', env('APP_ENV') === 'production'),

    'hsts' => [
        // Only sent over HTTPS. Enable includeSubDomains/preload only once every
        // subdomain is confirmed to serve HTTPS.
        'enabled' => (bool) env('HSTS_ENABLED', env('APP_ENV') === 'production'),
        'max_age' => (int) env('HSTS_MAX_AGE', 31536000),
        'include_subdomains' => (bool) env('HSTS_INCLUDE_SUBDOMAINS', false),
        'preload' => (bool) env('HSTS_PRELOAD', false),
    ],

    'csp' => [
        'enabled' => (bool) env('CSP_ENABLED', true),
        // Report-only mode lets a new policy be observed in the browser console before enforcing it.
        'report_only' => (bool) env('CSP_REPORT_ONLY', false),
    ],

];
