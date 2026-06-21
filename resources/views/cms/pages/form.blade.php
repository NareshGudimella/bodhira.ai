@extends('layouts.cms')
@section('title', $page ? 'Page settings' : 'New page')

@section('content')
@php $action = $page ? route('cms.pages.update', $page) : route('cms.pages.store'); @endphp
<div class="max-w-3xl">
  <a href="{{ route('cms.pages.index') }}" class="text-sm text-slate-500 hover:text-brand-600 inline-flex items-center gap-1.5 mb-4"><i class="fa-solid fa-arrow-left"></i> Back to pages</a>

  <form method="POST" action="{{ $action }}" class="cms-card p-6 space-y-5">
    @csrf
    @if($page) @method('PATCH') @endif

    <div class="grid sm:grid-cols-2 gap-4">
      <div>
        <label class="lbl">Page name</label>
        <input type="text" name="name" value="{{ old('name', $page->name ?? '') }}" class="inp" required>
      </div>
      <div>
        <label class="lbl">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $page->slug ?? '') }}" class="inp" placeholder="auto from name" {{ ($page->is_system ?? false) ? 'readonly' : '' }}>
        <p class="text-xs text-slate-400 mt-1">Lowercase letters, numbers and dashes.</p>
      </div>
      <div>
        <label class="lbl">Status</label>
        <select name="status" class="inp">
          @foreach(['draft' => 'Draft', 'published' => 'Published'] as $v => $l)
            <option value="{{ $v }}" @selected(old('status', $page->status ?? 'draft') === $v)>{{ $l }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="lbl">Sort order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $page->sort_order ?? 0) }}" class="inp">
      </div>
    </div>

    <div class="pt-4 border-t border-[#F1ECE4]">
      <h3 class="font-display font-bold text-ink-900 mb-3 flex items-center gap-2"><i class="fa-solid fa-magnifying-glass-chart text-brand-600"></i> SEO</h3>
      <div class="space-y-4">
        <div>
          <label class="lbl">Meta title</label>
          <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title ?? '') }}" class="inp">
        </div>
        <div>
          <label class="lbl">Meta description</label>
          <textarea name="meta_description" rows="2" class="inp">{{ old('meta_description', $page->meta_description ?? '') }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="lbl">Meta keywords</label>
            <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $page->meta_keywords ?? '') }}" class="inp">
          </div>
          <div>
            <label class="lbl">OG image URL</label>
            <input type="text" name="og_image" value="{{ old('og_image', $page->og_image ?? '') }}" class="inp">
          </div>
        </div>
        <div>
          <label class="lbl">JSON-LD schema</label>
          <textarea name="schema" rows="4" class="inp font-mono text-sm" placeholder='{ "@context": "https://schema.org", ... }'>{{ old('schema', isset($page->schema) ? json_encode($page->schema, JSON_PRETTY_PRINT) : '') }}</textarea>
        </div>
        <label class="inline-flex items-center gap-2.5 cursor-pointer">
          <input type="hidden" name="noindex" value="0">
          <input type="checkbox" name="noindex" value="1" @checked(old('noindex', $page->noindex ?? false)) class="w-4 h-4 accent-brand-600">
          <span class="text-sm text-slate-600">Tell search engines not to index this page (noindex)</span>
        </label>
      </div>
    </div>

    <div class="flex items-center gap-3 pt-2 border-t border-[#F1ECE4]">
      <button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> {{ $page ? 'Save settings' : 'Create page' }}</button>
      <a href="{{ route('cms.pages.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection
