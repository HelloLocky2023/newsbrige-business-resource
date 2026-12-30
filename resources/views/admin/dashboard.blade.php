@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<h1 style="font-size:1.6rem;margin-bottom:20px">Dashboard</h1>
<div class="nb-stat-grid">
    <div class="nb-stat"><span>Articles</span><strong>{{ $stats['articles'] }}</strong></div>
    <div class="nb-stat"><span>Published</span><strong>{{ $stats['published'] }}</strong></div>
    <div class="nb-stat"><span>Drafts</span><strong>{{ $stats['drafts'] }}</strong></div>
    <div class="nb-stat"><span>Templates</span><strong>{{ $stats['templates'] }}</strong></div>
    <div class="nb-stat"><span>Tool resources</span><strong>{{ $stats['resources'] }}</strong></div>
    <div class="nb-stat"><span>Contact messages</span><strong>{{ $stats['messages'] }}</strong></div>
    <div class="nb-stat"><span>Unread messages</span><strong>{{ $stats['unread'] }}</strong></div>
    <div class="nb-stat"><span>Admin accounts</span><strong>{{ $stats['admins'] }}</strong></div>
</div>
<div class="nb-grid nb-grid-2" style="margin-top:22px">
    <div class="nb-admin-card"><h2>Recently created content</h2>
        <table class="nb-table"><thead><tr><th>Title</th><th>Status</th><th>Created</th></tr></thead><tbody>
        @forelse($recent as $r)<tr><td>{{ \Illuminate\Support\Str::limit($r->title,60) }}</td><td><span class="nb-badge {{ $r->status==='PUBLISHED'?'nb-badge-ok':'nb-badge-warn' }}">{{ $r->status }}</span></td><td>{{ $r->created_at->format('M j, Y') }}</td></tr>@empty<tr><td colspan="3">No content yet.</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="nb-admin-card"><h2>Version updates (latest 5)</h2>
        <table class="nb-table"><thead><tr><th>Version</th><th>Date</th><th>What changed</th></tr></thead><tbody>
        @forelse($releases as $rel)<tr><td><strong>{{ $rel->version }}</strong></td><td>{{ $rel->released_at->format('M j, Y') }}</td><td>{{ $rel->title }}</td></tr>@empty<tr><td colspan="3">No release notes.</td></tr>@endforelse
        </tbody></table>
    </div>
</div>
@endsection
