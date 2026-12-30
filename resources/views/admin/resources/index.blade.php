@extends('layouts.admin')
@section('title','Tools')
@section('content')
<div class="nb-admin-card"><div style="display:flex;justify-content:space-between;gap:12px"><h2 style="margin:0">Tools &amp; Resources</h2><a class="nb-btn nb-btn-primary nb-btn-sm" href="{{ route('admin.resources.create') }}">+ New tool</a></div>
<form method="get" style="display:flex;gap:8px;margin-top:16px"><input class="nb-input" style="max-width:260px" name="q" value="{{ request('q') }}" placeholder="Search title"><select class="nb-select" style="max-width:170px" name="status"><option value="">All statuses</option>@foreach(['DRAFT','PUBLISHED','ARCHIVED'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select><button class="nb-btn nb-btn-outline nb-btn-sm">Filter</button></form>
<table class="nb-table" style="margin-top:16px"><thead><tr><th>ID</th><th>Title</th><th>Status</th><th>Verified</th><th>Actions</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $item->id }}</td><td>{{ $item->title }}<div class="nb-small nb-muted">{{ $item->slug }}</div></td><td><span class="nb-badge {{ $item->status==='PUBLISHED'?'nb-badge-ok':'nb-badge-warn' }}">{{ $item->status }}</span></td><td>{{ $item->last_verified_at?->format('M j, Y') ?? '—' }}</td>
<td style="white-space:nowrap"><a class="nb-btn nb-btn-outline nb-btn-sm" href="{{ route('admin.resources.edit',$item) }}">Edit</a><form style="display:inline" method="post" action="{{ route('admin.resources.destroy',$item) }}" onsubmit="return confirm('Move to trash?')">@csrf @method('DELETE')<button class="nb-btn nb-btn-outline nb-btn-sm">Delete</button></form></td></tr>
@empty<tr><td colspan="5">No tools.</td></tr>@endforelse</tbody></table>
<div class="nb-pagination">{{ $items->links('pagination::default') }}</div></div>
@endsection
