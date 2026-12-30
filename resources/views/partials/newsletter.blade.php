<section class="nb-newsletter">
    <div class="nb-wrap nb-grid-2" style="align-items:center">
        <div>
            <h2>Get the next practical guide</h2>
            <p>We collect useful checklists, templates and operating guides in one place. Subscribe to receive updates when new resources are published.</p>
        </div>
        <div>
            @if(session('newsletter_success'))<div class="nb-alert nb-alert-ok">{{ session('newsletter_success') }}</div>@endif
            <form class="nb-newsletter-form" action="{{ route('newsletter.store') }}" method="post" data-validate>
                @csrf
                <input class="nb-input" type="email" name="email" maxlength="255" placeholder="you@company.com" required aria-label="Email address">
                <input type="text" name="website" class="nb-hp" tabindex="-1" autocomplete="off">
                <button class="nb-btn nb-btn-primary" type="submit">Subscribe</button>
            </form>
            <p class="nb-small" style="color:#8fa4b8;margin-top:10px">Email is stored only for the subscription list. See our <a style="color:#8fd6cc" href="{{ route('page.privacy') }}">Privacy Policy</a>.</p>
        </div>
    </div>
</section>
