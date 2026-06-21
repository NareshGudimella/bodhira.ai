@extends('layouts.app')

@section('title', 'About Bodhira.ai — Built for Schools, Students & Parents')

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
                <h1 class="title">About Us</h1>
                <h4 class="sub-title"><a class="home" href="{{ url('/') }}">Home </a><span class="icon">/</span><a
                        class="inner-page" href="{{ url('/about') }}"> About Us</a></h4>
            </div>
        </div>
    </section>
    <!-- ./ page-header -->

    <section class="about-section pt-120 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-12">
                    <div class="about-img-wrap wow fade-in-left" data-wow-delay="400ms">
                        <div class="about-img-1">
                            <img src="{{ asset_v('assets/img/images/about-img-1.jpg') }}" alt="about">
                            <div class="video-btn">
                                <a class="video-popup venobox" data-autoplay="true" data-vbtype="video"
                                    href="https://youtu.be/JwC-Qx1lJso">
                                    <div class="play-btn">
                                        <i class="fa-sharp fa-solid fa-play"></i>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="about-img-2">
                            <img src="{{ asset_v('assets/img/images/about-img-2.jpg') }}" alt="about">
                        </div>
                        <div class="about-contact">
                            <div class="icon"><i class="fa-sharp fa-regular fa-phone-volume"></i></div>
                            <div class="content">
                                <span>Institutional Support</span>
                                <a href="tel:+918000000000">+91 80000 00000</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12">
                    <div class="about-content">
                        <div class="section-heading mb-40">
                            <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span
                                    class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>How Bodhira.ai Works</h4>
                            <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Made for Schools. Built Around<br>Students, Teachers &amp; <span>Parents.</span></h2>
                            <p class="mt-20 wow fade-in-bottom" data-wow-delay="500ms">Bodhira.ai is not just another LMS platform — it is a complete digital learning infrastructure built
                                for schools and educational institutions that want to modernize learning, streamline
                                operations, and improve student engagement. The platform brings learning management,
                                academic workflows, performance analytics, AI-powered tools, parent engagement, and
                                institution administration together in one integrated environment.</p>
                        </div>
                        <div class="about-counter-items wow fade-in-bottom" data-wow-delay="600ms">
                            <div class="about-counter-item">
                                <div class="icon"><img src="{{ asset_v('assets/img/icon/about-1.png') }}" alt="about"></div>
                                <div class="content">
                                    <h3 class="title"><span class="odometer" data-count="9.5">0</span><span
                                            class="number">k+</span></h3>
                                    <p>Students learning every day<br>across partner schools</p>
                                </div>
                            </div>
                            <div class="about-counter-item">
                                <div class="icon"><img src="{{ asset_v('assets/img/icon/about-2.png') }}" alt="about"></div>
                                <div class="content">
                                    <h3 class="title"><span class="odometer" data-count="6.7">0</span><span
                                            class="number">k+</span></h3>
                                    <p>Students learning every day<br>across partner schools</p>
                                </div>
                            </div>
                        </div>
                        <div class="about-btn wow fade-in-bottom" data-wow-delay="700ms">
                            <a href="{{ route('login') }}" class="ed-primary-btn">Sign In</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ about-section -->

    <section class="about-feature pt-120 pb-120">
        <div class="container">
            <div class="section-heading text-center">
                <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                            class="fa-sharp fa-solid fa-bolt"></i></span>What Drives Us</h4>
                <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Built on a Simple Belief About <span>Learning</span>
                </h2>
            </div>
            <div class="row gy-lg-0 gy-5">
                <div class="col-lg-4 col-md-6">
                    <div class="about-feature-card">
                        <div class="icon"><i class="fa-solid fa-eye"></i></div>
                        <div class="content">
                            <h3 class="title">Our Vision</h3>
                            <p>To create a world where every child can understand, enjoy, and excel in learning through technology-driven, visual, and accessible education.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="about-feature-card">
                        <div class="icon"><i class="fa-solid fa-bullseye"></i></div>
                        <div class="content">
                            <h3 class="title">Our Mission</h3>
                            <p>To empower schools, teachers, students and parents with a unified platform that turns complex concepts into engaging experiences through visual content, AI assistance and personalized learning pathways.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="about-feature-card">
                        <div class="icon"><i class="fa-solid fa-lightbulb"></i></div>
                        <div class="content">
                            <h3 class="title">Understood, Not Memorized</h3>
                            <p>Students learn better when they can see, experience and interact with concepts. We turn lessons into visual experiences that improve comprehension, retention and confidence.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ about-feature -->

    <section class="counter-section">
        <div class="container">
            <div class="row counter-wrap gy-lg-0 gy-5">
                <div class="col-lg-3 col-md-6">
                    <div class="counter-item item-1 white-content">
                        <span class="counter-ico"><i class="fa-solid fa-user-graduate"></i></span>
                        <h3 class="title"><span class="odometer" data-count="3,192">0</span>+</h3>
                        <p>Students Onboarded</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="counter-item white-content">
                        <span class="counter-ico"><i class="fa-solid fa-chalkboard-user"></i></span>
                        <h3 class="title"><span class="odometer" data-count="15,485">0</span>+</h3>
                        <p>Lessons Delivered</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="counter-item white-content">
                        <span class="counter-ico"><i class="fa-solid fa-face-smile"></i></span>
                        <h3 class="title"><span class="odometer" data-count="97.55">0</span>%</h3>
                        <p>School Satisfaction</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="counter-item item-4 white-content">
                        <span class="counter-ico"><i class="fa-solid fa-school"></i></span>
                        <h3 class="title"><span class="odometer" data-count="200">0</span>+</h3>
                        <p>Partner Schools</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ counter-section -->

    @php
        // Driven by the CMS → Team manager (falls back to the role cards if no members are added).
        $cmsTeam = \App\Models\Cms\TeamMember::active()->orderBy('sort_order')->orderBy('id')->get();
    @endphp
    <section class="team-section pt-120 pb-120">
        <div class="container">
            <div class="section-heading text-center">
                @if($cmsTeam->isNotEmpty())
                    <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                                class="fa-sharp fa-solid fa-bolt"></i></span>The People Behind Bodhira.ai</h4>
                    <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Meet the Team</h2>
                @else
                    <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                                class="fa-sharp fa-solid fa-bolt"></i></span>Dashboards Built for Each Role</h4>
                    <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Designed Around the People Who Use It Every Day</h2>
                @endif
            </div>
            <div class="row gy-lg-0 gy-4 justify-content-center">
                @forelse($cmsTeam as $m)
                    <div class="col-lg-3 col-md-6">
                        <div class="team-item-3 team-item-5">
                            <div class="team-thumb">
                                <div class="shape"><img src="{{ asset_v('assets/img/shapes/team-shape-3.png') }}" alt="team"></div>
                                <div class="team-men">
                                    <img src="{{ $m->photo_url ?: asset_v('assets/img/team/team-men-'.(($loop->index % 4) + 1).'.png') }}" alt="{{ $m->name }}">
                                </div>
                            </div>
                            <div class="team-content">
                                <h3 class="title">{{ $m->name }}</h3>
                                @if($m->role)<span>{{ $m->role }}</span>@endif
                                @if($m->bio)<p class="team-bio mt-2 mb-0" style="font-size:13px;line-height:1.6;opacity:.85;">{{ \Illuminate\Support\Str::limit($m->bio, 110) }}</p>@endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-lg-3 col-md-6">
                        <div class="team-item-3 team-item-5">
                            <div class="team-thumb">
                                <div class="shape"><img src="{{ asset_v('assets/img/shapes/team-shape-3.png') }}" alt="team"></div>
                                <div class="team-men">
                                    <img src="{{ asset_v('assets/img/team/team-men-1.png') }}" alt="team">
                                </div>
                            </div>
                            <div class="team-content">
                                <h3 class="title">Student</h3>
                                <span>See Their View</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="team-item-3 team-item-5">
                            <div class="team-thumb">
                                <div class="shape"><img src="{{ asset_v('assets/img/shapes/team-shape-3.png') }}" alt="team"></div>
                                <div class="team-men">
                                    <img src="{{ asset_v('assets/img/team/team-men-2.png') }}" alt="team">
                                </div>
                            </div>
                            <div class="team-content">
                                <h3 class="title">Teacher</h3>
                                <span>See Their View</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="team-item-3 team-item-5">
                            <div class="team-thumb">
                                <div class="shape"><img src="{{ asset_v('assets/img/shapes/team-shape-3.png') }}" alt="team"></div>
                                <div class="team-men">
                                    <img src="{{ asset_v('assets/img/team/team-men-3.png') }}" alt="team">
                                </div>
                            </div>
                            <div class="team-content">
                                <h3 class="title">Parent</h3>
                                <span>See Their View</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="team-item-3 team-item-5">
                            <div class="team-thumb">
                                <div class="shape"><img src="{{ asset_v('assets/img/shapes/team-shape-3.png') }}" alt="team"></div>
                                <div class="team-men">
                                    <img src="{{ asset_v('assets/img/team/team-men-4.png') }}" alt="team">
                                </div>
                            </div>
                            <div class="team-content">
                                <h3 class="title">School Admin</h3>
                                <span>See Their View</span>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- ./ team-section -->

    <section class="testimonial-section-3 pt-120 pb-120">
        <div class="shapes">
            <div class="shape shape-1"><img src="{{ asset_v('assets/img/shapes/testi-shape-3.png') }}" alt="shape"></div>
            <div class="shape shape-2"><img src="{{ asset_v('assets/img/shapes/testi-shape-4.png') }}" alt="shape"></div>
        </div>
        <div class="container">
            <div class="row gy-xl-0 gy-5 align-items-center">
                <div class="col-xl-5 col-lg-12">
                    <div class="testi-left-content white-content">
                        <div class="section-heading mb-20 white-content">
                            <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span
                                    class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>Why Bodhira.ai</h4>
                            <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">What Schools<br>Say About Bodhira.ai</h2>
                        </div>
                        <p class="mb-0 wow fade-in-bottom" data-wow-delay="500ms">A platform our students enjoy using, our teachers actually adopt, and our parents finally feel connected to — that is what Bodhira.ai delivered for us.</p>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-12">
                    <div class="testi-carousel-wrap-2">
                        <div class="testi-carousel-2 swiper">
                            @php
                                // Driven by the CMS → Testimonials manager (falls back to the sample if empty).
                                $cmsTestimonials = \App\Models\Cms\Testimonial::active()->orderBy('sort_order')->orderBy('id')->get();
                            @endphp
                            <div class="swiper-wrapper">
                                @forelse($cmsTestimonials as $t)
                                    <div class="swiper-slide">
                                        <div class="testi-item-3">
                                            @if($t->rating)
                                                <div class="testi-rating" style="color:#E2B873;font-size:14px;margin-bottom:12px;letter-spacing:2px;">
                                                    @for($i = 0; $i < $t->rating; $i++)<i class="fa-solid fa-star"></i>@endfor
                                                </div>
                                            @endif
                                            <p>"{{ $t->quote }}"</p>
                                            <div class="testi-author">
                                                <div class="testi-author-img">
                                                    <img src="{{ $t->avatar_url ?: asset_v('assets/img/images/testi-author-3.png') }}" alt="{{ $t->name }}">
                                                </div>
                                                <h4 class="name">{{ $t->name }} <span>{{ collect([$t->role, $t->company])->filter()->implode(', ') }}</span></h4>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="swiper-slide">
                                        <div class="testi-item-3">
                                            <h3 class="title">From the Principal's Office</h3>
                                            <p>"In two months, our students stopped asking for video tutorials elsewhere and parents stopped asking us 'is my child studying?' Bodhira.ai gave both sides answers."</p>
                                            <div class="testi-author">
                                                <div class="testi-author-img">
                                                    <img src="{{ asset_v('assets/img/images/testi-author-3.png') }}" alt="testi">
                                                </div>
                                                <h4 class="name">Mrs. Sharma <span>Principal, Partner School</span></h4>
                                            </div>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                        <div class="swiper-arrow">
                            <div class="swiper-nav swiper-next"><i class="fa-regular fa-arrow-left"></i></div>
                            <div class="swiper-nav swiper-prev"><i class="fa-regular fa-arrow-right"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ testimonial-section -->

    <section class="video-feature-section pt-120 pb-120">
        <div class="container">
            <div class="section-heading text-center">
                <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                            class="fa-sharp fa-solid fa-bolt"></i></span>Our Features</h4>
                <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">How Learning Happens on Bodhira.ai</h2>
            </div>
            <div class="row gy-md-0 gy-4">
                <div class="col-md-6">
                    <div class="video-feature text-center">
                        <div class="video-thumb">
                            <img src="{{ asset_v('assets/img/images/video-img-1.png') }}" alt="video">
                            <div class="video-btn">
                                <a class="video-popup venobox" data-autoplay="true" data-vbtype="video"
                                    href="https://youtu.be/JwC-Qx1lJso?feature=shared">
                                    <div class="play-btn">
                                        <i class="fa-sharp fa-solid fa-play"></i>
                                    </div>
                                    <div class="ripple"></div>
                                </a>
                            </div>
                        </div>
                        <div class="video-content">
                            <h3 class="title">Watch Lessons by Topic</h3>
                            <p>Every subject is broken down into lessons and<br> topics — students pick a topic, watch the video,<br> and finish a short quiz right after.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="video-feature text-center">
                        <div class="video-thumb">
                            <img src="{{ asset_v('assets/img/images/video-img-2.png') }}" alt="video">
                            <div class="video-btn">
                                <a class="video-popup venobox" data-autoplay="true" data-vbtype="video"
                                    href="https://youtu.be/JwC-Qx1lJso?feature=shared">
                                    <div class="play-btn">
                                        <i class="fa-sharp fa-solid fa-play"></i>
                                    </div>
                                    <div class="ripple"></div>
                                </a>
                            </div>
                        </div>
                        <div class="video-content">
                            <h3 class="title">Take a Quiz, Get Feedback</h3>
                            <p>Every subject is broken down into lessons and<br> topics — students pick a topic, watch the video,<br> and finish a short quiz right after.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ video-section -->
@endsection
