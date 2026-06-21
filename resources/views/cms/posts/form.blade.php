@extends('layouts.cms')
@section('title', $post ? 'Edit post' : 'New post')

@section('content')
@php $action = $post ? route('cms.posts.update', $post) : route('cms.posts.store'); @endphp
<a href="{{ route('cms.posts.index') }}" class="text-sm text-slate-500 hover:text-brand-600 inline-flex items-center gap-1.5 mb-4"><i class="fa-solid fa-arrow-left"></i> Back to posts</a>

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid lg:grid-cols-[1fr_320px] gap-6 items-start">
  @csrf
  @if($post) @method('PATCH') @endif

  <!-- Main -->
  <div class="space-y-5">
    <div class="cms-card p-6 space-y-4">
      <div>
        <label class="lbl">Title</label>
        <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}" class="inp text-lg font-display font-semibold" required>
      </div>
      <div>
        <label class="lbl">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $post->slug ?? '') }}" class="inp" placeholder="auto from title">
      </div>
      <div>
        <label class="lbl">Excerpt</label>
        <textarea name="excerpt" rows="2" class="inp">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
      </div>
      <div>
        <label class="lbl">Body (HTML)</label>
        <textarea name="body" rows="16" class="inp font-mono text-sm">{{ old('body', $post->body ?? '') }}</textarea>
      </div>
    </div>

    <div class="cms-card p-6 space-y-4">
      <h3 class="font-display font-bold text-ink-900 flex items-center gap-2"><i class="fa-solid fa-magnifying-glass-chart text-brand-600"></i> SEO</h3>
      <div>
        <label class="lbl">Meta title</label>
        <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title ?? '') }}" class="inp">
      </div>
      <div>
        <label class="lbl">Meta description</label>
        <textarea name="meta_description" rows="2" class="inp">{{ old('meta_description', $post->meta_description ?? '') }}</textarea>
      </div>
      <div>
        <label class="lbl">OG image URL</label>
        <input type="text" name="og_image" value="{{ old('og_image', $post->og_image ?? '') }}" class="inp">
      </div>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="space-y-5 lg:sticky lg:top-24">
    <div class="cms-card p-5 space-y-4">
      <div>
        <label class="lbl">Status</label>
        <select name="status" class="inp">
          @foreach(['draft' => 'Draft', 'scheduled' => 'Scheduled', 'published' => 'Published'] as $v => $l)
            <option value="{{ $v }}" @selected(old('status', $post->status ?? 'draft') === $v)>{{ $l }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="lbl">Publish date</label>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', $post?->published_at?->format('Y-m-d\TH:i')) }}" class="inp">
        <p class="text-xs text-slate-400 mt-1">For scheduled posts; leave blank to publish now.</p>
      </div>
      <div>
        <label class="lbl">Category</label>
        <select name="blog_category_id" class="inp">
          <option value="">— None —</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(old('blog_category_id', $post->blog_category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="lbl">Tags</label>
        <input type="text" name="tags" value="{{ old('tags', $post ? $post->tags->pluck('name')->implode(', ') : '') }}" class="inp" placeholder="comma, separated">
        @if($allTags->isNotEmpty())<p class="text-xs text-slate-400 mt-1">Existing: {{ $allTags->pluck('name')->take(8)->implode(', ') }}</p>@endif
      </div>
      <div>
        <label class="lbl">Reading time (min)</label>
        <input type="number" name="reading_minutes" value="{{ old('reading_minutes', $post->reading_minutes ?? 3) }}" class="inp max-w-[120px]">
      </div>
      <label class="inline-flex items-center gap-2.5 cursor-pointer">
        <input type="hidden" name="is_featured" value="0">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured ?? false)) class="w-4 h-4 accent-brand-600">
        <span class="text-sm text-slate-600">Featured post</span>
      </label>
    </div>

    <div class="cms-card p-5">
      <label class="lbl">Cover image</label>
      <div class="aspect-video rounded-xl border border-[#E2D9CD] bg-[#FBF7F1] grid place-items-center overflow-hidden mb-2">
        @if($post?->cover_image_url)<img src="{{ $post->cover_image_url }}" class="w-full h-full object-cover" alt="">@else<i class="fa-solid fa-image text-slate-300 text-2xl"></i>@endif
      </div>
      <input type="file" name="cover_file" accept="image/*" class="inp !py-2 text-sm mb-2">
      <input type="text" name="cover_image_url" value="{{ old('cover_image_url', $post->cover_image_url ?? '') }}" class="inp text-sm" placeholder="…or image URL">
    </div>

    <div class="cms-card p-4">
      <button class="btn btn-primary w-full justify-center"><i class="fa-solid fa-floppy-disk"></i> {{ $post ? 'Update post' : 'Save post' }}</button>
    </div>
  </div>
</form>
@endsection
