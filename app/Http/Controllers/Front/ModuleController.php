<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ResourceCategory;
use Illuminate\Contracts\View\View;

class ModuleController extends Controller
{
    private function render(string $module, string $title, string $description): View
    {
        $articles = Article::where('status', 'PUBLISHED')->where('module', $module)
            ->orderByDesc('published_at')->paginate(12);
        $categories = ResourceCategory::where('module', $module)->orderBy('sort_order')->get();
        return view('front.module', compact('module', 'title', 'description', 'articles', 'categories'));
    }

    public function start(): View
    {
        return $this->render('start', 'Start a Business',
            'Work through ideas, planning, research and launch with practical guides built for first-time founders.');
    }

    public function run(): View
    {
        return $this->render('run', 'Run a Business',
            'Improve the way your business operates: cash, delivery, workflows, projects and day-to-day management.');
    }

    public function grow(): View
    {
        return $this->render('grow', 'Grow a Business',
            'Find and keep customers with grounded guides on SEO, content, email, lead generation and sales.');
    }
}
