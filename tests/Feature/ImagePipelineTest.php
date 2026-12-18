<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Support\ImageRegister;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

final class ImagePipelineTest extends TestCase
{
    public function test_every_registered_image_has_all_built_variants(): void
    {
        foreach (array_keys(ImageRegister::all()) as $slug) {
            foreach ([640, 1280, 1920] as $w) {
                $this->assertFileExists(public_path("images/{$slug}-{$w}.avif"));
                $this->assertFileExists(public_path("images/{$slug}-{$w}.webp"));
            }
            $this->assertFileExists(public_path("images/{$slug}-1280.jpg"));
            $this->assertNotEmpty(ImageRegister::manifest($slug)['lqip'] ?? null, "Missing placeholder for {$slug}");
            $this->assertNotSame('', ImageRegister::alt($slug), "Missing alt text for {$slug}");
            $this->assertStringContainsString('unsplash.com', ImageRegister::find($slug)['source_page_url']);
        }
    }

    public function test_picture_component_outputs_modern_sources_and_intrinsic_size(): void
    {
        $html = Blade::render('<x-media.picture name="hero-architecture" eager />');

        $this->assertStringContainsString('type="image/avif"', $html);
        $this->assertStringContainsString('type="image/webp"', $html);
        $this->assertStringContainsString('fetchpriority="high"', $html);
        $this->assertMatchesRegularExpression('/width="1920" height="\d+"/', $html);
        $this->assertStringContainsString(ImageRegister::alt('hero-architecture'), $html);
    }

    public function test_decorative_images_can_have_empty_alt(): void
    {
        $this->assertStringContainsString('alt=""', Blade::render('<x-media.picture name="news-default" alt="" />'));
    }
}
