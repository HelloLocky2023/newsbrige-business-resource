<?php

namespace Database\Seeders;

use App\Models\SiteRelease;
use Illuminate\Database\Seeder;

class SiteReleaseSeeder extends Seeder
{
    private const NOTES = [
        ['v1.0.0', 'Initial public release', 'Laravel 12 application, core tables, public site, admin area, SEO endpoints and deployment tooling.', '2026-12-30'],
        ['v1.0.1', 'Content library expansion', 'Published the first set of Start, Run and Grow guides plus original downloadable templates.', '2026-12-30'],
        ['v1.0.2', 'Tool & case study entries', 'Added grounded tool introductions and sourced case study analyses.', '2026-12-30'],
        ['v1.0.3', 'SEO foundations', 'Sitemap, robots.txt, canonical URLs, Open Graph, schema.org structured data and breadcrumbs.', '2026-12-30'],
        ['v1.0.4', 'Admin and AI assist', 'Contact message workflow, site configuration, version notes, operation log and server-side AI assist.', '2026-12-30'],
        ['v1.0.5', 'Feed visibility', 'Removed the public RSS endpoint, feed discovery tag and footer link; /rss.xml now returns 404.', '2026-12-31'],
    ];

    public function run(): void
    {
        // updateOrCreate keeps existing notes in sync when wording changes,
        // while remaining idempotent by version (admin has no edit action).
        foreach (self::NOTES as [$version, $title, $content, $date]) {
            SiteRelease::updateOrCreate(['version' => $version], compact('title', 'content') + ['released_at' => $date]);
        }
    }
}
