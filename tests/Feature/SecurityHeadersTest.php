<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\Concerns\CreatesAdministrators;
use Tests\TestCase;

final class SecurityHeadersTest extends TestCase
{
    use CreatesAdministrators;

    public function test_public_pages_send_hardening_headers(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');

        $this->assertStringContainsString('geolocation=()', (string) $response->headers->get('Permissions-Policy'));
    }

    public function test_csp_uses_a_per_request_nonce_matching_inline_scripts(): void
    {
        $response = $this->get('/');
        $csp = (string) $response->headers->get('Content-Security-Policy');

        $this->assertMatchesRegularExpression("/script-src 'self' 'nonce-([A-Za-z0-9+\/=]+)'/", $csp);
        preg_match("/'nonce-([^']+)'/", $csp, $m);

        $this->assertStringContainsString('nonce="'.$m[1].'"', $response->getContent());
        $this->assertStringNotContainsString("script-src 'self' 'unsafe-inline'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertStringContainsString("form-action 'self'", $csp);

        $second = (string) $this->get('/')->headers->get('Content-Security-Policy');
        $this->assertNotSame($csp, $second, 'Nonce must change on every request.');
    }

    public function test_every_inline_script_carries_the_nonce(): void
    {
        foreach (['/', '/contact', '/insights', '/careers', '/admin/login'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match_all('/<script\b(?![^>]*\bsrc=)[^>]*>/i', $html, $tags);

            foreach ($tags[0] as $tag) {
                $this->assertStringContainsString('nonce="', $tag, "Inline script without nonce on {$url}: {$tag}");
            }
        }
    }

    public function test_admin_pages_also_receive_the_policy(): void
    {
        $this->actingAs($this->admin('super-admin'))
            ->get('/admin')
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_hsts_is_sent_only_over_https_when_enabled(): void
    {
        config(['security.hsts.enabled' => true, 'security.hsts.max_age' => 600]);

        $this->get('http://localhost/')->assertHeaderMissing('Strict-Transport-Security');
        $this->get('https://localhost/')->assertHeader('Strict-Transport-Security', 'max-age=600');
    }

    public function test_report_only_mode_uses_the_report_only_header(): void
    {
        config(['security.csp.report_only' => true]);

        $this->get('/')
            ->assertHeaderMissing('Content-Security-Policy')
            ->assertHeader('Content-Security-Policy-Report-Only');
    }

    public function test_session_cookie_is_http_only_and_encrypted(): void
    {
        $this->assertTrue(config('session.http_only'));
        $this->assertTrue(config('session.encrypt'));
        $this->assertSame('lax', config('session.same_site'));
    }
}
