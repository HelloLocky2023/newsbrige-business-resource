{{-- Article card --}}
@if(isset($article))
<div class="nb-card">
    <div style="margin-bottom:12px">
        <span class="nb-tag">{{ ucwords(str_replace('-', ' ', $article->module ?? 'guide')) }}</span>
    </div>
    <h3><a href="{{ $article->content_type === 'case_study' ? route('case-studies.show', $article->slug) : route('articles.show', $article->slug) }}">{{ $article->title }}</a></h3>
    <p>{{ \Illuminate\Support\Str::limit($article->summary, 160) }}</p>
    <div class="nb-card-meta">
        <span>{{ optional($article->published_at)->format('M j, Y') }}</span>
        <a class="nb-arrow" href="{{ $article->content_type === 'case_study' ? route('case-studies.show', $article->slug) : route('articles.show', $article->slug) }}">Read guide &rarr;</a>
    </div>
</div>
@elseif(isset($template))
<div class="nb-card">
    <div style="margin-bottom:12px"><span class="nb-tag nb-tag-amber">Free Template</span></div>
    <h3><a href="{{ route('templates.show', $template->slug) }}">{{ $template->title }}</a></h3>
    <p>{{ \Illuminate\Support\Str::limit($template->summary, 160) }}</p>
    <div class="nb-card-meta"><a class="nb-arrow" href="{{ route('templates.show', $template->slug) }}">View &amp; download &rarr;</a></div>
</div>
@elseif(isset($tool))
<div class="nb-card">
    <div style="margin-bottom:12px"><span class="nb-tag nb-tag-gray">Tool</span></div>
    <h3><a href="{{ route('tools.show', $tool->slug) }}">{{ $tool->title }}</a></h3>
    <p>{{ \Illuminate\Support\Str::limit($tool->summary ?: $tool->positioning, 160) }}</p>
    <div class="nb-card-meta"><a class="nb-arrow" href="{{ route('tools.show', $tool->slug) }}">Read review &rarr;</a></div>
</div>
@endif
