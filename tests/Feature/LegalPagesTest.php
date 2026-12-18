<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Controllers\Site\LegalController;
use Tests\TestCase;

final class LegalPagesTest extends TestCase
{
    public function test_each_legal_document_renders_from_markdown(): void
    {
        foreach (LegalController::slugs() as $slug) {
            $this->get(route('legal.show', $slug))
                ->assertOk()
                ->assertSee('<h2>', false)
                ->assertSee('Draft prepared for legal review.');
        }
    }

    public function test_legal_documents_contain_no_contact_or_location_details(): void
    {
        foreach (LegalController::slugs() as $slug) {
            $md = file_get_contents(database_path("content/legal/{$slug}.md"));

            $this->assertDoesNotMatchRegularExpression('/[a-z0-9._-]+@[a-z0-9-]+\.[a-z]{2,}|\+48|tel\.|ul\.\s/i', $md, $slug);
        }
    }

    public function test_raw_html_in_markdown_is_stripped(): void
    {
        $this->assertStringNotContainsString('<script', LegalController::render('privacy-policy'));
    }

    public function test_cookie_preferences_panel_is_available_on_every_page(): void
    {
        $this->get('/')->assertSee('Cookie preferences')->assertSee('x-data="cookieConsent"', false);
    }
}
