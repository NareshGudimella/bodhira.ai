@extends('layouts.cms')
@section('title', ($row ? 'Edit ' : 'New ').strtolower($labels[0]))

@section('content')
@php
  $action = $row ? route($routeBase.'.update', $row->id) : route($routeBase.'.store');
@endphp
<div class="max-w-3xl">
  <a href="{{ route($routeBase.'.index') }}" class="text-sm text-slate-500 hover:text-brand-600 inline-flex items-center gap-1.5 mb-4"><i class="fa-solid fa-arrow-left"></i> Back to {{ strtolower($labels[1]) }}</a>

  <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="cms-card p-6 space-y-5">
    @csrf
    @if($row) @method('PATCH') @endif

    @foreach($fields as $f)
      @php
        $name = $f['name']; $type = $f['type'] ?? 'text';
        $value = old($name, $row->{$name} ?? '');
        $span = $f['span'] ?? 1;
      @endphp

      <div>
        <label class="lbl" for="f-{{ $name }}">{{ $f['label'] }}</label>

        @if($type === 'textarea')
          <textarea id="f-{{ $name }}" name="{{ $name }}" rows="3" class="inp">{{ $value }}</textarea>

        @elseif($type === 'richtext')
          <textarea id="f-{{ $name }}" name="{{ $name }}" rows="8" class="inp font-mono text-sm">{{ $value }}</textarea>
          <p class="text-xs text-slate-400 mt-1">HTML allowed.</p>

        @elseif($type === 'boolean')
          <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="hidden" name="{{ $name }}" value="0">
            <input type="checkbox" id="f-{{ $name }}" name="{{ $name }}" value="1" {{ $value ? 'checked' : '' }} class="w-4 h-4 accent-brand-600">
            <span class="text-sm text-slate-600">Enabled</span>
          </label>

        @elseif($type === 'number')
          <input id="f-{{ $name }}" type="number" name="{{ $name }}" value="{{ $value !== '' ? $value : 0 }}" class="inp max-w-[160px]">

        @elseif($type === 'color')
          <div class="flex items-center gap-3">
            <input type="color" value="{{ $value ?: '#C49560' }}" oninput="document.getElementById('f-{{ $name }}').value=this.value" class="w-11 h-11 rounded-lg border border-[#E2D9CD] bg-white cursor-pointer">
            <input id="f-{{ $name }}" type="text" name="{{ $name }}" value="{{ $value }}" placeholder="#C49560" class="inp max-w-[160px] font-mono">
          </div>

        @elseif($type === 'image')
          <div class="flex items-center gap-4">
            <div class="w-20 h-20 rounded-xl border border-[#E2D9CD] bg-[#FBF7F1] grid place-items-center overflow-hidden shrink-0">
              @if($value)<img src="{{ $value }}" class="w-full h-full object-cover" alt="">@else<i class="fa-solid fa-image text-slate-300 text-xl"></i>@endif
            </div>
            <div class="flex-1 space-y-2">
              <input type="file" name="{{ $name }}_file" accept="image/*" class="inp !py-2 text-sm">
              <input type="text" id="f-{{ $name }}" name="{{ $name }}" value="{{ $value }}" placeholder="…or paste an image URL" class="inp text-sm">
            </div>
          </div>

        @elseif($type === 'tags')
          <textarea id="f-{{ $name }}" name="{{ $name }}" rows="4" class="inp" placeholder="One per line">{{ is_array($value) ? implode("\n", $value) : $value }}</textarea>

        @else
          <input id="f-{{ $name }}" type="text" name="{{ $name }}" value="{{ $value }}" class="inp">
        @endif

        @if(!empty($f['help']))<p class="text-xs text-slate-400 mt-1">{{ $f['help'] }}</p>@endif
      </div>
    @endforeach

    <div class="flex items-center gap-3 pt-2 border-t border-[#F1ECE4]">
      <button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> {{ $row ? 'Save changes' : 'Create' }}</button>
      <a href="{{ route($routeBase.'.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection
