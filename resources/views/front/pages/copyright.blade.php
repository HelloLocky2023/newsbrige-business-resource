@extends('layouts.app')
@section('seo')<x-seo title="Copyright | Newsbrige" description="Copyright and attribution information for Newsbrige content and templates." :canonical="route('page.copyright')" :breadcrumbs="[['name'=>'Copyright','url'=>'/copyright']]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>'Copyright','url'=>'/copyright']]" />
<section class="nb-section" style="padding-top:10px"><div class="nb-narrow"><span class="nb-eyebrow">Legal</span><h1>Copyright</h1>
<div class="nb-prose" style="margin-top:24px">
    <p>{{ $settings['copyright'] ?? '© Newsbrige. All rights reserved.' }}</p>
    <h2>Our content</h2><p>The guides, category descriptions, tool write-ups and template documents published on this site are original works created for Newsbrige. You may read, quote and link to them with attribution, and you may adapt downloaded templates for your own organisation's internal use. Republishing substantial portions of the site elsewhere, or reselling the templates as standalone products, requires permission.</p>
    <h2>Third-party material</h2><p>Company names, product names and logos mentioned in tool entries and case studies belong to their respective owners and are used for identification and commentary only. We do not claim affiliation with or endorsement by those companies. Where a case study relies on a public source, the source is cited in the article.</p>
    <h2>Corrections</h2><p>If you believe content on this site infringes a copyright or misattributes a source, please use the <a href="{{ route('contact.create') }}">Contact Us</a> page with the specific URL and details. We review such reports manually.</p>
</div></div></section>
@endsection
