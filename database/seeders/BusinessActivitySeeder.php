<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BusinessActivity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class BusinessActivitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (require database_path('content/activities.php') as $i => $a) {
            BusinessActivity::firstOrCreate(['slug' => $a['slug']], [
                'name' => $a['name'],
                'short' => $a['short'],
                'pkd_codes' => $a['pkd'],
                'status' => $a['status'] ?? 'registered',
                'image' => $a['image'],
                'content' => Arr::except($a, ['slug', 'name', 'short', 'pkd', 'status', 'image']),
                'sort_order' => $i + 1,
                'is_published' => true,
            ]);
        }
    }
}
