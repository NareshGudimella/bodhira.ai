@extends('layouts.teacher')
@section('title', 'Live Classes')

@push('head')
<style>
  /* ── Page head ── */
  .page-head { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 22px; gap: 16px; flex-wrap: wrap; }
  .page-head .title { font-family: 'Poppins', sans-serif; font-size: 27px; font-weight: 800; letter-spacing: -.02em; display: flex; align-items: center; gap: 10px; }
  .page-head .sub { font-size: 13px; color: var(--text-2); margin-top: 5px; }

  /* ── Section head ── */
  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 14px; }
  .section-head h2 { font-size: 18px; font-weight: 800; letter-spacing: -.01em; }
  .section { margin-top: 26px; }

  /* ── Live card meta ── */
  .lc-meta { display: flex; flex-wrap: wrap; gap: 6px 10px; }
  .lc-meta span { font-size: 11.5px; color: var(--text-2); display: inline-flex; align-items: center; gap: 4px; }
  .lc-cta { margin-top: 12px; }

  /* ── Pills ── */
  .pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; }
  .pill-green  { background: var(--success-light); color: var(--success); }
  .pill-amber  { background: var(--warning-light); color: var(--warning); }
  .pill-violet { background: #EDE9FE; color: #6D28D9; }
  .pill-rose   { background: var(--danger-light); color: var(--danger); }

  /* ── Btn ── */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; }
  .btn-brand   { background: linear-gradient(135deg, #52202E, #2A0E13); color: #C49560; box-shadow: 0 6px 16px rgba(42,14,19,.25); }
  .btn-outline { background: #fff; color: var(--brand); border: 1.5px solid var(--primary); }
  .btn-sm      { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }

  /* ── Empty state ── */
  .t-empty { text-align: center; padding: 50px 20px; background: linear-gradient(160deg,#fff,var(--bg-2));
    border: 1px dashed var(--border); border-radius: 18px; }
  .t-empty .e { font-size: 54px; margin-bottom: 12px; }
  .t-empty .t { font-size: 16px; font-weight: 800; }
  .t-empty .s { font-size: 13px; color: var(--text-2); margin-top: 6px; }
</style>
@endpush

@section('content')
@php
  $upcoming = $classes->filter(fn ($c) => $c->live_status === 'scheduled' || $c->live_status === 'live');
  $past     = $classes->filter(fn ($c) => $c->live_status === 'ended' || $c->live_status === 'cancelled');

  $subjectColors = [
    'Mathematics'      => ['i-rose',   'pill-amber'],
    'Computer Science' => ['i-violet',  'pill-violet'],
    'Science'          => ['i-green',   'pill-green'],
    'English'          => ['i-amber',   'pill-amber'],
  ];
@endphp

{{-- ── Premium hero ── --}}
<div class="sx-hero">
  <div class="hl">
    <div class="hicon">📹</div>
    <div>
      <div class="eyebrow">Teacher</div>
      <div class="h1">Live Classes</div>
      <div class="hsub">Schedule and host live sessions for your class.</div>
      <div class="hchips">
        <span class="hchip">🗓 {{ $upcoming->count() }} upcoming</span>
        <span class="hchip">🕐 {{ $past->count() }} past</span>
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">▶️</span><span class="a2">🎥</span><span class="a3">🔴</span></div>
</div>

<div style="display:flex;justify-content:flex-end;margin-bottom:18px;">
  <a class="btn btn-brand" href="{{ route('teacher.live.create') }}">+ Schedule Class</a>
</div>

@php
  $livePalette = [
    ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
    ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
  ];
@endphp

{{-- ── Upcoming ── --}}
<div class="section-head">
  <h2>🗓 Upcoming ({{ $upcoming->count() }})</h2>
</div>

@if($upcoming->isEmpty())
  <div class="t-empty">
    <div class="e">🗓️</div>
    <div class="t">No upcoming classes</div>
    <div class="s">Schedule a new live class to get started.</div>
  </div>
@else
  <div class="sx-grid4">
    @foreach($upcoming as $i => $lc)
      @php
        [$soft,$mid,$light] = $livePalette[$i % count($livePalette)];
        $subjectName = $lc->subject?->name ?? '';
        $isLive = $lc->live_status === 'live';
      @endphp
      <a class="ccard" href="{{ $lc->meeting_url ?: '#' }}" @if($lc->meeting_url) target="_blank" rel="noopener" @endif
         style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">📹</div>
          <span class="cbadge" style="background:{{ $isLive ? 'var(--danger-light)' : $soft }};color:{{ $isLive ? 'var(--danger)' : $mid }};">{{ $isLive ? '🔴 LIVE NOW' : '⏰ Upcoming' }}</span>
        </div>
        <div class="ctitle">{{ $lc->title }}</div>
        <div class="cmeta lc-meta">
          @if($subjectName)<span>📚 {{ $subjectName }}</span>@endif
          <span>📅 {{ $lc->scheduled_at->format('M j, Y') }}</span>
          <span>🕐 {{ $lc->scheduled_at->format('g:i A') }} · {{ $lc->duration_min }} min</span>
          @if($lc->klass)<span>🏫 {{ $lc->klass->label }}</span>@endif
        </div>
        <div class="cgo">{{ $lc->meeting_url ? '▶ Join →' : 'No link yet' }}</div>
      </a>
    @endforeach
  </div>
@endif

{{-- ── Past ── --}}
<div class="section">
  <div class="section-head">
    <h2>🕐 Past ({{ $past->count() }})</h2>
  </div>

  @if($past->isEmpty())
    <div class="t-empty">
      <div class="e">📺</div>
      <div class="t">No past classes yet</div>
      <div class="s">Completed sessions will appear here.</div>
    </div>
  @else
    <div class="sx-grid4">
      @foreach($past as $i => $lc)
        @php
          [$soft,$mid,$light] = $livePalette[$i % count($livePalette)];
          $subjectName = $lc->subject?->name ?? '';
          $attendeeCount = $lc->attendees()->count();
        @endphp
        <a class="ccard" href="{{ $lc->recording_url ?: '#' }}" @if($lc->recording_url) target="_blank" rel="noopener" @endif
           style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
          <span class="accent"></span>
          <div class="ctop">
            <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">🎥</div>
            <span class="cbadge" style="background:var(--success-light);color:var(--success);">Ended</span>
          </div>
          <div class="ctitle">{{ $lc->title }}</div>
          <div class="cmeta lc-meta">
            @if($subjectName)<span>📚 {{ $subjectName }}</span>@endif
            <span>📅 {{ $lc->scheduled_at->format('M j, Y') }}</span>
            <span>🕐 {{ $lc->scheduled_at->format('g:i A') }}</span>
            <span>👥 {{ $attendeeCount }} attended</span>
          </div>
          <div class="cgo">{{ $lc->recording_url ? '▶ Recording →' : 'No recording' }}</div>
        </a>
      @endforeach
    </div>
  @endif
</div>
@endsection
