<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResourceCategory;
use App\Models\Template;
use App\Models\TemplateFile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    private function categories()
    {
        return ResourceCategory::where('type', 'template')->orderBy('sort_order')->get();
    }

    private function valid(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
            'summary' => ['nullable', 'string', 'max:600'],
            'content' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer'],
            'status' => ['required', 'in:DRAFT,PUBLISHED,ARCHIVED'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
    }

    public function index(Request $request): View
    {
        $q = Template::query();
        if ($request->filled('q')) { $q->where('title', 'like', '%'.$request->q.'%'); }
        if ($request->filled('status')) { $q->where('status', $request->status); }
        return view('admin.templates.index', ['items' => $q->orderByDesc('id')->paginate(15)->withQueryString()]);
    }

    public function create(): View
    {
        return view('admin.templates.form', ['item' => new Template(), 'categories' => $this->categories(), 'files' => collect()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->valid($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['published_at'] = $data['status'] === 'PUBLISHED' ? now() : null;
        $item = Template::create($data);
        return redirect()->route('admin.templates.edit', $item)->with('success', 'Template created. Upload its files below.');
    }

    public function edit(Template $template): View
    {
        $files = TemplateFile::where('template_id', $template->id)->get();
        return view('admin.templates.form', ['item' => $template, 'categories' => $this->categories(), 'files' => $files]);
    }

    public function update(Request $request, Template $template): RedirectResponse
    {
        $data = $this->valid($request);
        $data['slug'] = $data['slug'] ?: $template->slug;
        $data['is_featured'] = $request->boolean('is_featured');
        if ($data['status'] === 'PUBLISHED' && ! $template->published_at) { $data['published_at'] = now(); }
        $template->update($data);
        return back()->with('success', 'Template updated.');
    }

    public function destroy(Template $template): RedirectResponse
    {
        $template->delete();
        return redirect()->route('admin.templates.index')->with('success', 'Template moved to trash.');
    }

    public function uploadFile(Request $request, Template $template): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:docx,xlsx,pdf,csv,txt'],
            'file_name' => ['nullable', 'string', 'max:255'],
        ]);
        $uploaded = $request->file('file');
        $ext = strtoupper($uploaded->getClientOriginalExtension());
        $safe = Str::slug(pathinfo($uploaded->getClientOriginalName(), PATHINFO_FILENAME)).'.'.strtolower($ext);
        $path = $uploaded->storeAs('public/templates', $template->id.'_'.$safe, 'local');
        TemplateFile::create([
            'template_id' => $template->id,
            'file_name' => $request->input('file_name') ?: $uploaded->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $ext,
            'file_size' => $uploaded->getSize(),
        ]);
        return back()->with('success', 'File uploaded.');
    }

    public function deleteFile(Template $template, TemplateFile $file): RedirectResponse
    {
        if ($file->template_id !== $template->id) { abort(404); }
        $file->delete();
        return back()->with('success', 'File record removed.');
    }
}
