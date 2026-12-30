<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ResourceCategory;
use Illuminate\Contracts\View\View;

class CategoryController extends Controller
{
    public function show(string $slug): View
    {
        $category = ResourceCategory::where('slug', $slug)->firstOrFail();
        $articles = Article::where('status', 'PUBLISHED')->where('category_id', $category->id)
            ->orderByDesc('published_at')->paginate(12);
        $siblings = ResourceCategory::where('type', $category->type)
            ->orderBy('sort_order')->get();
        return view('front.category', compact('category', 'articles', 'siblings'));
    }
}
