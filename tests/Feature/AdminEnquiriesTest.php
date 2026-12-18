<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Enquiry;
use App\Support\CsvExport;
use Tests\Concerns\CreatesAdministrators;
use Tests\TestCase;

final class AdminEnquiriesTest extends TestCase
{
    use CreatesAdministrators;

    private function enquiry(array $attributes = []): Enquiry
    {
        $e = new Enquiry(array_merge(['full_name' => 'Jan Nowak', 'company' => 'Firma', 'email' => 'jan@example.test', 'subject' => 'Property lease', 'business_area' => 'real-estate-and-property', 'message' => 'We are interested in leasing space.'], $attributes));
        $e->forceFill(['reference' => 'RH-2026-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT), 'consent_at' => now(), 'privacy_version' => 'v1', 'status' => $attributes['status'] ?? 'new'])->save();

        return $e;
    }

    public function test_listing_search_and_status_filter(): void
    {
        $this->enquiry(['full_name' => 'Jan Nowak']);
        $this->enquiry(['full_name' => 'Ewa Zielińska', 'subject' => 'Fuel supply', 'status' => 'closed']);
        $office = $this->admin('office');

        $this->actingAs($office)->get('/admin/enquiries?q=Ziel')->assertOk()->assertSee('Ewa Zielińska')->assertDontSee('Jan Nowak');
        $this->get('/admin/enquiries?status=new')->assertSee('Jan Nowak')->assertDontSee('Ewa Zielińska');
        $this->get('/admin/enquiries?status=bogus')->assertSessionHasErrors('status');
    }

    public function test_viewing_is_audited_and_notes_move_new_to_in_progress(): void
    {
        $e = $this->enquiry();
        $office = $this->admin('office');

        $this->actingAs($office)->get("/admin/enquiries/{$e->id}")->assertOk()->assertSee('We are interested in leasing space.');
        $this->assertTrue(AuditLog::where('action', 'enquiries.viewed')->where('auditable_id', $e->id)->exists());

        $this->post("/admin/enquiries/{$e->id}/notes", ['note' => 'Called back, sending details.'])->assertRedirect();
        $this->assertSame('in_progress', $e->fresh()->status);
        $this->get("/admin/enquiries/{$e->id}")->assertSee('Called back, sending details.');
    }

    public function test_status_and_assignment_update(): void
    {
        $e = $this->enquiry();
        $office = $this->admin('office');

        $this->actingAs($office)->put("/admin/enquiries/{$e->id}", ['status' => 'closed', 'assigned_to' => $office->id])->assertRedirect();
        $this->assertSame('closed', $e->fresh()->status);
        $this->assertNotNull($e->fresh()->closed_at);
        $this->assertSame($office->id, $e->fresh()->assigned_to);
    }

    public function test_auditor_can_view_but_not_change_or_export(): void
    {
        $e = $this->enquiry();
        $auditor = $this->admin('auditor');

        $this->actingAs($auditor)->get("/admin/enquiries/{$e->id}")->assertOk()->assertDontSee('Add a note');
        $this->put("/admin/enquiries/{$e->id}", ['status' => 'closed'])->assertForbidden();
        $this->get('/admin/enquiries/export')->assertForbidden();
        $this->delete("/admin/enquiries/{$e->id}")->assertForbidden();
    }

    public function test_csv_export_neutralises_formulas_and_is_audited(): void
    {
        $this->enquiry(['full_name' => '=HYPERLINK("http://evil.example","click")', 'subject' => '+SUM(A1)']);

        $response = $this->actingAs($this->admin('office'))->get('/admin/enquiries/export');
        $response->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $csv = $response->streamedContent();

        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringContainsString("'+SUM(A1)", $csv);
        $this->assertTrue(AuditLog::where('action', 'enquiries.exported')->exists());
    }

    public function test_csv_cell_helper(): void
    {
        $this->assertSame("'-1+1", CsvExport::cell('-1+1'));
        $this->assertSame("'@cmd", CsvExport::cell('@cmd'));
        $this->assertSame('Normal text', CsvExport::cell('Normal text'));
    }

    public function test_enquiry_can_be_erased_with_its_notes(): void
    {
        $e = $this->enquiry();
        $office = $this->admin('office');
        $this->actingAs($office)->post("/admin/enquiries/{$e->id}/notes", ['note' => 'n']);

        $this->delete("/admin/enquiries/{$e->id}")->assertRedirect('/admin/enquiries');
        $this->assertModelMissing($e);
        $this->assertDatabaseCount('enquiry_notes', 0);
    }

    public function test_content_editor_cannot_see_enquiries(): void
    {
        $this->actingAs($this->admin('content-editor'))->get('/admin/enquiries')->assertForbidden();
    }
}
