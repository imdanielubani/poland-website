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

    public function test_footer_shows_registry_identifiers_without_contact_or_location_data(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('0000327549', $html);
        $this->assertStringContainsString('7010177519', $html);
        $this->assertStringContainsString('141801015', $html);
        $this->assertStringNotContainsString('tel:', $html);
        $this->assertStringNotContainsString('mailto:', $html);
        $this->assertStringNotContainsString('maps.google', $html);
    }
}
