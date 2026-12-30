@extends('layouts.admin')
@section('title','Messages')
@section('content')
<div class="nb-admin-card"><h2>Contact messages</h2>
<p class="nb-small nb-muted">UNREAD {{ $counts['UNREAD'] }} · READ {{ $counts['READ'] }} · REPLIED {{ $counts['REPLIED'] }} · CLOSED {{ $counts['CLOSED'] }}</p>
<form method="get" style="display:flex;gap:8px;margin-top:14px;flex-wrap:wrap"><input class="nb-input" style="max-width:260px" name="q" value="{{ request('q') }}" placeholder="Search name, email, subject, message"><select class="nb-select" style="max-width:170px" name="status"><option value="">All statuses</option>@foreach(['UNREAD','READ','REPLIED','CLOSED'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select><button class="nb-btn nb-btn-outline nb-btn-sm">Filter</button></form>
<table class="nb-table" style="margin-top:16px"><thead><tr><th>ID</th><th>From</th><th>Subject</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
@forelse($items as $m)<tr><td>{{ $m->id }}</td><td>{{ $m->name }}<div class="nb-small nb-muted">{{ $m->email }}</div></td><td>{{ \Illuminate\Support\Str::limit($m->subject,60) }}</td><td><span class="nb-badge {{ $m->status==='UNREAD'?'nb-badge-err':($m->status==='REPLIED'?'nb-badge-ok':'') }}">{{ $m->status }}</span></td><td>{{ $m->created_at->format('M j, Y H:i') }}</td>
<td style="white-space:nowrap"><a class="nb-btn nb-btn-outline nb-btn-sm" href="{{ route('admin.messages.show',$m) }}">View</a>
<form style="display:inline" method="post" action="{{ route('admin.messages.status',$m) }}">@csrf<select class="nb-select" style="width:auto;display:inline-block;padding:6px" name="status" onchange="this.form.submit()">@foreach(['UNREAD','READ','REPLIED','CLOSED'] as $s)<option value="{{ $s }}" @selected($m->status===$s)>{{ $s }}</option>@endforeach</select></form>
<form style="display:inline" method="post" action="{{ route('admin.messages.destroy',$m) }}" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')<button class="nb-btn nb-btn-outline nb-btn-sm">Delete</button></form></td></tr>
@empty<tr><td colspan="6">No messages.</td></tr>@endforelse</tbody></table>
<div class="nb-pagination">{{ $items->links('pagination::default') }}</div></div>
@endsection
