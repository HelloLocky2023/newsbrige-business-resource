@extends('layouts.admin')
@section('title','Message')
@section('content')
<div class="nb-admin-card"><div style="display:flex;justify-content:space-between;gap:12px"><h2>Message #{{ $message->id }}</h2><a class="nb-btn nb-btn-outline nb-btn-sm" href="{{ route('admin.messages.index') }}">Back</a></div>
<table class="nb-table"><tbody>
<tr><th style="width:160px">Name</th><td>{{ $message->name }}</td></tr>
<tr><th>Email</th><td>{{ $message->email }}</td></tr>
<tr><th>Subject</th><td>{{ $message->subject }}</td></tr>
<tr><th>Status</th><td><span class="nb-badge">{{ $message->status }}</span></td></tr>
<tr><th>Received</th><td>{{ $message->created_at->format('F j, Y H:i') }}</td></tr>
<tr><th>IP</th><td>{{ $message->ip ?: '—' }}</td></tr>
<tr><th>User agent</th><td class="nb-small">{{ $message->user_agent ?: '—' }}</td></tr>
<tr><th>Message</th><td style="white-space:pre-wrap">{{ $message->message }}</td></tr>
</tbody></table>
<form method="post" action="{{ route('admin.messages.status',$message) }}" style="margin-top:18px;display:flex;gap:10px;align-items:center">@csrf<select class="nb-select" style="max-width:200px" name="status">@foreach(['UNREAD','READ','REPLIED','CLOSED'] as $s)<option value="{{ $s }}" @selected($message->status===$s)>{{ $s }}</option>@endforeach</select><button class="nb-btn nb-btn-primary nb-btn-sm">Update status</button></form>
</div>
@endsection
