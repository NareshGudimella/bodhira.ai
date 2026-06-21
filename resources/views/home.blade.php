@extends('layouts.app')

@section('title', 'Bodhira.ai — Modern Digital Learning for Schools')

@section('content')
<section class="hero-section overflow-hidden">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-12">
                    <div class="hero-content">
                        <div class="section-heading mb-40">
                            <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span
                                    class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>Welcome to
                                Bodhira.ai</h4>
                            <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Every Child's Learning <span>Begins Here</span></h2>
                            <p class="mt-20 wow fade-in-bottom" data-wow-delay="450ms">Transforming education through
                                visual learning, AI-powered insights and interactive digital experiences. Bodhira.ai is a
                                complete learning ecosystem where every child can <strong>Learn. Visualize. Understand. Excel.</strong></p>
                        </div>
                        <div class="hero-btn-wrap">
                            <a href="{{ url('/contact') }}" class="ed-primary-btn">Book a Demo</a>
                            <a href="{{ route('register.student') }}" class="ed-primary-btn" style="background:#fff !important;color:#5C1A26 !important;border:1px solid #C49560 !important;">Get Started</a>
                        </div>
                        <div class="hero-author">
                            <ul>
                                <li><img src="{{ asset_v('assets/img/images/hero-author-1.png') }}" alt="img"></li>
                                <li><img src="{{ asset_v('assets/img/images/hero-author-2.png') }}" alt="img"></li>
                                <li><img src="{{ asset_v('assets/img/images/hero-author-3.png') }}" alt="img"></li>
                                <li><img src="{{ asset_v('assets/img/images/hero-author-4.png') }}" alt="img"></li>
                            </ul>
                            <h5><span>50k+</span>Students Learning</h5>
                        </div>
                        <h4 class="bottom-text">Trusted by <span>200+</span> Schools across India</h4>
                    </div>
                </div>
                <div class="col-lg-5 col-md-12">
                    <div class="hero-img-wrap">
                        <div class="hero-img">
                            <img src="{{ asset_v('assets/img/portrait-happy-cute-little-indian-260nw-2542824705.jpg') }}" alt="hero">
                        </div>
                        <div class="hero-text-element">
                            <h3 class="title"><span class="odometer" data-count="256">0</span><span
                                    class="number">+</span></h3>
                            <p>Subjects & Topics</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ hero-section -->

    <section class="about-section pt-120 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-12">
                    <div class="about-img-wrap wow fade-in-left" data-wow-delay="400ms">
                        <div class="about-img-1">
                            <img src="{{ asset_v('assets/img/images/about-img-1.jpg') }}" alt="about">
                            <div class="video-btn">
                                <a class="video-popup venobox" data-autoplay="true" data-vbtype="video"
                                    href="{{ asset('assets/'.rawurlencode('Nationalism_of_india_Chapter_01_v01 (1).mp4')).'?v='.(@filemtime(public_path('assets/Nationalism_of_india_Chapter_01_v01 (1).mp4')) ?: '') }}">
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
                                <span>School Support</span>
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
                            <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">How Bodhira.ai Works for<br>Your <span>School, Students &amp; Parents</span></h2>
                            <p class="mt-20 wow fade-in-bottom" data-wow-delay="500ms">Bodhira.ai brings learning management, academic workflows, AI-powered tools, performance analytics,
                                parent engagement, and institution-wide administration together in a single integrated
                                environment — empowering students to learn smarter, teachers to teach efficiently, and
                                institutions to operate effortlessly.</p>
                        </div>
                        <div class="about-counter-items wow fade-in-bottom" data-wow-delay="600ms">
                            <div class="about-counter-item">
                                <div class="icon"><img src="{{ asset_v('assets/img/icon/about-1.png') }}" alt="about"></div>
                                <div class="content">
                                    <h3 class="title"><span class="odometer" data-count="9.5">0</span><span
                                            class="number">k+</span></h3>
                                    <p>Students actively learning<br>across partner schools</p>
                                </div>
                            </div>
                            <div class="about-counter-item">
                                <div class="icon"><img src="{{ asset_v('assets/img/icon/about-2.png') }}" alt="about"></div>
                                <div class="content">
                                    <h3 class="title"><span class="odometer" data-count="6.7">0</span><span
                                            class="number">k+</span></h3>
                                    <p>Students actively learning<br>across partner schools</p>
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

    <section class="course-category pt-120 pb-120">
        <div class="container">
            @php
                $subjects = [
                    ['fa-calculator', 'Mathematics', 'Concepts, practice & tests'],
                    ['fa-flask', 'Science', 'Physics • Chemistry • Biology'],
                    ['fa-book-open', 'English', 'Reading, grammar & writing'],
                    ['fa-pen-fancy', 'Hindi', 'व्याकरण एवं साहित्य'],
                    ['fa-earth-asia', 'Social Studies', 'History, Civics & Geography'],
                    ['fa-laptop-code', 'Computer Science', 'Coding & digital skills'],
                    ['fa-seedling', 'EVS / GK', 'Environment & awareness'],
                    ['fa-language', 'Sanskrit', 'Language & grammar'],
                    ['fa-brain', 'Mental Maths', 'Speed & reasoning'],
                ];
                $classes = [
                    ['fa-shapes', 'Class 1 – 5 (Primary)'],
                    ['fa-book', 'Class 6 – 8 (Middle)'],
                    ['fa-graduation-cap', 'Class 9 – 10 (Secondary)'],
                    ['fa-user-graduate', 'Class 11 – 12 (Sr. Secondary)'],
                ];
            @endphp
            <div class="subj-stage wow fade-in-bottom" data-wow-delay="300ms">
                <img class="subj-girl" src="{{ asset_v('assets/img/images/subjects-student.webp') }}"
                    alt="A school student showing the subjects available on Bodhira.ai">
                <div class="subj-board">
                    <div class="section-heading">
                        <h4 class="sub-heading"><span class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>Subjects Available</h4>
                        <h2 class="section-title">Every Major Subject. Every Class. One Platform.</h2>
                    </div>
                    <div class="subj-grid subj-grid--two">
                        @foreach($subjects as $s)
                            <div class="subj-card">
                                <span class="subj-ic"><i class="fa-solid {{ $s[0] }}"></i></span>
                                <span class="subj-meta">
                                    <span class="subj-name">{{ $s[1] }}</span>
                                    <span class="subj-sub">{{ $s[2] }}</span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <div class="subj-classes">
                        <span class="subj-classes-label">Browse by class</span>
                        @foreach($classes as $c)
                            <span class="subj-chip"><i class="fa-solid {{ $c[0] }}"></i>{{ $c[1] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ course-category -->

    <section class="promo-section pt-120 pb-120 overflow-hidden">
        <div class="bg-item">
            <div class="bg-shape-1"></div>
            <div class="bg-shape-2"></div>
        </div>
        <div class="shapes">
            <div class="shape shape-1"><img src="{{ asset_v('assets/img/shapes/promo-shape-1.png') }}" alt="shape"></div>
            <div class="shape shape-2"><img src="{{ asset_v('assets/img/shapes/promo-shape-2.png') }}" alt="shape"></div>
        </div>
        <div class="container">
            <div class="section-heading promo-heading text-center white-content">
                <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                            class="fa-sharp fa-solid fa-bolt"></i></span>Why Schools Choose Bodhira.ai</h4>
                <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Built Around the Way Your School Already Teaches
                </h2>
            </div>
            <div class="row gy-lg-0 gy-4 justify-content-center promo-wrap">
                <div class="col-lg-4 col-md-6">
                    <div class="promo-item white-content wow fade-in-bottom" data-wow-delay="200ms">
                        <div class="promo-thumb">
                            <img class="main-img" src="{{ asset_v('assets/img/images/promo-img-1.png') }}" alt="promo">
                            <div class="icon"> <img src="{{ asset_v('assets/img/icon/promo-4.png') }}" alt="icon"></div>
                        </div>
                        <h3 class="title">Video Lessons + Ask AI</h3>
                        <p>Students watch lessons by topic and click<br> &ldquo;Ask AI&rdquo; whenever something is unclear.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="promo-item white-content wow fade-in-bottom" data-wow-delay="400ms">
                        <div class="promo-thumb">
                            <img class="main-img" src="{{ asset_v('assets/img/images/promo-img-2.png') }}" alt="promo">
                            <div class="icon"> <img src="{{ asset_v('assets/img/icon/promo-5.png') }}" alt="icon"></div>
                        </div>
                        <h3 class="title">Quizzes, Notes &amp; Discussions</h3>
                        <p>Students watch lessons by topic and click<br> &ldquo;Ask AI&rdquo; whenever something is unclear.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="promo-item item-3 white-content wow fade-in-bottom" data-wow-delay="500ms">
                        <div class="promo-thumb">
                            <img src="{{ asset_v('assets/img/images/promo-img-3.png') }}" alt="promo">
                            <div class="icon"> <img src="{{ asset_v('assets/img/icon/promo-6.png') }}" alt="icon"></div>
                        </div>
                        <h3 class="title">Teacher &amp; Parent Dashboards</h3>
                        <p>Students watch lessons by topic and click<br> &ldquo;Ask AI&rdquo; whenever something is unclear.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ promo-section -->

    {{-- Generic course-marketplace tabs (Business/Development/Gaming/Design …) removed —
         not relevant to a school LMS. Disabled rather than deleted so it's recoverable. --}}
    @if(false)
    <section class="feature-course pt-120 pb-120">
        <div class="container">
            <div class="section-heading text-center">
                <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                            class="fa-sharp fa-solid fa-bolt"></i></span>A Better Way to Run Every Class</h4>
                <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">See Every Student. Help Every Student.</h2>
            </div>
            <ul class="course-nav nav nav-tabs mb-40" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                        type="button" role="tab" aria-controls="home" aria-selected="true">All Categories</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                        type="button" role="tab" aria-controls="profile" aria-selected="false">Business</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact"
                        type="button" role="tab" aria-controls="contact" aria-selected="false">Development</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab-2" data-bs-toggle="tab" data-bs-target="#contact-2"
                        type="button" role="tab" aria-controls="contact-2" aria-selected="false">Social Studies</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab-3" data-bs-toggle="tab" data-bs-target="#contact-3"
                        type="button" role="tab" aria-controls="contact-3" aria-selected="false">Finance</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab-4" data-bs-toggle="tab" data-bs-target="#contact-4"
                        type="button" role="tab" aria-controls="contact-4" aria-selected="false">Gaming</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab-5" data-bs-toggle="tab" data-bs-target="#contact-5"
                        type="button" role="tab" aria-controls="contact-5" aria-selected="false">Design</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab-6" data-bs-toggle="tab" data-bs-target="#contact-6"
                        type="button" role="tab" aria-controls="contact-6" aria-selected="false">Mental Maths</button>
                </li>
            </ul>
            <div class="course-tab-content tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <div class="row gy-4 justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-1.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">React Tutorial Beginners For Skills
                                            Building Carrera</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-1.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Kevin Perry</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-2.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Cultural Perspectives in Teaching
                                            and Learning Environments</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-2.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Deniel Ross</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-3.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Innovative Instructional Strategies
                                            <br>for Enhancing Student</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-3.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Andrew klip</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="row gy-4 justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-1.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">React Tutorial Beginners For Skills
                                            Building Carrera</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-1.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Kevin Perry</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-2.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Cultural Perspectives in Teaching
                                            and Learning Environments</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-2.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Deniel Ross</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-3.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Innovative Instructional Strategies
                                            <br>for Enhancing Student</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-3.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Andrew klip</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                    <div class="row gy-4 justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-1.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">React Tutorial Beginners For Skills
                                            Building Carrera</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-1.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Kevin Perry</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-2.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Cultural Perspectives in Teaching
                                            and Learning Environments</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-2.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Deniel Ross</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-3.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Innovative Instructional Strategies
                                            <br>for Enhancing Student</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-3.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Andrew klip</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="contact-2" role="tabpanel" aria-labelledby="contact-tab-2">
                    <div class="row gy-4 justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-1.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">React Tutorial Beginners For Skills
                                            Building Carrera</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-1.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Kevin Perry</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-2.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Cultural Perspectives in Teaching
                                            and Learning Environments</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-2.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Deniel Ross</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-3.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Innovative Instructional Strategies
                                            <br>for Enhancing Student</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-3.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Andrew klip</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="contact-3" role="tabpanel" aria-labelledby="contact-tab-3">
                    <div class="row gy-4 justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-1.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">React Tutorial Beginners For Skills
                                            Building Carrera</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-1.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Kevin Perry</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-2.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Cultural Perspectives in Teaching
                                            and Learning Environments</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-2.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Deniel Ross</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-3.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Innovative Instructional Strategies
                                            <br>for Enhancing Student</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-3.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Andrew klip</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="contact-4" role="tabpanel" aria-labelledby="contact-tab-4">
                    <div class="row gy-4 justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-1.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">React Tutorial Beginners For Skills
                                            Building Carrera</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-1.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Kevin Perry</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-2.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Cultural Perspectives in Teaching
                                            and Learning Environments</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-2.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Deniel Ross</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-3.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Innovative Instructional Strategies
                                            <br>for Enhancing Student</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-3.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Andrew klip</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="contact-5" role="tabpanel" aria-labelledby="contact-tab-5">
                    <div class="row gy-4 justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-1.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">React Tutorial Beginners For Skills
                                            Building Carrera</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-1.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Kevin Perry</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-2.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Cultural Perspectives in Teaching
                                            and Learning Environments</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-2.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Deniel Ross</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-3.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Innovative Instructional Strategies
                                            <br>for Enhancing Student</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-3.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Andrew klip</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="contact-6" role="tabpanel" aria-labelledby="contact-tab-6">
                    <div class="row gy-4 justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-1.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">React Tutorial Beginners For Skills
                                            Building Carrera</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-1.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Kevin Perry</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-2.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Cultural Perspectives in Teaching
                                            and Learning Environments</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-2.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Deniel Ross</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="course-item">
                                <div class="course-thumb-wrap">
                                    <div class="course-thumb">
                                        <img src="{{ asset_v('assets/img/images/course-img-3.png') }}" alt="course">
                                    </div>
                                </div>
                                <div class="course-content">
                                    <span class="offer">Free</span>
                                    <h3 class="title"><a href="{{ url('/course-details') }}">Innovative Instructional Strategies
                                            <br>for Enhancing Student</a></h3>
                                    <ul class="course-list">
                                        <li><i class="fa-light fa-file"></i>Lesson 8</li>
                                        <li><i class="fa-light fa-user"></i>Students 50</li>
                                        <li><i class="fa-light fa-eye"></i>View: 12K</li>
                                    </ul>
                                    <div class="course-author-box">
                                        <div class="course-author">
                                            <div class="author-img">
                                                <img src="{{ asset_v('assets/img/images/course-author-3.png') }}" alt="course">
                                            </div>
                                            <div class="author-info">
                                                <h4 class="name">Andrew klip</h4>
                                                <span>Solutions</span>
                                            </div>
                                        </div>
                                        <ul class="course-review">
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li><i class="fa-sharp fa-solid fa-star"></i></li>
                                            <li class="point">(4.7)</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="bottom-content">
                                    <span class="price">$59.00</span>
                                    <a href="{{ url('/course-details') }}" class="course-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif
    <!-- ./ course-section -->

    <section class="counter-section">
        <div class="container">
            <div class="row counter-wrap gy-lg-0 gy-5">
                <div class="col-lg-3 col-md-6">
                    <div class="counter-item item-1 white-content wow fade-in-bottom" data-wow-delay="200ms">
                        <span class="counter-ico"><i class="fa-solid fa-user-graduate"></i></span>
                        <h3 class="title"><span class="odometer" data-count="3,192">0</span>+</h3>
                        <p> Successfully Trained</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="counter-item white-content wow fade-in-bottom" data-wow-delay="400ms">
                        <span class="counter-ico"><i class="fa-solid fa-chalkboard-user"></i></span>
                        <h3 class="title"><span class="odometer" data-count="15,485">0</span>+</h3>
                        <p>Classes Completed</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="counter-item white-content wow fade-in-bottom" data-wow-delay="500ms">
                        <span class="counter-ico"><i class="fa-solid fa-face-smile"></i></span>
                        <h3 class="title"><span class="odometer" data-count="97.55">0</span>%</h3>
                        <p>Satisfaction Rate</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="counter-item item-4 white-content wow fade-in-bottom" data-wow-delay="600ms">
                        <span class="counter-ico"><i class="fa-solid fa-school"></i></span>
                        <h3 class="title"><span class="odometer" data-count="200">0</span>+</h3>
                        <p>Partner Schools</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ counter-section -->

    <section class="faq-section pt-120 pb-120">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 col-md-12">
                    <div class="faq-img-wrap wow fade-in-left" data-wow-delay="400ms">
                        <div class="faq-img">
                            <img src="{{ asset_v('assets/img/images/faq-img.png') }}" alt="faq">
                        </div>
                        <div class="faq-text-box">
                            <h4 class="student">Total Students</h4>
                            <ul class="faq-thumb-list">
                                <li><img src="{{ asset_v('assets/img/images/faq-thumb-1.png') }}" alt="faq"></li>
                                <li><img src="{{ asset_v('assets/img/images/faq-thumb-2.png') }}" alt="faq"></li>
                                <li><img src="{{ asset_v('assets/img/images/faq-thumb-3.png') }}" alt="faq"></li>
                                <li><img src="{{ asset_v('assets/img/images/faq-thumb-4.png') }}" alt="faq"></li>
                                <li class="number">25+</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-md-12">
                    <div class="faq-content content-1">
                        <div class="section-heading mb-30">
                            <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span
                                    class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>Frequently Asked</h4>
                            <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Everytime Schools, Parents and Teachers Ask Before They Sign Up</h2>
                        </div>
                        <div class="faq-accordion">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item wow fade-in-bottom" data-wow-delay="400ms">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne"><span>01.</span>Does Bodhira.ai work on a mobile phone?</button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            Yes. Bodhira.ai is mobile-first. Students watch lessons, take quizzes, and ask the AI on a phone, tablet or laptop — videos resume where they paused, even on a different device.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item wow fade-in-bottom" data-wow-delay="200ms">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                            aria-expanded="false" aria-controls="collapseTwo"><span>02.</span>How does the &ldquo;Ask AI&rdquo; feature work?</button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            While watching a lesson, a student can click &ldquo;Ask AI&rdquo;, type a question, and get a clear explanation in plain words. The AI uses only that lesson&rsquo;s content, so the answer always matches what the student is studying.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item wow fade-in-bottom" data-wow-delay="200ms">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree"><span>03.</span>Do parents get their own login?</button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            Yes. Each parent gets a separate login linked to their child. They see lessons watched, quiz scores, weak subjects, attendance and teacher notes — in real time.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ faq-section -->

    @php
        // Driven by the CMS → Team manager (falls back to sample faces if no members are added).
        $cmsTeam = \App\Models\Cms\TeamMember::active()->orderBy('sort_order')->orderBy('id')->take(4)->get();
    @endphp
    <section class="team-section">
        <div class="team-wrap pt-120 pb-120" data-background="assets/img/bg-img/team-bg.png">
            <div class="container">
                <div class="section-heading text-center">
                    @if($cmsTeam->isNotEmpty())
                        <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                                    class="fa-sharp fa-solid fa-bolt"></i></span>The People Behind Bodhira.ai</h4>
                        <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Meet the Team</h2>
                    @else
                        <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                                    class="fa-sharp fa-solid fa-bolt"></i></span>In Their Words</h4>
                        <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Schools, Teachers and Parents on Bodhira.ai</h2>
                    @endif
                </div>
                <div class="row gy-xl-0 gy-4 justify-content-center">
                    @forelse($cmsTeam as $m)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="team-item wow fade-in-bottom" data-wow-delay="{{ 200 + $loop->index * 100 }}ms">
                                <div class="team-thumb">
                                    <img src="{{ $m->photo_url ?: asset_v('assets/img/team/team-'.(($loop->index % 4) + 1).'.png') }}" alt="{{ $m->name }}">
                                </div>
                                <div class="team-content">
                                    <h3 class="title">{{ $m->name }}</h3>
                                    @if($m->role)<span>{{ $m->role }}</span>@endif
                                </div>
                            </div>
                        </div>
                    @empty
                        @foreach([['Zaramane Mass Likan','team-1'],['Amelia Grace Lily','team-2'],['Mason Logan Dee','team-3'],['Isabella Charlotte','team-4']] as $i => $f)
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="team-item wow fade-in-bottom" data-wow-delay="{{ 200 + $i * 100 }}ms">
                                    <div class="team-thumb">
                                        <img src="{{ asset_v('assets/img/team/'.$f[1].'.png') }}" alt="team">
                                        <ul class="team-social">
                                            <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                            <li><a href="#"><i class="fa-brands fa-behance"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="team-content">
                                        <h3 class="title"><a href="{{ url('/teachers') }}">{{ $f[0] }}</a></h3>
                                        <span>Online Teachers</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endforelse
                </div>
            </div>
        </div>
    </section>
    <!-- ./ team-section -->

    <section class="content-section pt-120 pb-120 overflow-hidden">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="content-img-wrap wow fade-in-left" data-wow-delay="400ms">
                        <div class="content-img-1"><img src="{{ asset_v('assets/img/images/content-img-1.png') }}" alt="img"></div>
                        <div class="content-img-2"><img src="{{ asset_v('assets/img/images/content-img-2.png') }}" alt="img"></div>
                        <div class="content-img-3"><img src="{{ asset_v('assets/img/images/content-img-3.png') }}" alt="img"></div>
                        <div class="border-shape"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="content-info">
                        <div class="section-heading mb-20">
                            <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span
                                    class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>What Every Student Gets</h4>
                            <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Lessons, Quizzes and Progress<br>All in One Place</h2>
                        </div>
                        <p class="mb-30 wow fade-in-bottom" data-wow-delay="500ms">Students unlock the subjects they study, watch curriculum-aligned lessons by topic, finish short quizzes after each lesson, and earn badges as they progress. Parents and teachers see all of it.</p>
                        <div class="content-item mb-30 wow fade-in-bottom" data-wow-delay="600ms">
                            <div class="icon"><img src="{{ asset_v('assets/img/icon/content-1.png') }}" alt="icon"></div>
                            <div class="content">
                                <h4 class="title">Video Lessons + Ask AI</h4>
                                <p>Auto-graded quizzes after every lesson. Scores go straight to the teacher and parent.</p>
                            </div>
                        </div>
                        <div class="content-item wow fade-in-bottom" data-wow-delay="700ms">
                            <div class="icon"><img src="{{ asset_v('assets/img/icon/content-2.png') }}" alt="icon"></div>
                            <div class="content">
                                <h4 class="title">Every Lesson Has a Quiz</h4>
                                <p>Auto-graded quizzes after every lesson. Scores go straight to the teacher and parent.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ content-section -->

    <section class="request-section" id="setup-school" data-background="assets/img/bg-img/request-bg.png">
        <div class="bg-img" data-background="assets/img/images/request-img-1.png"></div>
        <div class="shape"><img src="{{ asset_v('assets/img/shapes/req-shape-1.png') }}" alt="shape"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="req-photo wow fade-in-left" data-wow-delay="300ms">
                        <img src="{{ asset_v('assets/img/images/req-photo.jpg') }}" alt="Set up your school on Bodhira.ai">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12">
                    <div class="request-content white-content pt-120 pb-120">
                        <div class="section-heading white-content mb-20">
                            <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span
                                    class="heading-icon"><i class="fa-sharp fa-solid fa-bolt"></i></span>Bring Bodhira.ai</h4>
                            <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Set Up Your School<br>on Bodhira.ai</h2>
                        </div>
                        <p class="desc mb-20 wow fade-in-bottom" data-wow-delay="400ms">Tell us your school name and email and we will reach out to schedule a walkthrough and onboard your students.</p>
                        @if(session('status'))
                            <p class="mb-20" style="color:#E2B873;">{{ session('status') }}</p>
                        @endif
                        <div class="request-form-wrapper wow fade-in-bottom" data-wow-delay="500ms">
                            <form action="{{ route('contact.submit') }}" method="POST">
                                @csrf
                                <input type="hidden" name="subject" value="School onboarding request">
                                <div class="form-items">
                                    <div class="form-item">
                                        <input type="text" id="name" name="name" class="form-control"
                                            placeholder="School Name" required>
                                    </div>
                                    <div class="form-item">
                                        <input type="email" id="email" name="email" class="form-control"
                                            placeholder="Email Address" required>
                                    </div>
                                </div>
                                <div class="request-btn wow fade-in-bottom" data-wow-delay="600ms">
                                    <button class="ed-primary-btn" type="submit">Subscribe Now</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ request-section -->

    <section class="blog-section pt-120 pb-120">
        <div class="container">
            <div class="section-heading text-center">
                <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                            class="fa-sharp fa-solid fa-bolt"></i></span>News & Blog</h4>
                <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">From the Bodhira.ai Blog</h2>
            </div>
            <div class="row gy-md-0 gy-4">
                <div class="col-md-6">
                    <div class="post-card post-card-1 wow fade-in-bottom" data-wow-delay="200ms">
                        <div class="post-thumb">
                            <img src="{{ asset_v('assets/img/blog/post-1.jpg') }}" alt="post">
                        </div>
                        <div class="post-content-wrap">
                            <div class="post-content">
                                <span class="category">Learning</span>
                                <h3 class="title"><a href="{{ url('/blog-details') }}">Repurpose mission critical action life
                                        items rather total linkage suds</a></h3>
                                <ul class="post-meta">
                                    <li><i class="fa-sharp fa-regular fa-clock"></i>August 15, 2025</li>
                                    <li><i class="fa-sharp fa-regular fa-folder"></i>Social Studies</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="post-card post-card-1 wow fade-in-bottom" data-wow-delay="400ms">
                        <div class="post-thumb">
                            <img src="{{ asset_v('assets/img/blog/post-2.png') }}" alt="post">
                        </div>
                        <div class="post-content-wrap">
                            <div class="post-content">
                                <span class="category">Learning</span>
                                <h3 class="title"><a href="{{ url('/blog-details') }}">Strategies for Managing Stress and
                                        Preventing Burnout in Education</a></h3>
                                <ul class="post-meta">
                                    <li><i class="fa-sharp fa-regular fa-clock"></i>August 15, 2025</li>
                                    <li><i class="fa-sharp fa-regular fa-folder"></i>Social Studies</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ blog-section -->
@endsection
