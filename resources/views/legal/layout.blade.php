@extends('layouts.app')

@section('content')
    <section class="page-header">
        <div class="bg-item">
            <div class="bg-img" data-background="assets/img/bg-img/page-header-bg.png"></div>
            <div class="overlay"></div>
            <div class="shapes">
                <div class="shape shape-1"><img src="{{ asset_v('assets/img/shapes/page-header-shape-1.png') }}" alt="shape"></div>
                <div class="shape shape-2"><img src="{{ asset_v('assets/img/shapes/page-header-shape-2.png') }}" alt="shape"></div>
                <div class="shape shape-3"><img src="{{ asset_v('assets/img/shapes/page-header-shape-3.png') }}" alt="shape"></div>
            </div>
        </div>
        <div class="container">
            <div class="page-header-content">
                <h1 class="title">@yield('legal_heading', 'Legal')</h1>
                <h4 class="sub-title"><a class="home" href="{{ url('/') }}">Home </a><span class="icon">/</span><a
                        class="inner-page" href="{{ url()->current() }}"> @yield('legal_heading', 'Legal')</a></h4>
            </div>
        </div>
    </section>
    <!-- ./ page-header -->

    <section class="pt-120 pb-120">
        <div class="container">
            <div class="legal-doc">
                <p class="legal-updated">Last updated: {{ date('F j, Y') }}</p>
                @yield('legal')
            </div>
        </div>
    </section>

    <style>
        .legal-doc { max-width: 880px; margin: 0 auto; }
        .legal-doc .legal-updated { color:#9b8674; font-size:13px; letter-spacing:.2px; margin-bottom:30px; }
        .legal-doc h2 { font-family:'Poppins',sans-serif; font-size:21px; font-weight:700; color:var(--brand-maroon-dark,#3E0F16); margin-top:34px; margin-bottom:12px; }
        .legal-doc p, .legal-doc li { font-size:15.5px; color:#5b4a3d; line-height:1.78; margin-bottom:10px; }
        .legal-doc ul, .legal-doc ol { padding-left:22px; margin-bottom:16px; }
        .legal-doc li { margin-bottom:8px; }
        .legal-doc a { color:var(--brand-gold-2,#9a6b2f); font-weight:600; }
        .legal-doc a:hover { text-decoration:underline; }
        .legal-doc b, .legal-doc strong { color:var(--brand-maroon-dark,#3E0F16); }
    </style>
@endsection
