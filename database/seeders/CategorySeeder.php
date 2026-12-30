<?php

namespace Database\Seeders;

use App\Models\ResourceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    private const CATEGORIES = [
        // Start a Business
        ['Startup Ideas', 'article', 'start'], ['Online Business', 'article', 'start'],
        ['Business Planning', 'article', 'start'], ['Market Research', 'article', 'start'],
        ['Business Launch', 'article', 'start'],
        // Run a Business
        ['Business Operations', 'article', 'run'], ['Business Management', 'article', 'run'],
        ['Project Management', 'article', 'run'], ['Financial Management', 'article', 'run'],
        ['Business Automation', 'article', 'run'], ['SOP & Workflow', 'article', 'run'],
        // Grow a Business
        ['Marketing Strategy', 'article', 'grow'], ['SEO & Content Marketing', 'article', 'grow'],
        ['Email Marketing', 'article', 'grow'], ['Lead Generation', 'article', 'grow'],
        ['Sales Strategy', 'article', 'grow'], ['Customer Retention', 'article', 'grow'],
        // Templates
        ['Business Plan Templates', 'template', null], ['Financial Templates', 'template', null],
        ['Budget Templates', 'template', null], ['Marketing Templates', 'template', null],
        ['Project Management Templates', 'template', null], ['SOP Templates', 'template', null],
        // Tools
        ['Business Software', 'tool', null], ['CRM Tools', 'tool', null],
        ['Accounting Tools', 'tool', null], ['Marketing Tools', 'tool', null],
        ['SEO Tools', 'tool', null], ['Automation Tools', 'tool', null],
        ['AI Business Tools', 'tool', null],
        // Case Studies
        ['Startup Case Studies', 'case_study', null], ['Small Business Case Studies', 'case_study', null],
        ['SaaS Growth Case Studies', 'case_study', null], ['E-commerce Case Studies', 'case_study', null],
    ];

    public function run(): void
    {
        foreach (self::CATEGORIES as $i => [$name, $type, $module]) {
            ResourceCategory::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'type' => $type,
                    'module' => $module,
                    'sort_order' => $i + 1,
                    'description' => 'Resources in the '.$name.' section of Newsbrige.',
                ]
            );
        }
    }
}
