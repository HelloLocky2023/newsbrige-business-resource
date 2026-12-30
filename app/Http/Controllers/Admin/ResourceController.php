<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\ResourceCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    private function valid(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
            'summary' => ['nullable', 'string', 'max:600'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer'],
            'positioning' => ['nullable', 'string', 'max:500'],
            'core_features' => ['nullable', 'string'],
            'suitable_users' => ['nullable', 'string'],
            'pros' => ['nullable', 'string'],
            'limitations' => ['nullable', 'string'],
            'pricing_info' => ['nullable', 'string'],
            'official_url' => ['nullable', 'url', 'max:500'],
            'last_verified_at' => ['nullable', 'date'],
            'status' => ['required', 'in:DRAFT,PUBLISHED,ARCHIVED'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
        ]);
    }

    public function index(Request $request): View
    {
        $q = Resource::query();
        if ($request->filled('q')) { $q->where('title', 'like', '%'.$request->q.'%'); }
        if ($request->filled('status')) { $q->where('status', $request->status); }
        return view('admin.resources.index', ['items' => $q->orderByDesc('id')->paginate(15)->withQueryString()]);
    }

    public function create(): View
    {
        return view('admin.resources.form', ['item' => new Resource(), 'categories' => ResourceCategory::where('type', 'tool')->orderBy('sort_order')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->valid($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['published_at'] = $data['status'] === 'PUBLISHED' ? now() : null;
        Resource::create($data);
        return redirect()->route('admin.resources.index')->with('success', 'Tool resource created.');
    }

    public function edit(Resource $resource): View
    {
        return view('admin.resources.form', ['item' => $resource, 'categories' => ResourceCategory::where('type', 'tool')->orderBy('sort_order')->get()]);
    }

    public function update(Request $request, Resource $resource): RedirectResponse
    {
        $data = $this->valid($request);
        $data['slug'] = $data['slug'] ?: $resource->slug;
        if ($data['status'] === 'PUBLISHED' && ! $resource->published_at) { $data['published_at'] = now(); }
        $resource->update($data);
        return back()->with('success', 'Tool resource updated.');
    }

    public function destroy(Resource $resource): RedirectResponse
    {
        $resource->delete();
        return back()->with('success', 'Tool resource moved to trash.');
    }
}
