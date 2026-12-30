@extends('layouts.admin')
@section('title','Articles')
@section('content')
<div class="nb-admin-card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap"><h2 style="margin:0">Articles &amp; Case Studies</h2><a class="nb-btn nb-btn-primary nb-btn-sm" href="{{ route('admin.articles.create') }}">+ New article</a></div>
    <form method="get" style="display:flex;gap:8px;margin-top:18px;flex-wrap:wrap">
        <input class="nb-input" style="max-width:260px" name="q" value="{{ request('q') }}" placeholder="Search title or slug">
        <select class="nb-select" style="max-width:170px" name="status"><option value="">All statuses</option>@foreach(['DRAFT','PUBLISHED','ARCHIVED'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select>
        <select class="nb-select" style="max-width:210px" name="category_id"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>@endforeach</select>
        <button class="nb-btn nb-btn-outline nb-btn-sm" type="submit">Filter</button>
    </form>
    <table class="nb-table" style="margin-top:18px"><thead><tr><th>ID</th><th>Title</th><th>Type</th><th>Status</th><th>Published</th><th>Actions</th></tr></thead><tbody>
    @forelse($items as $item)<tr>
        <td>{{ $item->id }}</td><td>{{ \Illuminate\Support\Str::limit($item->title,60) }}<div class="nb-small nb-muted">{{ $item->slug }}</div></td>
        <td>{{ $item->content_type }}</td><td><span class="nb-badge {{ $item->status==='PUBLISHED'?'nb-badge-ok':($item->status==='DRAFT'?'nb-badge-warn':'') }}">{{ $item->status }}</span></td>
        <td>{{ optional($item->published_at)->format('M j, Y') ?? '—' }}</td>
        <td style="white-space:nowrap">
            <a class="nb-btn nb-btn-outline nb-btn-sm" href="{{ route('admin.articles.preview',$item) }}">Preview</a>
            <a class="nb-btn nb-btn-outline nb-btn-sm" href="{{ route('admin.articles.edit',$item) }}">Edit</a>
            <form style="display:inline" method="post" action="{{ route('admin.articles.status',$item) }}">@csrf<input type="hidden" name="status" value="{{ $item->status==='PUBLISHED'?'DRAFT':'PUBLISHED' }}"><button class="nb-btn nb-btn-outline nb-btn-sm" type="submit">{{ $item->status==='PUBLISHED'?'Unpublish':'Publish' }}</button></form>
            <form style="display:inline" method="post" action="{{ route('admin.articles.destroy',$item) }}" onsubmit="return confirm('Move this item to trash?')">@csrf @method('DELETE')<button class="nb-btn nb-btn-outline nb-btn-sm" type="submit">Delete</button></form>
        </td></tr>
    @empty<tr><td colspan="6">No articles found.</td></tr>@endforelse
    </tbody></table>
    <div class="nb-pagination">{{ $items->links('pagination::default') }}</div>
</div>
@endsection
