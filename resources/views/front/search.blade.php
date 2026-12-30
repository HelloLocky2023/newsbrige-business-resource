@extends('layouts.app')
@section('seo')<x-seo :title="($term ? 'Search: '.$term.' | ' : 'Search | ').'Newsbrige'" description="Search Newsbrige guides, templates and tool reviews." :canonical="route('search')" />@endsection
@section('content')
<section class="nb-section" style="padding-top:44px">
    <div class="nb-wrap">
        <h1>Search Resources</h1>
        <form class="nb-search-form" style="max-width:660px;margin:20px 0 34px" action="{{ route('search') }}" method="get">
            <input class="nb-input" type="search" name="q" maxlength="100" value="{{ $term }}" placeholder="e.g. cash flow, business plan, SEO" required>
            <button class="nb-btn nb-btn-primary" type="submit">Search</button>
        </form>
        @if($term === '')
            <p class="nb-muted">Enter a keyword to search published guides, templates and tools.</p>
        @else
            <p class="nb-muted">Results for <strong>{{ $term }}</strong></p>
            <h2 style="margin-top:30px">Guides &amp; Case Studies</h2>
            <div class="nb-list">
                @forelse($articles as $a)
                <div class="nb-list-item"><h3><a href="{{ $a->content_type==='case_study' ? route('case-studies.show',$a->slug) : route('articles.show',$a->slug) }}">{{ $a->title }}</a></h3><p>{{ \Illuminate\Support\Str::limit($a->summary,200) }}</p></div>
                @empty <p class="nb-muted">No matching guides.</p> @endforelse
            </div>
            <div class="nb-pagination">{{ $articles->appends(['q'=>$term])->links('pagination::default') }}</div>
            <h2 style="margin-top:38px">Templates</h2>
            <div class="nb-list">@forelse($templates as $t)<div class="nb-list-item"><h3><a href="{{ route('templates.show',$t->slug) }}">{{ $t->title }}</a></h3><p>{{ \Illuminate\Support\Str::limit($t->summary,200) }}</p></div>@empty<p class="nb-muted">No matching templates.</p>@endforelse</div>
            <h2 style="margin-top:38px">Tools &amp; Resources</h2>
            <div class="nb-list">@forelse($tools as $t)<div class="nb-list-item"><h3><a href="{{ route('tools.show',$t->slug) }}">{{ $t->title }}</a></h3><p>{{ \Illuminate\Support\Str::limit($t->summary,200) }}</p></div>@empty<p class="nb-muted">No matching tools.</p>@endforelse</div>
            @if($articles->isEmpty() && $templates->isEmpty() && $tools->isEmpty())
            <div class="nb-admin-card" style="margin-top:26px"><h3>No results found</h3><p class="nb-muted">Try a broader keyword, or browse the <a href="{{ route('module.start') }}">Start</a>, <a href="{{ route('module.run') }}">Run</a> and <a href="{{ route('module.grow') }}">Grow</a> sections.</p></div>
            @endif
        @endif
    </div>
</section>
@endsection
