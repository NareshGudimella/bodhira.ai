@extends('layouts.student')
@section('title', $quiz->title)

@push('head')
<style>
  .qz-hero{position:relative;overflow:hidden;border-radius:24px;margin-bottom:20px;padding:26px 32px;color:#fff;
    background:linear-gradient(120deg,#1A0A0C 0%,#2A0E13 50%,#3D1520 100%);
    box-shadow:0 28px 64px rgba(42,14,19,.28),0 8px 18px rgba(42,14,19,.14);
    display:flex;align-items:center;justify-content:space-between;gap:20px;}
  .qz-hero::before{content:"";position:absolute;inset:0;pointer-events:none;background:radial-gradient(70% 120% at 100% 0%,rgba(196,149,96,.40),transparent 55%);}
  .qz-hero>*{position:relative;z-index:1;}
  .qz-eyebrow{font-size:11px;font-weight:800;letter-spacing:1.4px;color:#E2B873;text-transform:uppercase;}
  .qz-title{font-family:'Poppins',sans-serif;font-size:26px;font-weight:900;letter-spacing:-.02em;margin-top:3px;line-height:1.1;}
  .qz-chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:11px;}
  .qz-chip{display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:700;color:#FBF1E2;
    background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.16);padding:6px 12px;border-radius:999px;backdrop-filter:blur(6px);}
  .quiz-timer{font-family:'Poppins',sans-serif;font-size:26px;font-weight:900;letter-spacing:-.02em;color:#fff;flex-shrink:0;
    background:rgba(255,255,255,.10);padding:12px 20px;border-radius:16px;border:1px solid rgba(255,255,255,.2);
    box-shadow:inset 0 1px 0 rgba(255,255,255,.2);display:flex;align-items:center;gap:9px;}
  .quiz-timer::before{content:"⏱";font-size:18px;}
  .quiz-timer.urgent{color:#FCA5A5;border-color:rgba(252,165,165,.6);background:rgba(196,32,32,.25);animation:pmGlow 1s ease-in-out infinite;}

  .qz-progress{height:8px;border-radius:999px;background:var(--bg-2);overflow:hidden;margin-bottom:20px;}
  .qz-progress>i{display:block;height:100%;width:0;border-radius:999px;background:linear-gradient(90deg,#8B5CF6,#6D28D9);
    box-shadow:0 0 10px rgba(124,58,237,.5);transition:width .4s var(--ease-out);}

  .quiz-q{background:var(--card);border:1px solid var(--border-2);border-radius:20px;padding:24px;
    box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.6);margin-bottom:16px;}
  .q-num{display:inline-flex;align-items:center;gap:8px;font-size:11px;font-weight:800;color:#6D28D9;letter-spacing:.8px;
    background:#EDE9FE;padding:5px 12px;border-radius:999px;margin-bottom:14px;}
  .q-body{font-size:17px;font-weight:800;margin-bottom:18px;line-height:1.5;}
  .opt{display:flex;align-items:center;gap:14px;padding:15px 17px;border:1.5px solid var(--border);border-radius:14px;margin-bottom:11px;
    background:#fff;cursor:pointer;transition:border-color .18s var(--ease-out),background .18s,transform .12s,box-shadow .18s;position:relative;}
  .opt:hover{border-color:var(--primary);background:var(--primary-light);transform:translateX(3px);}
  .opt input[type="radio"],.opt input[type="checkbox"]{display:none;}
  .opt-key{width:34px;height:34px;border-radius:11px;flex-shrink:0;display:flex;align-items:center;justify-content:center;
    font-family:'Poppins',sans-serif;font-weight:900;font-size:15px;color:var(--primary-dark);background:var(--bg-2);transition:.18s;}
  .opt-txt{flex:1;font-weight:600;}
  .opt-check{margin-left:auto;width:24px;height:24px;border-radius:50%;border:2px solid var(--border);flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:13px;color:#fff;transition:.18s;}
  .opt:has(input:checked){border-color:#8B5CF6;background:#F5F3FF;box-shadow:0 6px 16px rgba(124,58,237,.14);}
  .opt:has(input:checked) .opt-key{background:linear-gradient(135deg,#A78BFA,#6D28D9);color:#fff;}
  .opt:has(input:checked) .opt-check{background:#6D28D9;border-color:#6D28D9;}
  .opt:has(input:checked) .opt-check::after{content:"✓";}

  .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:13px 22px;border-radius:13px;font-size:14px;
    font-weight:800;cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none;}
  .btn-primary{background:linear-gradient(135deg,#8B5CF6,#6D28D9);color:#fff;box-shadow:0 8px 20px rgba(124,58,237,.35);}
  .btn-ghost{background:var(--bg-2);color:var(--text);}
  .qz-actions{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:8px;flex-wrap:wrap;
    position:sticky;bottom:0;padding:14px 0;background:linear-gradient(0deg,var(--page-bg) 70%,transparent);}
  @media(max-width:640px){.qz-hero{flex-wrap:wrap;}.quiz-timer{width:100%;justify-content:center;}}
</style>
@endpush

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('student.quizzes') }}">{{ __('Quizzes') }}</a>
  <span class="sep">/</span>
  <span>{{ $quiz->title }}</span>
</div>

<div class="qz-hero">
  <div>
    <div class="qz-eyebrow">{{ $quiz->subject?->name }}@if($quiz->chapter) · {{ $quiz->chapter->title }}@endif</div>
    <div class="qz-title">{{ $quiz->title }}</div>
    <div class="qz-chips">
      <span class="qz-chip">❓ {{ $quiz->questions->count() }} {{ __('questions') }}</span>
      <span class="qz-chip">⏱ {{ $quiz->duration_min }} {{ __('min') }}</span>
      <span class="qz-chip">⭐ {{ $quiz->total_marks }} {{ __('marks') }}</span>
    </div>
  </div>
  <div class="quiz-timer" id="quiz-timer">{{ str_pad($quiz->duration_min, 2, '0', STR_PAD_LEFT) }}:00</div>
</div>

<div class="qz-progress"><i id="qz-progress-bar"></i></div>

@if($quiz->description)
  <div class="card" style="margin-bottom:18px;">
    <p style="font-size:14px;color:var(--text-2);line-height:1.6;">{{ $quiz->description }}</p>
  </div>
@endif

<form method="POST" action="{{ route('student.quiz.submit', $quiz) }}" id="quiz-form">
  @csrf

  @foreach($quiz->questions as $i => $q)
    <div class="quiz-q">
      <div class="q-num">
        {{ __('QUESTION') }} {{ $i + 1 }} {{ __('OF') }} {{ $quiz->questions->count() }}
        · {{ $q->marks }} {{ $q->marks === 1 ? __('mark') : __('marks') }}
      </div>
      <div class="q-body">{{ $q->body }}</div>

      @foreach(($q->options ?? []) as $opt)
        @php
          $key  = $opt['key']  ?? $opt['value'] ?? $opt['text'];
          $text = $opt['text'] ?? $key;
        @endphp
        <label class="opt">
          <input type="radio"
                 name="answers[{{ $q->id }}][]"
                 value="{{ $key }}"
                 required
                 onchange="quizSelect(this)"/>
          <span class="opt-key">{{ $key }}</span>
          <span class="opt-txt">{{ $text }}</span>
          <span class="opt-check"></span>
        </label>
      @endforeach
    </div>
  @endforeach

  <div class="qz-actions">
    <a href="{{ route('student.quizzes') }}" class="btn btn-ghost">{{ __('Cancel') }}</a>
    <button class="btn btn-primary" type="submit">{{ __('Submit Quiz') }} →</button>
  </div>
</form>

@push('scripts')
<script>
function quizSelect(input){
  var qBox = input.closest('.quiz-q');
  if (qBox) qBox.dataset.answered = '1';
  updateQuizProgress();
}
function updateQuizProgress(){
  var total = document.querySelectorAll('.quiz-q').length;
  var done  = document.querySelectorAll('.quiz-q[data-answered="1"]').length;
  var bar = document.getElementById('qz-progress-bar');
  if (bar && total) bar.style.width = Math.round(done / total * 100) + '%';
}

(function () {
  const totalSec = {{ (int)($quiz->duration_min * 60) }};
  const el   = document.getElementById('quiz-timer');
  const form = document.getElementById('quiz-form');
  let remaining = totalSec;

  function tick() {
    if (remaining <= 0) { form.submit(); return; }
    const m = String(Math.floor(remaining / 60)).padStart(2, '0');
    const s = String(remaining % 60).padStart(2, '0');
    el.textContent = m + ':' + s;
    if (remaining <= 60) el.classList.add('urgent');
    remaining--;
  }
  tick();
  setInterval(tick, 1000);

  window.addEventListener('beforeunload', (e) => {
    if (remaining > 0) { e.preventDefault(); e.returnValue = ''; }
  });
  form.addEventListener('submit', () => { window.removeEventListener('beforeunload', () => {}); });
})();
</script>
@endpush
@endsection
