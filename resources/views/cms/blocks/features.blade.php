@php
    $features = \App\Models\Cms\Feature::active()->orderBy('sort_order')->get();
@endphp
@if($features->isNotEmpty())
<section class="feature-course pt-120 pb-120" @if($s->key) id="{{ $s->key }}" @endif style="background:#FBF7F1;">
    <div class="container">
        <div class="section-heading text-center mb-50">
            @if($s->eyebrow)<h4 class="sub-heading"><span class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>{{ $s->eyebrow }}</h4>@endif
            <h2 class="section-title wow fade-in-bottom">{!! $s->heading !!}</h2>
            @if($s->subheading)<p class="mt-15">{{ $s->subheading }}</p>@endif
        </div>
        <div class="row gy-4">
            @foreach($features as $feature)
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex wow fade-in-bottom h-100" style="gap:18px;background:#fff;border-radius:16px;padding:26px;border:1px solid #f0e9e0;">
                        <span style="flex:none;display:inline-grid;place-items:center;width:52px;height:52px;border-radius:14px;background:{{ $feature->color ?: '#FDF4E8' }};color:#A87840;font-size:20px;">
                            <i class="fa-solid {{ $feature->icon ?: 'fa-circle-check' }}"></i>
                        </span>
                        <div>
                            <h3 class="title" style="font-size:18px;margin-bottom:6px;color:#2A0E13;">{{ $feature->title }}</h3>
                            <p style="color:#6b5847;font-size:14.5px;margin:0;">{{ $feature->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
