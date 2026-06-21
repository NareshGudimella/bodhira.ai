@extends('layouts.student')
@section('title', $subject->name)

@php
  $totalLessons = $chapters->sum('lessons_count');
  $palette = [
    ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
    ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
  ];
  $subColor = $subject->color ?? '#C49560';
@endphp

@push('head')
<style>
  /* ── Premium subject hero ── */
  .sx-hero{position:relative;overflow:hidden;border-radius:26px;margin-bottom:22px;padding:34px 36px;color:#fff;
    background:linear-gradient(120deg,#1A0A0C 0%,#2A0E13 50%,#3D1520 100%);
    box-shadow:0 30px 70px rgba(42,14,19,.30),0 8px 20px rgba(42,14,19,.16);
    display:flex;align-items:center;justify-content:space-between;gap:24px;}
  .sx-hero::before{content:"";position:absolute;inset:0;pointer-events:none;
    background:radial-gradient(70% 120% at 100% 0%,rgba(196,149,96,.40),transparent 55%);}
  .sx-hero::after{content:"";position:absolute;right:26px;top:22px;width:150px;height:80px;opacity:.5;pointer-events:none;
    background-image:radial-gradient(rgba(255,255,255,.55) 1.4px,transparent 1.4px);background-size:15px 15px;
    -webkit-mask-image:linear-gradient(120deg,transparent,#000);mask-image:linear-gradient(120deg,transparent,#000);}
  .sx-hero>*{position:relative;z-index:1;}
  .sx-hl{display:flex;align-items:center;gap:20px;min-width:0;}
  .sx-badge{font-size:11px;font-weight:800;letter-spacing:1.5px;color:#E2B873;text-transform:uppercase;}
  .sx-icon{width:74px;height:74px;border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:38px;flex-shrink:0;
    background:linear-gradient(135deg,rgba(255,255,255,.22),rgba(255,255,255,.06));border:1px solid rgba(255,255,255,.22);
    box-shadow:inset 0 1px 0 rgba(255,255,255,.4),0 10px 26px rgba(0,0,0,.25);}
  .sx-title{font-family:'Poppins',sans-serif;font-size:34px;font-weight:900;letter-spacing:-.02em;line-height:1.05;}
  .sx-chips{display:flex;flex-wrap:wrap;gap:9px;margin-top:12px;}
  .sx-chip{display:inline-flex;align-items:center;gap:7px;font-size:12px;font-weight:700;color:#FBF1E2;
    background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.16);padding:7px 13px;border-radius:999px;backdrop-filter:blur(6px);}
  .sx-art{flex-shrink:0;display:flex;align-items:center;gap:-10px;font-size:58px;filter:drop-shadow(0 14px 22px rgba(0,0,0,.4));}
  .sx-art span{display:inline-block;}
  .sx-art .a1{transform:rotate(-10deg) translateY(4px);font-size:48px;opacity:.9;}
  .sx-art .a2{font-size:66px;margin:0 -6px;}
  .sx-art .a3{transform:rotate(10deg) translateY(4px);font-size:48px;opacity:.9;}
  @media(max-width:760px){.sx-art{display:none;}.sx-title{font-size:26px;}.sx-hero{padding:26px 22px;}}

  /* ── Overview stat strip ── */
  .sx-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px;}
  @media(max-width:680px){.sx-stats{grid-template-columns:1fr;}}
  .sx-stat{background:var(--card);border:1px solid var(--border-2);border-radius:18px;padding:18px 20px;
    box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.6);display:flex;align-items:center;gap:14px;
    transition:transform .25s var(--ease-out),box-shadow .25s,border-color .25s;}
  .sx-stat:hover{transform:translateY(-3px);box-shadow:var(--shadow-md);border-color:var(--border);}
  .sx-stat .ic{width:48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:23px;flex-shrink:0;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.55);}
  .sx-stat .v{font-family:'Poppins',sans-serif;font-size:24px;font-weight:900;letter-spacing:-.02em;line-height:1;}
  .sx-stat .l{font-size:12px;color:var(--text-2);font-weight:600;margin-top:3px;}

  /* ── Section heading ── */
  .sx-sec{display:flex;align-items:center;justify-content:space-between;margin:4px 2px 14px;}
  .sx-sec h2{font-size:19px;font-weight:800;letter-spacing:-.01em;}
  .sx-sec .c{font-size:12px;font-weight:700;color:var(--text-3);background:var(--bg-2);padding:6px 12px;border-radius:999px;}

  /* ── Premium chapter cards (grid) ── */
  .sx-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:16px;}
  @media(max-width:820px){.sx-grid{grid-template-columns:1fr;}}
  .ch-card{position:relative;overflow:hidden;display:flex;flex-direction:column;gap:14px;padding:22px;border-radius:20px;
    background:var(--card);border:1px solid var(--border-2);text-decoration:none;color:var(--text);
    box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.6);
    transition:transform .28s var(--ease-out),box-shadow .28s,border-color .28s;}
  .ch-card::after{content:"";position:absolute;top:0;left:0;width:60%;height:100%;z-index:2;pointer-events:none;
    background:linear-gradient(100deg,transparent,rgba(255,255,255,.5),transparent);transform:translateX(-160%) skewX(-18deg);}
  .ch-card:hover{transform:translateY(-5px);box-shadow:var(--shadow-lg);border-color:var(--c-mid);}
  .ch-card:hover::after{animation:pmSheen .9s var(--ease-out);}
  .ch-card .accent{position:absolute;left:0;top:0;bottom:0;width:5px;border-radius:0 4px 4px 0;background:var(--c-grad);}
  .ch-top{display:flex;align-items:center;gap:15px;}
  .ch-num{width:58px;height:58px;border-radius:17px;flex-shrink:0;display:flex;align-items:center;justify-content:center;
    font-family:'Poppins',sans-serif;font-size:21px;font-weight:900;color:#fff;background:var(--c-grad);
    box-shadow:inset 0 1px 0 rgba(255,255,255,.4),0 8px 18px var(--c-glow);}
  .ch-hd{flex:1;min-width:0;}
  .ch-eyebrow{font-size:11px;font-weight:800;letter-spacing:.6px;color:var(--c-mid);text-transform:uppercase;}
  .ch-title{font-size:17px;font-weight:800;line-height:1.25;margin-top:2px;}
  .ch-desc{font-size:13px;color:var(--text-2);line-height:1.55;
    display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:40px;}
  .ch-foot{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:auto;}
  .ch-lessons{display:inline-flex;align-items:center;gap:7px;font-size:12px;font-weight:700;color:var(--c-mid);
    background:var(--c-soft);padding:7px 13px;border-radius:999px;}
  .ch-go{display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:800;color:#fff;
    background:var(--c-grad);padding:10px 16px;border-radius:12px;box-shadow:0 6px 16px var(--c-glow);
    transition:transform .15s var(--ease-out),filter .15s;}
  .ch-card:hover .ch-go{transform:translateX(3px);filter:brightness(1.05);}

  .sx-empty{text-align:center;padding:56px 24px;border-radius:22px;border:1px dashed var(--border);
    background:linear-gradient(160deg,#fff,var(--bg-2));box-shadow:inset 0 1px 0 rgba(255,255,255,.6);}
  .sx-empty .e{font-size:60px;display:inline-block;animation:pmFloat 4s ease-in-out infinite;}
  .sx-empty .t{font-size:18px;font-weight:800;margin-top:10px;}
  .sx-empty .s{font-size:13px;color:var(--text-2);margin-top:6px;}
</style>
@endpush

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('student.subjects') }}">{{ __('Subjects') }}</a>
  <span class="sep">/</span>
  <span>{{ $subject->name }}</span>
</div>

{{-- ── Gradient hero ── --}}
<div class="sx-hero">
  <div class="sx-hl">
    <div class="sx-icon">{{ $subject->icon ?? '📘' }}</div>
    <div>
      <div class="sx-badge">{{ __('Subject') }}@if($subject->grade) · {{ __('Grade') }} {{ $subject->grade }}@endif</div>
      <div class="sx-title">{{ $subject->name }}</div>
      <div class="sx-chips">
        <span class="sx-chip">📚 {{ $chapters->count() }} {{ $chapters->count() === 1 ? __('chapter') : __('chapters') }}</span>
        <span class="sx-chip">🎬 {{ $totalLessons }} {{ $totalLessons === 1 ? __('lesson') : __('lessons') }}</span>
        <span class="sx-chip">✨ {{ __('Keep your streak going') }}</span>
      </div>
    </div>
  </div>
  <div class="sx-art"><span class="a1">📗</span><span class="a2">📚</span><span class="a3">📘</span></div>
</div>

{{-- ── Overview stats ── --}}
<div class="sx-stats">
  <div class="sx-stat">
    <div class="ic" style="background:#EDE9FE;color:#7C3AED;">📚</div>
    <div><div class="v">{{ $chapters->count() }}</div><div class="l">{{ __('Chapters') }}</div></div>
  </div>
  <div class="sx-stat">
    <div class="ic" style="background:#DBEAFE;color:#1D4ED8;">🎬</div>
    <div><div class="v">{{ $totalLessons }}</div><div class="l">{{ __('Total Lessons') }}</div></div>
  </div>
  <div class="sx-stat">
    <div class="ic" style="background:#FEF3C7;color:#B45309;">🎯</div>
    <div><div class="v">{{ __('Grade') }} {{ $subject->grade ?? '—' }}</div><div class="l">{{ __('Curriculum Level') }}</div></div>
  </div>
</div>

{{-- ── Chapters ── --}}
<div class="sx-sec">
  <h2>{{ __('Chapters') }}</h2>
  <span class="c">{{ $chapters->count() }} {{ __('to explore') }}</span>
</div>

@if($chapters->isEmpty())
  <div class="sx-empty">
    <div class="e">📖</div>
    <div class="t">{{ __('No chapters yet') }}</div>
    <div class="s">{{ __('Chapters will appear here once published by your teacher.') }}</div>
  </div>
@else
  <div class="sx-grid4">
    @foreach($chapters as $i => $c)
      @php [$soft,$mid,$light] = $palette[$i % count($palette)]; @endphp
      <a class="ccard" href="{{ route('student.chapter', $c) }}"
         style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}38;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="cnum">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</div>
          <span class="cchip">🎬 {{ $c->lessons_count }} {{ $c->lessons_count === 1 ? __('lesson') : __('lessons') }}</span>
        </div>
        <div class="ceyebrow">{{ __('Chapter') }} {{ $i + 1 }}</div>
        <div class="ctitle">{{ $c->title }}</div>
        <div class="cdesc">{{ $c->description ?: __('Open this chapter to start learning at your own pace.') }}</div>
        <div class="cgo">{{ __('Start') }} →</div>
      </a>
    @endforeach
  </div>
@endif
@endsection
