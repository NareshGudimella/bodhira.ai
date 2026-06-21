<section class="rich-text-section pt-90 pb-90" @if($s->key) id="{{ $s->key }}" @endif>
    <div class="container">
        <div class="row">
            <div class="col-lg-9 mx-auto">
                @if($s->eyebrow || $s->heading)
                    <div class="section-heading mb-30 text-center">
                        @if($s->eyebrow)<h4 class="sub-heading"><span class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>{{ $s->eyebrow }}</h4>@endif
                        @if($s->heading)<h2 class="section-title wow fade-in-bottom">{!! $s->heading !!}</h2>@endif
                    </div>
                @endif
                @if($s->subheading)<p class="text-center mb-30" style="color:#6b5847;font-size:17px;">{{ $s->subheading }}</p>@endif
                @if($s->body)<div class="rich-content" style="color:#4a3a2e;line-height:1.8;">{!! $s->body !!}</div>@endif
            </div>
        </div>
    </div>
</section>
