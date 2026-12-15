{{--
    /our-faqs/ : long, multi-part questions with full answers (always visible,
    not collapsed). Content: resources/data/faqs.php
--}}
@extends('layouts.app')

@section('title', 'Concrete Cutting FAQs: Method, Safety, Time & Price | UAE')
@section('description', 'Straight answers on concrete and core cutting in the UAE: which method to use, post-tension cables, approvals, noise and dust, timing and what decides the price.')

@php
    $crumbs = [['Home', route('home')], ['FAQs', null]];
    // Plain-text version of the same questions and answers for the FAQPage schema
    $schemaFaqs = collect($faqs)->flatMap(fn ($g) => $g['items'])->map(fn ($f) => [
        $f['q'],
        collect($f['a'])->map(fn ($part) => is_array($part) ? implode('; ', array_map(fn ($li) => rtrim($li, '.'), $part)) . '.' : $part)->implode(' '),
    ])->all();
@endphp
@push('schema')
    @include('partials.schema.breadcrumb', ['items' => $crumbs])
    @include('partials.schema.faq', ['faqs' => $schemaFaqs])
@endpush

@section('content')

<x-page-hero eyebrow="FAQ" title="Concrete Cutting Questions, <span class='grad'>Answered</span>"
    lead="Planning an opening, a core hole or a demolition job? These are the questions to settle before work starts, with full answers."
    :crumbs="$crumbs">
    <a href="{{ route('contact') }}#quote" class="btn btn--primary">Get a free quote <x-icon name="arrow" size="18" /></a>
    <a href="{{ tel_link() }}" class="btn btn--glass"><x-icon name="phone" size="18" /> {{ config('site.phone') }}</a>
</x-page-hero>

<section class="section">
    <div class="container faq-layout">
        <nav class="faq-layout__aside faq-toc" aria-label="FAQ topics">
            <p class="label">On this page</p>
            <ul>
                @foreach ($faqs as $id => $group)
                    <li><a href="#{{ $id }}">{{ $group['title'] }}</a></li>
                @endforeach
            </ul>
            <p class="city-links">Questions about one service? See <a href="{{ route('services') }}">all our services</a>.</p>
        </nav>

        <div>
            @foreach ($faqs as $id => $group)
                <div class="faq-group" id="{{ $id }}">
                    <h2>{{ $group['title'] }}</h2>
                    @foreach ($group['items'] as $faq)
                        <article class="faq-full">
                            <h3>{{ $faq['q'] }}</h3>
                            @foreach ($faq['a'] as $part)
                                @if (is_array($part))
                                    <ul>
                                        @foreach ($part as $li)
                                            <li>{{ $li }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p>{{ $part }}</p>
                                @endif
                            @endforeach
                            @if ($faq['links'])
                                <p class="faq-full__links">Read more:
                                    @foreach ($faq['links'] as $slug)
                                        <a href="{{ route('service.show', $slug) }}">{{ $services[$slug]['name'] }}</a>@if (! $loop->last) · @endif
                                    @endforeach
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-quote-section title="Still have a question? <span class='grad'>Ask us</span>" />

@endsection
