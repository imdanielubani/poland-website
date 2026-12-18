<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeds legitimate initial content only: verified company content, roles and
 * empty taxonomies. No demo projects, vacancies or enquiries are created.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            PageSeeder::class,
            BusinessActivitySeeder::class,
            TaxonomySeeder::class,
            ArticleSeeder::class,
            SettingsSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
