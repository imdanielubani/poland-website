<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Builders for schema.org JSON-LD graphs. Only verified facts are emitted;
 * address, location and contact properties are intentionally never included.
 */
final class StructuredData
{
    /**
     * @param  list<array{q: string, a: string}>  $items
     * @return array<string, mixed>
     */
    public static function faq(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn (array $i): array => [
                '@type' => 'Question',
                'name' => $i['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $i['a']],
            ], $items),
        ];
    }
}
