<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\ResourceClick;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ToolController extends Controller
{
    public function index(): View
    {
        $items = Resource::where('status', 'PUBLISHED')->orderByDesc('published_at')->paginate(12);
        $categories = ResourceCategory::where('type', 'tool')->orderBy('sort_order')->get();
        return view('front.tools', compact('items', 'categories'));
    }

    public function show(string $slug): View
    {
        $tool = Resource::where('status', 'PUBLISHED')->where('slug', $slug)->firstOrFail();
        $related = Resource::where('status', 'PUBLISHED')->where('id', '!=', $tool->id)
            ->orderByDesc('published_at')->limit(3)->get();
        return view('front.tool-detail', compact('tool', 'related'));
    }

    public function visit(string $slug): RedirectResponse
    {
        $tool = Resource::where('status', 'PUBLISHED')->where('slug', $slug)->firstOrFail();
        $tool->increment('click_count');
        ResourceClick::updateOrCreate(
            ['resource_id' => $tool->id, 'click_date' => now()->toDateString()],
            ['clicks' => \DB::raw('clicks + 1')]
        );
        $url = $tool->official_url;
        if (! $url || ! preg_match('#^https?://#i', $url)) {
            return redirect()->route('tools.show', $slug);
        }
        return redirect()->away($url);
    }
}
