@extends('layouts.admin')
@section('title',$item->exists?'Edit Category':'New Category')
@section('content')
<div class="nb-admin-card" style="max-width:760px"><h2>{{ $item->exists?'Edit':'Create' }} category</h2>
<form method="post" action="{{ $item->exists?route('admin.categories.update',$item):route('admin.categories.store') }}">@csrf @if($item->exists)@method('PUT')@endif
<div class="nb-grid nb-grid-2">
<div class="nb-field"><label class="nb-label">Name</label><input class="nb-input" name="name" maxlength="150" value="{{ old('name',$item->name) }}" required></div>
<div class="nb-field"><label class="nb-label">Slug</label><input class="nb-input" name="slug" value="{{ old('slug',$item->slug) }}" placeholder="auto-generated"></div>
<div class="nb-field"><label class="nb-label">Type</label><select class="nb-select" name="type">@foreach(['article','template','tool','case_study'] as $t)<option value="{{ $t }}" @selected(old('type',$item->type)===$t)>{{ $t }}</option>@endforeach</select></div>
<div class="nb-field"><label class="nb-label">Module</label><select class="nb-select" name="module"><option value="">— none —</option>@foreach(['start','run','grow'] as $m)<option value="{{ $m }}" @selected(old('module',$item->module)===$m)>{{ $m }}</option>@endforeach</select></div>
<div class="nb-field"><label class="nb-label">Parent</label><select class="nb-select" name="parent_id"><option value="">— none —</option>@foreach($parents as $p)<option value="{{ $p->id }}" @selected(old('parent_id',$item->parent_id)==$p->id)>{{ $p->name }}</option>@endforeach</select></div>
<div class="nb-field"><label class="nb-label">Sort order</label><input class="nb-input" type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order',$item->sort_order ?? 0) }}"></div>
</div>
<div class="nb-field"><label class="nb-label">Description</label><textarea class="nb-textarea" style="min-height:80px" name="description">{{ old('description',$item->description) }}</textarea></div>
<div class="nb-grid nb-grid-2"><div class="nb-field"><label class="nb-label">SEO title</label><input class="nb-input" name="seo_title" maxlength="255" value="{{ old('seo_title',$item->seo_title) }}"></div><div class="nb-field"><label class="nb-label">SEO description</label><input class="nb-input" name="seo_description" maxlength="500" value="{{ old('seo_description',$item->seo_description) }}"></div></div>
<div style="margin-top:18px"><button class="nb-btn nb-btn-primary">Save category</button> <a class="nb-btn nb-btn-outline" href="{{ route('admin.categories.index') }}">Back</a></div>
</form></div>
@endsection
