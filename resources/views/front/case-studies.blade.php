@extends('layouts.app')
@section('seo')<x-seo title="Business Case Studies | Newsbrige" description="Analysis of documented, publicly verifiable approaches used by real companies, with sources and practical takeaways for small businesses." :canonical="route('case-studies.index')" :breadcrumbs="[['name'=>'Case Studies','url'=>'/case-studies']]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>'Case Studies','url'=>'/case-studies']]" />
<section class="nb-section" style="padding-top:10px">
    <div class="nb-wrap">
        <span class="nb-eyebrow">Case Studies</span>
        <h1>Documented Approaches, Examined</h1>
        <p class="nb-lead">These analyses describe practices that companies have documented publicly. We cite sources, avoid inventing figures, and focus on what a small business can actually apply.</p>
        <div class="nb-grid nb-grid-3" style="margin-top:30px">@forelse($items as $article) @include('partials.cards',['article'=>$article]) @empty <p class="nb-muted">No case studies published yet.</p> @endforelse</div>
        <div class="nb-pagination">{{ $items->links('pagination::default') }}</div>
    </div>
</section>
@endsection
