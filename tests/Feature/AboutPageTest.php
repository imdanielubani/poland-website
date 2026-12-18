<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class AboutPageTest extends TestCase
{
    public function test_about_page_shows_registration_details_and_all_pkd_codes(): void
    {
        $response = $this->get('/about')->assertOk();

        foreach (array_keys(config('company.pkd')) as $code) {
            $response->assertSee($code);
        }

        $response->assertSee('6 April 2009')
            ->assertSee('PLN 50,000.00')
            ->assertSee('Frequently asked questions.');
    }

    public function test_about_page_emits_faq_structured_data_without_location(): void
    {
        $html = $this->get('/about')->getContent();

        $this->assertStringContainsString('"@type":"FAQPage"', $html);
        $this->assertStringNotContainsString('"address"', $html);
        $this->assertStringNotContainsString('"telephone"', $html);
    }

    public function test_about_page_does_not_name_individuals_or_invent_a_founder(): void
    {
        $this->get('/about')->assertDontSee('founder', false)->assertDontSee('Founder');
    }
}
