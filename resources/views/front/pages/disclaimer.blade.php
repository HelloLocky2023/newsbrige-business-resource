@extends('layouts.app')
@section('seo')<x-seo title="Disclaimer | Newsbrige" description="Scope and limits of the guides, templates and tool information published on Newsbrige." :canonical="route('page.disclaimer')" :breadcrumbs="[['name'=>'Disclaimer','url'=>'/disclaimer']]" />@endsection
@section('content')
<x-breadcrumbs :items="[['name'=>'Disclaimer','url'=>'/disclaimer']]" />
<section class="nb-section" style="padding-top:10px"><div class="nb-narrow"><span class="nb-eyebrow">Legal</span><h1>Disclaimer</h1>
<div class="nb-prose" style="margin-top:24px">
    <p>The material on Newsbrige is published for general information and practical guidance. It is not legal, tax, accounting, financial or investment advice, and it is not a substitute for professional judgement about your specific circumstances.</p>
    <h2>No guarantee of results</h2><p>Guides describe methods and checklists, not promised outcomes. Business results depend on your market, execution, timing and resources. We do not claim that following a guide will produce a particular revenue, growth rate or cost saving.</p>
    <h2>Sources and accuracy</h2><p>We aim to describe documented practices and publicly available tool information accurately, with verification dates and official links where relevant. We do not invent statistics, customer results or pricing. External pages can change after an entry is checked; verify current details with the original source.</p>
    <h2>Case studies</h2><p>Case study articles analyse approaches that companies have made public through their own documentation, blogs or books. They do not imply endorsement, partnership, or access to non-public data. Any interpretation or practical takeaway is ours.</p>
    <h2>Templates</h2><p>Downloadable files are provided as-is. Check them against the legal, tax and operational requirements that apply to you before relying on them.</p>
    <h2>External links</h2><p>Links to third-party websites are provided for convenience. We do not control those sites and are not responsible for their content, availability or privacy practices.</p>
</div></div></section>
@endsection
