@extends('layouts.app')
@section('seo')<x-seo title="Contact Us | Newsbrige" description="Send a question, correction or resource suggestion to the Newsbrige team." :canonical="route('contact.create')" :breadcrumbs="[['name'=>'Contact Us','url'=>'/contact']]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>'Contact Us','url'=>'/contact']]" />
<section class="nb-section" style="padding-top:10px">
    <div class="nb-wrap nb-grid-2" style="gap:48px">
        <div>
            <span class="nb-eyebrow">Get in touch</span>
            <h1>Contact Us</h1>
            <p class="nb-lead">Questions about a guide, a correction to a tool entry, or a suggestion for a template? Send a message using the form. Submissions are stored and reviewed by the admin team.</p>
            <p class="nb-small nb-muted">We do not automatically send a confirmation email. Please allow time for a manual reply.</p>
        </div>
        <div class="nb-admin-card">
            @if(session('success'))<div class="nb-alert nb-alert-ok">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="nb-alert nb-alert-err">Please correct the highlighted fields.</div>@endif
            <form action="{{ route('contact.store') }}" method="post" data-validate novalidate>
                @csrf
                <div class="nb-field"><label class="nb-label" for="name">Name</label><input class="nb-input" id="name" name="name" maxlength="100" minlength="2" value="{{ old('name') }}" required><div class="nb-error">{{ $errors->first('name') }}</div></div>
                <div class="nb-field"><label class="nb-label" for="email">Email</label><input class="nb-input" id="email" type="email" name="email" maxlength="255" value="{{ old('email') }}" required><div class="nb-error">{{ $errors->first('email') }}</div></div>
                <div class="nb-field"><label class="nb-label" for="subject">Subject</label><input class="nb-input" id="subject" name="subject" maxlength="200" minlength="3" value="{{ old('subject') }}" required><div class="nb-error">{{ $errors->first('subject') }}</div></div>
                <div class="nb-field"><label class="nb-label" for="message">Message</label><textarea class="nb-textarea" id="message" name="message" maxlength="5000" minlength="10" required>{{ old('message') }}</textarea><div class="nb-error">{{ $errors->first('message') }}</div></div>
                <input type="text" name="website" class="nb-hp" tabindex="-1" autocomplete="off">
                <p class="nb-error nb-form-note"></p>
                <button class="nb-btn nb-btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
