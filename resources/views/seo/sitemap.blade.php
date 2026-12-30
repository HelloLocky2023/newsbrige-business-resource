<?= '<?xml version="1.0" encoding="UTF-8"?>' ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($urls as $u)
    <url>
        <loc>{{ $u['loc'] }}</loc>
        <lastmod>{{ $u['lastmod'] }}</lastmod>
        <changefreq>{{ $u['changefreq'] }}</changefreq>
        <priority>{{ $u['loc'] === rtrim(config('app.url'), '/').'/' ? '1.0' : '0.7' }}</priority>
    </url>
@endforeach
</urlset>
