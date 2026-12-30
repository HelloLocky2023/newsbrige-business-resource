@extends('layouts.admin')
@section('title','Templates')
@section('content')
<div class="nb-admin-card">
    <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap"><h2 style="margin:0">Templates</h2><a class="nb-btn nb-btn-primary nb-btn-sm" href="{{ route('admin.templates.create') }}">+ New template</a></div>
    <form method="get" style="display:flex;gap:8px;margin-top:16px"><input class="nb-input" style="max-width:260px" name="q" value="{{ request('q') }}" placeholder="Search title"><select class="nb-select" style="max-width:170px" name="status"><option value="">All statuses</option>@foreach(['DRAFT','PUBLISHED','ARCHIVED'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select><button class="nb-btn nb-btn-outline nb-btn-sm" type="submit">Filter</button></form>
    <table class="nb-table" style="margin-top:16px"><thead><tr><th>ID</th><th>Title</th><th>Status</th><th>Downloads</th><th>Actions</th></tr></thead><tbody>
    @forelse($items as $item)<tr><td>{{ $item->id }}</td><td>{{ $item->title }}<div class="nb-small nb-muted">{{ $item->slug }}</div></td><td><span class="nb-badge {{ $item->status==='PUBLISHED'?'nb-badge-ok':'nb-badge-warn' }}">{{ $item->status }}</span></td><td>{{ $item->download_count }}</td>
    <td style="white-space:nowrap"><a class="nb-btn nb-btn-outline nb-btn-sm" href="{{ route('admin.templates.edit',$item) }}">Edit &amp; files</a> <a class="nb-btn nb-btn-outline nb-btn-sm" href="{{ route('templates.show',$item->slug) }}" target="_blank">View</a>
    <form style="display:inline" method="post" action="{{ route('admin.templates.destroy',$item) }}" onsubmit="return confirm('Move this template to trash?')">@csrf @method('DELETE')<button class="nb-btn nb-btn-outline nb-btn-sm" type="submit">Delete</button></form></td></tr>
    @empty<tr><td colspan="5">No templates.</td></tr>@endforelse</tbody></table>
    <div class="nb-pagination">{{ $items->links('pagination::default') }}</div>
</div>
@endsection
