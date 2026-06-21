@extends('layouts.cms')
@section('title', $page->name)
@section('sub', 'Build this page by adding, ordering and editing sections')

@section('actions')
  <a href="{{ route('cms.pages.index') }}" class="btn btn-ghost"><i class="fa-solid fa-arrow-left"></i> Pages</a>
  <a href="{{ url($page->slug === 'home' ? '/' : '/'.$page->slug) }}" target="_blank" class="btn btn-ghost"><i class="fa-solid fa-up-right-from-square"></i> View</a>
@endsection

@push('scripts')
<script>
function reorderSections(pageId, dir, id) {
  const list = document.getElementById('section-list');
  const items = Array.from(list.children);
  const idx = items.findIndex(el => el.dataset.id == id);
  const swap = dir === 'up' ? idx - 1 : idx + 1;
  if (swap < 0 || swap >= items.length) return;
  list.insertBefore(dir === 'up' ? items[idx] : items[swap], dir === 'up' ? items[swap] : items[idx]);
  const ids = Array.from(list.children).map(el => parseInt(el.dataset.id));
  fetch(`/cms/pages/${pageId}/sections/reorder`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
    body: JSON.stringify({ ids })
  });
}
</script>
@endpush

@section('content')
@php $fieldsPartial = 'cms.pages._section_fields'; @endphp
<div class="grid lg:grid-cols-[1fr_360px] gap-6 items-start">

  <!-- Section list -->
  <div>
    <div class="flex items-center justify-between mb-3">
      <h2 class="font-display font-bold text-ink-900">Sections <span class="text-slate-400 font-normal text-sm">({{ $page->sections->count() }})</span></h2>
      <a href="{{ route('cms.pages.edit', $page) }}#settings" class="text-sm text-brand-600 hover:underline"><i class="fa-solid fa-gear"></i> Page settings &amp; SEO</a>
    </div>

    <div id="section-list" class="space-y-3" x-data="{ openId: null }">
      @forelse($page->sections as $section)
        <div class="cms-card" data-id="{{ $section->id }}">
          <div class="flex items-center gap-3 p-4">
            <span class="grid place-items-center w-9 h-9 rounded-lg bg-brand-50 text-brand-600 shrink-0"><i class="fa-solid fa-grip-vertical"></i></span>
            <div class="min-w-0 flex-1">
              <div class="flex items-center gap-2">
                <span class="text-xs font-bold uppercase tracking-wide text-brand-600">{{ $sectionTypes[$section->type] ?? $section->type }}</span>
                @unless($section->is_active)<span class="pill pill-off">hidden</span>@endunless
              </div>
              <div class="text-sm font-medium text-ink-900 truncate">{{ $section->heading ?: $section->eyebrow ?: '—' }}</div>
            </div>
            <div class="flex items-center gap-1 shrink-0">
              <button type="button" onclick="reorderSections({{ $page->id }}, 'up', {{ $section->id }})" class="btn btn-ghost !px-2 !py-1.5" title="Move up"><i class="fa-solid fa-chevron-up text-xs"></i></button>
              <button type="button" onclick="reorderSections({{ $page->id }}, 'down', {{ $section->id }})" class="btn btn-ghost !px-2 !py-1.5" title="Move down"><i class="fa-solid fa-chevron-down text-xs"></i></button>
              <form method="POST" action="{{ route('cms.sections.toggle', $section) }}">@csrf
                <button class="btn btn-ghost !px-2.5 !py-1.5" title="Toggle"><i class="fa-solid {{ $section->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i></button>
              </form>
              <button type="button" @click="openId = openId === {{ $section->id }} ? null : {{ $section->id }}" class="btn btn-ghost !px-2.5 !py-1.5" title="Edit"><i class="fa-solid fa-pen"></i></button>
              <form method="POST" action="{{ route('cms.sections.destroy', $section) }}" onsubmit="return confirm('Remove this section?')">@csrf @method('DELETE')
                <button class="btn btn-danger !px-2.5 !py-1.5" title="Delete"><i class="fa-solid fa-trash"></i></button>
              </form>
            </div>
          </div>

          <div x-show="openId === {{ $section->id }}" x-cloak class="border-t border-[#F1ECE4] p-4 bg-[#FCFAF7]">
            <form method="POST" action="{{ route('cms.sections.update', $section) }}" enctype="multipart/form-data" class="space-y-4">
              @csrf @method('PATCH')
              @include($fieldsPartial, ['section' => $section, 'sectionTypes' => $sectionTypes])
              <div class="flex gap-2">
                <button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save section</button>
                <button type="button" @click="openId = null" class="btn btn-ghost">Close</button>
              </div>
            </form>
          </div>
        </div>
      @empty
        <div class="cms-card p-10 text-center">
          <div class="mx-auto w-12 h-12 rounded-2xl bg-brand-50 grid place-items-center text-brand-600 mb-3"><i class="fa-solid fa-layer-group"></i></div>
          <p class="font-semibold text-ink-900">No sections yet</p>
          <p class="text-sm text-slate-500">Add your first section from the panel on the right.</p>
        </div>
      @endforelse
    </div>
  </div>

  <!-- Add section -->
  <div class="cms-card p-5 lg:sticky lg:top-24">
    <h2 class="font-display font-bold text-ink-900 mb-4 flex items-center gap-2"><i class="fa-solid fa-plus text-brand-600"></i> Add section</h2>
    <form method="POST" action="{{ route('cms.pages.sections.store', $page) }}" enctype="multipart/form-data" class="space-y-4">
      @csrf
      @include($fieldsPartial, ['section' => null, 'sectionTypes' => $sectionTypes])
      <button class="btn btn-primary w-full justify-center"><i class="fa-solid fa-plus"></i> Add section</button>
    </form>
  </div>
</div>
@endsection
