<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\Template;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredTemplates = Template::where('status', 'PUBLISHED')->where('is_featured', true)
            ->orderByDesc('published_at')->limit(3)->get();
        $startupGuides = Article::where('status', 'PUBLISHED')->where('module', 'start')
            ->orderByDesc('published_at')->limit(3)->get();
        $operations = Article::where('status', 'PUBLISHED')->where('module', 'run')
            ->orderByDesc('published_at')->limit(3)->get();
        $growth = Article::where('status', 'PUBLISHED')->where('module', 'grow')
            ->orderByDesc('published_at')->limit(3)->get();
        $tools = Resource::where('status', 'PUBLISHED')->orderByDesc('published_at')->limit(3)->get();
        $latest = Article::where('status', 'PUBLISHED')->orderByDesc('published_at')->limit(6)->get();
        $categories = ResourceCategory::orderBy('sort_order')->get()->groupBy('type');

        return view('front.home', compact(
            'featuredTemplates', 'startupGuides', 'operations', 'growth', 'tools', 'latest', 'categories'
        ));
    }
}
