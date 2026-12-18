<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use App\Support\FormGuard;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

final class EnquiryTest extends TestCase
{
    /** @return array<string, mixed> */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Anna Kowalska',
            'company' => 'Example Sp. z o.o.',
            'email' => 'Anna@Example.test',
            'subject' => 'Fuel supply discussion',
            'business_area' => 'energy-and-commodities',
            'message' => 'We would like to discuss a potential business relationship in more detail.',
            'privacy_consent' => '1',
            FormGuard::TOKEN => Crypt::encryptString((string) (time() - 30)),
            FormGuard::HONEYPOT => '',
        ], $overrides);
    }

    public function test_contact_page_renders_form_without_contact_details(): void
    {
        $this->get('/contact?area=wholesale-trade')
            ->assertOk()
            ->assertSee('name="full_name"', false)
            ->assertSee('value="wholesale-trade" selected', false)
            ->assertDontSee('tel:', false)
            ->assertDontSee('mailto:', false)
            ->assertDontSee('maps.google', false);
    }

    public function test_valid_enquiry_is_stored_and_internal_notification_queued(): void
    {
        Mail::fake();
        config(['company.notify_address' => 'office@example.test']);

        $this->post('/contact', $this->payload())
            ->assertRedirect('/contact')
            ->assertSessionHas('enquiry_reference');

        $enquiry = Enquiry::sole();
        $this->assertSame('anna@example.test', $enquiry->email);
        $this->assertSame('new', $enquiry->status);
        $this->assertMatchesRegularExpression('/^RH-\d{4}-0001$/', $enquiry->reference);
        $this->assertNotNull($enquiry->consent_at);
        $this->assertSame(64, strlen((string) $enquiry->ip_hash));
        Mail::assertQueued(EnquiryReceived::class, fn ($m) => $m->hasTo('office@example.test') && ! $m->hasTo('anna@example.test'));
    }

    public function test_success_message_shows_reference(): void
    {
        $this->followingRedirects()->post('/contact', $this->payload())->assertSee('Your reference number is', false);
    }

    public function test_enquiry_without_notify_address_is_still_stored(): void
    {
        Mail::fake();
        config(['company.notify_address' => null]);

        $this->post('/contact', $this->payload())->assertSessionHasNoErrors();
        $this->assertSame(1, Enquiry::count());
        Mail::assertNothingQueued();
    }

    public function test_required_fields_and_consent_are_validated(): void
    {
        $this->post('/contact', $this->payload(['full_name' => '', 'email' => 'not-an-email', 'privacy_consent' => null, 'message' => 'short']))
            ->assertSessionHasErrors(['full_name', 'email', 'privacy_consent', 'message']);
        $this->assertSame(0, Enquiry::count());
    }

    public function test_unknown_business_area_is_rejected(): void
    {
        $this->post('/contact', $this->payload(['business_area' => 'weapons']))->assertSessionHasErrors('business_area');
    }

    public function test_header_injection_in_subject_is_rejected(): void
    {
        $this->post('/contact', $this->payload(['subject' => "Hi\r\nBcc: victim@example.test"]))->assertSessionHasErrors('subject');
    }

    public function test_honeypot_submission_is_rejected(): void
    {
        $this->post('/contact', $this->payload([FormGuard::HONEYPOT => 'https://spam.example']))->assertSessionHasErrors('form');
        $this->assertSame(0, Enquiry::count());
    }

    public function test_instant_or_tampered_submissions_are_rejected(): void
    {
        $this->post('/contact', $this->payload([FormGuard::TOKEN => Crypt::encryptString((string) time())]))->assertSessionHasErrors('form');
        $this->post('/contact', $this->payload([FormGuard::TOKEN => 'tampered']))->assertSessionHasErrors('form');
        $this->assertSame(0, Enquiry::count());
    }

    public function test_mass_assignment_of_status_is_ignored(): void
    {
        $this->post('/contact', $this->payload(['status' => 'closed', 'reference' => 'HACK']));

        $this->assertSame('new', Enquiry::sole()->status);
        $this->assertNotSame('HACK', Enquiry::sole()->reference);
    }

    public function test_html_in_message_is_escaped_when_rendered_back(): void
    {
        $this->post('/contact', $this->payload(['message' => '<script>alert(1)</script> please call back about the offer', 'privacy_consent' => null]));

        $this->followingRedirects()->get('/contact')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_submissions_are_rate_limited(): void
    {
        Mail::fake();
        for ($i = 0; $i < 3; $i++) {
            $this->post('/contact', $this->payload())->assertRedirect();
        }
        $this->post('/contact', $this->payload())->assertStatus(429);
    }

    public function test_request_forgery_protection_is_active_on_the_form_route(): void
    {
        // The framework skips the token check while running tests, so assert it is wired into the route.
        $route = app('router')->getRoutes()->getByName('contact.store');
        $webGroup = app(\Illuminate\Contracts\Http\Kernel::class)->getMiddlewareGroups()['web'];

        $this->assertContains('web', $route->gatherMiddleware());
        $this->assertContains(\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class, $webGroup);
    }
}
