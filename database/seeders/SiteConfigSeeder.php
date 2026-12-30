<?php

namespace Database\Seeders;

use App\Models\SiteConfig;
use App\Support\SiteSettings;
use Illuminate\Database\Seeder;

class SiteConfigSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SiteSettings::DEFAULTS as $key => $value) {
            SiteConfig::firstOrCreate(
                ['config_key' => $key],
                ['config_value' => $value, 'config_group' => str_contains($key, 'seo') || str_contains($key, 'google') || str_contains($key, 'ga4') ? 'seo' : 'general']
            );
        }
    }
}
