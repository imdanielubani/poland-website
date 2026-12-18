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

    public function test_header_exposes_primary_navigation_and_all_business_areas(): void
    {
        $response = $this->get('/about');

        $response->assertSee('aria-label="Primary"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('activities.show', 'energy-and-commodities'))
            ->assertSee(route('activities.show', 'public-relations-and-communications'))
            ->assertSee('aria-controls="mobile-menu"', false);
    }
}
