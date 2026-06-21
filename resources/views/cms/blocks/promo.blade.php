@php $cta = $s->get('primary_cta'); @endphp
<section class="promo-section pt-100 pb-100 overflow-hidden" @if($s->key) id="{{ $s->key }}" @endif
    style="background:linear-gradient(120deg,#2A0E13,#3a1620);@if($s->media_url) background-image:linear-gradient(120deg,rgba(42,14,19,.92),rgba(58,22,32,.85)),url('{{ $s->media_url }}');background-size:cover;background-position:center;@endif">
    <div class="container">
        <div class="section-heading promo-heading text-center white-content">
            @if($s->eyebrow)<h4 class="sub-heading" style="color:#E0A95B;">{{ $s->eyebrow }}</h4>@endif
            <h2 class="section-title wow fade-in-bottom" style="color:#fff;">{!! $s->heading !!}</h2>
            @if($s->subheading)<p class="mt-15" style="color:rgba(255,255,255,.85);max-width:680px;margin-inline:auto;">{{ $s->subheading }}</p>@endif
            @if($cta)
                <div class="mt-30"><a href="{{ data_get($cta, 'url', '#') }}" class="ed-primary-btn">{{ data_get($cta, 'label', 'Learn more') }}</a></div>
            @endif
        </div>
    </div>
</section>
