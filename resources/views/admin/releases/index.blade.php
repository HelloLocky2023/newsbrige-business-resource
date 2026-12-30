@extends('layouts.admin')
@section('title','Version Updates')
@section('content')
<div class="nb-admin-card"><h2>Version updates</h2><p class="nb-small nb-muted">The dashboard shows the latest 5 entries.</p>
<table class="nb-table"><thead><tr><th>Version</th><th>Date</th><th>Title</th><th>Details</th><th></th></tr></thead><tbody>
@forelse($items as $r)<tr><td><strong>{{ $r->version }}</strong></td><td>{{ $r->released_at->format('M j, Y') }}</td><td>{{ $r->title }}</td><td class="nb-small">{{ \Illuminate\Support\Str::limit($r->content,100) }}</td><td><form method="post" action="{{ route('admin.releases.destroy',$r) }}" onsubmit="return confirm('Delete this release note?')">@csrf @method('DELETE')<button class="nb-btn nb-btn-outline nb-btn-sm">Delete</button></form></td></tr>
@empty<tr><td colspan="5">No release notes.</td></tr>@endforelse</tbody></table></div>
<div class="nb-admin-card"><h3>Add release note</h3>
<form method="post" action="{{ route('admin.releases.store') }}">@csrf<div class="nb-grid nb-grid-2">
<div class="nb-field"><label class="nb-label">Version</label><input class="nb-input" name="version" maxlength="40" required placeholder="v1.0.0"></div>
<div class="nb-field"><label class="nb-label">Release date</label><input class="nb-input" type="date" name="released_at" value="{{ date('Y-m-d') }}" required></div></div>
<div class="nb-field"><label class="nb-label">Title</label><input class="nb-input" name="title" maxlength="255" required></div>
<div class="nb-field"><label class="nb-label">What changed</label><textarea class="nb-textarea" style="min-height:90px" name="content" maxlength="2000"></textarea></div>
<button class="nb-btn nb-btn-primary">Add note</button></form></div>
@endsection
