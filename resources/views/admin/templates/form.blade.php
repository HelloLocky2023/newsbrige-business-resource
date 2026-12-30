@extends('layouts.admin')
@section('title',$item->exists?'Edit Template':'New Template')
@section('content')
<div class="nb-admin-card"><h2>{{ $item->exists?'Edit':'Create' }} template</h2>
<form method="post" action="{{ $item->exists?route('admin.templates.update',$item):route('admin.templates.store') }}">@csrf @if($item->exists)@method('PUT')@endif
<div class="nb-grid nb-grid-2">
    <div class="nb-field"><label class="nb-label">Title</label><input class="nb-input" name="title" maxlength="255" value="{{ old('title',$item->title) }}" required></div>
    <div class="nb-field"><label class="nb-label">Slug</label><input class="nb-input" name="slug" value="{{ old('slug',$item->slug) }}" placeholder="auto-generated"></div>
    <div class="nb-field"><label class="nb-label">Category</label><select class="nb-select" name="category_id"><option value="">— none —</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$item->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="nb-field"><label class="nb-label">Status</label><select class="nb-select" name="status">@foreach(['DRAFT','PUBLISHED','ARCHIVED'] as $s)<option value="{{ $s }}" @selected(old('status',$item->status)===$s)>{{ $s }}</option>@endforeach</select></div>
</div>
<div class="nb-field"><label class="nb-label">Summary</label><textarea class="nb-textarea" style="min-height:80px" name="summary" maxlength="600">{{ old('summary',$item->summary) }}</textarea></div>
<div class="nb-field"><label class="nb-label">Description / how to use (HTML)</label><textarea class="nb-textarea" style="min-height:260px" name="content">{{ old('content',$item->content) }}</textarea></div>
<div class="nb-grid nb-grid-2"><div class="nb-field"><label class="nb-label">SEO title</label><input class="nb-input" name="seo_title" maxlength="255" value="{{ old('seo_title',$item->seo_title) }}"></div><div class="nb-field"><label class="nb-label">SEO description</label><input class="nb-input" name="seo_description" maxlength="500" value="{{ old('seo_description',$item->seo_description) }}"></div></div>
<label class="nb-small"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$item->is_featured))> Featured on homepage</label>
<div style="margin-top:18px"><button class="nb-btn nb-btn-primary" type="submit">Save template</button> <a class="nb-btn nb-btn-outline" href="{{ route('admin.templates.index') }}">Back</a></div>
</form></div>
@if($item->exists)
<div class="nb-admin-card"><h2>Files</h2>
<table class="nb-table"><thead><tr><th>Name</th><th>Type</th><th>Size</th><th>Downloads</th><th></th></tr></thead><tbody>
@forelse($files as $f)<tr><td>{{ $f->file_name }}</td><td>{{ $f->file_type }}</td><td>{{ number_format($f->file_size/1024,1) }} KB</td><td>{{ $f->download_count }}</td><td><form method="post" action="{{ route('admin.templates.files.delete',[$item,$f]) }}" onsubmit="return confirm('Remove this file record?')">@csrf @method('DELETE')<button class="nb-btn nb-btn-outline nb-btn-sm" type="submit">Remove</button></form></td></tr>
@empty<tr><td colspan="5">No files uploaded.</td></tr>@endforelse</tbody></table>
<form method="post" action="{{ route('admin.templates.files.upload',$item) }}" enctype="multipart/form-data" style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap;align-items:center">@csrf
<input type="file" name="file" required accept=".docx,.xlsx,.pdf,.csv,.txt">
<input class="nb-input" style="max-width:260px" name="file_name" placeholder="Display name (optional)">
<button class="nb-btn nb-btn-primary nb-btn-sm" type="submit">Upload file</button></form>
<p class="nb-small nb-muted" style="margin-top:10px">Allowed: DOCX, XLSX, PDF, CSV, TXT · max 10 MB. Files are stored under storage/app/public/templates and served through a controlled download route.</p>
</div>
@endif
@endsection
