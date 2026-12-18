<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Imports the original editorial articles in database/content/articles.php.
 * All are general industry commentary (type "commentary"), not company announcements.
 */
class ArticleSeeder extends Seeder
{
    private const FEATURED = 'fuel-wholesale-compliance-poland';

    public function run(): void
    {
        $categories = ArticleCategory::pluck('id', 'name');

        foreach (require database_path('content/articles.php') as $a) {
            if (Article::where('slug', $a['slug'])->exists()) {
                continue;
            }
            $article = new Article([
                'slug' => $a['slug'],
                'title' => $a['title'],
                'excerpt' => $a['excerpt'],
                'body' => $a['body'],
                'type' => $a['type'] ?? 'commentary',
                'article_category_id' => $categories[$a['category']] ?? null,
                'image' => $a['image'],
                'is_featured' => $a['slug'] === self::FEATURED,
                'status' => 'published',
                'published_at' => Carbon::parse($a['published_at'])->setTime(9, 0),
            ]);
            $article->save();
            if (! empty($a['seo_description'])) {
                $article->seo()->create(['description' => $a['seo_description']]);
            }
        }
    }
}
