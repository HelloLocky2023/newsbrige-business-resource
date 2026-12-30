<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\Template;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [];
        $base = rtrim((string) config('app.url'), '/');
        $add = function (string $path, string $lastmod, string $freq = 'weekly') use (&$urls, $base) {
            $urls[] = ['loc' => $base.$path, 'lastmod' => $lastmod, 'changefreq' => $freq];
        };

        $add('/', now()->toDateString(), 'daily');
        foreach (['/start-a-business', '/run-a-business', '/grow-a-business', '/templates',
            '/tools-resources', '/case-studies', '/about-us', '/contact', '/privacy',
            '/terms', '/disclaimer', '/copyright'] as $static) {
            $add($static, now()->toDateString(), 'monthly');
        }
        foreach (ResourceCategory::all() as $c) {
            $add('/category/'.$c->slug, optional($c->updated_at)->toDateString() ?? now()->toDateString());
        }
        foreach (Article::where('status', 'PUBLISHED')->get(['slug', 'content_type', 'updated_at']) as $a) {
            $prefix = $a->content_type === 'case_study' ? '/case-studies/' : '/articles/';
            $add($prefix.$a->slug, optional($a->updated_at)->toDateString() ?? now()->toDateString());
        }
        foreach (Template::where('status', 'PUBLISHED')->get(['slug', 'updated_at']) as $t) {
            $add('/templates/'.$t->slug, optional($t->updated_at)->toDateString() ?? now()->toDateString());
        }
        foreach (Resource::where('status', 'PUBLISHED')->get(['slug', 'updated_at']) as $r) {
            $add('/tools-resources/'.$r->slug, optional($r->updated_at)->toDateString() ?? now()->toDateString());
        }

        return response()->view('seo.sitemap', compact('urls'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $base = rtrim((string) config('app.url'), '/');
        return response()->view('seo.robots', compact('base'))->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function rss(): Response
    {
        $base = rtrim((string) config('app.url'), '/');
        $items = Article::where('status', 'PUBLISHED')->orderByDesc('published_at')->limit(30)->get();
        return response()->view('seo.rss', compact('items', 'base'))->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
