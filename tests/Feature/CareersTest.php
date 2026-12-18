<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\ApplicationReceived;
use App\Models\AuditLog;
use App\Models\JobApplication;
use App\Models\Vacancy;
use App\Support\FormGuard;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesAdministrators;
use Tests\TestCase;
use ZipArchive;

final class CareersTest extends TestCase
{
    use CreatesAdministrators;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        if ($this->name() !== 'test_applications_are_rate_limited') {
            $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
        }
    }

    private function pdf(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('My CV.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
    }

    private function docx(bool $withMacros = false): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'docx');
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
        $zip->addFromString('word/document.xml', '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body/></w:document>');
        if ($withMacros) {
            $zip->addFromString('word/vbaProject.bin', 'macro');
        }
        $zip->close();

        return new UploadedFile($path, 'cv.docx', null, null, true);
    }

    /** @return array<string, mixed> */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'category' => 'finance-accounting', 'full_name' => 'Maria Wiśniewska', 'email' => 'Maria@Example.test',
            'phone' => '+48 600 000 000', 'message' => 'I would like to be considered.', 'cv' => $this->pdf(), 'privacy_consent' => '1',
            FormGuard::TOKEN => Crypt::encryptString((string) (time() - 60)), FormGuard::HONEYPOT => '',
        ], $overrides);
    }

    public function test_careers_page_states_there_are_no_vacancies_and_offers_speculative_form(): void
    {
        $this->get('/careers')->assertOk()
            ->assertSee('There are no open vacancies at present.')
            ->assertSee('Send your application')
            ->assertSee('Finance &amp; accounting', false);
    }

    public function test_published_vacancy_is_listed_and_viewable_but_drafts_and_expired_are_not(): void
    {
        Vacancy::create(['slug' => 'analyst', 'title' => 'Trade Analyst', 'category' => 'energy-trading', 'summary' => 'S', 'body' => 'Role details.', 'status' => 'published', 'published_at' => now()->subDay()]);
        Vacancy::create(['slug' => 'draft-role', 'title' => 'Draft Role', 'category' => 'property', 'summary' => 'S', 'body' => 'B', 'status' => 'draft']);
        Vacancy::create(['slug' => 'old-role', 'title' => 'Expired Role', 'category' => 'property', 'summary' => 'S', 'body' => 'B', 'status' => 'published', 'published_at' => now()->subMonth(), 'closes_on' => now()->subDay()]);

        $this->get('/careers')->assertSee('Trade Analyst')->assertDontSee('Draft Role')->assertDontSee('Expired Role')->assertDontSee('There are no open vacancies');
        $this->get('/careers/analyst')->assertOk()->assertSee('Role details.')->assertSee('Apply for this role');
        $this->get('/careers/draft-role')->assertNotFound();
        $this->get('/careers/old-role')->assertNotFound();
    }

    public function test_speculative_application_is_stored_privately_and_notified_without_attachment(): void
    {
        Mail::fake();
        config(['company.notify_address' => 'hr@example.test']);

        $this->post('/careers/apply', $this->payload())->assertRedirect()->assertSessionHas('application_reference');

        $application = JobApplication::sole();
        $this->assertSame('maria@example.test', $application->email);
        $this->assertSame('application/pdf', $application->cv_mime);
        $this->assertMatchesRegularExpression('#^applications/\d{4}/\d{2}/[0-9a-f-]{36}\.pdf$#', $application->cv_path);
        Storage::disk('local')->assertExists($application->cv_path);
        $this->assertFileDoesNotExist(public_path('storage/'.$application->cv_path));
        Mail::assertQueued(ApplicationReceived::class, fn ($m) => $m->hasTo('hr@example.test') && empty($m->attachments));
    }

    public function test_docx_is_accepted(): void
    {
        $response = $this->post('/careers/apply', $this->payload(['cv' => $this->docx()]));
        $response->assertSessionHasNoErrors();
        $this->assertStringEndsWith('.docx', JobApplication::sole()->cv_path);
    }

    public function test_disguised_and_disallowed_files_are_rejected(): void
    {
        $fakePdf = UploadedFile::fake()->createWithContent('cv.pdf', '<?php echo "x"; ?>');
        $exe = UploadedFile::fake()->createWithContent('cv.exe', "MZ\x90\x00");
        $doc = UploadedFile::fake()->createWithContent('cv.doc', "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1");
        $html = UploadedFile::fake()->createWithContent('cv.html', '<script>alert(1)</script>');

        foreach ([$fakePdf, $exe, $doc, $html] as $file) {
            $this->post('/careers/apply', $this->payload(['cv' => $file]))->assertSessionHasErrors('cv');
        }
        $this->assertSame(0, JobApplication::count());
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_word_package_with_macros_is_rejected(): void
    {
        $this->post('/careers/apply', $this->payload(['cv' => $this->docx(true)]))->assertSessionHasErrors('cv');
    }

    public function test_oversized_cv_is_rejected(): void
    {
        $big = UploadedFile::fake()->create('cv.pdf', 6000, 'application/pdf');
        $this->post('/careers/apply', $this->payload(['cv' => $big]))->assertSessionHasErrors('cv');
    }

    public function test_consent_area_and_bot_checks(): void
    {
        $this->post('/careers/apply', $this->payload(['privacy_consent' => null]))->assertSessionHasErrors('privacy_consent');
        $this->post('/careers/apply', $this->payload(['category' => null]))->assertSessionHasErrors('category');
        $this->post('/careers/apply', $this->payload([FormGuard::HONEYPOT => 'x']))->assertSessionHasErrors('form');
    }

    public function test_applications_to_unpublished_vacancies_are_rejected(): void
    {
        $draft = Vacancy::create(['slug' => 'd', 'title' => 'D', 'category' => 'property', 'summary' => 'S', 'body' => 'B', 'status' => 'draft']);
        $this->post('/careers/apply', $this->payload(['vacancy_id' => $draft->id]))->assertSessionHasErrors('vacancy_id');
    }

    public function test_applications_are_rate_limited(): void
    {
        $this->post('/careers/apply', $this->payload());
        $this->post('/careers/apply', $this->payload());
        $this->post('/careers/apply', $this->payload())->assertStatus(429);
    }

    public function test_recruiter_downloads_cv_as_attachment_with_audit(): void
    {
        $this->post('/careers/apply', $this->payload());
        $application = JobApplication::sole();
        $recruiter = $this->admin('recruiter');

        $this->actingAs($recruiter)->get("/admin/applications/{$application->id}")->assertOk()->assertSee('Maria Wiśniewska');
        $response = $this->get("/admin/applications/{$application->id}/cv");
        $response->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('attachment;', (string) $response->headers->get('Content-Disposition'));
        $this->assertTrue(AuditLog::where('action', 'applications.cv_downloaded')->exists());
    }

    public function test_other_roles_cannot_access_applications_or_cvs(): void
    {
        $this->post('/careers/apply', $this->payload());
        $application = JobApplication::sole();

        foreach (['office', 'content-editor', 'auditor'] as $role) {
            $this->actingAs($this->admin($role))->get("/admin/applications/{$application->id}/cv")->assertForbidden();
        }
        $this->app['auth']->forgetGuards();
        $this->get("/admin/applications/{$application->id}/cv")->assertRedirect('/admin/login');
    }

    public function test_deleting_an_application_removes_the_cv(): void
    {
        $this->post('/careers/apply', $this->payload());
        $application = JobApplication::sole();

        $this->actingAs($this->admin('recruiter'))->delete("/admin/applications/{$application->id}")->assertRedirect();
        Storage::disk('local')->assertMissing($application->cv_path);
        $this->assertModelMissing($application);
    }

    public function test_recruiter_manages_vacancies(): void
    {
        $recruiter = $this->admin('recruiter');
        $this->actingAs($recruiter)->post('/admin/vacancies', ['title' => 'Property Coordinator', 'category' => 'property', 'summary' => 'Summary', 'body' => 'Details', 'status' => 'published', 'work_mode' => 'hybrid'])
            ->assertRedirect();

        $this->get('/careers')->assertSee('Property Coordinator');
        $this->actingAs($this->admin('content-editor'))->get('/admin/vacancies')->assertForbidden();
    }
}
