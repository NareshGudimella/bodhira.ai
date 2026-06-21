@extends('layouts.student')
@section('title', __('Quizzes'))

@push('head')
<style>
  .filter-bar { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:18px; }
  .filter-chip { padding:9px 16px; border-radius:999px; font-size:13px; font-weight:700; background:var(--card);
    border:1px solid var(--border-2); color:var(--text-2); cursor:pointer; transition:.18s var(--ease-out); }
  .filter-chip:hover { border-color:var(--primary); }
  .filter-chip.active { background:linear-gradient(135deg,#F0DFC2,#E2B873); color:#7A5418; border-color:transparent; box-shadow:0 4px 12px rgba(196,149,96,.3); }
  .qc-new { position:absolute; top:14px; right:14px; font-size:10px; font-weight:800; letter-spacing:.5px;
    background:linear-gradient(135deg,#A78BFA,#7C3AED); color:#fff; padding:4px 10px; border-radius:999px; z-index:3; }
  .qc-xp { font-family:'Poppins',sans-serif; font-weight:800; font-size:12px; color:var(--c-mid,#6D28D9); }
</style>
@endpush

@section('content')
@php
  $totalQ   = count($quizzes);
  $palette = [
    ['#EDE9FE','#7C3AED','#A78BFA'], ['#FCE7F3','#BE185D','#F472B6'], ['#DCFCE7','#15803D','#4ADE80'],
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#FEF3C7','#B45309','#FBBF24'], ['#CCFBF1','#0F766E','#2DD4BF'],
  ];
@endphp

<div class="sx-hero">
  <div class="hl">
    <div class="hicon">✏️</div>
    <div>
      <div class="eyebrow">{{ __('Test yourself') }}</div>
      <div class="h1">{{ __('Quizzes') }}</div>
      <div class="hchips">
        <span class="hchip">📋 {{ $totalQ }} {{ __('available') }}</span>
        <span class="hchip">⭐ {{ __('Earn XP on every attempt') }}</span>
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">✏️</span><span class="a2">🧠</span><span class="a3">🎯</span></div>
</div>

<div class="sx-stats">
  <div class="sx-stat"><div class="ic" style="background:#EDE9FE;color:#6D28D9;">📋</div><div><div class="v">{{ $totalQ }}</div><div class="l">{{ __('Available') }}</div></div></div>
  <div class="sx-stat"><div class="ic" style="background:#DCFCE7;color:#15803D;">✅</div><div><div class="v">{{ $completed_count ?? '—' }}</div><div class="l">{{ __('Completed') }}</div></div></div>
  <div class="sx-stat"><div class="ic" style="background:#FEF3C7;color:#B45309;">⭐</div><div><div class="v">{{ isset($avg_score) ? $avg_score.'%' : '—' }}</div><div class="l">{{ __('Average Score') }}</div></div></div>
  <div class="sx-stat"><div class="ic" style="background:#DBEAFE;color:#1D4ED8;">💎</div><div><div class="v">{{ $xp_earned ?? '—' }}</div><div class="l">{{ __('XP Earned') }}</div></div></div>
</div>

@php $subjects = collect($quizzes)->pluck('subject')->filter()->unique()->values(); @endphp
@if($subjects->count())
  <div class="filter-bar">
    <span class="filter-chip active">🎯 {{ __('All Quizzes') }}</span>
    @foreach($subjects as $sub)
      <span class="filter-chip" data-subject="{{ $sub }}">{{ $sub }}</span>
    @endforeach
  </div>
@endif

@if(empty($quizzes))
  <div class="sx-empty">
    <div class="e">✏️</div>
    <div class="t">{{ __('All caught up!') }}</div>
    <div class="s">{{ __('No quizzes available right now. Complete more lessons to unlock them.') }}</div>
  </div>
@else
  <div class="sx-grid4">
    @foreach($quizzes as $idx => $q)
      @php [$soft,$mid,$light] = $palette[$idx % count($palette)]; @endphp
      <a href="{{ route('student.quiz', $q['id']) }}" class="ccard qcard" data-subject="{{ $q['subject'] ?? '' }}"
         style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}30;">
        <span class="accent"></span>
        @if($idx === 0)<span class="qc-new">{{ __('NEW') }}</span>@endif
        <div class="ctop">
          <div class="ctile">✏️</div>
          <span class="qc-xp">+{{ $q['total_marks'] * 10 }} XP</span>
        </div>
        <div class="ceyebrow">{{ $q['subject'] ?? '—' }}@if($q['chapter']) · {{ \Illuminate\Support\Str::limit($q['chapter'], 20) }}@endif</div>
        <div class="ctitle">{{ $q['title'] }}</div>
        <div class="cmeta">
          <span>❓ {{ $q['questions_count'] }} {{ __('Q') }}</span>
          <span>⏱ {{ $q['duration_min'] }} {{ __('min') }}</span>
          <span>🔖 {{ $q['total_marks'] }} {{ __('marks') }}</span>
        </div>
        <div class="cgo">{{ __('Start Quiz') }} →</div>
      </a>
    @endforeach
  </div>
@endif

@push('scripts')
<script>
document.querySelectorAll('.filter-chip').forEach(chip => {
  chip.addEventListener('click', () => {
    document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
    chip.classList.add('active');
    const sub = chip.dataset.subject || '';
    document.querySelectorAll('.qcard').forEach(card => {
      card.style.display = (!sub || card.dataset.subject === sub) ? '' : 'none';
    });
  });
});
</script>
@endpush
@endsection
