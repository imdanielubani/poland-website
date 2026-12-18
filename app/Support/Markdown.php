<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Safe Markdown rendering for editorial content: raw HTML is stripped and
 * unsafe link schemes (javascript:, data:) are refused. External links open
 * with rel="noopener noreferrer".
 */
final class Markdown
{
    public static function toHtml(string $markdown): string
    {
        $html = Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 20,
        ]);

        return (string) preg_replace_callback('/<a href="(https?:\/\/[^"]+)"/i', function (array $m): string {
            $isExternal = parse_url($m[1], PHP_URL_HOST) !== parse_url((string) config('app.url'), PHP_URL_HOST);

            return $isExternal ? '<a href="'.$m[1].'" rel="noopener noreferrer" target="_blank"' : $m[0];
        }, $html);
    }
}
