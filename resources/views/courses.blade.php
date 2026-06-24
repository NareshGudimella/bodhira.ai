@extends('layouts.app')

@section('title', 'Courses · Bodhira.ai')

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
                <h1 class="title">Courses</h1>
                <h4 class="sub-title"><a class="home" href="{{ url('/') }}">Home </a><span class="icon">/</span><a
                        class="inner-page" href="{{ url('/courses') }}"> Courses</a></h4>
            </div>
        </div>
    </section>
    <!-- ./ page-header -->

    <section class="course-category pt-120 pb-120">
        <div class="container">
            <div class="section-heading text-center">
                <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                            class="fa-sharp fa-solid fa-bolt"></i></span>Subjects Available</h4>
                <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Every Major Subject. Every Class. One Platform.</h2>
                <p class="mt-20 wow fade-in-bottom" data-wow-delay="500ms">Each subject is organised into chapters and topics, with visual video lessons,
                    downloadable notes, quizzes and an AI learning assistant built into every lesson.</p>
            </div>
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
                    ['fa-shapes', 'Class 1 – 5', 'Primary'],
                    ['fa-book', 'Class 6 – 8', 'Middle'],
                    ['fa-graduation-cap', 'Class 9 – 10', 'Secondary'],
                    ['fa-user-graduate', 'Class 11 – 12', 'Sr. Secondary'],
                ];
            @endphp
            <div class="subj-grid wow fade-in-bottom" data-wow-delay="500ms">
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
        </div>
    </section>
    <!-- ./ subjects -->

    <section class="about-feature pb-120">
        <div class="container">
            <div class="section-heading text-center">
                <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                            class="fa-sharp fa-solid fa-bolt"></i></span>Class Levels</h4>
                <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">Built for Every Stage of School</h2>
            </div>
            <div class="row gy-4 mt-40">
                @foreach($classes as $c)
                    <div class="col-lg-3 col-md-6">
                        <div class="about-feature-card text-center">
                            <div class="icon mx-auto"><i class="fa-solid {{ $c[0] }}"></i></div>
                            <div class="content">
                                <h3 class="title">{{ $c[1] }}</h3>
                                <p>{{ $c[2] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- ./ class levels -->

    <section class="about-feature pb-120">
        <div class="container">
            <div class="section-heading text-center">
                <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                            class="fa-sharp fa-solid fa-bolt"></i></span>Inside Every Course</h4>
                <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">What Each Lesson Gives Your Child</h2>
            </div>
            @php
                $inside = [
                    ['fa-clapperboard', 'Visual Video Lessons', 'Short, topic-wise videos that explain concepts visually so students understand, not memorise.'],
                    ['fa-file-lines', 'Notes & PDFs', 'Downloadable notes and summaries for revision, anytime — even offline.'],
                    ['fa-clipboard-check', 'Quizzes After Each Topic', 'Auto-graded quizzes flag weak areas instantly so students know what to revise.'],
                    ['fa-robot', 'AI Learning Assistant', 'Ask a doubt right inside the lesson and get an instant, simple explanation 24/7.'],
                ];
            @endphp
            <div class="row gy-4 mt-40">
                @foreach($inside as $f)
                    <div class="col-lg-3 col-md-6">
                        <div class="about-feature-card">
                            <div class="icon"><i class="fa-solid {{ $f[0] }}"></i></div>
                            <div class="content">
                                <h3 class="title">{{ $f[1] }}</h3>
                                <p>{{ $f[2] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-50">
                <a href="{{ route('book.demo') }}" class="ed-primary-btn">Book a Demo</a>
                <a href="{{ route('register.student') }}" class="ed-primary-btn" style="background:#fff !important;color:#5C1A26 !important;border:1px solid #C49560 !important;">Get Started</a>
            </div>
        </div>
    </section>
    <!-- ./ inside every course -->
@endsection
