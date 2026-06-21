@php
    $primary = $s->get('primary_cta');
    $secondary = $s->get('secondary_cta');
@endphp
<section class="cta-section pt-90 pb-90" @if($s->key) id="{{ $s->key }}" @endif>
    <div class="container">
        <div class="wow fade-in-bottom text-center" style="background:linear-gradient(135deg,#C49560,#A87840);border-radius:24px;padding:56px 28px;color:#fff;box-shadow:0 24px 60px -24px rgba(168,120,64,.6);">
            <h2 class="section-title" style="color:#fff;">{!! $s->heading !!}</h2>
            @if($s->subheading)<p class="mt-15" style="color:rgba(255,255,255,.9);max-width:600px;margin-inline:auto;">{{ $s->subheading }}</p>@endif
            <div class="mt-30 d-flex justify-content-center flex-wrap" style="gap:14px;">
                @if($primary)<a href="{{ data_get($primary, 'url', '#') }}" class="ed-primary-btn" style="background:#2A0E13;border-color:#2A0E13;">{{ data_get($primary, 'label', 'Get Started') }}</a>@endif
                @if($secondary)<a href="{{ data_get($secondary, 'url', '#') }}" class="ed-primary-btn" style="background:transparent;border:1px solid #fff;">{{ data_get($secondary, 'label') }}</a>@endif
            </div>
        </div>
    </div>
</section>
