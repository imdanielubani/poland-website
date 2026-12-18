<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Project;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesAdministrators;
use Tests\TestCase;

final class AdminMediaTest extends TestCase
{
    use CreatesAdministrators;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_images_are_reencoded_resized_and_renamed(): void
    {
        $this->actingAs($this->admin('content-editor'))->post('/admin/media', [
            'file' => UploadedFile::fake()->image('Board Room.JPG', 4000, 2000),
            'alt_text' => 'Meeting room', 'folder' => 'projects',
        ])->assertSessionHasNoErrors();

        $media = Media::sole();
        $this->assertSame('image/webp', $media->mime_type);
        $this->assertSame(2560, $media->width);
        $this->assertSame(1280, $media->height);
        $this->assertMatchesRegularExpression('#^media/\d{4}/\d{2}/[0-9a-f-]{36}\.webp$#', $media->path);
        $this->assertSame('Board Room.JPG', $media->original_name);
        Storage::disk('public')->assertExists($media->path);
    }

    public function test_script_disguised_as_image_is_rejected(): void
    {
        $file = UploadedFile::fake()->createWithContent('shell.jpg', "<?php system(\$_GET['c']); ?>");

        $this->actingAs($this->admin())->post('/admin/media', ['file' => $file, 'alt_text' => 'x', 'folder' => 'general'])->assertSessionHasErrors('file');
        $this->assertSame(0, Media::count());
    }

    public function test_svg_and_other_types_are_rejected(): void
    {
        $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>');
        $php = UploadedFile::fake()->createWithContent('image.php', 'GIF89a<?php echo 1;');

        $this->actingAs($this->admin())->post('/admin/media', ['file' => $svg, 'alt_text' => 'x', 'folder' => 'general'])->assertSessionHasErrors('file');
        $this->post('/admin/media', ['file' => $php, 'alt_text' => 'x', 'folder' => 'general'])->assertSessionHasErrors('file');
    }

    public function test_payload_appended_to_a_real_image_is_discarded(): void
    {
        $image = UploadedFile::fake()->image('photo.jpg', 400, 300);
        file_put_contents($image->getRealPath(), file_get_contents($image->getRealPath())."<?php echo 'owned'; ?>");

        $this->actingAs($this->admin())->post('/admin/media', ['file' => $image, 'alt_text' => 'Photo', 'folder' => 'general'])->assertSessionHasNoErrors();

        $stored = Storage::disk('public')->get(Media::sole()->path);
        $this->assertStringNotContainsString('<?php', $stored);
    }

    public function test_alt_text_is_required(): void
    {
        $this->actingAs($this->admin())->post('/admin/media', ['file' => UploadedFile::fake()->image('a.png'), 'folder' => 'general'])->assertSessionHasErrors('alt_text');
    }

    public function test_image_used_by_project_cannot_be_deleted(): void
    {
        $this->actingAs($this->admin())->post('/admin/media', ['file' => UploadedFile::fake()->image('a.png', 50, 50), 'alt_text' => 'A', 'folder' => 'general']);
        $media = Media::sole();
        $project = Project::create(['slug' => 'p', 'title' => 'P', 'summary' => 's']);
        $project->forceFill(['cover_media_id' => $media->id])->save();

        $this->delete("/admin/media/{$media->id}")->assertSessionHasErrors('file');
        $project->forceFill(['cover_media_id' => null])->save();
        $this->delete("/admin/media/{$media->id}")->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($media->path);
    }

    public function test_media_permission_is_required(): void
    {
        $this->actingAs($this->admin('office'))->get('/admin/media')->assertForbidden();
    }
}
