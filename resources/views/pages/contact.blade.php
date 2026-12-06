@extends('layouts.app')

@section('title', 'Contact Us | Free Quote — Quality Core Cutting UAE')
@section('description', 'Contact Quality Core Cutting UAE for concrete cutting and core cutting quotes in Dubai, Sharjah and Abu Dhabi. Call +971 54 351 6194 — available 24/7.')

@php($crumbs = [['Home', route('home')], ['Contact Us', null]])
@push('schema')
    @include('partials.schema.breadcrumb', ['items' => $crumbs])
@endpush

@section('content')

<x-page-hero eyebrow="Get in touch" title="Contact Quality Core Cutting <span class='grad'>UAE</span>"
    lead="Call, WhatsApp or send the form — our team is available 24/7 for concrete cutting, core cutting and scanning across the Emirates."
    :crumbs="$crumbs" />

<section class="section">
    <div class="container contact">
        <ul class="contact-cards" data-stagger="card">
            <li><a class="contact-card" href="{{ tel_link() }}" data-tilt="5"><x-icon name="phone" size="26" /><span><small>Phone (24/7)</small>{{ config('site.phone') }}</span></a></li>
            <li><a class="contact-card" href="{{ whatsapp_link() }}" target="_blank" rel="nofollow noopener" data-tilt="5"><x-icon name="whatsapp" size="26" /><span><small>WhatsApp</small>Chat with our team</span></a></li>
            <li><a class="contact-card" href="mailto:{{ config('site.email') }}" data-tilt="5"><x-icon name="mail" size="26" /><span><small>Email</small>{{ config('site.email') }}</span></a></li>
            <li><a class="contact-card" href="{{ config('site.map_url') }}" target="_blank" rel="noopener" data-tilt="5"><x-icon name="pin" size="26" /><span><small>Location</small>{{ config('site.address.label') }}</span></a></li>
            <li><div class="contact-card"><x-icon name="clock" size="26" /><span><small>Hours</small>{{ config('site.hours') }}</span></div></li>
        </ul>
        <div class="contact__form panel" id="quote" data-reveal="card">
            <x-section-head eyebrow="Free quote" title="We’d love to hear from you"
                intro="Tell us about the job — location, what needs cutting or drilling, and your timeline. We’ll reply quickly with a clear price." />
            <x-quote-form id="contact-form" />
        </div>
    </div>
</section>

{{-- Quote checklist: helps visitors send everything in one message --}}
<section class="section section--soft">
    <div class="container split split--center">
        <div>
            <x-section-head eyebrow="Faster quotes" title="What to send us for a quick, accurate price"
                intro="A price for concrete cutting depends on the material, its thickness and how easy it is to reach. The more of this you can share in your first message, the fewer questions we need to ask before we quote." />
            <p data-reveal="up">Photos and drawings help most. You can send them on <a href="{{ whatsapp_link() }}" target="_blank" rel="nofollow noopener">WhatsApp</a> or by <a href="mailto:{{ config('site.email') }}">email</a>. Not sure which method you need? Describe the opening you want and we will suggest the right one, whether that is <a href="{{ route('service.show', 'core-cutting') }}">core cutting</a>, <a href="{{ route('service.show', 'wall-saw-cutting') }}">wall sawing</a> or another service from <a href="{{ route('services') }}">our services</a>.</p>
        </div>
        <x-check-list data-stagger="up" :items="[
            'Site location: area and emirate',
            'What needs cutting: wall, floor slab, column or beam',
            'Material and thickness, e.g. 200 mm reinforced concrete',
            'Size and number of openings or holes',
            'Photos of the area, and drawings if you have them',
            'Access: floor level, working height, power and water on site',
            'Your timeline, and any working-hour limits on the building',
        ]" />
    </div>
</section>

<x-coverage />

@endsection
