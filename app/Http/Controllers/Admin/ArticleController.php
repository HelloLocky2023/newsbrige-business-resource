<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ResourceCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    private function categories()
    {
        return ResourceCategory::whereIn('type', ['article', 'case_study'])->orderBy('sort_order')->get();
    }

    private function valid(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
            'summary' => ['nullable', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'category_id' => ['nullable', 'integer'],
            'module' => ['nullable', 'in:start,run,grow,case_study'],
            'content_type' => ['required', 'in:article,case_study'],
            'status' => ['required', 'in:DRAFT,PUBLISHED,ARCHIVED'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
    }

    public function index(Request $request): View
    {
        $q = Article::query();
        if ($request->filled('q')) {
            $q->where(fn ($s) => $s->where('title', 'like', '%'.$request->q.'%')->orWhere('slug', 'like', '%'.$request->q.'%'));
        }
        if ($request->filled('status')) { $q->where('status', $request->status); }
        if ($request->filled('category_id')) { $q->where('category_id', $request->category_id); }
        $items = $q->orderByDesc('id')->paginate(15)->withQueryString();
        return view('admin.articles.index', ['items' => $items, 'categories' => $this->categories()]);
    }

    public function create(): View
    {
        return view('admin.articles.form', ['item' => new Article(), 'categories' => $this->categories()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->valid($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['published_at'] = $data['status'] === 'PUBLISHED' ? now() : null;
        Article::create($data);
        return redirect()->route('admin.articles.index')->with('success', 'Article created.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', ['item' => $article, 'categories' => $this->categories()]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->valid($request);
        $data['slug'] = $data['slug'] ?: $article->slug;
        $data['is_featured'] = $request->boolean('is_featured');
        if ($data['status'] === 'PUBLISHED' && ! $article->published_at) {
            $data['published_at'] = now();
        }
        $article->update($data);
        return redirect()->route('admin.articles.index')->with('success', 'Article updated.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();
        return back()->with('success', 'Article moved to trash (soft delete).');
    }

    public function status(Request $request, Article $article): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:DRAFT,PUBLISHED,ARCHIVED']]);
        $article->update([
            'status' => $data['status'],
            'published_at' => $data['status'] === 'PUBLISHED' ? ($article->published_at ?? now()) : $article->published_at,
        ]);
        return back()->with('success', 'Status updated.');
    }

    public function preview(Article $article): View
    {
        return view('admin.articles.preview', compact('article'));
    }
}
