@extends('layouts.app')
@section('title', 'Blog — '.cms_setting('general.site_name', 'Bodhira.ai'))

@section('content')
<section class="page-hero pt-100 pb-80" style="background:linear-gradient(120deg,#2A0E13,#5C1A26);">
    <div class="container text-center white-content">
        <h1 class="section-title" style="color:#fff;">Blog</h1>
        <p style="color:rgba(255,255,255,.8);max-width:620px;margin:12px auto 0;">Ideas on teaching, learning and EdTech.</p>
    </div>
</section>

<section class="blog-section pt-100 pb-120">
    <div class="container">
        @if($categories->isNotEmpty())
            <div class="text-center mb-50" style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                <a href="{{ route('blog') }}" class="ed-primary-btn" style="padding:8px 20px;{{ request('category') ? 'background:#fff !important;color:#2A0E13 !important;border:1px solid #e6ded3 !important;' : '' }}">All</a>
                @foreach($categories as $cat)
                    <a href="{{ route('blog', ['category' => $cat->slug]) }}" class="ed-primary-btn" style="padding:8px 20px;{{ request('category') === $cat->slug ? '' : 'background:#fff !important;color:#2A0E13 !important;border:1px solid #e6ded3 !important;' }}">{{ $cat->name }} ({{ $cat->posts_count }})</a>
                @endforeach
            </div>
        @endif

        @if($featured && !request('category'))
            <a href="{{ route('blog.show', $featured) }}" class="d-block mb-50" style="border-radius:22px;overflow:hidden;position:relative;min-height:340px;background:#2A0E13;@if($featured->cover_image_url) background-image:linear-gradient(0deg,rgba(0,0,0,.7),rgba(0,0,0,.2)),url('{{ $featured->cover_image_url }}');background-size:cover;background-position:center;@endif">
                <div style="position:absolute;bottom:0;padding:40px;color:#fff;">
                    <span class="ed-primary-btn" style="padding:4px 14px;font-size:12px;">Featured</span>
                    <h2 style="color:#fff;margin-top:16px;max-width:680px;">{{ $featured->title }}</h2>
                    <p style="color:rgba(255,255,255,.85);max-width:600px;">{{ \Illuminate\Support\Str::limit($featured->excerpt, 150) }}</p>
                </div>
            </a>
        @endif

        <div class="row gy-4">
            @forelse($posts as $post)
                <div class="col-lg-4 col-md-6">
                    <article class="h-100" style="background:#fff;border:1px solid #f0e9e0;border-radius:18px;overflow:hidden;box-shadow:0 10px 30px -20px rgba(42,14,19,.25);">
                        <a href="{{ route('blog.show', $post) }}" style="display:block;aspect-ratio:16/10;background:#FDF4E8;overflow:hidden;">
                            @if($post->cover_image_url)<img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" style="width:100%;height:100%;object-fit:cover;">@endif
                        </a>
                        <div style="padding:24px;">
                            @if($post->category)<span style="font-size:12px;font-weight:600;color:#A87840;text-transform:uppercase;letter-spacing:.05em;">{{ $post->category->name }}</span>@endif
                            <h3 style="font-size:19px;margin:8px 0 10px;"><a href="{{ route('blog.show', $post) }}" style="color:#2A0E13;">{{ $post->title }}</a></h3>
                            <p style="color:#6b5847;font-size:14.5px;">{{ \Illuminate\Support\Str::limit($post->excerpt, 100) }}</p>
                            <div style="display:flex;align-items:center;gap:10px;color:#9b8674;font-size:13px;margin-top:14px;">
                                <i class="fa-light fa-calendar"></i>{{ $post->published_at?->format('d M Y') }}
                                @if($post->reading_minutes)<span>· {{ $post->reading_minutes }} min read</span>@endif
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center pt-50 pb-50"><p style="color:#9b8674;">No articles published yet. Check back soon.</p></div>
            @endforelse
        </div>

        <div class="mt-50 d-flex justify-content-center">{{ $posts->links() }}</div>
    </div>
</section>
@endsection
