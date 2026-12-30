@extends('layouts.app')
@section('seo')<x-seo :title="($template->seo_title ?: $template->title.' | Free Template')" :description="($template->seo_description ?: $template->summary)" :canonical="route('templates.show',$template->slug)" :breadcrumbs="[['name'=>'Templates','url'=>'/templates'],['name'=>$template->title,'url'=>'/templates/'.$template->slug]]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>'Templates','url'=>'/templates'],['name'=>$template->title,'url'=>'/templates/'.$template->slug]]" />
<section class="nb-section" style="padding-top:10px">
    <div class="nb-wrap">
        <span class="nb-eyebrow">Free template</span>
        <h1>{{ $template->title }}</h1>
        <p class="nb-lead">{{ $template->summary }}</p>
        <div class="nb-detail-grid" style="margin-top:30px">
            <div>
                <div class="nb-prose">{!! $template->content !!}</div>
                <div class="nb-admin-card" style="margin-top:26px">
                    <h3>Download files</h3>
                    @forelse($files as $f)
                    <div style="display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid var(--nb-line-soft)">
                        <span class="nb-tag nb-tag-amber">{{ $f->file_type }}</span>
                        <div style="flex:1"><strong>{{ $f->file_name }}</strong><div class="nb-small nb-muted">{{ number_format($f->file_size/1024,1) }} KB · {{ $f->download_count }} downloads</div></div>
                        <a class="nb-btn nb-btn-primary nb-btn-sm" href="{{ route('templates.download',[$template->slug,$f->id]) }}">Download</a>
                    </div>
                    @empty <p class="nb-muted">Files are being prepared.</p> @endforelse
                </div>
            </div>
            <aside>
                <div class="nb-side-box"><h4>Related templates</h4><ul>@forelse($related as $r)<li><a href="{{ route('templates.show',$r->slug) }}">{{ \Illuminate\Support\Str::limit($r->title,70) }}</a></li>@empty<li>None yet.</li>@endforelse</ul></div>
                <div class="nb-side-box"><h4>Using this template</h4><p class="nb-small nb-muted" style="margin:0">Files are provided as-is for general business use. Review them against your own legal, tax and operational requirements before relying on them.</p></div>
            </aside>
        </div>
    </div>
</section>
@endsection
