@extends('layouts.app')
@php
    $isCase = $article->content_type === 'case_study';
    $basePath = $isCase ? '/case-studies/' : '/articles/';
    $crumbs = [['name' => $isCase ? 'Case Studies' : 'Guides', 'url' => $isCase ? '/case-studies' : '/'], ['name'=>$article->title,'url'=>$basePath.$article->slug]];
    $faq = [];
    if (preg_match('/## FAQ(.*?)(?=## |\z)/s', $article->content, $m)) {
        if (preg_match_all('/\*\*(.+?)\*\*\s*\n\s*(.+?)(?=\n\*\*|\z)/s', $m[1], $qa, PREG_SET_ORDER)) {
            foreach ($qa as $q) { $faq[] = ['q'=>trim($q[1]), 'a'=>trim(strip_tags($q[2]))]; }
        }
    }
@endphp
@section('seo')<x-seo :title="($article->seo_title ?: $article->title.' | Newsbrige')" :description="($article->seo_description ?: $article->summary)" :canonical="url($basePath.$article->slug)" type="article" :article="$article" :faq="$faq" :breadcrumbs="$crumbs" />@endsection
@section('content')
<x-breadcrumbs :items="$crumbs" />
<article>
    <header class="nb-article-head"><div class="nb-wrap">
        <span class="nb-eyebrow">{{ $isCase ? 'Case Study' : ucwords(str_replace('-', ' ', $article->module ?? 'Guide')) }}</span>
        <h1>{{ $article->title }}</h1>
        @if($article->summary)<p class="nb-lead">{{ $article->summary }}</p>@endif
        <p class="nb-small nb-muted">Published {{ optional($article->published_at)->format('F j, Y') }} · {{ ceil(str_word_count(strip_tags($article->content))/200) }} min read</p>
    </div></header>
    <div class="nb-wrap" style="padding:34px 0 60px">
        <div class="nb-detail-grid">
            <div class="nb-prose">{!! $article->content !!}</div>
            <aside>
                <div class="nb-side-box"><h4>Related Resources</h4>
                    <ul>@forelse($related as $r)<li><a href="{{ $r->content_type==='case_study' ? route('case-studies.show',$r->slug) : route('articles.show',$r->slug) }}">{{ \Illuminate\Support\Str::limit($r->title,70) }}</a></li>@empty<li>No related items yet.</li>@endforelse</ul>
                </div>
                <div class="nb-side-box"><h4>Free Templates</h4><p class="nb-small nb-muted" style="margin:0 0 10px">Put the ideas in this guide into a working document.</p><a class="nb-btn nb-btn-outline nb-btn-sm" href="{{ route('templates.index') }}">Browse templates</a></div>
                <div class="nb-side-box"><h4>Search</h4><form action="{{ route('search') }}" method="get"><input class="nb-input" type="search" name="q" maxlength="100" placeholder="Search resources"><button class="nb-btn nb-btn-primary nb-btn-sm" style="margin-top:8px" type="submit">Search</button></form></div>
            </aside>
        </div>
    </div>
</article>
@endsection
