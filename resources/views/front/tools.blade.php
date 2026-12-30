@extends('layouts.app')
@section('seo')<x-seo title="Business Tools & Resources | Newsbrige" description="Grounded introductions to business software, accounting, SEO and automation tools: core features, suitable users, advantages, limits and official links." :canonical="route('tools.index')" :breadcrumbs="[['name'=>'Tools & Resources','url'=>'/tools-resources']]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>'Tools & Resources','url'=>'/tools-resources']]" />
<section class="nb-section" style="padding-top:10px">
    <div class="nb-wrap">
        <span class="nb-eyebrow">Tools &amp; Resources</span>
        <h1>Business Tools Worth Evaluating</h1>
        <p class="nb-lead">Each entry describes positioning, core features, who it suits, advantages, limitations and the official link. Pricing is stated only where the vendor publishes it clearly; otherwise we point to the official pricing page.</p>
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin:20px 0 30px">@foreach($categories as $c)<span class="nb-tag nb-tag-gray">{{ $c->name }}</span>@endforeach</div>
        <div class="nb-grid nb-grid-3">@forelse($items as $tool) @include('partials.cards',['tool'=>$tool]) @empty <p class="nb-muted">No tool reviews published yet.</p> @endforelse</div>
        <div class="nb-pagination">{{ $items->links('pagination::default') }}</div>
    </div>
</section>
@endsection
