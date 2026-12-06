@extends('layouts.app')

@section('title', 'Our Projects | Concrete Cutting Work Across the UAE')
@section('description', 'Concrete cutting, core cutting, floor saw cutting and controlled demolition projects completed by Quality Core Cutting UAE in Dubai, Sharjah and Abu Dhabi.')

@php
    $crumbs = [['Home', route('home')], ['Projects', null]];
    // Photos of the cutting methods we use (captions describe the method, not a specific client project)
    $gallery = [
        ['core-drilling-wall', 'Core drilling a reinforced concrete wall', 'core-cutting'],
        ['wall-saw-cutting-slab', 'Wall saw cutting a thick concrete section', 'wall-saw-cutting'],
        ['floor-saw-cutting-car-park', 'Floor saw cutting in a car park', 'floor-saw-cutting'],
        ['concrete-scanning-column', 'GPR scanning a column before cutting', 'concrete-scanning'],
        ['wire-saw-cutting-site', 'Cutting large concrete blocks on site', 'wire-saw-cutting'],
        ['core-cutting-pipe-opening', 'Core cutting a pipe opening', 'core-cutting'],
        ['gpr-scan-results', 'GPR scan showing reinforcement layout', 'concrete-scanning'],
        ['core-drilling-floor', 'Diamond drilling through a slab', 'diamond-drilling'],
    ];
    $projectFaqs = [
        ['What size of project do you take on?', 'Everything from a single core hole for a new pipe in a villa to multi-week cutting and demolition packages on commercial and industrial sites. Small jobs get the same scanning, method statement and clean-up as large ones.'],
        ['How quickly can you start on site?', 'For most jobs in Dubai, Sharjah and Abu Dhabi we can mobilise within 24 to 48 hours of an approved quote. Emergency core cutting and concrete cutting is available 24/7.'],
        ['Can you work in occupied buildings?', 'Yes. Much of our work is in offices, malls, hospitals, schools and homes that stay open during the job. We use wet cutting, dust extraction and low-vibration methods, and can schedule noisy work out of hours.'],
        ['What do you need from us to quote a project?', 'Photos of the area, the size and position of each opening or cut, the concrete thickness if known, and any drawings. Send them on WhatsApp or by email and we will reply with a method and a price.'],
        ['Do you provide method statements and risk assessments?', 'Yes. Every project gets a method statement and risk assessment based on the concrete scan, ready for main contractor, consultant or facility management approval before work starts.'],
    ];
@endphp
@push('schema')
    @include('partials.schema.breadcrumb', ['items' => $crumbs])
@endpush

@section('content')

<x-page-hero eyebrow="Recent work" title="Our Concrete Cutting &amp; Core Cutting <span class='grad'>Projects</span>"
    lead="The kind of cutting, drilling and scanning work our teams carry out for contractors, facility managers and property owners across the UAE."
    image="wire-saw-cutting-site" :crumbs="$crumbs">
    <a href="{{ route('contact') }}#quote" class="btn btn--primary">Discuss your project <x-icon name="arrow" size="18" /></a>
</x-page-hero>

<section class="section">
    <div class="container article">
        <div class="article__main">
            <x-section-head eyebrow="How we work" title="Concrete cutting projects across Dubai, Sharjah &amp; Abu Dhabi" />
            <p class="lead" data-reveal="up">Every project we take on, large or small, follows the same routine: scan the concrete, agree the method, cut accurately, and leave the area clean and ready for the next trade.</p>
            <p data-reveal="up">Our teams work for main contractors, MEP subcontractors, fit-out companies, facility managers and homeowners. A typical week can include core cutting pipe and duct openings in a villa, wall saw cutting a new doorway in a reinforced concrete wall, floor saw cutting trenches in a warehouse slab, and wire saw cutting a thick structural section ahead of a redevelopment.</p>
            <p data-reveal="up">Before any cut or hole we carry out GPR concrete scanning to locate rebar, post-tension cables and embedded services. The scan results shape the method statement and risk assessment, so the client, consultant and building owner know exactly what will be cut, where, and how the structure and services are protected.</p>
            <p data-reveal="up">On site we use diamond core drills, wall saws, floor saws and wire saws with wet cutting and dust suppression, which keeps dust, noise and vibration low, even in occupied offices, malls, hospitals and homes. When the cutting is finished, we remove the concrete cores and sections, clean the work area and hand over openings that are accurate to the drawings.</p>
        </div>
        <aside class="article__aside">
            <div class="panel panel--dark" data-reveal="card">
                <h3>Included on every project</h3>
                <x-check-list :items="[
                    'GPR concrete scanning before cutting or drilling',
                    'Method statement and risk assessment',
                    'Trained, PPE-compliant technicians',
                    'Wet cutting and dust suppression',
                    'Removal of cores, sections and debris',
                    'Clean handover, ready for the next trade',
                ]" data-stagger="up" />
            </div>
        </aside>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <x-section-head eyebrow="Case studies" title="Recent projects in Dubai &amp; Abu Dhabi" />
        <div class="projects">
            @foreach ($company['projects'] as $p)
                @include('partials.project-card', ['p' => $p])
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <x-section-head eyebrow="On site" title="Our cutting methods in action"
            intro="Core drilling, wall sawing, floor sawing, wire sawing and GPR scanning — the methods behind every project." />
        <ul class="gallery" data-stagger="card">
            @foreach ($gallery as [$img, $caption, $slug])
                <li>
                    <a href="{{ route('service.show', $slug) }}" class="gallery__item" data-tilt="5">
                        <x-image :name="$img" sizes="(min-width: 1100px) 33vw, (min-width: 640px) 50vw, 100vw" />
                        <span class="gallery__cap">{{ $caption }} <x-icon name="arrow" size="16" /></span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="section section--soft">
    <div class="container">
        <x-section-head eyebrow="Industries" title="Industries we serve" />
        <div class="industry-grid" data-stagger="card">
            @foreach ($company['industries'] as $i)
                <article class="industry" data-tilt="5">
                    <x-icon :name="$i['icon']" size="28" class="industry__icon" />
                    <h3>{{ $i['title'] }}</h3>
                    <p>{{ $i['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section" id="faq">
    <div class="container faq-layout">
        <div class="faq-layout__aside">
            <x-section-head eyebrow="FAQ" title="Project questions" />
            <p class="section-intro" data-reveal="up">Planning a job? Call <a href="{{ tel_link() }}">{{ config('site.phone') }}</a> or see <a href="{{ route('services') }}">all our services</a>.</p>
        </div>
        <x-faq :faqs="$projectFaqs" />
    </div>
</section>

<x-quote-section title="Have a project? Get a <span class='grad'>free quote</span>" />

@endsection
