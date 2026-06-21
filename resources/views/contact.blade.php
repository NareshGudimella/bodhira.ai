@extends('layouts.app')

@section('title', 'Contact Bodhira.ai · Bring It to Your School')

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
                <h1 class="title">Contact Us</h1>
                <h4 class="sub-title"><a class="home" href="{{ url('/') }}">Home </a><span class="icon">/</span><a
                        class="inner-page" href="{{ url('/contact') }}"> Contact Us</a></h4>
            </div>
        </div>
    </section>
    <!-- ./ page-header -->

    <section class="contact-section pt-120 pb-120">
        <div class="container">
            <div class="row gy-lg-0 gy-5">
                <div class="col-lg-7">
                    <div class="blog-contact-form contact-form">
                        <h2 class="title mb-0">Bring Bodhira.ai to Your School</h2>
                        <p class="mb-30 mt-10">Tell us about your school. We'll set up a walkthrough and help your students get started in a week.</p>
                        <div class="request-form">
                            <form action="{{ url('/contact-submit') }}" method="post" id="ajax_contact" class="form-horizontal">
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <div class="form-item">
                                            <input type="text" id="fullname" name="fullname" class="form-control"
                                                placeholder="Your Name">
                                            <div class="icon"><i class="fa-regular fa-user"></i></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-item">
                                            <input type="email" id="email" name="email" class="form-control"
                                                placeholder="Your Email">
                                            <div class="icon"><i class="fa-sharp fa-regular fa-envelope"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <div class="form-item">
                                            <select name="subject" id="subject"
                                                class="niceSelect select-control form-control">
                                                <option value="">Select Subject</option>
                                                <option value="2">CBSE / ICSE School</option>
                                                <option value="3">State Board School</option>
                                                <option value="4">Tuition / Coaching Centre</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <div class="form-item message-item">
                                            <textarea id="message" name="message" cols="30" rows="5"
                                                class="form-control address" placeholder="Message"></textarea>
                                            <div class="icon"><i class="fa-solid fa-comment-dots"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="submit-btn">
                                    <button id="submit" class="ed-primary-btn" type="submit">Submit Message</button>
                                </div>
                            </form>
                            <div id="form-messages" class="alert mt-20"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-12">
                    <div class="contact-content">
                        <div class="contact-top">
                            <h3 class="title">Reach Bodhira.ai</h3>
                            <p>We respond within one business day. Reach our team to set up a school demo, discuss subject plans, or onboard students.</p>
                        </div>
                        <div class="contact-list">
                            <div class="list-item">
                                <div class="icon">
                                    <i class="fa-sharp fa-solid fa-phone"></i>
                                </div>
                                <div class="content">
                                    <h4 class="title">Phone Number & Email</h4>
                                    <span><a href="tel:+919985252786">+91 99852 52786</a></span>
                                    <span><a href="mailto:bodhira.ai.pvt.ltd@gmail.com">bodhira.ai.pvt.ltd@gmail.com</a></span>
                                </div>
                            </div>
                            <div class="list-item">
                                <div class="icon">
                                    <i class="fa-sharp fa-solid fa-location-dot"></i>
                                </div>
                                <div class="content">
                                    <h4 class="title">Our Office Address</h4>
                                    <p>Plot No. 1438, 3rd Floor, Apuroopa Township,<br>Pragathi Nagar, Bachupally PO, Rangareddi,<br>Andhra Pradesh – 500090</p>
                                </div>
                            </div>
                            <div class="list-item">
                                <div class="icon">
                                    <i class="fa-sharp fa-solid fa-clock"></i>
                                </div>
                                <div class="content">
                                    <h4 class="title">Official Work Time</h4>
                                    <span>Monday – Friday: 09:30 – 18:30</span>
                                    <span>Saturday: 10:00 – 14:00 · Sunday: Closed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ./ contact-section -->
@endsection
