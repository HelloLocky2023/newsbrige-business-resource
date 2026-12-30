@extends('layouts.admin')
@section('title','Preview')
@section('content')
<div class="nb-admin-card">
    <div style="display:flex;justify-content:space-between;gap:12px"><h2>Preview (admin only)</h2><a class="nb-btn nb-btn-outline nb-btn-sm" href="{{ route('admin.articles.edit',$article) }}">Edit</a></div>
    <p class="nb-small nb-muted">Status: {{ $article->status }} · Type: {{ $article->content_type }}</p>
    <h1 style="font-size:2rem">{{ $article->title }}</h1>
    <p class="nb-lead">{{ $article->summary }}</p>
    <div class="nb-prose">{!! $article->content !!}</div>
</div>
@endsection
