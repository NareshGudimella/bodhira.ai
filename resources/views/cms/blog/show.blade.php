@extends('layouts.app')
@section('title', ($post->meta_title ?: $post->title).' — '.cms_setting('general.site_name', 'Bodhira.ai'))

@section('head')
<meta name="description" content="{{ $post->meta_description ?: $post->excerpt }}">
<meta property="og:image" content="{{ $post->og_image ?: $post->cover_image_url }}">
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $post->title,
    'datePublished' => $post->published_at?->toIso8601String(),
    'author' => ['@type' => 'Person', 'name' => $post->author?->name ?? cms_setting('general.site_name', 'Bodhira.ai')],
    'image' => $post->cover_image_url,
], JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('content')
<section class="post-hero pt-100 pb-60" style="background:#FBF4EA;">
    <div class="container">
        <div class="col-lg-8 mx-auto text-center">
            @if($post->category)<a href="{{ route('blog', ['category' => $post->category->slug]) }}" class="ed-primary-btn" style="padding:4px 16px;font-size:12px;">{{ $post->category->name }}</a>@endif
            <h1 class="section-title mt-20" style="color:#2A0E13;">{{ $post->title }}</h1>
            <div style="display:flex;gap:18px;justify-content:center;color:#9b8674;font-size:14px;margin-top:14px;">
                @if($post->author)<span><i class="fa-light fa-user"></i> {{ $post->author->name }}</span>@endif
                <span><i class="fa-light fa-calendar"></i> {{ $post->published_at?->format('d M Y') }}</span>
                @if($post->reading_minutes)<span><i class="fa-light fa-clock"></i> {{ $post->reading_minutes }} min read</span>@endif
            </div>
        </div>
    </div>
</section>

<article class="post-body pt-60 pb-120">
    <div class="container">
        <div class="col-lg-8 mx-auto">
            @if($post->cover_image_url)
                <img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" style="width:100%;border-radius:18px;margin-bottom:40px;">
            @endif
            <div class="rich-content" style="color:#3a2e24;line-height:1.85;font-size:17px;">{!! $post->body !!}</div>

            @if($post->tags->isNotEmpty())
                <div class="mt-40" style="display:flex;gap:10px;flex-wrap:wrap;">
                    @foreach($post->tags as $tag)
                        <span style="background:#FDF4E8;color:#A87840;padding:6px 14px;border-radius:999px;font-size:13px;">#{{ $tag->name }}</span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</article>

@if($related->isNotEmpty())
<section class="related-posts pb-120">
    <div class="container">
        <div class="col-lg-10 mx-auto">
            <h3 class="mb-30" style="color:#2A0E13;">Related articles</h3>
            <div class="row gy-4">
                @foreach($related as $r)
                    <div class="col-md-4">
                        <article class="h-100" style="background:#fff;border:1px solid #f0e9e0;border-radius:16px;overflow:hidden;">
                            <a href="{{ route('blog.show', $r) }}" style="display:block;aspect-ratio:16/10;background:#FDF4E8;overflow:hidden;">
                                @if($r->cover_image_url)<img src="{{ $r->cover_image_url }}" alt="{{ $r->title }}" style="width:100%;height:100%;object-fit:cover;">@endif
                            </a>
                            <div style="padding:18px;">
                                <h4 style="font-size:16px;"><a href="{{ route('blog.show', $r) }}" style="color:#2A0E13;">{{ \Illuminate\Support\Str::limit($r->title, 50) }}</a></h4>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
@endsection
