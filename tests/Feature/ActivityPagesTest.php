<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Content\ActivityCatalog;
use Tests\TestCase;

final class ActivityPagesTest extends TestCase
{
    public function test_every_activity_page_renders_required_sections(): void
    {
        foreach (app(ActivityCatalog::class)->all() as $a) {
            $response = $this->get(route('activities.show', $a['slug']))->assertOk();

            $response->assertSee($a['hero_title'])
                ->assertSee('How RAVHOLD approaches this area.')
                ->assertSee('Related business activities')
                ->assertSee('Frequently asked questions.')
                ->assertSee('area='.$a['slug'], false);

            foreach ($a['pkd'] as $code) {
                $response->assertSee(config('company.pkd')[$code]['en']);
            }
        }
    }

    public function test_activity_content_never_claims_location_or_contact_details(): void
    {
        $json = json_encode(app(ActivityCatalog::class)->all());

        $this->assertDoesNotMatchRegularExpression('/@[a-z0-9-]+\.[a-z]{2,}|\+48|\btel\b|ul\.\s/i', $json);
    }

    public function test_index_lists_all_nine_areas(): void
    {
        $response = $this->get('/business-activities')->assertOk();

        app(ActivityCatalog::class)->all()->each(fn ($a) => $response->assertSee(route('activities.show', $a['slug'])));
    }
}
