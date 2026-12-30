@extends('layouts.app')
@section('seo')<x-seo title="About Us | Newsbrige" description="What Newsbrige covers, who it is for, and how the resource library is organised." :canonical="route('page.about')" :breadcrumbs="[['name'=>'About Us','url'=>'/about-us']]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>'About Us','url'=>'/about-us']]" />
<section class="nb-section" style="padding-top:10px"><div class="nb-narrow">
    <span class="nb-eyebrow">About</span><h1>About Newsbrige</h1>
    <p class="nb-lead">Newsbrige helps entrepreneurs and business owners find practical resources, templates, tools, and guidance to start, run, and grow a business.</p>
    <div class="nb-prose" style="margin-top:30px">
        <h2>What this site is</h2>
        <p>Newsbrige is an English-language resource platform organised around three jobs: starting a business, running one, and growing one. We publish structured guides, original downloadable templates, grounded tool introductions and analyses of publicly documented business approaches. It is not a news site, an AI-generated blog or a link directory.</p>
        <h2>Who it is for</h2>
        <p>The site is written for founders, small business owners, freelancers, operations staff and marketers who need to make a decision this week rather than read a general survey of a topic. Guides assume limited time and limited budget, and they favour checklists, worked examples and explicit trade-offs.</p>
        <h2>What we publish</h2>
        <ul>
            <li><strong>Start a Business</strong> — idea validation, business planning, market research and launch readiness.</li>
            <li><strong>Run a Business</strong> — operations, cash flow, project and financial management, SOPs and automation.</li>
            <li><strong>Grow a Business</strong> — SEO, content and email marketing, lead generation, sales and retention.</li>
            <li><strong>Templates</strong> — original editable documents in DOCX, XLSX, PDF and CSV formats.</li>
            <li><strong>Tools &amp; Resources</strong> — what a tool does, who it suits, its limits, and its official link.</li>
            <li><strong>Case Studies</strong> — analysis of approaches that companies have documented publicly, with sources.</li>
        </ul>
        <h2>How we handle facts</h2>
        <p>We avoid invented statistics, fabricated customer quotes, made-up revenue figures and unverifiable tool pricing. Where pricing or a claim depends on an external source, we point to the vendor's official page and record a verification date. Templates are created for this site rather than copied from third-party libraries.</p>
        <h2>How the site is built</h2>
        <p>Content is stored in a MySQL database and rendered server-side, so the full text of every guide is available in the page HTML. Search, categories, related resources, the sitemap and the RSS feed are generated from the same published content. The admin area is used to review and publish material; nothing is auto-published by an automated generator.</p>
        <h2>Contact</h2>
        <p>Use the <a href="{{ route('contact.create') }}">Contact Us</a> page for corrections, questions and resource suggestions.</p>
    </div>
</div></section>
@endsection
