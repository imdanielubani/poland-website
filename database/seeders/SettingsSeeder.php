<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site.tagline' => 'Structure for business that is built to last.',
            'enquiries.retention_months' => 24,
            'applications.retention_months' => 6,
            'audit.retention_months' => 24,
            'privacy.version' => '2026-12-18',
            'careers.accept_speculative' => true,
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
