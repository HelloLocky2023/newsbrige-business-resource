@extends('layouts.app')
@section('seo')<x-seo :title="'Page Not Found | '.($settings['brand_name'] ?? 'Newsbrige')" :description="'The page you requested could not be found.'" :canonical="url('/404')" />@endsection
@section('content')
<div class="nb-wrap" style="padding:90px 0;text-align:center">
    <span class="nb-eyebrow">404</span>
    <h1>That page isn't here</h1>
    <p class="nb-lead" style="margin:0 auto 26px">The link may be out of date. Try searching, or start from one of the main sections below.</p>
    <form class="nb-search-form" style="max-width:520px;margin:0 auto 30px" action="{{ route('search') }}" method="get">
        <input class="nb-input" type="search" name="q" maxlength="100" placeholder="Search resources...">
        <button class="nb-btn nb-btn-primary" type="submit">Search</button>
    </form>
    <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
        <a class="nb-btn nb-btn-outline" href="{{ url('/') }}">Home</a>
        <a class="nb-btn nb-btn-outline" href="{{ route('module.start') }}">Start a Business</a>
        <a class="nb-btn nb-btn-outline" href="{{ route('templates.index') }}">Templates</a>
        <a class="nb-btn nb-btn-outline" href="{{ route('tools.index') }}">Tools &amp; Resources</a>
    </div>
</div>
@endsection
