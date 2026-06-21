@extends('layouts.student')
@section('title', $chapter->title)

@php
  $doneCount = count($completed_ids);
  $totalL    = $lessons->count();
  $pctDone   = $totalL ? round($doneCount / $totalL * 100) : 0;
@endphp

@push('head')
<style>
  .les-item{position:relative;display:flex;align-items:center;gap:15px;padding:15px 18px;border-radius:16px;margin-bottom:11px;
    background:var(--card);border:1px solid var(--border-2);box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55);
    text-decoration:none;color:var(--text);transition:transform .2s var(--ease-out),box-shadow .2s,border-color .2s;overflow:hidden;}
  .les-item:hover{transform:translateX(4px);box-shadow:var(--shadow-md);border-color:var(--primary);}
  .les-item.done{background:linear-gradient(120deg,var(--success-light),#F4FFF9);border-color:#A7F3D0;}
  .les-ico{width:48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:21px;flex-shrink:0;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.55),0 6px 14px rgba(42,14,19,.08);}
  .i-green{background:linear-gradient(135deg,#DCFCE7,#BBF7D0);color:#15803D;}
  .i-violet{background:linear-gradient(135deg,#EDE9FE,#DDD6FE);color:#6D28D9;}
  .i-amber{background:linear-gradient(135deg,#FEF3C7,#FDE68A);color:#B45309;}
  .les-body{flex:1;min-width:0;}
  .les-title{font-size:14.5px;font-weight:800;}
  .les-meta{font-size:12px;color:var(--text-2);margin-top:4px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;}
  .les-tag{display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;padding:3px 9px;border-radius:999px;background:var(--bg-2);color:var(--text-2);}
  .les-num{font-family:'Poppins',sans-serif;font-weight:900;color:var(--text-3);font-size:13px;min-width:22px;}
  .les-arrow{font-size:17px;color:var(--text-3);flex-shrink:0;transition:transform .2s;}
  .les-item:hover .les-arrow{transform:translateX(3px);color:var(--primary-dark);}

  .quiz-cta-banner{display:flex;align-items:center;gap:18px;padding:22px 24px;border-radius:20px;margin-top:22px;position:relative;overflow:hidden;
    box-shadow:var(--shadow-sm);}
  .quiz-cta-banner.is-locked{background:var(--bg-2);border:1px dashed var(--border);}
  .quiz-cta-banner.is-ready{background:linear-gradient(135deg,#EDE9FE,#F5F3FF);border:1px solid #C4B5FD;}
  .quiz-cta-banner.is-done{background:linear-gradient(135deg,var(--success-light),#F0FFF8);border:1px solid #86EFAC;}
  .quiz-cta-icon{width:60px;height:60px;border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:30px;flex-shrink:0;
    background:rgba(255,255,255,.6);box-shadow:inset 0 1px 0 rgba(255,255,255,.7),0 8px 18px rgba(42,14,19,.08);}
  .quiz-cta-body{flex:1;min-width:0;}
  .quiz-cta-eyebrow{font-size:10px;font-weight:800;letter-spacing:1.2px;color:var(--text-3);margin-bottom:4px;}
  .quiz-cta-title{font-size:17px;font-weight:800;}
  .quiz-cta-sub{font-size:13px;color:var(--text-2);margin-top:4px;}
  .qpw{width:100%;max-width:260px;height:7px;background:rgba(0,0,0,.08);border-radius:999px;overflow:hidden;margin-top:10px;}
  .qpf{height:100%;border-radius:999px;background:linear-gradient(90deg,#8B5CF6,#6D28D9);transform-origin:left;animation:pmBarX 1s var(--ease-out) both;}
  .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 18px;border-radius:12px;font-size:13px;font-weight:800;cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none;}
  .btn-primary{background:linear-gradient(135deg,#8B5CF6,#6D28D9);color:#fff;box-shadow:0 8px 18px rgba(124,58,237,.35);}
  .btn-outline{background:#fff;color:var(--brand);border:1.5px solid var(--primary);}
  .btn-ghost{background:var(--bg-2);color:var(--text);}
  @media(max-width:640px){.quiz-cta-banner{flex-wrap:wrap;}.quiz-cta-banner .btn{width:100%;}}
</style>
@endpush

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('student.subjects') }}">{{ __('Subjects') }}</a>
  <span class="sep">/</span>
  <a href="{{ route('student.subject', $chapter->subject) }}">{{ $chapter->subject->name }}</a>
  <span class="sep">/</span>
  <span>{{ $chapter->title }}</span>
</div>

<div class="sx-hero">
  <div class="hl">
    <div class="hicon">{{ $pctDone === 100 ? '🏆' : '📖' }}</div>
    <div>
      <div class="eyebrow">{{ $chapter->subject->name }} · {{ __('Chapter') }}</div>
      <div class="h1">{{ $chapter->title }}</div>
      <div class="hchips">
        <span class="hchip">🎬 {{ $totalL }} {{ $totalL === 1 ? __('lesson') : __('lessons') }}</span>
        <span class="hchip">✅ {{ $doneCount }}/{{ $totalL }} {{ __('completed') }}</span>
        <span class="hchip">{{ $pctDone }}% {{ __('done') }}</span>
      </div>
      <div class="hbar"><i style="width:{{ $pctDone }}%"></i></div>
    </div>
  </div>
  <div class="art"><span class="a1">📒</span><span class="a2">📖</span><span class="a3">✏️</span></div>
</div>

@if($lessons->isEmpty())
  <div class="sx-empty">
    <div class="e">📖</div>
    <div class="t">{{ __('Lessons coming soon') }}</div>
    <div class="s">{{ __('Your teacher hasn\'t added lessons to this chapter yet.') }}</div>
  </div>
@else
  <div class="sx-sec"><h2>{{ __('Lessons') }}</h2><span class="c">{{ $doneCount }}/{{ $totalL }} {{ __('completed') }}</span></div>

  <div class="sx-grid4">
    @foreach($lessons as $i => $l)
      @php
        $isDone   = in_array($l->id, $completed_ids);
        $typeIcon = $isDone ? '✓' : match($l->type) { 'pdf' => '📄', 'text' => '📝', default => '▶️' };
        $cv = $isDone
          ? ['#DCFCE7','#15803D','#4ADE80']
          : ($l->type === 'pdf' ? ['#FEF3C7','#B45309','#FBBF24'] : ['#EDE9FE','#7C3AED','#A78BFA']);
      @endphp
      <a class="ccard" href="{{ route('student.lesson', $l) }}"
         style="--c-soft:{{ $cv[0] }};--c-mid:{{ $cv[1] }};--c-grad:linear-gradient(135deg,{{ $cv[2] }},{{ $cv[1] }});--c-glow:{{ $cv[1] }}33;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile">{{ $typeIcon }}</div>
          @if($isDone)
            <span class="cbadge" style="background:#DCFCE7;color:#15803D;">✅ {{ __('Done') }}</span>
          @elseif($l->is_free)
            <span class="cbadge" style="background:#DBEAFE;color:#1D4ED8;">{{ __('Free') }}</span>
          @endif
        </div>
        <div class="ceyebrow">{{ __('Lesson') }} {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</div>
        <div class="ctitle">{{ $l->title }}</div>
        <div class="cmeta">
          <span class="cchip">{{ ucfirst($l->type) }}</span>
          @if($l->duration_sec)<span>⏱ {{ intdiv($l->duration_sec, 60) }} {{ __('min') }}</span>@endif
        </div>
        <div class="cgo">{{ $isDone ? __('Review') : __('Start') }} →</div>
      </a>
    @endforeach
  </div>

  @if($quiz)
    @php
      $score  = $attempt && $attempt->total_marks > 0 ? (int) round($attempt->score / $attempt->total_marks * 100) : 0;
      $passed = $attempt && $attempt->score >= $quiz->pass_marks;
      $state  = $attempt ? 'is-done' : ($all_completed ? 'is-ready' : 'is-locked');
    @endphp
    <div class="quiz-cta-banner {{ $state }}">
      <div class="quiz-cta-icon">{{ $attempt ? ($passed ? '🏆' : '🔁') : ($all_completed ? '✏️' : '🔒') }}</div>
      <div class="quiz-cta-body">
        <div class="quiz-cta-eyebrow">{{ __('CHAPTER QUIZ') }}</div>
        <div class="quiz-cta-title">{{ $quiz->title }}</div>
        <div class="quiz-cta-sub">
          @if($attempt)
            {{ __('You scored') }} {{ $attempt->score }}/{{ $attempt->total_marks }} ({{ $score }}%) ·
            <span style="color:{{ $passed ? 'var(--success)' : 'var(--danger)' }};font-weight:700;">{{ $passed ? __('Passed') : __('Try again') }}</span>
          @elseif($all_completed)
            {{ $quiz->questions_count }} {{ __('questions') }} · {{ $quiz->duration_min }} {{ __('min') }} · {{ $quiz->total_marks }} {{ __('marks') }}
          @else
            {{ __('Complete all :n lessons to unlock', ['n' => $totalL]) }} — {{ $doneCount }}/{{ $totalL }} {{ __('done') }}
          @endif
        </div>
        @unless($all_completed || $attempt)
          <div class="qpw"><div class="qpf" style="width:{{ $pctDone }}%"></div></div>
        @endunless
      </div>
      <div>
        @if($attempt)
          <a class="btn btn-outline" href="{{ route('student.quiz.result', $attempt) }}">{{ __('View Result') }} →</a>
        @elseif($all_completed)
          <a class="btn btn-primary" href="{{ route('student.quiz', $quiz) }}">{{ __('Take Chapter Quiz') }} →</a>
        @else
          <span class="btn btn-ghost" style="opacity:.55;cursor:not-allowed;">🔒 {{ __('Locked') }}</span>
        @endif
      </div>
    </div>
  @endif
@endif
@endsection
