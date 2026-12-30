@extends('layouts.app')
@section('seo')<x-seo title="Free Business Templates | Newsbrige" description="Original, editable business plan, budget, cash flow, marketing and operations templates you can view online and download for free." :canonical="route('templates.index')" :breadcrumbs="[['name'=>'Templates','url'=>'/templates']]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>'Templates','url'=>'/templates']]" />
<section class="nb-section" style="padding-top:10px">
    <div class="nb-wrap">
        <span class="nb-eyebrow">Downloadable &amp; editable</span>
        <h1>Business Templates</h1>
        <p class="nb-lead">Original documents created for Newsbrige. Each template is described on its own page and available in editable formats — no signup required.</p>
        <div class="nb-grid nb-grid-3" style="margin-top:32px">
            @forelse($items as $template) @include('partials.cards',['template'=>$template]) @empty <p class="nb-muted">No templates published yet.</p> @endforelse
        </div>
        <div class="nb-pagination">{{ $items->links('pagination::default') }}</div>
    </div>
</section>
@endsection
