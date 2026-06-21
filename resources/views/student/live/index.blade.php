@extends('layouts.student')
@section('title', __('Live Classes'))

@push('head')
<style>
  .row-card { display: flex; align-items: center; gap: 15px; padding: 16px 18px; background: var(--card); border: 1px solid var(--border-2); border-radius: 16px; box-shadow: var(--shadow-sm); margin-bottom: 14px; position: relative; overflow: hidden; }
  .row-icon { width: 54px; height: 54px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .row-body { flex: 1; min-width: 0; }
  .row-body .t { font-size: 15px; font-weight: 800; margin-top: 6px; }
  .row-body .m { font-size: 12px; color: var(--text-2); margin-top: 4px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
  .i-rose   { background: linear-gradient(135deg,#FFE4E6,#FECDD3); color: #BE123C; }
  .i-violet { background: linear-gradient(135deg,#EDE9FE,#DDD6FE); color: #6D28D9; }
  .i-amber  { background: linear-gradient(135deg,#FEF3C7,#FDE68A); color: #B45309; }
  .i-green  { background: linear-gradient(135deg,#DCFCE7,#BBF7D0); color: #15803D; }
  .i-blue   { background: linear-gradient(135deg,#DBEAFE,#BFDBFE); color: #1D4ED8; }
  .pill-green  { background: var(--success-light); color: var(--success); }
  .pill-amber  { background: var(--warning-light); color: var(--warning); }
  .pill-rose   { background: var(--danger-light); color: var(--danger); }
  .pill-violet { background: #EDE9FE; color: #6D28D9; }
  .empty { text-align: center; padding: 50px 20px; background: linear-gradient(160deg,#fff,var(--bg-2)); border: 1px dashed var(--border); border-radius: 18px; margin-bottom: 28px; }
  .empty .e { font-size: 54px; margin-bottom: 12px; }
  .empty .t { font-size: 16px; font-weight: 800; }
  .empty .s { font-size: 13px; color: var(--text-2); margin-top: 6px; }
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px; border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; font-family: inherit; transition: .15s; }
  .btn-primary { background: linear-gradient(135deg,#D8A86C,var(--primary)); color: var(--brand); box-shadow: 0 6px 16px rgba(196,149,96,.4); }
  .btn-outline { background: #fff; color: var(--brand); border: 1.5px solid var(--primary); }
  .btn-sm { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }
</style>
@endpush

@section('content')
@php
  $subjectColors = ['i-blue','i-violet','i-amber','i-green','i-rose'];
  $nowCount  = isset($liveNow) ? $liveNow->count() : 0;
  $upCount   = isset($upcoming) ? $upcoming->count() : 0;
  $pastCount = isset($past) ? $past->count() : 0;
@endphp

<div class="sx-hero">
  <div class="hl">
    <div class="hicon">{{ $nowCount > 0 ? '🔴' : '📹' }}</div>
    <div>
      <div class="eyebrow">{{ __('Learn together') }}</div>
      <div class="h1">{{ __('Live Classes') }}</div>
      <div class="hchips">
        @if($nowCount > 0)<span class="hchip">🔴 {{ $nowCount }} {{ __('live now') }}</span>@endif
        <span class="hchip">🗓 {{ $upCount }} {{ __('upcoming') }}</span>
        <span class="hchip">🎬 {{ $pastCount }} {{ __('recordings') }}</span>
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">🎥</span><span class="a2">📡</span><span class="a3">🎓</span></div>
</div>

@php
  $colorways = [
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#EDE9FE','#7C3AED','#A78BFA'],
    ['#FEF3C7','#B45309','#FBBF24'], ['#DCFCE7','#15803D','#4ADE80'], ['#FCE7F3','#BE185D','#F472B6'],
  ];
@endphp

{{-- ── Live right now ── --}}
@if(isset($liveNow) && $liveNow->isNotEmpty())
  <div class="sx-sec"><h2>🔴 {{ __('Live Now') }}</h2><span class="c">{{ $liveNow->count() }} {{ __('streaming') }}</span></div>
  <div class="sx-grid4" style="margin-bottom:24px;">
    @foreach($liveNow as $lc)
      <a class="ccard" href="{{ route('student.live.join', $lc) }}" target="_blank" rel="noopener"
         style="--c-soft:#FFE4E6;--c-mid:#BE123C;--c-grad:linear-gradient(135deg,#FB7185,#BE123C);--c-glow:#BE123C30;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile">🔴</div>
          <span class="cbadge" style="background:#FFE4E6;color:#BE123C;animation:pmGlow 1.4s ease-in-out infinite;">🔴 {{ __('LIVE') }}</span>
        </div>
        @if($lc->subject)<div class="ceyebrow">{{ $lc->subject->name }}</div>@endif
        <div class="ctitle">{{ $lc->title }}</div>
        <div class="cmeta"><span>👤 {{ $lc->host?->name }}</span><span>⏱ {{ __('ends') }} {{ $lc->endsAt()->diffForHumans() }}</span></div>
        <div class="cgo">▶ {{ __('Join now') }}</div>
      </a>
    @endforeach
  </div>
@endif

{{-- ── Upcoming ── --}}
<div class="sx-sec"><h2>🗓 {{ __('Upcoming') }}</h2><span class="c">{{ isset($upcoming) ? $upcoming->count() : 0 }} {{ __('scheduled') }}</span></div>

@if(! isset($upcoming) || $upcoming->isEmpty())
  <div class="sx-empty" style="margin-bottom:28px;">
    <div class="e">🗓️</div>
    <div class="t">{{ __('No upcoming classes') }}</div>
    <div class="s">{{ __('Check back later for scheduled live classes.') }}</div>
  </div>
@else
  <div class="sx-grid4" style="margin-bottom:28px;">
    @foreach($upcoming as $idx => $lc)
      @php [$soft,$mid,$light] = $colorways[$idx % count($colorways)]; @endphp
      <a class="ccard" href="{{ route('student.live.show', $lc) }}"
         style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}30;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile">🎥</div>
          <span class="cbadge" style="background:#FEF3C7;color:#B45309;">⏰ {{ __('Soon') }}</span>
        </div>
        @if($lc->subject)<div class="ceyebrow">{{ $lc->subject->name }}</div>@endif
        <div class="ctitle">{{ $lc->title }}</div>
        <div class="cmeta">
          <span>👤 {{ $lc->host?->name }}</span>
          <span>📅 {{ $lc->scheduled_at->format('M j') }}</span>
          <span>🕐 {{ $lc->scheduled_at->format('g:i A') }}</span>
        </div>
        <div class="cgo">{{ $lc->scheduled_at->diffForHumans() }} →</div>
      </a>
    @endforeach
  </div>
@endif

{{-- ── Past recordings ── --}}
@if(isset($past) && $past->isNotEmpty())
  <div class="sx-sec"><h2>🕐 {{ __('Past Recordings') }}</h2><span class="c">{{ $past->count() }} {{ __('available') }}</span></div>
  <div class="sx-grid4">
    @foreach($past as $idx => $lc)
      @php [$soft,$mid,$light] = $colorways[$idx % count($colorways)]; @endphp
      <a class="ccard" href="{{ route('student.live.show', $lc) }}"
         style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}30;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile">{{ $lc->subject?->icon ?? '📹' }}</div>
          <span class="cbadge" style="background:#DCFCE7;color:#15803D;">{{ __('Ended') }}</span>
        </div>
        @if($lc->subject)<div class="ceyebrow">{{ $lc->subject->name }}</div>@endif
        <div class="ctitle">{{ $lc->title }}</div>
        <div class="cmeta"><span>👤 {{ $lc->host?->name }}</span><span>📅 {{ $lc->scheduled_at->format('M j') }}</span></div>
        <div class="cgo">▶ {{ __('View Recording') }}</div>
      </a>
    @endforeach
  </div>
@endif
@endsection
