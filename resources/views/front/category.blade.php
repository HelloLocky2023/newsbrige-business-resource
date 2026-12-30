@extends('layouts.app')
@section('seo')<x-seo :title="($category->seo_title ?: $category->name.' | Newsbrige')" :description="($category->seo_description ?: $category->description)" :canonical="route('category.show', $category->slug)" :breadcrumbs="[['name'=>$category->name,'url'=>'/category/'.$category->slug]]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>$category->name,'url'=>'/category/'.$category->slug]]" />
<section class="nb-section" style="padding-top:10px">
    <div class="nb-wrap">
        <span class="nb-eyebrow">Category</span>
        <h1>{{ $category->name }}</h1>
        <p class="nb-lead">{{ $category->description }}</p>
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin:20px 0 30px">
            @foreach($siblings as $s)<a class="nb-tag {{ $s->id===$category->id?'':'nb-tag-gray' }}" href="{{ route('category.show',$s->slug) }}">{{ $s->name }}</a>@endforeach
        </div>
        <div class="nb-list">
            @forelse($articles as $article)
            <div class="nb-list-item"><h3><a href="{{ route('articles.show',$article->slug) }}">{{ $article->title }}</a></h3><p>{{ \Illuminate\Support\Str::limit($article->summary,220) }}</p></div>
            @empty <p class="nb-muted">No published guides in this category yet.</p> @endforelse
        </div>
        <div class="nb-pagination">{{ $articles->links('pagination::default') }}</div>
    </div>
</section>
@endsection
