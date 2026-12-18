<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class HomePageTest extends TestCase
{
    public function test_home_page_presents_all_business_areas_and_verified_facts(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Structure for business that is built to last.')
            ->assertSee('Energy &amp; Commodities', false)
            ->assertSee('Professional &amp; Technical Services', false)
            ->assertSee('data-count="2009"', false)
            ->assertSee('PKD 46.81.Z');
    }

    public function test_button_labels_are_not_double_escaped(): void
    {
        $this->get('/')->assertDontSee('&amp;amp;', false);
    }

    public function test_insights_section_is_hidden_when_no_articles_are_published(): void
    {
        \App\Models\Article::query()->update(['status' => 'draft']);

        $this->get('/')->assertDontSee('Perspectives and company news.');
    }

    public function test_insights_section_lists_latest_published_articles(): void
    {
        $this->get('/')->assertSee('Perspectives and company news.');
    }
}
