<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteRelease;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReleaseController extends Controller
{
    public function index(): View
    {
        return view('admin.releases.index', ['items' => SiteRelease::orderByDesc('released_at')->orderByDesc('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'version' => ['required', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:2000'],
            'released_at' => ['required', 'date'],
        ]);
        SiteRelease::create($data);
        return back()->with('success', 'Release note added.');
    }

    public function destroy(SiteRelease $release): RedirectResponse
    {
        $release->delete();
        return back()->with('success', 'Release note deleted.');
    }
}
