<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Resource;
use App\Models\Template;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));
        $articles = collect();
        $templates = collect();
        $tools = collect();

        if ($term !== '' && mb_strlen($term) <= 100) {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $term).'%';
            $articles = Article::where('status', 'PUBLISHED')
                ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('summary', 'like', $like)->orWhere('content', 'like', $like))
                ->orderByDesc('published_at')->paginate(10, ['*'], 'ap');
            $templates = Template::where('status', 'PUBLISHED')
                ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('summary', 'like', $like))
                ->get();
            $tools = Resource::where('status', 'PUBLISHED')
                ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('summary', 'like', $like))
                ->get();
        }

        return view('front.search', compact('term', 'articles', 'templates', 'tools'));
    }
}
