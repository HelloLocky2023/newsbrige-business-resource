@extends('layouts.admin')
@section('title',$item->exists?'Edit Tool':'New Tool')
@section('content')
<div class="nb-admin-card"><h2>{{ $item->exists?'Edit':'Create' }} tool resource</h2>
<form method="post" action="{{ $item->exists?route('admin.resources.update',$item):route('admin.resources.store') }}">@csrf @if($item->exists)@method('PUT')@endif
<div class="nb-grid nb-grid-2">
<div class="nb-field"><label class="nb-label">Tool name</label><input class="nb-input" name="title" maxlength="255" value="{{ old('title',$item->title) }}" required></div>
<div class="nb-field"><label class="nb-label">Slug</label><input class="nb-input" name="slug" value="{{ old('slug',$item->slug) }}" placeholder="auto-generated"></div>
<div class="nb-field"><label class="nb-label">Category</label><select class="nb-select" name="category_id"><option value="">— none —</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$item->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
<div class="nb-field"><label class="nb-label">Status</label><select class="nb-select" name="status">@foreach(['DRAFT','PUBLISHED','ARCHIVED'] as $s)<option value="{{ $s }}" @selected(old('status',$item->status)===$s)>{{ $s }}</option>@endforeach</select></div>
<div class="nb-field"><label class="nb-label">Official URL</label><input class="nb-input" name="official_url" maxlength="500" value="{{ old('official_url',$item->official_url) }}"></div>
<div class="nb-field"><label class="nb-label">Last verified date</label><input class="nb-input" type="date" name="last_verified_at" value="{{ old('last_verified_at',$item->last_verified_at?->toDateString()) }}"></div>
</div>
<div class="nb-field"><label class="nb-label">Positioning</label><input class="nb-input" name="positioning" maxlength="500" value="{{ old('positioning',$item->positioning) }}"></div>
<div class="nb-field"><label class="nb-label">Summary</label><textarea class="nb-textarea" style="min-height:70px" name="summary" maxlength="600">{{ old('summary',$item->summary) }}</textarea></div>
<div class="nb-grid nb-grid-2">
@foreach(['core_features'=>'Core features','suitable_users'=>'Suitable users','pros'=>'Main advantages','limitations'=>'Limitations','pricing_info'=>'Pricing information'] as $field=>$label)
<div class="nb-field"><label class="nb-label">{{ $label }}</label><textarea class="nb-textarea" style="min-height:110px" name="{{ $field }}">{{ old($field,$item->$field) }}</textarea></div>
@endforeach
</div>
<div class="nb-field"><label class="nb-label">Additional review (HTML, optional)</label><textarea class="nb-textarea" name="content">{{ old('content',$item->content) }}</textarea></div>
<div class="nb-grid nb-grid-2"><div class="nb-field"><label class="nb-label">SEO title</label><input class="nb-input" name="seo_title" maxlength="255" value="{{ old('seo_title',$item->seo_title) }}"></div><div class="nb-field"><label class="nb-label">SEO description</label><input class="nb-input" name="seo_description" maxlength="500" value="{{ old('seo_description',$item->seo_description) }}"></div></div>
<div style="margin-top:18px"><button class="nb-btn nb-btn-primary">Save tool</button> <a class="nb-btn nb-btn-outline" href="{{ route('admin.resources.index') }}">Back</a></div>
</form></div>
@endsection
