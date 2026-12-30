@extends('layouts.admin')
@section('title', $item->exists ? 'Edit Article' : 'New Article')
@section('content')
<div class="nb-admin-card">
    <h2>{{ $item->exists ? 'Edit' : 'Create' }} article</h2>
    <form method="post" action="{{ $item->exists ? route('admin.articles.update',$item) : route('admin.articles.store') }}">
        @csrf @if($item->exists) @method('PUT') @endif
        <div class="nb-grid nb-grid-2">
            <div class="nb-field"><label class="nb-label">Title</label><input class="nb-input" name="title" maxlength="255" value="{{ old('title',$item->title) }}" required></div>
            <div class="nb-field"><label class="nb-label">Slug (lowercase, hyphens)</label><input class="nb-input" name="slug" value="{{ old('slug',$item->slug) }}" placeholder="auto-generated"></div>
            <div class="nb-field"><label class="nb-label">Category</label><select class="nb-select" name="category_id"><option value="">— none —</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$item->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
            <div class="nb-field"><label class="nb-label">Module</label><select class="nb-select" name="module"><option value="">— none —</option>@foreach(['start'=>'Start','run'=>'Run','grow'=>'Grow','case_study'=>'Case Study'] as $k=>$v)<option value="{{ $k }}" @selected(old('module',$item->module)===$k)>{{ $v }}</option>@endforeach</select></div>
            <div class="nb-field"><label class="nb-label">Content type</label><select class="nb-select" name="content_type"><option value="article" @selected(old('content_type',$item->content_type)==='article')>Article</option><option value="case_study" @selected(old('content_type',$item->content_type)==='case_study')>Case Study</option></select></div>
            <div class="nb-field"><label class="nb-label">Status</label><select class="nb-select" name="status">@foreach(['DRAFT','PUBLISHED','ARCHIVED'] as $s)<option value="{{ $s }}" @selected(old('status',$item->status)===$s)>{{ $s }}</option>@endforeach</select></div>
        </div>
        <div class="nb-field"><label class="nb-label">Summary</label><textarea class="nb-textarea" style="min-height:80px" name="summary" maxlength="600">{{ old('summary',$item->summary) }}</textarea></div>
        <div class="nb-field"><label class="nb-label">Content (HTML)</label><textarea class="nb-textarea" style="min-height:420px;font-family:monospace;font-size:.85rem" name="content" required>{{ old('content',$item->content) }}</textarea></div>
        <div class="nb-grid nb-grid-2">
            <div class="nb-field"><label class="nb-label">SEO title</label><input class="nb-input" name="seo_title" maxlength="255" value="{{ old('seo_title',$item->seo_title) }}"></div>
            <div class="nb-field"><label class="nb-label">SEO description</label><input class="nb-input" name="seo_description" maxlength="500" value="{{ old('seo_description',$item->seo_description) }}"></div>
        </div>
        <label class="nb-small"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$item->is_featured))> Featured on homepage</label>
        <div style="margin-top:20px"><button class="nb-btn nb-btn-primary" type="submit">Save article</button> <a class="nb-btn nb-btn-outline" href="{{ route('admin.articles.index') }}">Back</a></div>
    </form>
</div>
@endsection
