@php
    $limit = (int) ($s->get('limit') ?: 8);
    $services = \App\Models\Cms\Service::active()->orderBy('sort_order')->limit($limit)->get();
@endphp
@if($services->isNotEmpty())
<section class="course-category pt-120 pb-120" @if($s->key) id="{{ $s->key }}" @endif>
    <div class="container">
        <div class="section-heading text-center mb-50">
            @if($s->eyebrow)<h4 class="sub-heading"><span class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>{{ $s->eyebrow }}</h4>@endif
            <h2 class="section-title wow fade-in-bottom">{!! $s->heading !!}</h2>
            @if($s->subheading)<p class="mt-15">{{ $s->subheading }}</p>@endif
        </div>
        <div class="row gy-4">
            @foreach($services as $service)
                <div class="col-lg-3 col-md-6">
                    <div class="wow fade-in-bottom h-100" style="background:#fff;border:1px solid #f0e9e0;border-radius:18px;padding:32px 26px;box-shadow:0 10px 30px -18px rgba(42,14,19,.25);transition:.25s;">
                        <span style="display:inline-grid;place-items:center;width:60px;height:60px;border-radius:16px;background:linear-gradient(135deg,#FDF4E8,#FBE8CF);color:#A87840;font-size:24px;margin-bottom:18px;">
                            <i class="fa-solid {{ $service->icon ?: 'fa-graduation-cap' }}"></i>
                        </span>
                        <h3 class="title" style="font-size:20px;margin-bottom:10px;"><a href="#" style="color:#2A0E13;">{{ $service->title }}</a></h3>
                        <p style="color:#6b5847;font-size:15px;">{{ $service->excerpt }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
