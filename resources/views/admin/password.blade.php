@extends('layouts.admin')
@section('title','Change Password')
@section('content')
<div class="nb-admin-card" style="max-width:560px"><h2>Change password</h2>
<form action="{{ route('admin.password.update') }}" method="post">@csrf
    <div class="nb-field"><label class="nb-label">Current password</label><input class="nb-input" type="password" name="current_password" required></div>
    <div class="nb-field"><label class="nb-label">New password (min 12 characters)</label><input class="nb-input" type="password" name="password" minlength="12" required></div>
    <div class="nb-field"><label class="nb-label">Confirm new password</label><input class="nb-input" type="password" name="password_confirmation" minlength="12" required></div>
    <button class="nb-btn nb-btn-primary" type="submit">Update password</button>
</form></div>
@endsection
