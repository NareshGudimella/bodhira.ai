@extends('layouts.app')

@section('title', 'Book a Demo · Bodhira.ai')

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
                <h1 class="title">Book a Demo</h1>
                <h4 class="sub-title"><a class="home" href="{{ url('/') }}">Home </a><span class="icon">/</span><span class="inner-page"> Book a Demo</span></h4>
            </div>
        </div>
    </section>
    <!-- ./ page-header -->

    <section class="contact-section pt-120 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    @php $selected = old('type', $preselect ?? 'school'); @endphp

                    <div class="blog-contact-form contact-form">
                        <h2 class="title mb-0">See Bodhira.ai in Action</h2>
                        <p class="mb-30 mt-10">Tell us who you are and we'll set up a personalised walkthrough.</p>

                        @if(session('demo_success'))
                            <div class="bd-alert bd-alert--ok"><i class="fa-solid fa-circle-check"></i> {{ session('demo_success') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="bd-alert bd-alert--err">
                                <i class="fa-solid fa-triangle-exclamation"></i> Please check the highlighted fields and try again.
                            </div>
                        @endif

                        {{-- Step 1 — who are you? --}}
                        <div class="bd-toggle">
                            <button type="button" class="bd-toggle__btn" data-type="school">
                                <i class="fa-solid fa-school"></i>
                                <span><strong>I'm a School</strong><small>Institution / coaching centre</small></span>
                            </button>
                            <button type="button" class="bd-toggle__btn" data-type="student">
                                <i class="fa-solid fa-user-graduate"></i>
                                <span><strong>I'm a Student / Parent</strong><small>Individual learner</small></span>
                            </button>
                        </div>

                        <div class="request-form">
                            <form action="{{ route('book.demo.store') }}" method="post" id="bookDemoForm" class="form-horizontal">
                                @csrf
                                <input type="hidden" name="type" id="demoType" value="{{ $selected }}">

                                {{-- Common: name / email / phone --}}
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <div class="form-item">
                                            <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                                placeholder="Full Name" data-label-school="Contact Person" data-label-student="Student / Parent Name">
                                            <div class="icon"><i class="fa-regular fa-user"></i></div>
                                        </div>
                                        @error('name')<div class="bd-err">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-item">
                                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Email Address">
                                            <div class="icon"><i class="fa-sharp fa-regular fa-envelope"></i></div>
                                        </div>
                                        @error('email')<div class="bd-err">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <div class="form-item">
                                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="Phone Number">
                                            <div class="icon"><i class="fa-solid fa-phone"></i></div>
                                        </div>
                                        @error('phone')<div class="bd-err">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-item">
                                            <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="City">
                                            <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
                                        </div>
                                    </div>
                                </div>

                                {{-- School-only fields --}}
                                <div class="bd-fields" data-fields="school">
                                    <div class="form-group row">
                                        <div class="col-md-12">
                                            <div class="form-item">
                                                <input type="text" name="organization" class="form-control" value="{{ old('organization') }}" placeholder="School / Institution Name">
                                                <div class="icon"><i class="fa-solid fa-building-columns"></i></div>
                                            </div>
                                            @error('organization')<div class="bd-err">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <div class="form-item">
                                                <input type="text" name="designation" class="form-control" value="{{ old('designation') }}" placeholder="Your Designation (e.g. Principal)">
                                                <div class="icon"><i class="fa-solid fa-id-badge"></i></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-item">
                                                <select name="student_count" class="form-control">
                                                    <option value="">Number of Students</option>
                                                    @foreach(['1-100','100-500','500-1000','1000+'] as $opt)
                                                        <option value="{{ $opt }}" @selected(old('student_count') === $opt)>{{ $opt }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Student-only fields --}}
                                <div class="bd-fields" data-fields="student">
                                    <div class="form-group row">
                                        <div class="col-md-6">
                                            <div class="form-item">
                                                <select name="grade" class="form-control">
                                                    <option value="">Select Class / Grade</option>
                                                    @foreach(range(1, 12) as $g)
                                                        <option value="Class {{ $g }}" @selected(old('grade') === 'Class '.$g)>Class {{ $g }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('grade')<div class="bd-err">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-item">
                                                <input type="text" name="organization" class="form-control" value="{{ old('organization') }}" placeholder="Current School (optional)">
                                                <div class="icon"><i class="fa-solid fa-school"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Common: board + message --}}
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <div class="form-item">
                                            <select name="board" class="form-control">
                                                <option value="">Board / Curriculum</option>
                                                @foreach(['CBSE','ICSE','State Board','IB / Cambridge','Other'] as $b)
                                                    <option value="{{ $b }}" @selected(old('board') === $b)>{{ $b }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <div class="form-item message-item">
                                            <textarea name="message" cols="30" rows="4" class="form-control address" placeholder="Anything you'd like us to know? (optional)">{{ old('message') }}</textarea>
                                            <div class="icon"><i class="fa-solid fa-comment-dots"></i></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="submit-btn">
                                    <button class="ed-primary-btn" type="submit"><i class="fa-solid fa-calendar-check"></i> Request My Demo</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .bd-alert { border-radius: 12px; padding: 12px 16px; font-size: 14px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; }
        .bd-alert--ok { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
        .bd-alert--err { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }
        .bd-err { color: #DC2626; font-size: 12.5px; margin-top: 6px; }

        .bd-toggle { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 26px; }
        @media (max-width: 575px) { .bd-toggle { grid-template-columns: 1fr; } }
        .bd-toggle__btn { display: flex; align-items: center; gap: 14px; text-align: left; padding: 16px 18px; border-radius: 14px;
            border: 1.5px solid #E6DED3; background: #FBF7F1; color: #5C1A26; cursor: pointer; transition: .18s; width: 100%; }
        .bd-toggle__btn:hover { border-color: #C49560; }
        .bd-toggle__btn i { font-size: 22px; width: 30px; text-align: center; color: #A87840; transition: .18s; }
        .bd-toggle__btn span { display: flex; flex-direction: column; line-height: 1.25; }
        .bd-toggle__btn strong { font-size: 15px; }
        .bd-toggle__btn small { font-size: 12px; opacity: .7; }
        .bd-toggle__btn.is-active { background: linear-gradient(135deg, #5C1A26, #2A0E13); border-color: #2A0E13; color: #fff; box-shadow: 0 12px 26px -14px rgba(92, 26, 38, .8); }
        .bd-toggle__btn.is-active i, .bd-toggle__btn.is-active small { color: #E2B873; }

        .bd-fields { display: none; }
        .bd-fields.is-active { display: block; }
    </style>

    <script>
        (function () {
            var form = document.getElementById('bookDemoForm');
            if (!form) return;
            var hidden = document.getElementById('demoType');
            var toggles = document.querySelectorAll('.bd-toggle__btn');
            var blocks = document.querySelectorAll('.bd-fields');

            function setLabels(type) {
                document.querySelectorAll('[data-label-' + type + ']').forEach(function (el) {
                    el.setAttribute('placeholder', el.getAttribute('data-label-' + type));
                });
            }

            function select(type) {
                hidden.value = type;
                toggles.forEach(function (b) { b.classList.toggle('is-active', b.dataset.type === type); });
                blocks.forEach(function (block) {
                    var on = block.dataset.fields === type;
                    block.classList.toggle('is-active', on);
                    // Disabled inputs aren't submitted — keeps per-type validation clean.
                    block.querySelectorAll('input, select, textarea').forEach(function (f) { f.disabled = !on; });
                });
                setLabels(type);
            }

            toggles.forEach(function (b) {
                b.addEventListener('click', function () { select(b.dataset.type); });
            });

            select(@json($selected));
        })();
    </script>
@endsection
