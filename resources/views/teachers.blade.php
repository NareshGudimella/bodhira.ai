@extends('layouts.app')

@section('title', 'Bodhira.ai - Modern Digital Learning Infrastructure')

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
                <h1 class="title">Our Instructor</h1>
                <h4 class="sub-title"><a class="home" href="{{ url('/') }}">Home </a><span class="icon">/</span><a
                        class="inner-page" href="team.html"> Our Instructor</a></h4>
            </div>
        </div>
    </section>
    <!-- ./ page-header -->

    @php
        // Driven by the CMS → Team manager (falls back to sample instructors if no members are added).
        $cmsTeam = \App\Models\Cms\TeamMember::active()->orderBy('sort_order')->orderBy('id')->get();
        $fallbackInstructors = [
            ['William Samuel', 'team-5'], ['Olivia Sophia', 'team-6'], ['Jacob Mason', 'team-7'],
            ['Amelia Grace', 'team-8'], ['Mason Logan', 'team-1'], ['Isabella Charlotte', 'team-4'],
        ];
    @endphp
    <section class="team-section pt-120 pb-120">
        <div class="container">
            <div class="row gy-4 justify-content-center">
                @forelse($cmsTeam as $m)
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="team-item-2 wow fade-in-bottom" data-wow-delay="{{ 200 + ($loop->index % 3) * 150 }}ms">
                            <div class="team-thumb">
                                <img src="{{ $m->photo_url ?: asset_v('assets/img/team/team-'.(($loop->index % 8) + 1).'.png') }}" alt="{{ $m->name }}">
                                <div class="team-content">
                                    <div class="instructor-info">
                                        <h3 class="title">{{ $m->name }}</h3>
                                        @if($m->role)<span>{{ $m->role }}</span>@endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    @foreach($fallbackInstructors as $i => $f)
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <div class="team-item-2 wow fade-in-bottom" data-wow-delay="{{ 200 + ($i % 3) * 150 }}ms">
                                <div class="team-thumb">
                                    <img src="{{ asset_v('assets/img/team/'.$f[1].'.png') }}" alt="team">
                                    <div class="team-content">
                                        <div class="instructor-info">
                                            <h3 class="title">{{ $f[0] }}</h3>
                                            <span>Instructor</span>
                                        </div>
                                        <div class="team-social">
                                            <div class="expand">
                                                <i class="fa-solid fa-share-nodes"></i>
                                            </div>
                                            <ul class="social-list">
                                                <li><a href="#" class="facebook"><i class="fab fa-facebook-f"></i></a></li>
                                                <li><a href="#" class="google"><i class="fab fa-twitter"></i></a></li>
                                                <li><a href="#" class="twitter"><i class="fab fa-behance"></i></a></li>
                                                <li><a href="#" class="pinterest"><i class="fab fa-pinterest-p"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>
    <!-- ./ team-section -->
@endsection
