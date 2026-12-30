@extends('layouts.app')
@section('seo')<x-seo :title="($tool->seo_title ?: $tool->title.' | Tool Review')" :description="($tool->seo_description ?: $tool->summary)" :canonical="route('tools.show',$tool->slug)" :breadcrumbs="[['name'=>'Tools & Resources','url'=>'/tools-resources'],['name'=>$tool->title,'url'=>'/tools-resources/'.$tool->slug]]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>'Tools & Resources','url'=>'/tools-resources'],['name'=>$tool->title,'url'=>'/tools-resources/'.$tool->slug]]" />
<section class="nb-section" style="padding-top:10px">
    <div class="nb-wrap">
        <span class="nb-eyebrow">Tool review</span>
        <h1>{{ $tool->title }}</h1>
        @if($tool->positioning)<p class="nb-lead">{{ $tool->positioning }}</p>@endif
        <p class="nb-small nb-muted">Last verified: {{ $tool->last_verified_at ? $tool->last_verified_at->format('F j, Y') : 'see official site' }}</p>
        <div class="nb-detail-grid" style="margin-top:26px">
            <div>
                <div class="nb-admin-card">
                    <div class="nb-grid nb-grid-2">
                        <div><h3>Core features</h3><div class="nb-prose">{!! nl2br(e($tool->core_features)) !!}</div></div>
                        <div><h3>Suitable users</h3><div class="nb-prose">{!! nl2br(e($tool->suitable_users)) !!}</div></div>
                        <div><h3>Main advantages</h3><div class="nb-prose">{!! nl2br(e($tool->pros)) !!}</div></div>
                        <div><h3>Limitations</h3><div class="nb-prose">{!! nl2br(e($tool->limitations)) !!}</div></div>
                    </div>
                </div>
                @if($tool->content)<div class="nb-prose" style="margin-top:26px">{!! $tool->content !!}</div>@endif
            </div>
            <aside>
                <div class="nb-side-box">
                    <h4>At a glance</h4>
                    <ul>
                        <li><strong>Pricing:</strong> {{ $tool->pricing_info ?: 'See official pricing page' }}</li>
                        <li><strong>Last verified:</strong> {{ $tool->last_verified_at ? $tool->last_verified_at->format('M j, Y') : '—' }}</li>
                        <li><strong>Category:</strong> {{ optional(\App\Models\ResourceCategory::find($tool->category_id))->name ?? 'Business software' }}</li>
                    </ul>
                    @if($tool->official_url)<a class="nb-btn nb-btn-primary nb-btn-sm" style="margin-top:14px" href="{{ route('tools.visit',$tool->slug) }}" rel="noopener nofollow">Visit official site &rarr;</a>@endif
                </div>
                <div class="nb-side-box"><h4>Related tools</h4><ul>@forelse($related as $r)<li><a href="{{ route('tools.show',$r->slug) }}">{{ \Illuminate\Support\Str::limit($r->title,70) }}</a></li>@empty<li>None yet.</li>@endforelse</ul></div>
            </aside>
        </div>
    </div>
</section>
@endsection
