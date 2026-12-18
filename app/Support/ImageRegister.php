<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Looks up alt text and attribution for licensed photographs from the
 * image register (research/image-sources.json).
 */
final class ImageRegister
{
    /** @var array<string, array<string, string>>|null */
    private static ?array $entries = null;

    /**
     * @return array<string, array<string, string>>
     */
    public static function all(): array
    {
        if (self::$entries === null) {
            $path = base_path('research/image-sources.json');
            $rows = is_file($path) ? json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR) : [];
            self::$entries = collect($rows)->keyBy('slug')->all();
        }

        return self::$entries;
    }

    public static function alt(string $slug): string
    {
        return self::all()[$slug]['alt_text'] ?? '';
    }

    /**
     * @return array<string, string>|null
     */
    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }
}
