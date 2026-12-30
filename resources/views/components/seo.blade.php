@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'type' => 'website',
    'article' => null,
    'faq' => [],
    'breadcrumbs' => [],
])
@php
    $brand = $settings['brand_name'] ?? 'Newsbrige';
    $pageTitle = $title ?: ($settings['seo_default_title'] ?? $brand);
    $pageDescription = $description ?: ($settings['seo_default_description'] ?? '');
    $base = rtrim((string) config('app.url'), '/');
    $canonicalUrl = $canonical ? (str_starts_with($canonical, 'http') ? $canonical : $base.'/'.ltrim($canonical, '/')) : $base.request()->getRequestUri();
    $ga4 = $settings['ga4_measurement_id'] ?: env('GA4_MEASUREMENT_ID');
    $gsc = $settings['google_site_verification'] ?: env('GOOGLE_SITE_VERIFICATION');
    $schema = [];
    $schema[] = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $brand,
        'url' => $base,
        'description' => $settings['website_description'] ?? '',
    ];
    $schema[] = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $brand,
        'url' => $base,
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => $base.'/search?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
    if ($type === 'article' && $article) {
        $schema[] = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => $article->summary,
            'mainEntityOfPage' => $canonicalUrl,
            'datePublished' => optional($article->published_at)->toIso8601String(),
            'dateModified' => optional($article->updated_at)->toIso8601String(),
            'author' => ['@type' => 'Organization', 'name' => $brand],
            'publisher' => ['@type' => 'Organization', 'name' => $brand],
            'inLanguage' => 'en',
        ];
    }
    if (! empty($breadcrumbs)) {
        $items = [];
        foreach ($breadcrumbs as $i => $crumb) {
            $items[] = [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $crumb['name'],
                'item' => str_starts_with($crumb['url'], 'http') ? $crumb['url'] : $base.'/'.ltrim($crumb['url'], '/'),
            ];
        }
        $schema[] = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }
    if (! empty($faq)) {
        $entities = [];
        foreach ($faq as $qa) {
            $entities[] = [
                '@type' => 'Question', 'name' => $qa['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa['a']],
            ];
        }
        $schema[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $entities];
    }
@endphp
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
<link rel="canonical" href="{{ $canonicalUrl }}">
<meta name="robots" content="index,follow,max-image-preview:large">
<meta property="og:site_name" content="{{ $brand }}">
<meta property="og:type" content="{{ $type === 'article' ? 'article' : 'website' }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:locale" content="en_US">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">
@if($gsc)<meta name="google-site-verification" content="{{ $gsc }}">@endif
<link rel="alternate" type="application/rss+xml" title="{{ $brand }} RSS" href="{{ $base }}/rss.xml">
@foreach($schema as $block)
<script type="application/ld+json">{!! json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach
@if($ga4)
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4 }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $ga4 }}');</script>
@endif
