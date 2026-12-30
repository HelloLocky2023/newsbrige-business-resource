<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    public function show(string $slug): View
    {
        $article = Article::where('slug', $slug)->where('status', 'PUBLISHED')->firstOrFail();
        $article->increment('view_count');
        $related = Article::where('status', 'PUBLISHED')
            ->where('id', '!=', $article->id)
            ->where(function ($q) use ($article) {
                $q->where('module', $article->module)->orWhere('category_id', $article->category_id);
            })
            ->orderByDesc('published_at')->limit(4)->get();
        return view('front.article', compact('article', 'related'));
    }
}
