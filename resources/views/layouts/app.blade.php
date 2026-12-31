<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ !empty($settings['favicon']) ? $settings['favicon'] : asset('images/favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('seo')
</head>
<body>
<header class="nb-header">
    <div class="nb-wrap nb-header-inner">
        <a class="nb-logo" href="{{ url('/') }}"><span class="nb-logo-mark">N</span>{{ $settings['brand_name'] ?? 'Newsbrige' }}</a>
        <nav class="nb-nav" id="nb-nav">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ route('module.start') }}">Start a Business</a>
            <a href="{{ route('module.run') }}">Run a Business</a>
            <a href="{{ route('module.grow') }}">Grow a Business</a>
            <a href="{{ route('templates.index') }}">Templates</a>
            <a href="{{ route('tools.index') }}">Tools &amp; Resources</a>
            <a href="{{ route('case-studies.index') }}">Case Studies</a>
        </nav>
        <div class="nb-header-actions">
            <button class="nb-search-btn" id="nb-search-btn" type="button" aria-label="Search">&#9906;</button>
            <button class="nb-menu-btn" id="nb-menu-btn" type="button" aria-label="Menu">&#9776;</button>
        </div>
    </div>
    <div class="nb-search-panel" id="nb-search-panel">
        <div class="nb-wrap">
            <form class="nb-search-form" action="{{ route('search') }}" method="get">
                <input class="nb-input" type="search" name="q" maxlength="100" placeholder="Search guides, templates and tools..." value="{{ request('q') }}" required>
                <button class="nb-btn nb-btn-primary" type="submit">Search</button>
            </form>
        </div>
    </div>
</header>

<main>
@yield('content')
</main>

@include('partials.newsletter')
<footer class="nb-footer">
    <div class="nb-wrap">
        <div class="nb-footer-top">
            <div>
                <a class="nb-logo" href="{{ url('/') }}"><span class="nb-logo-mark">N</span>{{ $settings['brand_name'] ?? 'Newsbrige' }}</a>
                <p style="margin-top:14px;max-width:330px">{{ $settings['website_description'] ?? '' }}</p>
                <p class="nb-small" style="color:#8fa4b8">{{ $settings['slogan'] ?? '' }}</p>
            </div>
            <div>
                <h4>Explore</h4>
                <ul>
                    <li><a href="{{ route('module.start') }}">Start a Business</a></li>
                    <li><a href="{{ route('module.run') }}">Run a Business</a></li>
                    <li><a href="{{ route('module.grow') }}">Grow a Business</a></li>
                    <li><a href="{{ route('templates.index') }}">Templates</a></li>
                    <li><a href="{{ route('tools.index') }}">Tools &amp; Resources</a></li>
                    <li><a href="{{ route('case-studies.index') }}">Case Studies</a></li>
                </ul>
            </div>
            <div>
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ route('page.about') }}">About Us</a></li>
                    <li><a href="{{ route('contact.create') }}">Contact Us</a></li>
                    <li><a href="{{ route('page.privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('page.terms') }}">Terms of Service</a></li>
                </ul>
            </div>
            <div>
                <h4>Legal &amp; Feeds</h4>
                <ul>
                    <li><a href="{{ route('page.disclaimer') }}">Disclaimer</a></li>
                    <li><a href="{{ route('page.copyright') }}">Copyright</a></li>
                    <li><a href="{{ route('sitemap') }}">Sitemap</a></li>
                    <li><a href="{{ route('rss') }}">RSS Feed</a></li>
                </ul>
            </div>
        </div>
        <div class="nb-footer-bottom">
            <span>{{ $settings['copyright'] ?? '© Newsbrige. All rights reserved.' }}</span>
            <span>Practical Resources to Start, Run and Grow Your Business.</span>
        </div>
    </div>
</footer>
</body>
</html>
