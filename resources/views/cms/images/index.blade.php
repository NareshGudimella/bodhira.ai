@extends('layouts.cms')
@section('title', 'Site Images')
@section('sub', 'Replace the website\'s images — the design stays exactly the same')

@section('content')
<div x-data="{ open: null }">
  {{-- Current logo, shown prominently on a dark strip (the header logo is the light variant). --}}
  <div class="cms-card overflow-hidden mb-5">
    <div class="flex flex-col sm:flex-row items-center gap-5 p-5" style="background:linear-gradient(120deg,#2A0E13,#5C1A26);">
      <div class="shrink-0 grid place-items-center rounded-xl px-6 py-4" style="background:rgba(255,255,255,.06);border:1px solid rgba(226,184,115,.3);">
        <img src="{{ asset_v('assets/img/logo/bodhira-logo-light.png') }}" alt="Current logo" style="height:56px;width:auto;">
      </div>
      <div class="text-center sm:text-left">
        <div class="text-white font-display font-bold">Current site logo</div>
        <p class="text-[13px]" style="color:rgba(246,238,221,.8);">This is what shows in the header now. To change it, replace <b style="color:#E2B873;">Logo (header — light, on maroon)</b> in the Brand group below. After uploading, hard‑refresh the public site (Ctrl+F5) if your browser still shows the old one.</p>
      </div>
    </div>
  </div>

  <div class="cms-card px-4 py-3 mb-5 flex items-center gap-3 text-sm text-slate-600">
    <i class="fa-solid fa-circle-info text-brand-500"></i>
    <span>Hover an image and click <b>Replace</b>, pick a file (you'll see a preview), then <b>Upload &amp; replace</b>. It updates everywhere on the site. The original is backed up — use <b>Restore</b> to roll back.</span>
  </div>

  {{-- Curated main images --}}
  <div class="mb-2 flex items-center gap-2">
    <h2 class="font-display font-bold text-lg text-ink-900">Main images</h2>
    <span class="pill pill-on">{{ $main->flatten()->count() }}</span>
  </div>

  @forelse($main as $group => $items)
    <div class="mb-7">
      <h3 class="text-xs font-bold uppercase tracking-wide text-slate-400 mb-3">{{ $group }}</h3>
      <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($items as $img)
          @include('cms.images._card', ['img' => $img])
        @endforeach
      </div>
    </div>
  @empty
    <div class="cms-card p-10 text-center text-slate-500">No main images are configured.</div>
  @endforelse

  {{-- Site videos --}}
  @if($videos->isNotEmpty())
    <div class="mb-3 mt-9 flex items-center gap-2">
      <h2 class="font-display font-bold text-lg text-ink-900">Videos</h2>
      <span class="pill pill-on">{{ $videos->count() }}</span>
    </div>
    <div class="grid sm:grid-cols-2 gap-4 mb-7">
      @foreach($videos as $vid)
        <div class="cms-card overflow-hidden" x-data="{ vopen:false }">
          <div class="bg-black aspect-video">
            <video src="{{ $vid->url }}" controls preload="metadata" class="w-full h-full object-contain"></video>
          </div>
          <div class="p-3">
            <div class="text-sm font-semibold text-ink-900">{{ $vid->label ?? $vid->name }}</div>
            <div class="text-[11px] font-bold text-brand-700 mt-0.5">{{ $vid->rec ?? 'MP4 · 16:9 recommended' }}</div>
            <div class="text-[10px] text-slate-400">{{ number_format($vid->size/1048576, 1) }} MB current{!! $vid->has_backup ? ' · <span class="text-amber-600 font-semibold">edited</span>' : '' !!}</div>
            <button type="button" @click="vopen=!vopen" class="btn btn-ghost !py-1.5 mt-2 text-xs"><i class="fa-solid fa-arrows-rotate"></i> Replace video</button>
            <div x-show="vopen" x-cloak class="mt-2 border-t border-[#F1ECE4] pt-2">
              <form method="POST" action="{{ route('cms.images.video.replace') }}" enctype="multipart/form-data" class="space-y-2">
                @csrf
                <input type="hidden" name="path" value="{{ $vid->rel }}">
                <input type="file" name="video" accept="video/mp4,video/webm,video/ogg" required class="inp !py-1.5 text-xs">
                <p class="text-[10px] text-slate-500">Recommended: <b class="text-brand-700">{{ $vid->rec ?? 'MP4, 16:9' }}</b>. Max 150 MB. Replaces instantly across the site.</p>
                <button class="btn btn-primary w-full justify-center !py-1.5 text-xs"><i class="fa-solid fa-upload"></i> Upload &amp; replace</button>
              </form>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif

  {{-- Full browser — super admins only --}}
  @if($canBrowseAll)
    <div class="mt-10 pt-8 border-t border-[#ECE6DE]">
      <div class="mb-4 flex items-center gap-2">
        <h2 class="font-display font-bold text-lg text-ink-900">All images</h2>
        <span class="pill pill-off">advanced</span>
      </div>
      <div class="grid lg:grid-cols-[240px_1fr] gap-6 items-start">
        <div class="cms-card p-3 lg:sticky lg:top-24 max-h-[70vh] overflow-y-auto">
          <h3 class="text-xs font-bold uppercase tracking-wide text-slate-400 px-2 mb-2">Folders</h3>
          @foreach($folders as $rel)
            @php $label = $rel === '' ? 'assets/img (root)' : $rel; $depth = $rel === '' ? 0 : substr_count($rel, '/'); @endphp
            <a href="{{ route('cms.images.index', ['folder' => $rel]) }}"
               class="flex items-center justify-between gap-2 px-2.5 py-2 rounded-lg text-sm {{ $active === $rel ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-[#FBF7F1]' }}"
               style="padding-left: {{ 10 + $depth*14 }}px;">
              <span class="truncate"><i class="fa-solid {{ $active === $rel ? 'fa-folder-open' : 'fa-folder' }} text-brand-500 mr-1.5"></i>{{ $label }}</span>
              <span class="text-[11px] text-slate-400">{{ $counts[$rel] ?? 0 }}</span>
            </a>
          @endforeach
        </div>

        <div>
          @if($images && $images->isEmpty())
            <div class="cms-card p-12 text-center text-slate-500"><i class="fa-solid fa-image text-2xl text-slate-300 mb-2 block"></i> No images in this folder.</div>
          @elseif($images)
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4">
              @foreach($images as $img)
                @include('cms.images._card', ['img' => $img])
              @endforeach
            </div>
            <div class="mt-5">{{ $images->links() }}</div>
          @endif
        </div>
      </div>
    </div>
  @endif
</div>
@endsection
