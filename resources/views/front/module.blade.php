@extends('layouts.app')
@section('seo')<x-seo :title="$title.' | Newsbrige'" :description="$description" :canonical="request()->url()" :breadcrumbs="[['name'=>$title,'url'=>request()->path()]]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>$title,'url'=>request()->path()]]" />
<section class="nb-section" style="padding-top:10px">
    <div class="nb-wrap">
        <span class="nb-eyebrow">{{ strtoupper($module) }} / A BUSINESS</span>
        <h1>{{ $title }}</h1>
        <p class="nb-lead">{{ $description }}</p>
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin:22px 0 34px">
            @foreach($categories as $c)<a class="nb-tag nb-tag-gray" href="{{ route('category.show', $c->slug) }}">{{ $c->name }}</a>@endforeach
        </div>
        <div class="nb-grid nb-grid-3">
            @forelse($articles as $article) @include('partials.cards', ['article'=>$article])
            @empty <p class="nb-muted">No published guides in this section yet.</p> @endforelse
        </div>
        <div class="nb-pagination">{{ $articles->links('pagination::default') }}</div>
    </div>
</section>
@endsection
