@extends('layouts.app')
@section('seo')
<x-seo :title="$settings['website_title'] ?? null" :description="$settings['website_description'] ?? null" :canonical="url('/')" />
@endsection
@section('content')

<section class="nb-hero">
    <div class="nb-wrap">
        <span class="nb-eyebrow">Global business resource platform</span>
        <h1>Start, Run and Grow Your Business</h1>
        <p class="nb-lead">Newsbrige helps entrepreneurs and business owners find practical resources, templates, tools, and guidance to start, run, and grow a business.</p>
        <form class="nb-hero-search" action="{{ route('search') }}" method="get" role="search">
            <input class="nb-input" type="search" name="q" maxlength="100" placeholder="What business problem are you solving today?" aria-label="Search resources">
            <button class="nb-btn nb-btn-primary" type="submit">Search</button>
        </form>
        <div class="nb-hero-tags">
            <a href="{{ route('category.show', 'business-planning') }}">Business planning</a>
            <a href="{{ route('category.show', 'financial-management') }}">Cash flow</a>
            <a href="{{ route('templates.index') }}">Free templates</a>
            <a href="{{ route('category.show', 'seo-content-marketing') }}">SEO &amp; content</a>
            <a href="{{ route('tools.index') }}">Business tools</a>
        </div>
        <div class="nb-hero-meta">
            <div><strong>6</strong><span>Resource sections</span></div>
            <div><strong>{{ \App\Models\Article::where('status','PUBLISHED')->count() }}</strong><span>Published guides</span></div>
            <div><strong>{{ \App\Models\Template::where('status','PUBLISHED')->count() }}</strong><span>Downloadable templates</span></div>
            <div><strong>Free</strong><span>To read and download</span></div>
        </div>
    </div>
</section>

<section class="nb-section nb-explore">
    <div class="nb-wrap">
        <div class="nb-section-head">
            <div><span class="nb-eyebrow">Explore</span><h2>Explore Business Resources</h2><p>Six sections organised around the work you actually have to do, from validating an idea to keeping customers.</p></div>
            <img class="nb-explore-art" src="{{ asset('images/resource-map.svg') }}" alt="Diagram of six connected Newsbrige resource sections: start, run, grow, use, choose and learn" width="420" height="260" loading="lazy" decoding="async">
        </div>
        <div class="nb-grid nb-grid-3">
            <a class="nb-tile" href="{{ route('module.start') }}"><span class="num">01 / START</span><h3>Start a Business</h3><p>Ideas, business planning, market research and launch checklists.</p></a>
            <a class="nb-tile" href="{{ route('module.run') }}"><span class="num">02 / RUN</span><h3>Run a Business</h3><p>Operations, cash flow, management, workflows and SOPs.</p></a>
            <a class="nb-tile" href="{{ route('module.grow') }}"><span class="num">03 / GROW</span><h3>Grow a Business</h3><p>Marketing, SEO, email, lead generation and sales.</p></a>
            <a class="nb-tile" href="{{ route('templates.index') }}"><span class="num">04 / USE</span><h3>Templates</h3><p>Original, editable business documents you can download.</p></a>
            <a class="nb-tile" href="{{ route('tools.index') }}"><span class="num">05 / CHOOSE</span><h3>Tools &amp; Resources</h3><p>Grounded tool introductions with limits and official links.</p></a>
            <a class="nb-tile" href="{{ route('case-studies.index') }}"><span class="num">06 / LEARN</span><h3>Case Studies</h3><p>Analysis of documented, publicly verifiable business approaches.</p></a>
        </div>
    </div>
</section>

<section class="nb-section">
    <div class="nb-wrap">
        <div class="nb-section-head"><div><span class="nb-eyebrow">Templates</span><h2>Featured Templates</h2><p>Editable documents built to be used, not just read. Online preview and direct download.</p></div><a class="nb-btn nb-btn-outline" href="{{ route('templates.index') }}">All templates</a></div>
        <div class="nb-grid nb-grid-3">
            @forelse($featuredTemplates as $template) @include('partials.cards', ['template' => $template]) @empty <p class="nb-muted">Templates are being published.</p> @endforelse
        </div>
    </div>
</section>

<section class="nb-section" style="background:#fff">
    <div class="nb-wrap">
        <div class="nb-section-head"><div><span class="nb-eyebrow">Startup Guides</span><h2>Starting Well</h2><p>Practical guides for the decisions that come before your first paying customer.</p></div><a class="nb-btn nb-btn-outline" href="{{ route('module.start') }}">Start a Business</a></div>
        <div class="nb-grid nb-grid-3">
            @forelse($startupGuides as $article) @include('partials.cards', ['article' => $article]) @empty <p class="nb-muted">Guides are being published.</p> @endforelse
        </div>
    </div>
</section>

<section class="nb-section">
    <div class="nb-wrap">
        <div class="nb-section-head"><div><span class="nb-eyebrow">Business Operations</span><h2>Running the Day-to-Day</h2><p>Systems for cash, delivery, workflows and the small misses that add up.</p></div><a class="nb-btn nb-btn-outline" href="{{ route('module.run') }}">Run a Business</a></div>
        <div class="nb-grid nb-grid-3">
            @forelse($operations as $article) @include('partials.cards', ['article' => $article]) @empty <p class="nb-muted">Guides are being published.</p> @endforelse
        </div>
    </div>
</section>

<section class="nb-section" style="background:#fff">
    <div class="nb-wrap">
        <div class="nb-section-head"><div><span class="nb-eyebrow">Marketing &amp; Growth</span><h2>Finding and Keeping Customers</h2><p>Grounded approaches to SEO, content, email and lead generation.</p></div><a class="nb-btn nb-btn-outline" href="{{ route('module.grow') }}">Grow a Business</a></div>
        <div class="nb-grid nb-grid-3">
            @forelse($growth as $article) @include('partials.cards', ['article' => $article]) @empty <p class="nb-muted">Guides are being published.</p> @endforelse
        </div>
    </div>
</section>

<section class="nb-section">
    <div class="nb-wrap">
        <div class="nb-section-head"><div><span class="nb-eyebrow">Recommended Tools</span><h2>Tools Worth Evaluating</h2><p>What each tool does, who it suits, and where it stops — with official links.</p></div><a class="nb-btn nb-btn-outline" href="{{ route('tools.index') }}">All tools</a></div>
        <div class="nb-grid nb-grid-3">
            @forelse($tools as $tool) @include('partials.cards', ['tool' => $tool]) @empty <p class="nb-muted">Tool reviews are being published.</p> @endforelse
        </div>
    </div>
</section>

<section class="nb-section" style="background:#fff">
    <div class="nb-wrap">
        <div class="nb-section-head"><div><span class="nb-eyebrow">Latest</span><h2>Latest Resources</h2><p>The most recently published guides and analyses.</p></div></div>
        <div class="nb-list">
            @foreach($latest as $article)
            <div class="nb-list-item">
                <h3><a href="{{ $article->content_type === 'case_study' ? route('case-studies.show', $article->slug) : route('articles.show', $article->slug) }}">{{ $article->title }}</a></h3>
                <p>{{ \Illuminate\Support\Str::limit($article->summary, 200) }} <span class="nb-small">· {{ optional($article->published_at)->format('M j, Y') }}</span></p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
