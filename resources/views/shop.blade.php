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
                <h1 class="title">Product Page</h1>
                <h4 class="sub-title"><a class="home" href="{{ url('/') }}">Home </a><span class="icon">/</span><a
                        class="inner-page" href="{{ url('/shop') }}"> Product Page</a></h4>
            </div>
        </div>
    </section>
    <!-- ./ page-header -->

    <section class="shop-section pt-120 pb-120">
        <div class="container">
            <div class="top-grid-content heading-space">
                <div class="shop-tab-nav">
                    <span>Showing 1–12 of 88 results</span>
                </div>
                <div class="nice-select shop-select country" tabindex="0">
                    <span class="current">Default Shorting</span>
                    <ul class="list">
                        <li data-value="" class="option selected">Default Shorting</li>
                        <li data-value="vdt" class="option">Most Popular</li>
                        <li data-value="can" class="option">Date</li>
                        <li data-value="uk" class="option focus">Tranding</li>
                        <li data-value="dk" class="option">Featured</li>
                        <li data-value="dl" class="option">Discounted</li>
                    </ul>
                </div>
            </div>
            <div class="row gy-4">
                <div class="col-lg-3 col-md-6">
                    <div class="shop-item">
                        <div class="shop-thumb">
                            <div class="overlay"></div>
                            <div class="shop-thumb-inner">
                                <img src="{{ asset_v('assets/img/shop/shop-1.png') }}" alt="shop">
                            </div>
                            <span class="sale">Andrew Collins</span>
                            <ul class="shop-list">
                                <li><a href="#"><i class="fa-light fa-cart-shopping"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-heart"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-eye"></i></a></li>
                            </ul>
                        </div>
                        <div class="shop-content">
                            <h3 class="title"><a href="{{ url('/shop-details') }}">The Creator Mindset</a></h3>
                            <div class="review-wrap">
                                <ul class="review">
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                </ul>
                                <span>(15 Reviews)</span>
                            </div>
                            <span class="price"> <span class="offer">$170.00</span>$147.00</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="shop-item">
                        <div class="shop-thumb">
                            <div class="overlay"></div>
                            <div class="shop-thumb-inner">
                                <img src="{{ asset_v('assets/img/shop/shop-2.png') }}" alt="shop">
                            </div>
                            <span class="sale">James Parker</span>
                            <ul class="shop-list">
                                <li><a href="#"><i class="fa-light fa-cart-shopping"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-heart"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-eye"></i></a></li>
                            </ul>
                        </div>
                        <div class="shop-content">
                            <h3 class="title"><a href="{{ url('/shop-details') }}">The Phoenix Encounter</a></h3>
                            <div class="review-wrap">
                                <ul class="review">
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                </ul>
                                <span>(15 Reviews)</span>
                            </div>
                            <span class="price"> <span class="offer">$330.00</span>$277.00</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="shop-item">
                        <div class="shop-thumb">
                            <div class="overlay"></div>
                            <div class="shop-thumb-inner">
                                <img src="{{ asset_v('assets/img/shop/shop-3.png') }}" alt="shop">
                            </div>
                            <span class="sale">Ethan Thompson</span>
                            <ul class="shop-list">
                                <li><a href="#"><i class="fa-light fa-cart-shopping"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-heart"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-eye"></i></a></li>
                            </ul>
                        </div>
                        <div class="shop-content">
                            <h3 class="title"><a href="{{ url('/shop-details') }}">The Untapped Force...</a></h3>
                            <div class="review-wrap">
                                <ul class="review">
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                </ul>
                                <span>(15 Reviews)</span>
                            </div>
                            <span class="price"> <span class="offer">$250.00</span>$157.00</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="shop-item">
                        <div class="shop-thumb">
                            <div class="overlay"></div>
                            <div class="shop-thumb-inner">
                                <img src="{{ asset_v('assets/img/shop/shop-4.png') }}" alt="shop">
                            </div>
                            <span class="sale">William Bennett</span>
                            <ul class="shop-list">
                                <li><a href="#"><i class="fa-light fa-cart-shopping"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-heart"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-eye"></i></a></li>
                            </ul>
                        </div>
                        <div class="shop-content">
                            <h3 class="title"><a href="{{ url('/shop-details') }}">Own Your Authority</a></h3>
                            <div class="review-wrap">
                                <ul class="review">
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                </ul>
                                <span>(15 Reviews)</span>
                            </div>
                            <span class="price"> <span class="offer">$80.00</span>$57.00</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="shop-item">
                        <div class="shop-thumb">
                            <div class="overlay"></div>
                            <div class="shop-thumb-inner">
                                <img src="{{ asset_v('assets/img/shop/shop-6.png') }}" alt="shop">
                            </div>
                            <span class="sale">James Parker</span>
                            <ul class="shop-list">
                                <li><a href="#"><i class="fa-light fa-cart-shopping"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-heart"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-eye"></i></a></li>
                            </ul>
                        </div>
                        <div class="shop-content">
                            <h3 class="title"><a href="{{ url('/shop-details') }}">The Phoenix Encounter</a></h3>
                            <div class="review-wrap">
                                <ul class="review">
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                </ul>
                                <span>(15 Reviews)</span>
                            </div>
                            <span class="price"> <span class="offer">$330.00</span>$277.00</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="shop-item">
                        <div class="shop-thumb">
                            <div class="overlay"></div>
                            <div class="shop-thumb-inner">
                                <img src="{{ asset_v('assets/img/shop/shop-7.png') }}" alt="shop">
                            </div>
                            <span class="sale">Ethan Thompson</span>
                            <ul class="shop-list">
                                <li><a href="#"><i class="fa-light fa-cart-shopping"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-heart"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-eye"></i></a></li>
                            </ul>
                        </div>
                        <div class="shop-content">
                            <h3 class="title"><a href="{{ url('/shop-details') }}">The Untapped Force...</a></h3>
                            <div class="review-wrap">
                                <ul class="review">
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                </ul>
                                <span>(15 Reviews)</span>
                            </div>
                            <span class="price"> <span class="offer">$250.00</span>$157.00</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="shop-item">
                        <div class="shop-thumb">
                            <div class="overlay"></div>
                            <div class="shop-thumb-inner">
                                <img src="{{ asset_v('assets/img/shop/shop-8.png') }}" alt="shop">
                            </div>
                            <span class="sale">William Bennett</span>
                            <ul class="shop-list">
                                <li><a href="#"><i class="fa-light fa-cart-shopping"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-heart"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-eye"></i></a></li>
                            </ul>
                        </div>
                        <div class="shop-content">
                            <h3 class="title"><a href="{{ url('/shop-details') }}">Own Your Authority</a></h3>
                            <div class="review-wrap">
                                <ul class="review">
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                </ul>
                                <span>(15 Reviews)</span>
                            </div>
                            <span class="price"> <span class="offer">$80.00</span>$57.00</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="shop-item">
                        <div class="shop-thumb">
                            <div class="overlay"></div>
                            <div class="shop-thumb-inner">
                                <img src="{{ asset_v('assets/img/shop/shop-5.png') }}" alt="shop">
                            </div>
                            <span class="sale">Andrew Collins</span>
                            <ul class="shop-list">
                                <li><a href="#"><i class="fa-light fa-cart-shopping"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-heart"></i></a></li>
                                <li><a href="#"><i class="fa-light fa-eye"></i></a></li>
                            </ul>
                        </div>
                        <div class="shop-content">
                            <h3 class="title"><a href="{{ url('/shop-details') }}">The Creator Mindset</a></h3>
                            <div class="review-wrap">
                                <ul class="review">
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                </ul>
                                <span>(15 Reviews)</span>
                            </div>
                            <span class="price"> <span class="offer">$170.00</span>$147.00</span>
                        </div>
                    </div>
                </div>
            </div>
            <ul class="pagination-wrap text-center">
                <li><a href="#">01</a></li>
                <li><a href="#" class="active">02</a></li>
                <li><a href="#">03</a></li>
                <li><a href="#"><i class="fa-regular fa-arrow-right"></i></a></li>
            </ul>
        </div>
    </section>
@endsection
