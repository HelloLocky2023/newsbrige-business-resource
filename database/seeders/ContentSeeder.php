<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\Template;
use App\Models\TemplateFile;
use Illuminate\Database\Seeder;
use League\CommonMark\CommonMarkConverter;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;

/**
 * Loads the authored English content library from /content into MySQL.
 * Idempotent: rows are matched by slug and their content is refreshed, while
 * an existing publication status is never downgraded.
 */
class ContentSeeder extends Seeder
{
    private CommonMarkConverter $markdown;

    public function run(): void
    {
        $this->markdown = new CommonMarkConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
        if (class_exists(GithubFlavoredMarkdownExtension::class)) {
            $this->markdown->getEnvironment()->addExtension(new GithubFlavoredMarkdownExtension());
        }

        $root = base_path('content');
        $counts = ['article' => 0, 'case_study' => 0, 'template' => 0, 'tool' => 0, 'file' => 0];

        foreach (glob($root.'/articles/*.md') ?: [] as $file) {
            [$meta, $body] = $this->parse($file);
            $this->seedArticle($meta, $body, 'article');
            $counts['article']++;
        }
        foreach (glob($root.'/case-studies/*.md') ?: [] as $file) {
            [$meta, $body] = $this->parse($file);
            $this->seedArticle($meta, $body, 'case_study');
            $counts['case_study']++;
        }
        foreach (glob($root.'/tools/*.md') ?: [] as $file) {
            [$meta, $body] = $this->parse($file);
            $this->seedTool($meta, $body);
            $counts['tool']++;
        }
        foreach (glob($root.'/templates/*.md') ?: [] as $file) {
            [$meta, $body] = $this->parse($file);
            $this->seedTemplate($meta, $body);
            $counts['template']++;
        }

        $manifest = $root.'/templates/manifest.json';
        if (is_file($manifest)) {
            foreach (json_decode((string) file_get_contents($manifest), true) ?: [] as $entry) {
                $counts['file'] += $this->seedTemplateFile($entry);
            }
        }

        $this->command?->info('Content seeded: '.json_encode($counts));
    }

    private function parse(string $file): array
    {
        $raw = (string) file_get_contents($file);
        $meta = [];
        $body = $raw;
        if (preg_match('/^---\s*\R(.*?)\R---\s*\R(.*)$/s', $raw, $m)) {
            foreach (preg_split('/\R/', $m[1]) as $line) {
                if (! str_contains($line, ':')) {
                    continue;
                }
                [$key, $value] = explode(':', $line, 2);
                $meta[trim($key)] = trim(trim($value), "\"'");
            }
            $body = $m[2];
        }
        // The authored H1 is redundant with the page H1; keep the rest of the structure.
        $body = preg_replace('/^# .+\R+/', '', $body, 1);
        return [$meta, (string) $this->markdown->convert($body)];
    }

    private function categoryId(?string $slug): ?int
    {
        if (! $slug) {
            return null;
        }
        return ResourceCategory::where('slug', $slug)->value('id');
    }

    private function seedArticle(array $meta, string $html, string $contentType): void
    {
        $slug = $meta['slug'] ?? null;
        if (! $slug) {
            return;
        }
        $data = [
            'title' => $meta['title'] ?? $slug,
            'slug' => $slug,
            'summary' => $meta['summary'] ?? null,
            'content' => $html,
            'category_id' => $this->categoryId($meta['category'] ?? null),
            'module' => $meta['module'] ?? ($contentType === 'case_study' ? 'case_study' : null),
            'content_type' => $contentType,
            'seo_title' => $meta['seo_title'] ?? null,
            'seo_description' => $meta['seo_description'] ?? null,
        ];
        $item = Article::withTrashed()->where('slug', $slug)->first();
        if ($item) {
            $item->fill($data);
            if ($item->trashed()) {
                $item->restore();
            }
            if ($item->status !== 'PUBLISHED') {
                $item->status = 'PUBLISHED';
                $item->published_at = $item->published_at ?? now();
            }
            $item->save();
        } else {
            Article::create($data + [
                'status' => 'PUBLISHED',
                'published_at' => now(),
                'is_featured' => false,
            ]);
        }
    }

    private function seedTool(array $meta, string $html): void
    {
        $slug = $meta['slug'] ?? null;
        if (! $slug) {
            return;
        }
        $data = [
            'title' => $meta['title'] ?? $slug,
            'slug' => $slug,
            'summary' => $meta['summary'] ?? null,
            'content' => $html,
            'category_id' => $this->categoryId($meta['category'] ?? null),
            'positioning' => $meta['positioning'] ?? null,
            'core_features' => $meta['core_features'] ?? null,
            'suitable_users' => $meta['suitable_users'] ?? null,
            'pros' => $meta['pros'] ?? null,
            'limitations' => $meta['limitations'] ?? null,
            'pricing_info' => $meta['pricing_info'] ?? null,
            'official_url' => $meta['official_url'] ?? null,
            'last_verified_at' => $meta['last_verified_at'] ?? now()->toDateString(),
            'seo_title' => $meta['seo_title'] ?? null,
            'seo_description' => $meta['seo_description'] ?? null,
            'status' => 'PUBLISHED',
        ];
        $item = Resource::withTrashed()->where('slug', $slug)->first();
        if ($item) {
            unset($data['slug']);
            $item->fill($data);
            if ($item->trashed()) { $item->restore(); }
            $item->published_at = $item->published_at ?? now();
            $item->save();
        } else {
            Resource::create($data + ['published_at' => now()]);
        }
    }

    private function seedTemplate(array $meta, string $html): void
    {
        $slug = $meta['slug'] ?? null;
        if (! $slug) {
            return;
        }
        $data = [
            'title' => $meta['title'] ?? $slug,
            'slug' => $slug,
            'summary' => $meta['summary'] ?? null,
            'content' => $html,
            'category_id' => $this->categoryId($meta['category'] ?? null),
            'seo_title' => $meta['seo_title'] ?? null,
            'seo_description' => $meta['seo_description'] ?? null,
            'status' => 'PUBLISHED',
            'is_featured' => ($meta['featured'] ?? 'false') === 'true',
        ];
        $item = Template::withTrashed()->where('slug', $slug)->first();
        if ($item) {
            unset($data['slug']);
            $item->fill($data);
            if ($item->trashed()) { $item->restore(); }
            $item->published_at = $item->published_at ?? now();
            $item->save();
        } else {
            Template::create($data + ['published_at' => now()]);
        }
    }

    private function seedTemplateFile(array $entry): int
    {
        $template = Template::where('slug', $entry['slug'] ?? '')->first();
        if (! $template) {
            return 0;
        }
        $path = 'public/templates/'.($entry['file'] ?? '');
        $full = storage_path('app/'.$path);
        $item = TemplateFile::firstOrCreate(
            ['template_id' => $template->id, 'file_path' => $path],
            [
                'file_name' => $entry['name'] ?? basename($path),
                'file_type' => strtoupper($entry['type'] ?? pathinfo($path, PATHINFO_EXTENSION)),
                'file_size' => is_file($full) ? filesize($full) : 0,
            ]
        );
        // The files may only appear after a later Git deploy; keep the stored
        // size in sync so the admin and detail pages show real numbers.
        if (is_file($full) && (int) $item->file_size !== filesize($full)) {
            $item->forceFill(['file_size' => filesize($full)])->save();
        }
        return 1;
    }
}
