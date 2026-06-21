@extends('layouts.student')
@section('title', __('Subjects'))

@push('head')
<style>
  .sx-hero{position:relative;overflow:hidden;border-radius:24px;margin-bottom:24px;padding:30px 34px;color:#fff;
    background:linear-gradient(120deg,#1A0A0C 0%,#2A0E13 50%,#3D1520 100%);
    box-shadow:0 28px 64px rgba(42,14,19,.28),0 8px 18px rgba(42,14,19,.14);
    display:flex;align-items:center;justify-content:space-between;gap:24px;}
  .sx-hero::before{content:"";position:absolute;inset:0;pointer-events:none;
    background:radial-gradient(70% 120% at 100% 0%,rgba(196,149,96,.40),transparent 55%);}
  .sx-hero::after{content:"";position:absolute;right:24px;top:20px;width:150px;height:74px;opacity:.5;pointer-events:none;
    background-image:radial-gradient(rgba(255,255,255,.55) 1.4px,transparent 1.4px);background-size:15px 15px;
    -webkit-mask-image:linear-gradient(120deg,transparent,#000);mask-image:linear-gradient(120deg,transparent,#000);}
  .sx-hero>*{position:relative;z-index:1;}
  .sx-eyebrow{font-size:11px;font-weight:800;letter-spacing:1.6px;color:#E2B873;text-transform:uppercase;}
  .sx-h1{font-family:'Poppins',sans-serif;font-size:30px;font-weight:900;letter-spacing:-.02em;margin-top:3px;}
  .sx-hsub{font-size:14px;color:rgba(251,241,226,.82);margin-top:7px;max-width:460px;line-height:1.5;}
  .sx-art{flex-shrink:0;filter:drop-shadow(0 14px 22px rgba(0,0,0,.4));white-space:nowrap;}
  .sx-art .a1{font-size:46px;transform:rotate(-10deg) translateY(4px);display:inline-block;opacity:.92;}
  .sx-art .a2{font-size:64px;margin:0 -6px;display:inline-block;}
  .sx-art .a3{font-size:46px;transform:rotate(10deg) translateY(4px);display:inline-block;opacity:.92;}
  @media(max-width:720px){.sx-art{display:none;}.sx-h1{font-size:24px;}.sx-hero{padding:24px;}}
</style>
@endpush

@section('content')
<div class="sx-hero">
  <div>
    <div class="sx-eyebrow">{{ __('Your Library') }}</div>
    <div class="sx-h1">{{ __('Subjects') }} 📚</div>
    <div class="sx-hsub">{{ __('Browse your enrolled subjects and jump back into any chapter.') }}</div>
  </div>
  <div class="sx-art"><span class="a1">📗</span><span class="a2">📚</span><span class="a3">📘</span></div>
</div>

@php
  $palette = [
    ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
    ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
  ]; // colorful palette — shown only in "colorful" card mode; plain mode overrides to gold
@endphp

@if($subjects->isEmpty())
  <div class="sx-empty">
    <div class="e">📚</div>
    <div class="t">{{ __('No subjects yet') }}</div>
    <div class="s">{{ __('No subjects available for your grade yet.') }}</div>
  </div>
@else
  <div class="sx-grid4">
    @foreach($subjects as $i => $s)
      @php
        [$soft,$mid,$light] = $palette[$i % count($palette)];
        $chapters = $s->chapters_count ?? 0;
        $lessons  = $s->lessons_count ?? 0;
      @endphp
      <a href="{{ route('student.subject', $s) }}" class="ccard"
         style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile" style="{{ $s->color ? 'background:'.$s->color.'18;color:'.$s->color.';' : '' }}">{{ $s->icon ?? '📘' }}</div>
          <span class="cbadge gen-badge" style="background:{{ $soft }};color:{{ $mid }};">{{ $s->grade ? __('Grade').' '.$s->grade : __('Subject') }}</span>
        </div>
        <div class="ctitle">{{ $s->name }}</div>
        <div class="cmeta">
          @if($chapters > 0)<span>📚 {{ $chapters }} {{ $chapters === 1 ? __('chapter') : __('chapters') }}</span>@endif
          @if($lessons > 0)<span>🎬 {{ $lessons }} {{ $lessons === 1 ? __('lesson') : __('lessons') }}</span>@endif
          @if($chapters === 0 && $lessons === 0)<span>✨ {{ __('Ready to explore') }}</span>@endif
        </div>
        <div class="cgo">{{ __('Open') }} →</div>
      </a>
    @endforeach
  </div>
@endif
@endsection
