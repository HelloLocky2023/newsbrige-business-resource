<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Template;
use App\Models\TemplateFile;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TemplateController extends Controller
{
    public function index(): View
    {
        $items = Template::where('status', 'PUBLISHED')->orderByDesc('published_at')->paginate(12);
        return view('front.templates', compact('items'));
    }

    public function show(string $slug): View
    {
        $template = Template::where('slug', $slug)->where('status', 'PUBLISHED')->firstOrFail();
        $files = TemplateFile::where('template_id', $template->id)->orderBy('id')->get();
        $related = Template::where('status', 'PUBLISHED')->where('id', '!=', $template->id)->limit(3)->get();
        return view('front.template-detail', compact('template', 'files', 'related'));
    }

    public function download(string $slug, int $file): BinaryFileResponse
    {
        $template = Template::where('slug', $slug)->where('status', 'PUBLISHED')->firstOrFail();
        $item = TemplateFile::where('id', $file)->where('template_id', $template->id)->firstOrFail();
        $path = storage_path('app/'.$item->file_path);
        if (! is_file($path)) {
            abort(404);
        }
        $item->increment('download_count');
        $template->increment('download_count');
        return response()->download($path, $item->file_name, [
            'Content-Type' => $this->mime($item->file_type),
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function mime(string $type): string
    {
        return match (strtoupper($type)) {
            'XLSX' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'DOCX' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'PDF' => 'application/pdf',
            'CSV' => 'text/csv',
            default => 'application/octet-stream',
        };
    }
}
