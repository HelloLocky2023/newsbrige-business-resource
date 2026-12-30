<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Resource;
use App\Models\SiteRelease;
use App\Models\Template;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'articles' => Article::count(),
            'published' => Article::where('status', 'PUBLISHED')->count(),
            'drafts' => Article::where('status', 'DRAFT')->count(),
            'templates' => Template::count(),
            'resources' => Resource::count(),
            'messages' => ContactMessage::count(),
            'unread' => ContactMessage::where('status', 'UNREAD')->count(),
            'admins' => AdminUser::count(),
        ];
        $recent = Article::orderByDesc('created_at')->limit(8)->get();
        $releases = SiteRelease::orderByDesc('released_at')->limit(5)->get();
        return view('admin.dashboard', compact('stats', 'recent', 'releases'));
    }
}
