<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Sign In · Newsbrige</title>@vite(['resources/css/app.css'])</head>
<body class="nb-admin">
<div class="nb-login-box">
    <a class="nb-logo" href="{{ url('/') }}"><span class="nb-logo-mark">N</span>Newsbrige</a>
    <h2 style="margin-top:24px">Admin sign in</h2>
    @if(session('error'))<div class="nb-alert nb-alert-err">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="nb-alert nb-alert-err"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    <form action="{{ route('admin.login.post') }}" method="post">
        @csrf
        <div class="nb-field"><label class="nb-label">Email</label><input class="nb-input" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
        <div class="nb-field"><label class="nb-label">Password</label><input class="nb-input" type="password" name="password" required></div>
        <label class="nb-small"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <div style="margin-top:20px"><button class="nb-btn nb-btn-primary" type="submit">Sign in</button></div>
    </form>
    <p class="nb-small nb-muted" style="margin-top:20px">Sign-in attempts are rate limited. Contact the server administrator if you need access.</p>
</div>
</body></html>
