<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class RoutingTest extends TestCase
{
    /**
     * @return array<string, array{0: string}>
     */
    public static function publicPaths(): array
    {
        return collect([
            '/', '/about', '/investments-and-development', '/business-activities',
            '/business-activities/energy-and-commodities', '/business-activities/professional-and-technical-services',
            '/projects', '/insights', '/careers', '/contact',
            '/legal/privacy-policy', '/legal/cookie-policy', '/legal/terms-of-use', '/legal/gdpr', '/legal/accessibility',
        ])->mapWithKeys(fn ($p) => [$p => [$p]])->all();
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('publicPaths')]
    public function test_public_page_is_reachable(string $path): void
    {
        $this->get($path)->assertOk();
    }

    public function test_unknown_activity_returns_404(): void
    {
        $this->get('/business-activities/does-not-exist')->assertNotFound();
    }

    public function test_unknown_legal_page_returns_404(): void
    {
        $this->get('/legal/../../.env')->assertNotFound();
        $this->get('/legal/imprint')->assertNotFound();
    }
}
