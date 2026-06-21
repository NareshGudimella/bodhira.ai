@php
    $team = \App\Models\Cms\TeamMember::active()->orderBy('sort_order')->get();
@endphp
@if($team->isNotEmpty())
<section class="team-section pt-120 pb-120" @if($s->key) id="{{ $s->key }}" @endif>
    <div class="container">
        <div class="section-heading text-center mb-50">
            @if($s->eyebrow)<h4 class="sub-heading"><span class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>{{ $s->eyebrow }}</h4>@endif
            <h2 class="section-title wow fade-in-bottom">{!! $s->heading !!}</h2>
        </div>
        <div class="row gy-4">
            @foreach($team as $member)
                <div class="col-lg-3 col-md-6">
                    <div class="text-center wow fade-in-bottom" style="background:#fff;border:1px solid #f0e9e0;border-radius:18px;padding:24px;">
                        <div style="width:120px;height:120px;border-radius:50%;margin:0 auto 16px;overflow:hidden;background:#FDF4E8;display:grid;place-items:center;">
                            @if($member->photo_url)
                                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" style="width:100%;height:100%;object-fit:cover;">
                            @else
                                <i class="fa-solid fa-user" style="font-size:40px;color:#C49560;"></i>
                            @endif
                        </div>
                        <h3 class="title" style="font-size:18px;color:#2A0E13;margin-bottom:4px;">{{ $member->name }}</h3>
                        <span style="font-size:13.5px;color:#9b8674;">{{ $member->role }}</span>
                        @if(is_array($member->socials) && count($member->socials))
                            <ul class="list-inline mt-15" style="display:flex;gap:12px;justify-content:center;padding:0;list-style:none;">
                                @foreach($member->socials as $platform => $url)
                                    @if($url)<li><a href="{{ $url }}" target="_blank" rel="noopener" style="color:#A87840;"><i class="fab fa-{{ $platform }}"></i></a></li>@endif
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
