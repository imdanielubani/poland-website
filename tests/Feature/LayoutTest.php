<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class LayoutTest extends TestCase
{
    public function test_home_page_renders_with_seo_metadata(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('og:title', false)
            ->assertSee('Skip to main content');
    }
}
