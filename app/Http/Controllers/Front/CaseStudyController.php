<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Contracts\View\View;

class CaseStudyController extends Controller
{
    public function index(): View
    {
        $items = Article::where('status', 'PUBLISHED')->where('content_type', 'case_study')
            ->orderByDesc('published_at')->paginate(12);
        return view('front.case-studies', compact('items'));
    }

    public function show(string $slug): View
    {
        $article = Article::where('status', 'PUBLISHED')->where('content_type', 'case_study')
            ->where('slug', $slug)->firstOrFail();
        $article->increment('view_count');
        $related = Article::where('status', 'PUBLISHED')->where('content_type', 'case_study')
            ->where('id', '!=', $article->id)->limit(3)->get();
        return view('front.article', compact('article', 'related'));
    }
}
