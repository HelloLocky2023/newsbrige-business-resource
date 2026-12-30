@extends('layouts.app')
@section('seo')<x-seo title="Privacy Policy | Newsbrige" description="How Newsbrige handles data submitted through the contact form and newsletter, and what the site stores in server logs and sessions." :canonical="route('page.privacy')" :breadcrumbs="[['name'=>'Privacy Policy','url'=>'/privacy']]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>'Privacy Policy','url'=>'/privacy']]" />
<section class="nb-section" style="padding-top:10px"><div class="nb-narrow">
    <span class="nb-eyebrow">Legal</span><h1>Privacy Policy</h1>
    <p class="nb-small nb-muted">Last updated: December 2026</p>
    <div class="nb-prose" style="margin-top:26px">
        <p>This policy describes what this website actually does with information. It applies only to newsbrige.com.</p>
        <h2>Information you submit</h2>
        <ul>
            <li><strong>Contact form:</strong> when you send a message, we store your name, email address, subject, message text, IP address and browser user-agent in our MySQL database, together with the submission time and a review status. This data is used to read and respond to your message and is visible only to authenticated administrators. We do not send an automated confirmation email.</li>
            <li><strong>Newsletter form:</strong> we store the email address you submit and the subscription time, so we can maintain the subscription list. No confirmation email is sent automatically in this version.</li>
        </ul>
        <h2>Information stored automatically</h2>
        <ul>
            <li><strong>Sessions:</strong> the site uses a session cookie to keep the admin area authenticated and to protect forms against cross-site request forgery. Session data is held in Redis on the server under the <code>newsbrige:</code> key prefix. The browser stores only a session identifier.</li>
            <li><strong>Server logs:</strong> the web server and application keep routine access and error logs for diagnostics and security. These may include IP addresses, requested URLs and user-agent strings.</li>
            <li><strong>Search and page counters:</strong> we record aggregate view and download counts for published content. These are stored as counters, not as per-person profiles.</li>
        </ul>
        <h2>Third-party services</h2>
        <p><strong>Cloudflare:</strong> the domain is served through Cloudflare, which terminates HTTPS for visitors and may set its own cookies (for example for security checks) and process network-level request data according to its own policies.</p>
        <p><strong>Google Analytics 4:</strong> not enabled by default. GA4 is loaded only if a measurement ID has been configured by the site administrator. If no ID is configured, no Google Analytics script runs on this site.</p>
        <p><strong>Google Search Console:</strong> verification is supported through a site configuration field. A verification meta tag is emitted only when a verification value has actually been configured.</p>
        <p><strong>AI content assist:</strong> the admin area can send draft text to a server-side, OpenAI-compatible endpoint for polishing and quality suggestions. The API key is held on the server and is never sent to the browser. Suggestions are not published automatically. This does not process visitor-submitted form data.</p>
        <p>We do not run advertising networks, sell personal data, or build advertising profiles in this version. Outbound links to tool vendors lead to third-party sites with their own policies.</p>
        <h2>Retention and access</h2>
        <p>Contact messages and newsletter entries are retained until an administrator deletes them from the admin area. Server logs follow the server's log rotation policy. You can request access to, correction of, or deletion of the personal information you submitted by using the <a href="{{ route('contact.create') }}">Contact Us</a> page.</p>
        <h2>Changes</h2>
        <p>If the site's data practices change, this page will be updated to describe the actual implementation rather than planned features.</p>
    </div>
</div></section>
@endsection
