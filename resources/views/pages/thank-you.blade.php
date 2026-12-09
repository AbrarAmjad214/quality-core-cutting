{{--
    Shown after the quote/contact form is sent (PageController@thankYou).
    noindex + not in the sitemap. generate_lead fires here once per submission.
--}}
@extends('layouts.app')

@section('title', 'Thank You | Quality Core Cutting UAE')
@section('description', 'Your enquiry has been sent to Quality Core Cutting UAE. Our team will contact you shortly.')
@section('robots', 'noindex, follow')

@php
    $firstName = trim(strtok($lead['name'], ' ')) ?: $lead['name'];
@endphp

@if ($leadEvent)
    @push('scripts')
    <script>
        (function () {
            var params = @json(['form' => $leadEvent['form']]);
            if (typeof window.gtag === 'function') { window.gtag('event', 'generate_lead', params); return; }
            window.dataLayer = window.dataLayer || [];
            (function () { window.dataLayer.push(arguments); })('event', 'generate_lead', params);
        })();
    </script>
    @endpush
@endif

@section('content')

<x-page-hero eyebrow="Enquiry sent"
    :title="'Thank you, <span class=\'grad\'>' . e($firstName) . '</span>'"
    :lead="'Your enquiry' . ($lead['service'] ? ' for ' . strtolower($lead['service']) : '') . ' has been sent. Our team will contact you shortly.'">
    <a href="{{ tel_link() }}" class="btn btn--primary"><x-icon name="phone" size="18" /> {{ config('site.phone') }}</a>
    <a href="{{ whatsapp_link() }}" class="btn btn--glass" target="_blank" rel="noopener"><x-icon name="whatsapp" size="18" /> WhatsApp us</a>
</x-page-hero>

<section class="section">
    <div class="container">
        <x-section-head eyebrow="What happens next" title="From your message to a clear price" :center="true" />
        <div class="feature-grid" data-stagger="card">
            @foreach ([
                ['We review your details', 'We look at the location, the type of cutting and the size of the job you described.'],
                ['We contact you', 'We call or WhatsApp you on the number you gave, to ask anything we still need.'],
                ['You get a clear quote', 'You receive a clear price for the work, with no hidden costs.'],
            ] as [$title, $text])
                <article class="feature" data-tilt="5">
                    <span class="feature__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="feature__title">{{ $title }}</h3>
                    <p>{{ $text }}</p>
                    <span class="spotlight" aria-hidden="true"></span>
                </article>
            @endforeach
        </div>
        <p class="section-intro" style="text-align:center;margin-top:2rem" data-reveal="up">Urgent job? We work 24/7. Call <a href="{{ tel_link() }}">{{ config('site.phone') }}</a> and we can talk it through straight away.</p>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <div class="head-row">
            <x-section-head eyebrow="While you wait" title="Explore our services" />
            <a href="{{ route('services') }}" class="btn btn--glass" data-reveal="up">All concrete cutting services <x-icon name="arrow" size="18" /></a>
        </div>
        <div class="bento" data-stagger="card">
            @foreach (array_values($services) as $i => $s)
                <x-service-card :service="$s" :size="$i < 2 ? 'lg' : null" />
            @endforeach
        </div>
    </div>
</section>

@endsection
