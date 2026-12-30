@extends('layouts.admin')
@section('title','Operation Log')
@section('content')
<div class="nb-admin-card"><h2>Admin operation log</h2>
<table class="nb-table"><thead><tr><th>ID</th><th>Admin ID</th><th>Action</th><th>IP</th><th>Time</th></tr></thead><tbody>
@forelse($items as $l)<tr><td>{{ $l->id }}</td><td>{{ $l->admin_user_id ?? '—' }}</td><td>{{ $l->action }}</td><td>{{ $l->ip ?: '—' }}</td><td>{{ $l->created_at->format('M j, Y H:i:s') }}</td></tr>
@empty<tr><td colspan="5">No operations logged yet.</td></tr>@endforelse</tbody></table>
<div class="nb-pagination">{{ $items->links('pagination::default') }}</div></div>
@endsection
