@php $items = $s->get('items', []); @endphp
@if($items)
<section class="counter-section pt-90 pb-90" @if($s->key) id="{{ $s->key }}" @endif style="background:linear-gradient(120deg,#2A0E13,#1A0A0C);">
    <div class="container">
        @if($s->heading)
            <div class="section-heading text-center white-content mb-50">
                @if($s->eyebrow)<h4 class="sub-heading">{{ $s->eyebrow }}</h4>@endif
                <h2 class="section-title" style="color:#fff;">{!! $s->heading !!}</h2>
            </div>
        @endif
        <div class="row counter-wrap gy-5 text-center">
            @foreach($items as $item)
                <div class="col-lg-3 col-md-6">
                    <div class="counter-item white-content wow fade-in-bottom">
                        <h2 class="title" style="color:#C49560;font-size:44px;">{{ data_get($item, 'value') }}</h2>
                        <p style="color:rgba(255,255,255,.85);">{{ data_get($item, 'label') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
