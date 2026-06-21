@extends('layouts.app')

@section('title', 'Student Registration — Bodhira.ai')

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
            <h1 class="title">Student Registration</h1>
            <h4 class="sub-title"><a class="home" href="{{ url('/') }}">Home </a><span class="icon">/</span><a
                    class="inner-page" href="{{ route('student.enquiry') }}"> Student Registration</a></h4>
        </div>
    </div>
</section>
<!-- ./ page-header -->

<section class="contact-section pt-120 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="blog-contact-form contact-form">
                    <h2 class="title mb-0">Interested in learning with Bodhira.ai?</h2>
                    <p class="mb-30 mt-10">Fill in your details below and our team will get in touch to help you get
                        started.</p>

                    @if(session('status'))
                        <div class="alert alert-success" style="background:#e8f8ef;border:1px solid #b6e6c9;color:#1a7a48;padding:14px 18px;border-radius:10px;margin-bottom:24px;">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger" style="background:#fef2f2;border:1px solid #fecaca;color:#c42020;padding:14px 18px;border-radius:10px;margin-bottom:24px;">
                            <ul style="margin:0;padding-left:18px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="request-form">
                        <form action="{{ route('student.enquiry.store') }}" method="post" class="form-horizontal">
                            @csrf
                            <div class="form-group row">
                                <div class="col-md-6">
                                    <div class="form-item">
                                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Student Full Name *" required>
                                        <div class="icon"><i class="fa-regular fa-user"></i></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-item">
                                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Email Address *" required>
                                        <div class="icon"><i class="fa-sharp fa-regular fa-envelope"></i></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-6">
                                    <div class="form-item">
                                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="Phone Number *" required>
                                        <div class="icon"><i class="fa-regular fa-phone"></i></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-item">
                                        <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="City">
                                        <div class="icon"><i class="fa-regular fa-location-dot"></i></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-6">
                                    <div class="form-item">
                                        <select name="grade" class="select-control form-control">
                                            <option value="">Select Grade / Class</option>
                                            @foreach(range(1, 12) as $g)
                                                <option value="{{ $g }}" {{ old('grade') == $g ? 'selected' : '' }}>Grade {{ $g }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-item">
                                        <select name="board" class="select-control form-control">
                                            <option value="">Select Board</option>
                                            @foreach(['CBSE', 'ICSE', 'State Board', 'IB', 'Cambridge', 'Other'] as $b)
                                                <option value="{{ $b }}" {{ old('board') === $b ? 'selected' : '' }}>{{ $b }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-12">
                                    <div class="form-item">
                                        <input type="text" name="school_name" class="form-control" value="{{ old('school_name') }}" placeholder="Current School (optional)">
                                        <div class="icon"><i class="fa-regular fa-school"></i></div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-12">
                                    <div class="form-item message-item">
                                        <textarea name="message" cols="30" rows="5" class="form-control address" placeholder="Anything you'd like us to know? (optional)">{{ old('message') }}</textarea>
                                        <div class="icon"><i class="fa-light fa-messages"></i></div>
                                    </div>
                                </div>
                            </div>

                            <div class="submit-btn">
                                <button class="ed-primary-btn" type="submit">Submit Registration</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
