@props(['items' => []])
<nav class="nb-crumb" aria-label="Breadcrumb">
    <div class="nb-wrap">
        <a href="{{ url('/') }}">Home</a>
        @foreach($items as $item)
            <span>/</span>
            @if(!empty($item['url']) && !$loop->last)<a href="{{ $item['url'] }}">{{ $item['name'] }}</a>
            @else<span style="margin:0;color:var(--nb-ink-soft)">{{ $item['name'] }}</span>@endif
        @endforeach
    </div>
</nav>
