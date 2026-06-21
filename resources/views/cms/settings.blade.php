@extends('layouts.cms')
@section('title', 'Global Settings')
@section('sub', 'Brand, SEO, contact and theme — applied across the whole site')

@section('content')
<div class="grid lg:grid-cols-[220px_1fr] gap-6">
  <!-- Tabs -->
  <nav class="cms-card p-2 h-max lg:sticky lg:top-24">
    @foreach($schema as $key => $group)
      <a href="{{ route('cms.settings.index', ['tab' => $key]) }}"
         class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ $active === $key ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-[#FBF7F1]' }}">
        <i class="fa-solid {{ $group['icon'] }} w-4 text-center {{ $active === $key ? 'text-brand-600' : 'text-slate-400' }}"></i>
        {{ $group['label'] }}
      </a>
    @endforeach
  </nav>

  <!-- Active group -->
  @php $group = $schema[$active]; @endphp
  <form method="POST" action="{{ route('cms.settings.update', $active) }}" enctype="multipart/form-data" class="cms-card p-6">
    @csrf
    <div class="flex items-center gap-3 mb-5 pb-4 border-b border-[#F1ECE4]">
      <span class="grid place-items-center w-10 h-10 rounded-xl bg-brand-50 text-brand-600"><i class="fa-solid {{ $group['icon'] }}"></i></span>
      <h2 class="font-display font-bold text-lg text-ink-900">{{ $group['label'] }}</h2>
    </div>

    <div class="space-y-5">
      @foreach($group['fields'] as $f)
        @php $key = $f['key']; $type = $f['type']; $value = $values["{$active}.{$key}"] ?? ''; @endphp
        <div>
          <label class="lbl" for="s-{{ $key }}">{{ $f['label'] }}</label>

          @if($type === 'textarea')
            <textarea id="s-{{ $key }}" name="{{ $key }}" rows="3" class="inp">{{ $value }}</textarea>
          @elseif($type === 'code')
            <textarea id="s-{{ $key }}" name="{{ $key }}" rows="4" class="inp font-mono text-sm">{{ $value }}</textarea>
          @elseif($type === 'boolean')
            <label class="inline-flex items-center gap-2.5 cursor-pointer">
              <input type="hidden" name="{{ $key }}" value="0">
              <input type="checkbox" id="s-{{ $key }}" name="{{ $key }}" value="1" {{ $value ? 'checked' : '' }} class="w-4 h-4 accent-brand-600">
              <span class="text-sm text-slate-600">Enabled</span>
            </label>
          @elseif($type === 'number')
            <input id="s-{{ $key }}" type="number" name="{{ $key }}" value="{{ $value !== '' ? $value : 0 }}" class="inp max-w-[160px]">
          @elseif($type === 'color')
            <div class="flex items-center gap-3">
              <input type="color" value="{{ $value ?: '#C49560' }}" oninput="document.getElementById('s-{{ $key }}').value=this.value" class="w-11 h-11 rounded-lg border border-[#E2D9CD] bg-white cursor-pointer">
              <input id="s-{{ $key }}" type="text" name="{{ $key }}" value="{{ $value }}" placeholder="#C49560" class="inp max-w-[160px] font-mono">
            </div>
          @elseif($type === 'image')
            <div class="flex items-center gap-4">
              <div class="w-20 h-20 rounded-xl border border-[#E2D9CD] bg-[#FBF7F1] grid place-items-center overflow-hidden shrink-0">
                @if($value)<img src="{{ $value }}" class="w-full h-full object-contain p-1.5" alt="">@else<i class="fa-solid fa-image text-slate-300 text-xl"></i>@endif
              </div>
              <div class="flex-1 space-y-2">
                <input type="file" name="{{ $key }}_file" accept="image/*" class="inp !py-2 text-sm">
                <input type="text" name="{{ $key }}" value="{{ $value }}" placeholder="…or paste a URL" class="inp text-sm">
              </div>
            </div>
          @else
            <input id="s-{{ $key }}" type="text" name="{{ $key }}" value="{{ $value }}" class="inp">
          @endif
        </div>
      @endforeach
    </div>

    <div class="flex items-center gap-3 pt-5 mt-5 border-t border-[#F1ECE4]">
      <button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save {{ strtolower($group['label']) }}</button>
    </div>
  </form>
</div>
@endsection
