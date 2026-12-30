<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\Template;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContentApiController extends Controller
{
    private function paging(Request $request): array
    {
        $perPage = min(max((int) $request->query('per_page', 15), 1), 50);
        return [$perPage];
    }

    public function categories(): JsonResponse
    {
        return response()->json(['data' => ResourceCategory::orderBy('sort_order')->get(['id', 'name', 'slug', 'type', 'module', 'description'])]);
    }

    public function articles(Request $request): JsonResponse
    {
        [$perPage] = $this->paging($request);
        $q = Article::where('status', 'PUBLISHED')->where('content_type', 'article')
            ->orderByDesc('published_at');
        if ($request->filled('module')) {
            $q->where('module', $request->query('module'));
        }
        return response()->json($q->paginate($perPage, ['id', 'title', 'slug', 'summary', 'module', 'published_at']));
    }

    public function article(string $slug): JsonResponse
    {
        $item = Article::where('status', 'PUBLISHED')->where('slug', $slug)->firstOrFail();
        return response()->json(['data' => $item->only(['id', 'title', 'slug', 'summary', 'content', 'module', 'seo_title', 'seo_description', 'published_at'])]);
    }

    public function templates(Request $request): JsonResponse
    {
        [$perPage] = $this->paging($request);
        return response()->json(Template::where('status', 'PUBLISHED')->orderByDesc('published_at')
            ->paginate($perPage, ['id', 'title', 'slug', 'summary', 'published_at']));
    }

    public function tools(Request $request): JsonResponse
    {
        [$perPage] = $this->paging($request);
        return response()->json(Resource::where('status', 'PUBLISHED')->orderByDesc('published_at')
            ->paginate($perPage, ['id', 'title', 'slug', 'summary', 'positioning', 'official_url', 'last_verified_at']));
    }

    public function search(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));
        if ($term === '') {
            return response()->json(['data' => [], 'query' => '']);
        }
        $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], mb_substr($term, 0, 100)).'%';
        return response()->json([
            'query' => $term,
            'data' => [
                'articles' => Article::where('status', 'PUBLISHED')->where('content_type', 'article')
                    ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('summary', 'like', $like))
                    ->limit(20)->get(['title', 'slug', 'summary']),
                'templates' => Template::where('status', 'PUBLISHED')
                    ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('summary', 'like', $like))
                    ->limit(20)->get(['title', 'slug', 'summary']),
                'tools' => Resource::where('status', 'PUBLISHED')
                    ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('summary', 'like', $like))
                    ->limit(20)->get(['title', 'slug', 'summary']),
            ],
        ]);
    }
}
