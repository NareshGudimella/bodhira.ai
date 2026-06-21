@extends('layouts.student')
@section('title', __('Quiz Result'))

@push('head')
<style>
  .result-hero { background: linear-gradient(135deg,#1A0A0C,#3D1520); color: #fff; padding: 30px; border-radius: 22px; margin-bottom: 22px; display: flex; align-items: center; gap: 34px; flex-wrap: wrap; position: relative; overflow: hidden; }
  .result-hero::before { content: ""; position: absolute; inset: 0; background: radial-gradient(60% 80% at 50% 0%,rgba(196,149,96,.25),transparent 60%); }
  .result-hero > * { position: relative; z-index: 1; }
  .ring { width: 150px; height: 150px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 0 40px rgba(52,211,153,.3); }
  .ring .inner { width: 118px; height: 118px; border-radius: 50%; background: #22090E; display: flex; flex-direction: column; align-items: center; justify-content: center; }
  .ring .sc { font-family: 'Poppins', sans-serif; font-size: 40px; font-weight: 900; line-height: 1; }
  .ring .sc small { font-size: 18px; opacity: .6; }
  .ring .lb { font-size: 10px; letter-spacing: 2px; opacity: .65; margin-bottom: 4px; }
  .res-stat { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
  .res-stat .ri { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
  .res-stat .rv { font-family: 'Poppins', sans-serif; font-size: 20px; font-weight: 800; }
  .res-stat .rl { font-size: 12px; opacity: .7; }
  .ans-q { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; padding: 22px; box-shadow: var(--shadow-sm); margin-bottom: 16px; }
  .ans-q .q-label { font-size: 11px; font-weight: 800; color: var(--primary-dark); letter-spacing: 1px; }
  .ans-q .q-body { font-size: 16px; font-weight: 800; margin: 8px 0 16px; }
  .opt { display: flex; align-items: center; gap: 13px; padding: 14px 16px; border: 1.5px solid var(--border); border-radius: 12px; margin-bottom: 10px; background: #fff; }
  .opt .k { font-weight: 800; color: var(--primary-dark); width: 18px; flex-shrink: 0; }
  .opt.correct { border-color: #86EFAC; background: var(--success-light); }
  .opt.wrong   { border-color: #FECACA; background: var(--danger-light); }
  .opt .badge-correct { margin-left: auto; font-size: 12px; font-weight: 800; color: var(--success); }
  .opt .badge-wrong   { margin-left: auto; font-size: 12px; font-weight: 800; color: var(--danger); }
  .explain { background: var(--success-light); border: 1px solid #BBF7D0; border-radius: 12px; padding: 14px 16px; font-size: 13px; color: var(--text-2); margin-top: 10px; }
  .explain b { color: var(--success); }
</style>
@endpush

@section('content')
@php
  $quiz    = $attempt->quiz;
  $percent = $attempt->total_marks > 0 ? (int) round(($attempt->score / $attempt->total_marks) * 100) : 0;
  $passed  = $attempt->score >= $quiz->pass_marks;
  $correct = $attempt->answers->where('is_correct', true)->count();
  $total   = $attempt->answers->count();
  $timeTaken = $attempt->submitted_at && $attempt->started_at
    ? $attempt->started_at->diffInSeconds($attempt->submitted_at)
    : null;
  $ringColor  = $passed ? '#34D399' : '#FB7185';
  $ringBg     = 'conic-gradient(' . $ringColor . ' 0 ' . $percent . '%, rgba(255,255,255,.12) ' . $percent . '% 100%)';
@endphp

<div class="breadcrumbs">
  <a href="{{ route('student.quizzes') }}">{{ __('Quizzes') }}</a>
  <span class="sep">/</span>
  <a href="{{ route('student.quiz', $quiz) }}">{{ $quiz->title }}</a>
  <span class="sep">/</span>
  <span>{{ __('Result') }}</span>
</div>

<div class="result-hero">
  {{-- Score ring --}}
  <div class="ring" style="background: {{ $ringBg }};">
    <div class="inner">
      <span class="lb">YOUR SCORE</span>
      <span class="sc">{{ $attempt->score }}<small>/{{ $attempt->total_marks }}</small></span>
    </div>
  </div>

  {{-- Pass/fail + pct --}}
  <div style="flex:1;min-width:200px;">
    <div style="font-size:26px;font-weight:800;color:{{ $passed ? '#86EFAC' : '#FCA5A5' }};">
      {{ $passed ? '🎉 '.__('Passed') : '🔁 '.__('Needs more practice') }}
    </div>
    <div style="font-family:'Poppins',sans-serif;font-size:40px;font-weight:900;">{{ $percent }}%</div>
    <div style="opacity:.7;font-size:13px;">
      {{ $correct }} {{ __('of') }} {{ $total }} {{ __('answered correctly') }}
      @if($quiz->subject) · {{ $quiz->subject->name }} @endif
    </div>
  </div>

  {{-- Stats column --}}
  <div style="min-width:200px;">
    <div class="res-stat">
      <div class="ri" style="background:rgba(52,211,153,.2);">✅</div>
      <div><div class="rv">{{ $correct }} / {{ $total }}</div><div class="rl">{{ __('Correct Answers') }}</div></div>
    </div>
    <div class="res-stat">
      <div class="ri" style="background:rgba(248,113,113,.2);">❌</div>
      <div><div class="rv">{{ $total - $correct }} / {{ $total }}</div><div class="rl">{{ __('Wrong Answers') }}</div></div>
    </div>
    @if($timeTaken)
    <div class="res-stat">
      <div class="ri" style="background:rgba(251,191,36,.2);">⏱</div>
      <div>
        <div class="rv">{{ str_pad(intdiv($timeTaken, 60), 2, '0', STR_PAD_LEFT) }}:{{ str_pad($timeTaken % 60, 2, '0', STR_PAD_LEFT) }} {{ __('min') }}</div>
        <div class="rl">{{ __('Time Taken') }}</div>
      </div>
    </div>
    @endif
  </div>

  {{-- Badge / trophy --}}
  <div style="text-align:center;min-width:140px;">
    <div style="font-size:56px;">{{ $passed ? '🏆' : '🏅' }}</div>
    <div style="font-weight:800;">{{ $passed ? __('Great job!') : __('Keep Going!') }}</div>
    <div style="font-size:12px;opacity:.7;">{{ __('Review your answers below.') }}</div>
  </div>
</div>

{{-- ── Question breakdown ── --}}
<div class="section-head">
  <h2>{{ __('Question Breakdown') }}</h2>
  <a class="see-all" href="{{ route('student.quizzes') }}">{{ __('Back to quizzes') }} →</a>
</div>

@foreach($attempt->answers as $i => $ans)
  @php
    $q          = $ans->question;
    $given      = (array) ($ans->answer ?? []);
    $correctAns = (array) ($q->correct_answer ?? []);
  @endphp
  <div class="ans-q">
    <div class="q-label">
      {{ __('QUESTION') }} {{ $i + 1 }}
      @if($ans->is_correct) · ✅ {{ __('CORRECT') }} @else · ❌ {{ __('INCORRECT') }} @endif
      · {{ $ans->marks_awarded }}/{{ $q->marks }}
    </div>
    <div class="q-body">{{ $q->body }}</div>

    @foreach(($q->options ?? []) as $opt)
      @php
        $key       = $opt['key'] ?? $opt['value'] ?? $opt['text'];
        $text      = $opt['text'] ?? $key;
        $isCorrect = in_array($key, $correctAns, true);
        $isGiven   = in_array($key, $given, true);
      @endphp
      <div class="opt {{ $isCorrect ? 'correct' : ($isGiven && !$isCorrect ? 'wrong' : '') }}">
        <span class="k">{{ $key }}.</span>
        <span>{{ $text }}</span>
        @if($isCorrect)
          <span class="badge-correct">✓ {{ __('CORRECT') }}</span>
        @elseif($isGiven)
          <span class="badge-wrong">{{ __('YOUR ANSWER') }}</span>
        @endif
      </div>
    @endforeach

    @if($q->explanation)
      <div class="explain"><b>💡 {{ __('Explanation') }}:</b> {{ $q->explanation }}</div>
    @endif
  </div>
@endforeach

<div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:8px;">
  <a href="{{ route('student.quizzes') }}" class="btn btn-outline">← {{ __('Back to Quizzes') }}</a>
  <a href="{{ route('student.quiz', $quiz) }}" class="btn btn-primary">🔁 {{ __('Try Again') }}</a>
</div>

@if(session('badge_celebration'))
  @include('partials.badge-celebration', ['bc' => session('badge_celebration')])
@endif
@endsection
