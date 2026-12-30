@extends('layouts.admin')
@section('title','AI Assist')
@section('content')
<div class="nb-admin-card"><h2>AI content assist</h2>
<p class="nb-small nb-muted">Status: {{ $enabled ? 'Configured' : 'Not configured on this server' }}. Requests are sent server-side with the API key held in <code>.env</code>; the browser never sees the key. Suggestions are drafts only — nothing is auto-published. If the service is unavailable, the site is unaffected.</p>
@if(!$enabled)<div class="nb-alert nb-alert-err">AI assist is disabled. Set AI_ENABLED, AI_BASE_URL, AI_API_KEY and AI_MODEL in the server .env to enable it.</div>@endif
<div class="nb-field"><label class="nb-label">Content title (optional)</label><input class="nb-input" id="ai-title"></div>
<div class="nb-field"><label class="nb-label">Draft text to review</label><textarea class="nb-textarea" id="ai-text" style="min-height:220px" placeholder="Paste a draft here..."></textarea></div>
<div style="display:flex;gap:8px;flex-wrap:wrap">
@foreach(['polish'=>'Polish','quality'=>'Quality check','seo'=>'SEO metadata','summary'=>'Summary','category'=>'Category suggestion'] as $k=>$label)
<button class="nb-btn nb-btn-outline nb-btn-sm" type="button" onclick="aiRun('{{ $k }}')">{{ $label }}</button>@endforeach
</div>
<div id="ai-result" class="nb-admin-card" style="margin-top:18px;display:none;white-space:pre-wrap"></div>
</div>
<script>
async function aiRun(action) {
    const out = document.getElementById('ai-result');
    out.style.display = 'block'; out.textContent = 'Working...';
    try {
        const res = await fetch('/admin/ai/' + action, {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json'},
            body: JSON.stringify({title: document.getElementById('ai-title').value, text: document.getElementById('ai-text').value})
        });
        const data = await res.json();
        out.textContent = data.ok ? data.suggestion : (data.message || 'No suggestion available.');
    } catch (e) { out.textContent = 'Request failed. The site is unaffected.'; }
}
</script>
@endsection
