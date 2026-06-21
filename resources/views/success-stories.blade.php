@extends('layouts.app')

@section('title', 'Success Stories · Bodhira.ai')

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
                <h1 class="title">Success Stories</h1>
                <h4 class="sub-title"><a class="home" href="{{ url('/') }}">Home </a><span class="icon">/</span><a
                        class="inner-page" href="{{ url('/success-stories') }}"> Success Stories</a></h4>
            </div>
        </div>
    </section>
    <!-- ./ page-header -->

    <section class="pt-120 pb-120">
        <div class="container">
            <div class="section-heading text-center">
                <h4 class="sub-heading wow fade-in-bottom" data-wow-delay="200ms"><span class="heading-icon"><i
                            class="fa-sharp fa-solid fa-bolt"></i></span>Real Schools. Real Results.</h4>
                <h2 class="section-title wow fade-in-bottom" data-wow-delay="400ms">How Schools Grow with Bodhira.ai</h2>
                <p class="mt-20 wow fade-in-bottom" data-wow-delay="500ms">Stories from schools, teachers and parents who made learning visual,
                    measurable and engaging with Bodhira.ai.</p>
            </div>

            <div class="row gy-4 mt-40">
                @forelse($stories as $post)
                    <div class="col-lg-4 col-md-6">
                        <article class="h-100" style="background:#fff;border:1px solid #f0e9e0;border-radius:18px;overflow:hidden;box-shadow:0 10px 30px -20px rgba(42,14,19,.25);">
                            <a href="{{ route('blog.show', $post) }}" style="display:block;aspect-ratio:16/10;background:#FDF4E8;overflow:hidden;">
                                @if($post->cover_image_url)<img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" style="width:100%;height:100%;object-fit:cover;">@endif
                            </a>
                            <div style="padding:24px;">
                                <span style="font-size:12px;font-weight:600;color:#A87840;text-transform:uppercase;letter-spacing:.05em;">Success Story</span>
                                <h3 style="font-size:19px;margin:8px 0 10px;"><a href="{{ route('blog.show', $post) }}" style="color:#2A0E13;">{{ $post->title }}</a></h3>
                                <p style="color:#6b5847;font-size:14.5px;">{{ \Illuminate\Support\Str::limit($post->excerpt, 100) }}</p>
                                <div style="display:flex;align-items:center;gap:10px;color:#9b8674;font-size:13px;margin-top:14px;">
                                    <i class="fa-light fa-calendar"></i>{{ $post->published_at?->format('d M Y') }}
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center pt-50 pb-50"><p style="color:#9b8674;">Success stories are coming soon. Check back shortly.</p></div>
                @endforelse
            </div>

            <div class="mt-50 d-flex justify-content-center">{{ $stories->links() }}</div>

            <div class="text-center mt-30">
                <a href="{{ url('/contact') }}" class="ed-primary-btn">Bring Bodhira.ai to Your School</a>
            </div>
        </div>
    </section>
@endsection
