@extends('layouts.app')
@section('seo')<x-seo title="Terms of Service | Newsbrige" description="Terms governing the use of Newsbrige content and downloadable templates." :canonical="route('page.terms')" :breadcrumbs="[['name'=>'Terms of Service','url'=>'/terms']]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>'Terms of Service','url'=>'/terms']]" />
<section class="nb-section" style="padding-top:10px"><div class="nb-narrow"><span class="nb-eyebrow">Legal</span><h1>Terms of Service</h1>
<div class="nb-prose" style="margin-top:24px">
    <p>By using newsbrige.com you agree to the following terms.</p>
    <h2>Use of the site</h2><p>You may read, link to and quote the site's content for your own business or research purposes with attribution to Newsbrige. You may not scrape the site at a volume that disrupts its operation, attempt to access the admin area without authorisation, or submit false or unlawful content through the contact form.</p>
    <h2>Templates and downloads</h2><p>Templates published on this site are original documents provided free of charge for general business use. You may edit and adapt them for your own organisation. They are not legal, tax, accounting or investment advice; review them with a qualified professional where the decision requires one. We do not warrant that a template fits a specific jurisdiction or regulatory requirement.</p>
    <h2>Tool information</h2><p>Tool entries describe publicly available products and link to official vendor sites. Features, limits and pricing can change; the "last verified" date shows when the entry was last checked. Always confirm details on the vendor's site before purchasing. Newsbrige is not responsible for third-party products or their availability.</p>
    <h2>Submissions</h2><p>Messages sent through the contact form are stored for review. Do not include passwords, payment details or other sensitive credentials in a message. We may remove submissions that are spam, abusive or unlawful.</p>
    <h2>Availability and changes</h2><p>We aim to keep the site available and accurate but do not guarantee uninterrupted access. Content, categories and downloadable files may be revised, replaced or withdrawn.</p>
    <h2>Contact</h2><p>Questions about these terms can be sent through the <a href="{{ route('contact.create') }}">Contact Us</a> page.</p>
</div></div></section>
@endsection
