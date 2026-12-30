@extends('layouts.admin')
@section('title','Categories')
@section('content')
<div class="nb-admin-card"><div style="display:flex;justify-content:space-between;gap:12px"><h2 style="margin:0">Categories</h2><a class="nb-btn nb-btn-primary nb-btn-sm" href="{{ route('admin.categories.create') }}">+ New category</a></div>
<table class="nb-table" style="margin-top:16px"><thead><tr><th>ID</th><th>Name</th><th>Slug</th><th>Type</th><th>Module</th><th>Order</th><th>Actions</th></tr></thead><tbody>
@forelse($items as $c)<tr><td>{{ $c->id }}</td><td>{{ $c->name }}</td><td>{{ $c->slug }}</td><td>{{ $c->type }}</td><td>{{ $c->module ?: '—' }}</td><td>{{ $c->sort_order }}</td><td style="white-space:nowrap"><a class="nb-btn nb-btn-outline nb-btn-sm" href="{{ route('admin.categories.edit',$c) }}">Edit</a><form style="display:inline" method="post" action="{{ route('admin.categories.destroy',$c) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button class="nb-btn nb-btn-outline nb-btn-sm">Delete</button></form></td></tr>
@empty<tr><td colspan="7">No categories.</td></tr>@endforelse</tbody></table></div>
@endsection
