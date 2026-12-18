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

    /** @return array<string, mixed> */
    public static function organization(): array
    {
        $ids = config('company.identifiers');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => url('/').'#organization',
            'name' => config('company.name'),
            'legalName' => config('company.legal_name'),
            'alternateName' => config('company.short_legal_name'),
            'url' => url('/'),
            'logo' => asset('branding/logo/png/ravhold-monogram-512.png'),
            'foundingDate' => config('company.registered_on'),
            'taxID' => $ids['nip'],
            'identifier' => [
                ['@type' => 'PropertyValue', 'propertyID' => 'KRS', 'value' => $ids['krs']],
                ['@type' => 'PropertyValue', 'propertyID' => 'NIP', 'value' => $ids['nip']],
                ['@type' => 'PropertyValue', 'propertyID' => 'REGON', 'value' => $ids['regon']],
            ],
        ];
    }

    /** @return array<string, mixed> */
    public static function website(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'name' => config('company.short_legal_name'),
            'url' => url('/'),
            'inLanguage' => 'en-GB',
            'publisher' => ['@id' => url('/').'#organization'],
        ];
    }

    /**
     * @param  list<array{label: string, url?: ?string}>  $items  Trail after Home; last item is the current page.
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $items, string $currentUrl): array
    {
        $trail = [['label' => 'Home', 'url' => route('home')], ...$items];
        $last = count($trail) - 1;

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn (array $item, int $i): array => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['label'],
                'item' => $i === $last ? $currentUrl : ($item['url'] ?? $currentUrl),
            ], $trail, array_keys($trail)),
        ];
    }

    /** JSON for a <script type="application/ld+json"> element, safe against </script> injection. */
    public static function encode(array $graph): string
    {
        return json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR);
    }
}
