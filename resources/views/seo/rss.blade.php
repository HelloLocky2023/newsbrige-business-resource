<?= '<?xml version="1.0" encoding="UTF-8"?>' ?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
    <title>{{ $settings['brand_name'] ?? 'Newsbrige' }} — Latest Resources</title>
    <link>{{ $base }}</link>
    <description>{{ $settings['website_description'] ?? '' }}</description>
    <language>en</language>
    <atom:link href="{{ $base }}/rss.xml" rel="self" type="application/rss+xml" />
@foreach($items as $item)
    <item>
        <title>{{ $item->title }}</title>
        <link>{{ $base }}/{{ $item->content_type === 'case_study' ? 'case-studies' : 'articles' }}/{{ $item->slug }}</link>
        <guid isPermaLink="true">{{ $base }}/{{ $item->content_type === 'case_study' ? 'case-studies' : 'articles' }}/{{ $item->slug }}</guid>
        <description>{{ e($item->summary) }}</description>
        <pubDate>{{ optional($item->published_at)->toRfc2822String() }}</pubDate>
    </item>
@endforeach
</channel>
</rss>
