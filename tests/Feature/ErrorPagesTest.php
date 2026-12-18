<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class ErrorPagesTest extends TestCase
{
    public function test_404_page_is_branded_and_not_indexed(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('<meta name="robots" content="noindex">', false);
    }

    public function test_error_views_exist_for_common_status_codes(): void
    {
        foreach ([403, 404, 419, 429, 500, 503] as $code) {
            $this->assertTrue(view()->exists("errors.{$code}"), "Missing errors.{$code} view");
        }
    }

    public function test_500_page_does_not_leak_exception_details_in_production(): void
    {
        config(['app.debug' => false]);
        \Illuminate\Support\Facades\Route::get('/__boom', fn () => throw new \RuntimeException('secret-internal-detail'));

        $this->get('/__boom')
            ->assertStatus(500)
            ->assertSee('Something went wrong')
            ->assertDontSee('secret-internal-detail');
    }
}
