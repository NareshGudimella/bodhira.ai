@extends('layouts.app')

@section('title', 'FAQ · Bodhira.ai')

@section('content')
    <section class="page-header">
        <div class="bg-item">
            <div class="bg-img" data-background="assets/img/bg-img/page-header-bg.png"></div>
            <div class="overlay"></div>
            <div class="shapes">
                <div class="shape shape-1"><img src="{{ asset_v('assets/img/shapes/page-header-shape-1.png') }}" alt="shape"></div>
                <div class="shape shape-2"><img src="{{ asset_v('assets/img/shapes/page-header-shape-2.png') }}" alt="shape"></div>
                <div class="shape shape-3"><img src="{{ asset_v('assets/img/shapes/page-header-shape-3.png') }}" alt="shape"></div>
            </div>
        </div>
        <div class="container">
            <div class="page-header-content">
                <h1 class="title">Frequently Asked Questions</h1>
                <h4 class="sub-title"><a class="home" href="{{ url('/') }}">Home </a><span class="icon">/</span><a
                        class="inner-page" href="{{ url('/faq') }}"> FAQ</a></h4>
            </div>
        </div>
    </section>
    <!-- ./ page-header -->

    <section class="faq-section pt-120 pb-120">
        <div class="container">
            <div class="section-heading text-center">
                <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                            class="fa-sharp fa-solid fa-bolt"></i></span>Got Questions?</h4>
                <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Everything You Need to Know About Bodhira.ai</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    @forelse($grouped as $category => $items)
                        <div class="faq-group mt-50">
                            @if($grouped->count() > 1)
                                <h3 class="faq-group-title">{{ $category }}</h3>
                            @endif
                            <div class="accordion" id="faqGroup{{ $loop->index }}">
                                @foreach($items as $f)
                                    <div class="accordion-item wow fade-in-bottom" data-wow-delay="200ms">
                                        <h2 class="accordion-header" id="faqHead{{ $f->id }}">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faqBody{{ $f->id }}" aria-expanded="false"
                                                aria-controls="faqBody{{ $f->id }}">{{ $f->question }}</button>
                                        </h2>
                                        <div id="faqBody{{ $f->id }}" class="accordion-collapse collapse"
                                            aria-labelledby="faqHead{{ $f->id }}" data-bs-parent="#faqGroup{{ $loop->parent->index }}">
                                            <div class="accordion-body">{!! nl2br(e($f->answer)) !!}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="text-center">FAQs will be published here shortly.</p>
                    @endforelse

                    <div class="text-center mt-50">
                        <p class="mb-20">Still have a question? We usually reply within one business day.</p>
                        <a href="{{ url('/contact') }}" class="ed-primary-btn">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ faq -->

    <style>
        .faq-group-title { font-family:'Poppins',sans-serif; font-size:20px; font-weight:700; color:var(--brand-maroon-dark,#3E0F16); margin-bottom:18px; padding-left:4px; }
        .faq-section .accordion-body { color:#5b4a3d; line-height:1.75; }
    </style>

    @if($faqs->count())
        @php
            $faqLd = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqs->map(fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f->answer)],
                ])->values()->all(),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($faqLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endsection
