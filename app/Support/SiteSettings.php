<?php

namespace App\Support;

use App\Models\SiteConfig;
use Illuminate\Support\Facades\Cache;

class SiteSettings
{
    public const DEFAULTS = [
        'brand_name' => 'Newsbrige',
        'slogan' => 'Practical Resources to Start, Run and Grow Your Business.',
        'website_title' => 'Newsbrige | Practical Resources to Start, Run and Grow Your Business',
        'website_description' => 'Newsbrige helps entrepreneurs and business owners find practical resources, templates, tools, and guidance to start, run, and grow a business.',
        'seo_default_title' => 'Newsbrige | Business Resources, Templates and Tools',
        'seo_default_description' => 'Practical guides, free templates and tool reviews to help you start, run and grow a business.',
        'copyright' => '© Newsbrige. All rights reserved.',
        'contact_email' => 'hello@newsbrige.com',
        'logo' => '',
        'favicon' => '',
        'social_links' => '',
        'ga4_measurement_id' => '',
        'google_site_verification' => '',
    ];

    public static function get(string $key, ?string $default = null): string
    {
        return (string) Cache::rememberForever('site-config:'.$key, function () use ($key, $default) {
            $row = SiteConfig::where('config_key', $key)->first();
            if ($row && $row->config_value !== null && $row->config_value !== '') {
                return (string) $row->config_value;
            }
            return (string) ($default ?? (self::DEFAULTS[$key] ?? ''));
        });
    }

    public static function all(): array
    {
        $out = self::DEFAULTS;
        foreach (SiteConfig::all() as $row) {
            $out[$row->config_key] = (string) $row->config_value;
        }
        return $out;
    }

    public static function flush(): void
    {
        foreach (array_keys(self::DEFAULTS) as $key) {
            Cache::forget('site-config:'.$key);
        }
    }
}
