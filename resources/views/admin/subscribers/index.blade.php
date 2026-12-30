@extends('layouts.admin')
@section('title','Subscribers')
@section('content')
<div class="nb-admin-card"><h2>Newsletter subscribers</h2>
<table class="nb-table"><thead><tr><th>ID</th><th>Email</th><th>Status</th><th>Subscribed</th></tr></thead><tbody>
@forelse($items as $s)<tr><td>{{ $s->id }}</td><td>{{ $s->email }}</td><td><span class="nb-badge nb-badge-ok">{{ $s->status }}</span></td><td>{{ optional($s->subscribed_at)->format('M j, Y H:i') }}</td></tr>
@empty<tr><td colspan="4">No subscribers yet.</td></tr>@endforelse</tbody></table>
<div class="nb-pagination">{{ $items->links('pagination::default') }}</div></div>
@endsection
