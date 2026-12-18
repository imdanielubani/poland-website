<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Imports the approved copy in database/content/pages into the pages table.
 * Existing rows are only created, never overwritten, so CMS edits survive re-seeding.
 */
class PageSeeder extends Seeder
{
    private const PAGES = ['home' => 'Home', 'about' => 'About RAVHOLD', 'investments' => 'Investments & Business Development', 'careers' => 'Careers'];

    public function run(): void
    {
        foreach (self::PAGES as $slug => $title) {
            $content = require database_path("content/pages/{$slug}.php");
            Page::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'template' => $slug,
                'content' => $content,
                'hero_image' => $content['hero']['image'] ?? null,
                'status' => 'published',
                'published_at' => now(),
            ]);
        }
    }
}
