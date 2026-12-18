<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ArticleCategory;
use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Categories mirror the business areas. No projects are seeded: only verified
 * projects may be added, through the CMS.
 */
class TaxonomySeeder extends Seeder
{
    public const ARTICLE_CATEGORIES = [
        'Energy & Commodities' => 'Fuel markets, energy regulation and commodity trading.',
        'Wholesale Trade' => 'Business-to-business trading practice and counterparty management.',
        'Real Estate & Property' => 'Property ownership, operation and the rental market.',
        'Corporate Management' => 'Governance and the management of diversified companies.',
        'Professional Services' => 'Accounting, compliance and professional practice.',
        'Recruitment & Employment' => 'Hiring practice and the employment market.',
        'Company News' => 'Official announcements from RAVHOLD.',
    ];

    public const PROJECT_CATEGORIES = ['Energy & Commodities', 'Real Estate & Property', 'Corporate Development', 'Professional Services'];

    public function run(): void
    {
        foreach (self::ARTICLE_CATEGORIES as $name => $description) {
            ArticleCategory::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'description' => $description]);
        }
        foreach (self::PROJECT_CATEGORIES as $name) {
            ProjectCategory::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }
    }
}
