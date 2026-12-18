<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class InvestmentsPageTest extends TestCase
{
    public function test_investments_page_covers_required_topics(): void
    {
        $response = $this->get('/investments-and-development')->assertOk();

        foreach (['Investment philosophy', 'Business development approach', 'Strategic opportunities', 'Corporate growth', 'Risk awareness', 'Long-term value creation'] as $section) {
            $response->assertSee($section);
        }
    }

    public function test_investments_page_states_it_is_not_an_investment_offer(): void
    {
        $this->get('/investments-and-development')
            ->assertSee('not an offer of financial instruments or investment products')
            ->assertSee('Editorial');
    }
}
