@extends('layouts.admin')
@section('title','Site Config')
@section('content')
<div class="nb-admin-card"><h2>Website configuration</h2>
<p class="nb-small nb-muted">Brand name is Newsbrige by default. These fields control the display text, SEO defaults and optional Google integration. Leave GA4 / Search Console fields empty if not configured.</p>
<form method="post" action="{{ route('admin.configs.update') }}">@csrf
<div class="nb-grid nb-grid-2">
@foreach($keys as $key=>$group)
<div class="nb-field"><label class="nb-label">{{ \Illuminate\Support\Str::headline($key) }} <span class="nb-small nb-muted">({{ $group }})</span></label>
@if(in_array($key,['website_description','social_links']))
<textarea class="nb-textarea" style="min-height:70px" name="{{ $key }}" maxlength="1000">{{ old($key,$values[$key] ?? '') }}</textarea>
@else<input class="nb-input" name="{{ $key }}" maxlength="1000" value="{{ old($key,$values[$key] ?? '') }}">@endif</div>
@endforeach
</div>
<button class="nb-btn nb-btn-primary">Save configuration</button></form></div>
@endsection
