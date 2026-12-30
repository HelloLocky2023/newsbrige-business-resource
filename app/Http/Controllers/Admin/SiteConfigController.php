<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteConfig;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SiteConfigController extends Controller
{
    private const KEYS = [
        'brand_name' => 'general', 'logo' => 'general', 'favicon' => 'general',
        'slogan' => 'general', 'website_title' => 'seo', 'website_description' => 'seo',
        'copyright' => 'general', 'social_links' => 'general', 'contact_email' => 'general',
        'seo_default_title' => 'seo', 'seo_default_description' => 'seo',
        'ga4_measurement_id' => 'seo', 'google_site_verification' => 'seo',
    ];

    public function index(): View
    {
        $values = SiteSettings::all();
        return view('admin.configs.index', ['values' => $values, 'keys' => self::KEYS]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (array_keys(self::KEYS) as $key) {
            $rules[$key] = ['nullable', 'string', 'max:1000'];
        }
        $data = $request->validate($rules);
        foreach ($data as $key => $value) {
            SiteConfig::updateOrCreate(
                ['config_key' => $key],
                ['config_value' => $value ?? '', 'config_group' => self::KEYS[$key]]
            );
        }
        SiteSettings::flush();
        return back()->with('success', 'Site configuration saved.');
    }
}
