@php
    $testimonials = \App\Models\Cms\Testimonial::active()->orderBy('sort_order')->get();
@endphp
@if($testimonials->isNotEmpty())
<section class="testimonial-section pt-120 pb-120" @if($s->key) id="{{ $s->key }}" @endif>
    <div class="container">
        <div class="section-heading text-center mb-50">
            @if($s->eyebrow)<h4 class="sub-heading"><span class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>{{ $s->eyebrow }}</h4>@endif
            <h2 class="section-title wow fade-in-bottom">{!! $s->heading !!}</h2>
        </div>
        <div class="row gy-4">
            @foreach($testimonials as $t)
                <div class="col-lg-4 col-md-6">
                    <div class="wow fade-in-bottom h-100" style="background:#fff;border:1px solid #f0e9e0;border-radius:18px;padding:30px;box-shadow:0 10px 30px -20px rgba(42,14,19,.25);">
                        <div style="color:#E0A95B;margin-bottom:14px;font-size:14px;">
                            @for($i = 0; $i < 5; $i++)<i class="fa-{{ $i < $t->rating ? 'solid' : 'regular' }} fa-star"></i>@endfor
                        </div>
                        <p style="color:#4a3a2e;font-size:15.5px;font-style:italic;">“{{ $t->quote }}”</p>
                        <div class="d-flex align-items-center mt-20" style="gap:12px;">
                            @if($t->avatar_url)
                                <img src="{{ $t->avatar_url }}" alt="{{ $t->name }}" style="width:48px;height:48px;border-radius:50%;object-fit:cover;">
                            @else
                                <span style="display:inline-grid;place-items:center;width:48px;height:48px;border-radius:50%;background:#FDF4E8;color:#A87840;font-weight:700;">{{ strtoupper(substr($t->name,0,1)) }}</span>
                            @endif
                            <div>
                                <h4 style="font-size:16px;margin:0;color:#2A0E13;">{{ $t->name }}</h4>
                                <span style="font-size:13px;color:#9b8674;">{{ trim($t->role.($t->company ? ', '.$t->company : ''), ', ') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
