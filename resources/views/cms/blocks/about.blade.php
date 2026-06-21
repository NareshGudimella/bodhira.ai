<section class="about-section pt-120 pb-120" @if($s->key) id="{{ $s->key }}" @endif>
    <div class="container">
        <div class="row align-items-center">
            @if($s->media_url)
                <div class="col-lg-6">
                    <div class="about-img-wrap wow fade-in-left" data-wow-delay="300ms">
                        <div class="about-img-1"><img src="{{ $s->media_url }}" alt="{{ $s->heading }}" style="border-radius:18px;"></div>
                    </div>
                </div>
            @endif
            <div class="{{ $s->media_url ? 'col-lg-6' : 'col-lg-10 mx-auto text-center' }}">
                <div class="about-content">
                    <div class="section-heading mb-40">
                        @if($s->eyebrow)<h4 class="sub-heading wow fade-in-bottom"><span class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>{{ $s->eyebrow }}</h4>@endif
                        <h2 class="section-title wow fade-in-bottom" data-wow-delay="300ms">{!! $s->heading !!}</h2>
                        @if($s->body)<div class="mt-20 wow fade-in-bottom" data-wow-delay="400ms">{!! $s->body !!}</div>
                        @elseif($s->subheading)<p class="mt-20 wow fade-in-bottom" data-wow-delay="400ms">{{ $s->subheading }}</p>@endif
                    </div>
                    @php $counters = $s->get('counters', []); @endphp
                    @if($counters)
                        <div class="about-counter-items wow fade-in-bottom" data-wow-delay="500ms" style="display:flex;gap:40px;flex-wrap:wrap;">
                            @foreach($counters as $c)
                                <div class="about-counter-item">
                                    <h3 class="title"><span class="odometer" data-count="{{ data_get($c, 'value', 0) }}">0</span>{{ data_get($c, 'suffix', '') }}</h3>
                                    <p>{{ data_get($c, 'label') }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
