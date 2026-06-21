@php
    $faqs = \App\Models\Cms\Faq::active()->orderBy('sort_order')->get();
    $uid = 'faq-'.$s->id;
@endphp
@if($faqs->isNotEmpty())
<section class="faq-section pt-120 pb-120" @if($s->key) id="{{ $s->key }}" @endif style="background:#FBF7F1;">
    <div class="container">
        <div class="section-heading text-center mb-50">
            @if($s->eyebrow)<h4 class="sub-heading"><span class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>{{ $s->eyebrow }}</h4>@endif
            <h2 class="section-title wow fade-in-bottom">{!! $s->heading !!}</h2>
        </div>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="{{ $uid }}">
                    @foreach($faqs as $i => $faq)
                        <div class="accordion-item" style="background:#fff;border:1px solid #f0e9e0;border-radius:14px;margin-bottom:14px;overflow:hidden;">
                            <h2 class="accordion-header" id="{{ $uid }}-h{{ $i }}">
                                <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $uid }}-c{{ $i }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" style="font-weight:600;color:#2A0E13;box-shadow:none;background:#fff;">
                                    {{ $faq->question }}
                                </button>
                            </h2>
                            <div id="{{ $uid }}-c{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#{{ $uid }}">
                                <div class="accordion-body" style="color:#6b5847;">{!! nl2br(e($faq->answer)) !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif
