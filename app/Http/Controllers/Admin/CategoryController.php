<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResourceCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    private function valid(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180', 'regex:/^[a-z0-9-]+$/'],
            'type' => ['required', 'in:article,template,tool,case_study'],
            'module' => ['nullable', 'in:start,run,grow'],
            'parent_id' => ['nullable', 'integer'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
        ]);
    }

    public function index(): View
    {
        return view('admin.categories.index', ['items' => ResourceCategory::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('admin.categories.form', ['item' => new ResourceCategory(), 'parents' => ResourceCategory::orderBy('sort_order')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->valid($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        ResourceCategory::create($data);
        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(ResourceCategory $category): View
    {
        return view('admin.categories.form', ['item' => $category, 'parents' => ResourceCategory::orderBy('sort_order')->get()]);
    }

    public function update(Request $request, ResourceCategory $category): RedirectResponse
    {
        $data = $this->valid($request);
        $data['slug'] = $data['slug'] ?: $category->slug;
        $category->update($data);
        return back()->with('success', 'Category updated.');
    }

    public function destroy(ResourceCategory $category): RedirectResponse
    {
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
