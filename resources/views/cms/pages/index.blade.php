@extends('layouts.cms')
@section('title', 'Pages')
@section('sub', 'Every public page is built from reorderable content sections')

@section('actions')
  <a href="{{ route('cms.pages.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> New page</a>
@endsection

@section('content')
<div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
  @foreach($pages as $page)
    <div class="cms-card p-5 reveal flex flex-col">
      <div class="flex items-start justify-between mb-2">
        <div class="min-w-0">
          <h3 class="font-display font-bold text-ink-900 truncate">{{ $page->name }}</h3>
          <code class="text-xs text-slate-400">/{{ $page->slug === 'home' ? '' : $page->slug }}</code>
        </div>
        <span class="pill {{ $page->status === 'published' ? 'pill-pub' : 'pill-draft' }}">{{ $page->status }}</span>
      </div>
      <div class="flex items-center gap-3 text-xs text-slate-500 mb-4">
        <span><i class="fa-solid fa-layer-group text-slate-400"></i> {{ $page->sections_count }} sections</span>
        @if($page->is_system)<span class="pill pill-off"><i class="fa-solid fa-lock text-[9px]"></i> system</span>@endif
      </div>
      <div class="mt-auto flex items-center gap-1.5">
        <a href="{{ route('cms.pages.edit', $page) }}" class="btn btn-primary flex-1 justify-center !py-2"><i class="fa-solid fa-sliders"></i> Edit</a>
        <a href="{{ url($page->slug === 'home' ? '/' : '/'.$page->slug) }}" target="_blank" class="btn btn-ghost !px-2.5 !py-2" title="View"><i class="fa-solid fa-up-right-from-square"></i></a>
        @unless($page->is_system)
          <form method="POST" action="{{ route('cms.pages.destroy', $page) }}" onsubmit="return confirm('Delete this page?')">@csrf @method('DELETE')
            <button class="btn btn-danger !px-2.5 !py-2" title="Delete"><i class="fa-solid fa-trash"></i></button>
          </form>
        @endunless
      </div>
    </div>
  @endforeach
</div>
@endsection
