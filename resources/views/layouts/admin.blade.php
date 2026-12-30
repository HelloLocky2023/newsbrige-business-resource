<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin') · Newsbrige Admin</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="nb-admin">
<div class="nb-admin-top"><div class="nb-wrap">
    <a class="nb-logo" href="{{ route('admin.dashboard') }}"><span class="nb-logo-mark">N</span>Newsbrige Admin</a>
    <a href="{{ url('/') }}" target="_blank" rel="noopener">View site ↗</a>
    <span class="spacer"></span>
    <span class="nb-small">{{ auth('admin')->user()->name ?? '' }}</span>
    <a href="{{ route('admin.password') }}">Password</a>
    <form action="{{ route('admin.logout') }}" method="post" style="display:inline">@csrf<button class="nb-btn nb-btn-outline nb-btn-sm" type="submit">Sign out</button></form>
</div></div>
<div class="nb-wrap nb-admin-shell">
    <nav class="nb-admin-nav">
        <div class="group">Overview</div>
        <a class="{{ request()->routeIs('admin.dashboard')?'active':'' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <div class="group">Content</div>
        <a class="{{ request()->routeIs('articles.*')?'active':'' }}" href="{{ route('admin.articles.index') }}">Articles</a>
        <a class="{{ request()->routeIs('templates.*')?'active':'' }}" href="{{ route('admin.templates.index') }}">Templates</a>
        <a class="{{ request()->routeIs('resources.*')?'active':'' }}" href="{{ route('admin.resources.index') }}">Tools &amp; Resources</a>
        <a class="{{ request()->routeIs('categories.*')?'active':'' }}" href="{{ route('admin.categories.index') }}">Categories</a>
        <div class="group">Operations</div>
        <a class="{{ request()->routeIs('messages.*')?'active':'' }}" href="{{ route('admin.messages.index') }}">Contact Messages</a>
        <a class="{{ request()->routeIs('subscribers.*')?'active':'' }}" href="{{ route('admin.subscribers.index') }}">Subscribers</a>
        <a class="{{ request()->routeIs('configs.*')?'active':'' }}" href="{{ route('admin.configs.index') }}">Site Config</a>
        <a class="{{ request()->routeIs('releases.*')?'active':'' }}" href="{{ route('admin.releases.index') }}">Version Updates</a>
        <a class="{{ request()->routeIs('logs.*')?'active':'' }}" href="{{ route('admin.logs.index') }}">Operation Log</a>
        <a class="{{ request()->routeIs('ai.*')?'active':'' }}" href="{{ route('admin.ai.index') }}">AI Assist</a>
    </nav>
    <div class="nb-admin-main">
        @if(session('success'))<div class="nb-alert nb-alert-ok">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="nb-alert nb-alert-err">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="nb-alert nb-alert-err"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </div>
</div>
</body>
</html>
