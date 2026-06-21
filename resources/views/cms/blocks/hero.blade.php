@php
    $primary = $s->get('primary_cta');
    $secondary = $s->get('secondary_cta');
@endphp
<section class="hero-section overflow-hidden" @if($s->key) id="{{ $s->key }}" @endif>
    <div class="shapes">
        <div class="shape shape-1"><img src="{{ asset_v('assets/img/shapes/hero-shape-2.png') }}" alt="shape"></div>
        <div class="shape shape-2"><img src="{{ asset_v('assets/img/shapes/hero-shape-3.png') }}" alt="shape"></div>
        <div class="shape shape-3"><img src="{{ asset_v('assets/img/shapes/hero-shape-4.png') }}" alt="shape"></div>
    </div>
    <div class="container">
        <div class="row align-items-center">
            <div class="{{ $s->media_url ? 'col-lg-7' : 'col-lg-10 mx-auto text-center' }} col-md-12">
                <div class="hero-content">
                    <div class="section-heading mb-40">
                        @if($s->eyebrow)
                            <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>{{ $s->eyebrow }}</h4>
                        @endif
                        <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">{!! $s->heading !!}</h2>
                        @if($s->subheading)
                            <p class="mt-20 wow fade-in-bottom" data-wow-delay="450ms">{{ $s->subheading }}</p>
                        @endif
                    </div>
                    @if($primary || $secondary)
                        <div class="hero-btn-wrap">
                            @if($primary)<a href="{{ data_get($primary, 'url', '#') }}" class="ed-primary-btn">{{ data_get($primary, 'label', 'Get Started') }}</a>@endif
                            @if($secondary)
                                <div class="hero-video">
                                    <div class="video-btn">
                                        <a href="{{ data_get($secondary, 'url', '#') }}" class="d-inline-flex align-items-center" style="gap:10px;">
                                            <span class="play-btn"><i class="fa-sharp fa-solid fa-play"></i></span>{{ data_get($secondary, 'label', 'Watch the video') }}
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
            @if($s->media_url)
                <div class="col-lg-5 col-md-12">
                    <div class="hero-img-wrap">
                        <div class="hero-img"><img src="{{ $s->media_url }}" alt="{{ $s->heading }}"></div>
                        <div class="hero-img-shape"><img src="{{ asset_v('assets/img/shapes/hero-shape-1.png') }}" alt="shape"></div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
