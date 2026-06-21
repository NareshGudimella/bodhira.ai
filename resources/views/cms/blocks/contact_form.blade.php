@php
    $email = cms_setting('contact.email');
    $phone = cms_setting('contact.phone');
    $whatsapp = cms_setting('contact.whatsapp');
    $address = cms_setting('contact.address');
    $map = cms_setting('contact.map_embed');
@endphp
<section class="contact-section pt-120 pb-120" @if($s->key) id="{{ $s->key }}" @endif>
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-5">
                <div class="section-heading mb-30">
                    @if($s->eyebrow)<h4 class="sub-heading"><span class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>{{ $s->eyebrow }}</h4>@endif
                    <h2 class="section-title">{!! $s->heading ?: 'Get in touch' !!}</h2>
                    @if($s->subheading)<p class="mt-15">{{ $s->subheading }}</p>@endif
                </div>
                <ul class="list-unstyled" style="display:flex;flex-direction:column;gap:18px;">
                    @if($address)<li class="d-flex" style="gap:14px;"><i class="fa-solid fa-location-dot" style="color:#A87840;font-size:20px;"></i><span style="color:#4a3a2e;">{{ $address }}</span></li>@endif
                    @if($phone)<li class="d-flex" style="gap:14px;"><i class="fa-solid fa-phone" style="color:#A87840;font-size:20px;"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" style="color:#4a3a2e;">{{ $phone }}</a></li>@endif
                    @if($whatsapp)<li class="d-flex" style="gap:14px;"><i class="fab fa-whatsapp" style="color:#25D366;font-size:20px;"></i><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" rel="noopener" style="color:#4a3a2e;">{{ $whatsapp }}</a></li>@endif
                    @if($email)<li class="d-flex" style="gap:14px;"><i class="fa-solid fa-envelope" style="color:#A87840;font-size:20px;"></i><a href="mailto:{{ $email }}" style="color:#4a3a2e;">{{ $email }}</a></li>@endif
                </ul>
            </div>
            <div class="col-lg-7">
                @if(session('status'))
                    <div class="alert" style="background:#ECFDF5;color:#059669;border:1px solid #6EE7B7;padding:14px 18px;border-radius:12px;margin-bottom:20px;">{{ session('status') }}</div>
                @endif
                <form method="POST" action="{{ route('contact.submit') }}" style="background:#fff;border:1px solid #f0e9e0;border-radius:20px;padding:34px;box-shadow:0 16px 40px -24px rgba(42,14,19,.3);">
                    @csrf
                    <div class="row gy-3">
                        <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Your name" value="{{ old('name') }}" required style="height:52px;border-radius:12px;"></div>
                        <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email address" value="{{ old('email') }}" required style="height:52px;border-radius:12px;"></div>
                        <div class="col-md-6"><input type="text" name="phone" class="form-control" placeholder="Phone (optional)" value="{{ old('phone') }}" style="height:52px;border-radius:12px;"></div>
                        <div class="col-md-6"><input type="text" name="subject" class="form-control" placeholder="Subject" value="{{ old('subject') }}" style="height:52px;border-radius:12px;"></div>
                        <div class="col-12"><textarea name="message" rows="5" class="form-control" placeholder="Your message" required style="border-radius:12px;">{{ old('message') }}</textarea></div>
                        <div class="col-12"><button type="submit" class="ed-primary-btn">Send message</button></div>
                    </div>
                </form>
            </div>
        </div>
        @if($map)
            <div class="mt-50" style="border-radius:18px;overflow:hidden;">{!! $map !!}</div>
        @endif
    </div>
</section>
