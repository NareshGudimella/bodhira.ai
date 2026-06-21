@php $items = $s->get('items', []); @endphp
@if($items)
<section class="logo-section pt-80 pb-80" @if($s->key) id="{{ $s->key }}" @endif style="background:#FBF7F1;">
    <div class="container">
        @if($s->heading)<div class="text-center mb-40"><h4 class="sub-heading">{{ $s->heading }}</h4></div>@endif
        <div class="row align-items-center justify-content-center gy-4">
            @foreach($items as $logo)
                <div class="col-lg-2 col-md-3 col-4 text-center">
                    @php $img = is_array($logo) ? data_get($logo, 'image') : $logo; $url = data_get($logo, 'url'); @endphp
                    @if($url)<a href="{{ $url }}" target="_blank" rel="noopener">@endif
                        <img src="{{ $img }}" alt="logo" style="max-height:48px;width:auto;opacity:.7;filter:grayscale(1);transition:.25s;" onmouseover="this.style.opacity=1;this.style.filter='none'" onmouseout="this.style.opacity=.7;this.style.filter='grayscale(1)'">
                    @if($url)</a>@endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
