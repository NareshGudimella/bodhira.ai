@extends('layouts.teacher')
@section('title', 'My Quizzes')

@push('head')
<style>
  /* ── Empty state ── */
  .t-empty { text-align: center; padding: 50px 20px; background: linear-gradient(160deg,#fff,var(--bg-2));
    border: 1px dashed var(--border); border-radius: 18px; }
  .t-empty .e { font-size: 54px; margin-bottom: 12px; }
  .t-empty .t { font-size: 16px; font-weight: 800; }
  .t-empty .s { font-size: 13px; color: var(--text-2); margin-top: 6px; }

  /* quiz card meta chips */
  .qz-meta { display: flex; flex-wrap: wrap; gap: 6px 10px; }
  .qz-meta span { font-size: 11.5px; color: var(--text-2); display: inline-flex; align-items: center; gap: 4px; }
  .qz-attempt { margin-top: 10px; }
</style>
@endpush

@section('content')
@php
  $total = $quizzes->count();
  $totalAttempts = $quizzes->sum('attempts_count');
  $qPalette = [
    ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
    ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
  ];
@endphp

{{-- ── Premium hero ── --}}
<div class="sx-hero">
  <div class="hl">
    <div class="hicon">✏️</div>
    <div>
      <div class="eyebrow">Teacher</div>
      <div class="h1">My Quizzes</div>
      <div class="hsub">Track every quiz and how your students are performing.</div>
      <div class="hchips">
        <span class="hchip">📝 {{ $total }} {{ $total === 1 ? 'quiz' : 'quizzes' }}</span>
        <span class="hchip">🎯 {{ $totalAttempts }} {{ $totalAttempts === 1 ? 'attempt' : 'attempts' }}</span>
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">📊</span><span class="a2">✅</span><span class="a3">⭐</span></div>
</div>

@if($quizzes->isEmpty())
  <div class="t-empty">
    <div class="e">✏️</div>
    <div class="t">No quizzes yet</div>
    <div class="s">Quizzes assigned to your classes will appear here.</div>
  </div>
@else
  <div class="sx-grid4">
    @foreach($quizzes as $i => $q)
      @php [$soft,$mid,$light] = $qPalette[$i % count($qPalette)]; @endphp
      <a class="ccard" href="{{ route('teacher.quiz.analytics', $q) }}"
         style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">✏️</div>
          <span class="cbadge" style="background:{{ $soft }};color:{{ $mid }};">{{ $q->subject?->name ?? 'Quiz' }}</span>
        </div>
        <div class="ctitle">{{ $q->title }}</div>
        <div class="cmeta qz-meta">
          <span>📋 {{ $q->questions_count }} Q</span>
          <span>⏱ {{ $q->duration_min }} min</span>
          <span>🏆 {{ $q->total_marks }} marks</span>
        </div>
        <div class="qz-attempt">
          <span class="cbadge" style="background:{{ $q->attempts_count > 0 ? '#DCFCE7' : '#FEF3C7' }};color:{{ $q->attempts_count > 0 ? '#15803D' : '#B45309' }};">
            🎯 {{ $q->attempts_count }} {{ $q->attempts_count === 1 ? 'attempt' : 'attempts' }}
          </span>
        </div>
        <div class="cgo">View results →</div>
      </a>
    @endforeach
  </div>
@endif
@endsection
