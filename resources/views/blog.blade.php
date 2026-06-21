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
                <h1 class="title">Blog</h1>
                <h4 class="sub-title"><a class="home" href="{{ url('/') }}">Home </a><span class="icon">/</span><a
                        class="inner-page" href="{{ url('/blog') }}"> Blog</a></h4>
            </div>
        </div>
    </section>
    <!-- ./ page-header -->

    <section class="blog-details pt-120 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="post-card-4 post-inner-2 fade-top">
                        <div class="post-thumb">
                            <img src="{{ asset_v('assets/img/blog/post-inner-1.png') }}" alt="post">
                            <div class="video-btn">
                                <a class="video-popup venobox" data-autoplay="true" data-vbtype="video"
                                    href="https://youtu.be/Hh3MjLaDNG8?feature=shared">
                                    <div class="play-btn">
                                        <i class="fa-sharp fa-solid fa-play"></i>
                                        <div class="ripple"></div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="post-content-wrap">
                            <div class="post-content">
                                <ul class="post-meta">
                                    <li><i class="fa-sharp fa-regular fa-clock"></i>August 15, 2025</li>
                                    <li><i class="fa-sharp fa-regular fa-folder"></i>Marketing</li>
                                </ul>
                                <h3 class="title"><a href="{{ url('/blog-details') }}">The Impact of Technology Modern Classrooms
                                        Education</a></h3>
                                <p>Efficiently reinvent installed base opportunities after team driven quality vectors.
                                    Dramatically for value added partnerships. Holisticly reintermediate client based
                                    materials...</p>
                                <div class="post-bottom">
                                    <a class="read-more ed-primary-btn" href="{{ url('/blog-details') }}">Read More<i
                                            class="fa-regular fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="post-card-4 post-inner-2 fade-top">
                        <div class="post-thumb">
                            <div class="post-thumb-carousel swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="post-thumb">
                                            <img src="{{ asset_v('assets/img/blog/post-inner-2.png') }}" alt="post">
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="post-thumb">
                                            <img src="{{ asset_v('assets/img/blog/post-inner-3.png') }}" alt="post">
                                        </div>
                                    </div>
                                </div>
                                <!-- Carousel Arrows -->
                                <div class="swiper-arrow">
                                    <div class="swiper-nav swiper-prev"><i class="fa-regular fa-chevron-left"></i></div>
                                    <div class="swiper-nav swiper-next"><i class="fa-regular fa-chevron-right"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="post-content-wrap">
                            <div class="post-content-wrap">
                                <div class="post-content">
                                    <ul class="post-meta">
                                        <li><i class="fa-sharp fa-regular fa-clock"></i>August 15, 2025</li>
                                        <li><i class="fa-sharp fa-regular fa-folder"></i>Marketing</li>
                                    </ul>
                                    <h3 class="title"><a href="{{ url('/blog-details') }}">How Early Education Shapes Future
                                            Success</a></h3>
                                    <p>Efficiently reinvent installed base opportunities after team driven quality
                                        vectors. Dramatically for value added partnerships. Holisticly reintermediate
                                        client based materials...</p>
                                    <div class="post-bottom">
                                        <a class="read-more ed-primary-btn" href="{{ url('/blog-details') }}">Read More<i
                                                class="fa-regular fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="post-card-4 post-inner-2 fade-top">
                        <div class="post-thumb">
                            <img src="{{ asset_v('assets/img/blog/post-inner-4.png') }}" alt="post">
                        </div>
                        <div class="post-content-wrap">
                            <div class="post-content">
                                <ul class="post-meta">
                                    <li><i class="fa-sharp fa-regular fa-clock"></i>August 15, 2025</li>
                                    <li><i class="fa-sharp fa-regular fa-folder"></i>Marketing</li>
                                </ul>
                                <h3 class="title"><a href="{{ url('/blog-details') }}">Preparing Students for the Jobs of the
                                        Future</a></h3>
                                <p>Efficiently reinvent installed base opportunities after team driven quality vectors.
                                    Dramatically for value added partnerships. Holisticly reintermediate client based
                                    materials...</p>
                                <div class="post-bottom">
                                    <a class="read-more ed-primary-btn" href="{{ url('/blog-details') }}">Read More<i
                                            class="fa-regular fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="post-card-4 post-inner-2 fade-top">
                        <div class="post-thumb">
                            <img src="{{ asset_v('assets/img/blog/post-inner-5.png') }}" alt="post">
                        </div>
                        <div class="post-content-wrap">
                            <div class="post-content">
                                <ul class="post-meta">
                                    <li><i class="fa-sharp fa-regular fa-clock"></i>August 15, 2025</li>
                                    <li><i class="fa-sharp fa-regular fa-folder"></i>Marketing</li>
                                </ul>
                                <h3 class="title"><a href="{{ url('/blog-details') }}">Global Business Goal Make Life Easy From
                                        Tech</a></h3>
                                <p>Efficiently reinvent installed base opportunities after team driven quality vectors.
                                    Dramatically for value added partnerships. Holisticly reintermediate client based
                                    materials...</p>
                                <div class="post-bottom">
                                    <a class="read-more ed-primary-btn" href="{{ url('/blog-details') }}">Read More<i
                                            class="fa-regular fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <ul class="pagination-wrap mt-20 text-left">
                        <li><a href="#">1</a></li>
                        <li><a href="#" class="active">2</a></li>
                        <li><a href="#">3</a></li>
                        <li><a href="#"><i class="fa-sharp fa-regular fa-arrow-right"></i></a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Search</h3>
                        <div class="search-box">
                            <form action="#" class="search-form">
                                <input type="text" class="form-control" placeholder="Search">
                                <button class="search-btn" type="button">
                                    <i class="fa-sharp fa-solid fa-magnifying-glass"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Category</h3>
                        <ul class="category-list">
                            <li><a href="#"><i class="fa-sharp fa-solid fa-circle-check"></i>Development</a></li>
                            <li><a href="#"><i class="fa-sharp fa-solid fa-circle-check"></i>Education</a></li>
                            <li><a href="#"><i class="fa-sharp fa-solid fa-circle-check"></i>Expert Teachers</a></li>
                            <li><a href="#"><i class="fa-sharp fa-solid fa-circle-check"></i>Extra Classes</a></li>
                            <li><a href="#"><i class="fa-sharp fa-solid fa-circle-check"></i>Category</a></li>
                        </ul>
                    </div>
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Recent Post</h3>
                        <div class="sidebar-post">
                            <img src="{{ asset_v('assets/img/blog/sidebar-thumb-1.png') }}" alt="post">
                            <div class="post-content">
                                <h3 class="title"><a href="#">A picture is worth standard and stand us return</a></h3>
                                <ul class="post-meta">
                                    <li><i class="fa-light fa-user"></i>By Admin</li>
                                    <li><i class="fa-sharp fa-regular fa-folder-open"></i>Category</li>
                                </ul>
                            </div>
                        </div>
                        <div class="sidebar-post">
                            <img src="{{ asset_v('assets/img/blog/sidebar-thumb-2.png') }}" alt="post">
                            <div class="post-content">
                                <h3 class="title"><a href="#">Shape your future with education Quality</a></h3>
                                <ul class="post-meta">
                                    <li><i class="fa-light fa-user"></i>By Admin</li>
                                    <li><i class="fa-sharp fa-regular fa-folder-open"></i>Category</li>
                                </ul>
                            </div>
                        </div>
                        <div class="sidebar-post">
                            <img src="{{ asset_v('assets/img/blog/sidebar-thumb-3.png') }}" alt="post">
                            <div class="post-content">
                                <h3 class="title"><a href="#">Pipe Dreams, Real Solutions Your Trusted</a></h3>
                                <ul class="post-meta">
                                    <li><i class="fa-light fa-user"></i>By Admin</li>
                                    <li><i class="fa-sharp fa-regular fa-folder-open"></i>Category</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="sidebar-widget sticky-widget">
                        <h3 class="widget-title">Tags</h3>
                        <ul class="tags">
                            <li><a href="#">Design</a></li>
                            <li><a href="#">Service</a></li>
                            <li><a href="#">Top</a></li>
                            <li><a href="#">Help</a></li>
                            <li><a href="#">New</a></li>
                            <li><a href="#">Best</a></li>
                            <li><a href="#">Brutie</a></li>
                            <li><a href="#">Sonds</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ blog-details -->
@endsection
