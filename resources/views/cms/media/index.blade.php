@extends('layouts.cms')
@section('title', 'Media library')
@section('sub', 'Upload, organise and reuse images across the site')

@section('content')
<div class="grid lg:grid-cols-[240px_1fr] gap-6 items-start">
  <!-- Folders -->
  <div class="space-y-4 lg:sticky lg:top-24">
    <div class="cms-card p-4">
      <h2 class="text-xs font-bold uppercase tracking-wide text-slate-400 mb-2">Folders</h2>
      <a href="{{ route('cms.media.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm {{ !$activeFolder ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-[#FBF7F1]' }}"><i class="fa-solid fa-images"></i> All media</a>
      @foreach($folders as $folder)
        <div class="flex items-center group">
          <a href="{{ route('cms.media.index', ['folder' => $folder->id]) }}" class="flex-1 flex items-center gap-2 px-3 py-2 rounded-lg text-sm {{ $activeFolder && $activeFolder->id === $folder->id ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-[#FBF7F1]' }}"><i class="fa-solid fa-folder text-brand-500"></i> {{ $folder->name }}</a>
          <form method="POST" action="{{ route('cms.media.folders.destroy', $folder) }}" onsubmit="return confirm('Delete folder? Media inside is kept.')">@csrf @method('DELETE')
            <button class="opacity-0 group-hover:opacity-100 text-slate-300 hover:text-accent-500 px-1"><i class="fa-solid fa-xmark text-xs"></i></button>
          </form>
        </div>
      @endforeach
    </div>
    <form method="POST" action="{{ route('cms.media.folders.store') }}" class="cms-card p-4 flex gap-2">
      @csrf
      <input type="text" name="name" placeholder="New folder" class="inp !py-2 text-sm" required>
      <button class="btn btn-ghost !px-3"><i class="fa-solid fa-plus"></i></button>
    </form>
  </div>

  <!-- Grid + upload -->
  <div class="space-y-5">
    <form method="POST" action="{{ route('cms.media.store') }}" enctype="multipart/form-data" class="cms-card p-5 border-2 border-dashed !border-[#E2D9CD] text-center">
      @csrf
      @if($activeFolder)<input type="hidden" name="media_folder_id" value="{{ $activeFolder->id }}">@endif
      <i class="fa-solid fa-cloud-arrow-up text-2xl text-brand-500 mb-2"></i>
      <p class="text-sm text-slate-600 mb-3">Upload images{{ $activeFolder ? ' to '.$activeFolder->name : '' }} — JPG, PNG, WebP, GIF (max 10MB each)</p>
      <input type="file" name="files[]" accept="image/*" multiple class="inp !py-2 text-sm max-w-md mx-auto mb-3" required>
      <button class="btn btn-primary mx-auto"><i class="fa-solid fa-upload"></i> Upload</button>
    </form>

    @if($media->isEmpty())
      <div class="cms-card p-12 text-center text-slate-500"><i class="fa-solid fa-photo-film text-2xl text-slate-300 mb-2 block"></i> No media here yet.</div>
    @else
      <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4" x-data="{ open: null }">
        @foreach($media as $m)
          <div class="cms-card overflow-hidden group">
            <div class="aspect-square bg-[#FBF7F1] relative">
              <img src="{{ $m->url }}" class="w-full h-full object-cover" alt="{{ $m->alt }}">
              <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition grid place-items-center gap-2">
                <button type="button" @click="open = open === {{ $m->id }} ? null : {{ $m->id }}" class="btn btn-ghost !py-1.5"><i class="fa-solid fa-pen"></i> Edit</button>
              </div>
            </div>
            <div class="p-2.5">
              <div class="text-xs font-medium text-ink-900 truncate">{{ $m->original_name ?: $m->alt }}</div>
              <div class="text-[10px] text-slate-400">{{ $m->width }}×{{ $m->height }} · {{ number_format($m->size/1024) }} KB</div>
            </div>
            <div x-show="open === {{ $m->id }}" x-cloak class="p-3 border-t border-[#F1ECE4] bg-[#FCFAF7] space-y-2">
              <form method="POST" action="{{ route('cms.media.update', $m) }}" class="space-y-2">
                @csrf @method('PATCH')
                <input type="text" name="alt" value="{{ $m->alt }}" placeholder="Alt text (SEO)" class="inp !py-1.5 text-xs">
                <input type="text" name="title" value="{{ $m->title }}" placeholder="Title" class="inp !py-1.5 text-xs">
                <button class="btn btn-primary w-full justify-center !py-1.5 text-xs">Save</button>
              </form>
              <form method="POST" action="{{ route('cms.media.destroy', $m) }}" onsubmit="return confirm('Delete this image?')">@csrf @method('DELETE')
                <button class="btn btn-danger w-full justify-center !py-1.5 text-xs"><i class="fa-solid fa-trash"></i> Delete</button>
              </form>
              <input type="text" readonly value="{{ $m->url }}" onclick="this.select()" class="inp !py-1.5 text-[10px] font-mono text-slate-500">
            </div>
          </div>
        @endforeach
      </div>
      <div>{{ $media->links() }}</div>
    @endif
  </div>
</div>
@endsection
