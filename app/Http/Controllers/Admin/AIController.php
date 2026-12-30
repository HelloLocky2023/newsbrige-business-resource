<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResourceCategory;
use App\Services\AIService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AIController extends Controller
{
    public function index(): View
    {
        return view('admin.ai.index', ['enabled' => app(AIService::class)->enabled()]);
    }

    public function run(Request $request, string $action): JsonResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'text' => ['required', 'string', 'max:20000'],
        ]);
        $service = app(AIService::class);
        if (! $service->enabled()) {
            return response()->json(['ok' => false, 'message' => 'AI assist is not configured on this server.'], 200);
        }
        $text = strip_tags($data['text']);
        $result = match ($action) {
            'polish' => $service->polish($text),
            'quality' => $service->qualityCheck($text),
            'seo' => $service->seoMetadata($data['title'] ?? '', $text),
            'summary' => $service->summary($text),
            'category' => $service->categorySuggestion($text, ResourceCategory::pluck('name')->all()),
            default => null,
        };
        if ($result === null) {
            return response()->json(['ok' => false, 'message' => 'AI service unavailable. The site is unaffected; please try again later.'], 200);
        }
        // Result is a draft suggestion only. Nothing is auto-published.
        return response()->json(['ok' => true, 'action' => $action, 'suggestion' => $result]);
    }
}
