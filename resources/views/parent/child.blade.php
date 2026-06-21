@extends('layouts.parent')
@section('title', $student->name)

@push('head')
<style>
  /* ── Breadcrumbs ── */
  .breadcrumbs { font-size: 12px; color: var(--text-2); margin-bottom: 12px; font-weight: 600; }
  .breadcrumbs a { color: var(--primary-dark); text-decoration: none; }
  .breadcrumbs .sep { margin: 0 8px; color: var(--text-3); }

  /* ── Profile hero ── */
  .profile-hero { background: linear-gradient(135deg, #2A0E13, #52202E); color: #fff; border-radius: 22px;
    padding: 30px; display: flex; align-items: center; gap: 24px; position: relative; overflow: hidden; margin-bottom: 22px; }
  .profile-hero::before { content: ""; position: absolute; right: -30px; top: -30px; width: 280px; height: 280px;
    background: radial-gradient(circle, rgba(196,149,96,.22), transparent 65%); }
  .profile-hero > * { position: relative; z-index: 1; }
  .av-xl { width: 96px; height: 96px; border-radius: 50%; flex-shrink: 0; object-fit: cover; display: flex; align-items: center; justify-content: center;
    font-family: 'Poppins', sans-serif; font-weight: 800; color: #fff; font-size: 36px;
    box-shadow: 0 0 0 5px rgba(196,149,96,.22), 0 12px 26px rgba(42,14,19,.18); }
  .ph-name { font-family: 'Poppins', sans-serif; font-size: 28px; font-weight: 800; margin-top: 6px; }
  .ph-sub { opacity: .7; font-size: 14px; margin-top: 4px; }
  .ph-school { display: inline-flex; align-items: center; gap: 8px; margin-top: 14px;
    background: rgba(196,149,96,.18); border: 1px solid rgba(196,149,96,.3); padding: 8px 14px;
    border-radius: 999px; font-size: 13px; font-weight: 600; }

  /* ── Metric grid ── */
  .metric-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); }
  .metric-card { position: relative; display: flex; flex-direction: column; gap: 8px; padding: 18px; border-radius: 18px;
    background: var(--card); border: 1px solid var(--border-2);
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); transition: .18s; overflow: hidden;
    text-decoration: none; color: var(--text); display: block; }
  .metric-card:hover { transform: translateY(-3px); border-color: var(--primary); box-shadow: var(--shadow-md); }
  .mc-icon { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
    font-size: 23px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5), 0 4px 12px rgba(42,14,19,.08); }
  .mc-label { font-size: 12px; font-weight: 600; color: var(--text-3); letter-spacing: .3px; margin-top: 8px; }
  .mc-value { font-family: 'Poppins', sans-serif; font-size: 30px; font-weight: 900; letter-spacing: -.02em; }
  .mc-note  { font-size: 12px; color: var(--text-2); font-weight: 600; }
  .i-green  { background: linear-gradient(135deg, #DCFCE7, #BBF7D0); color: #15803D; }
  .i-violet { background: linear-gradient(135deg, #EDE9FE, #DDD6FE); color: #6D28D9; }
  .i-blue   { background: linear-gradient(135deg, #DBEAFE, #BFDBFE); color: #1D4ED8; }
  .i-amber  { background: linear-gradient(135deg, #FEF3C7, #FDE68A); color: #B45309; }

  /* ── Section ── */
  .section { margin-top: 26px; }
  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 14px; }
  .section-head h2 { font-size: 18px; font-weight: 800; letter-spacing: -.01em; }
  .see-all { font-size: 12px; font-weight: 700; color: var(--primary-dark); text-decoration: none; }

  /* ── Grid ── */
  .grid { display: grid; gap: 16px; }
  .grid-2 { grid-template-columns: 1fr 1fr; gap: 20px; }
  @media (max-width: 1100px) { .grid-2 { grid-template-columns: 1fr; } }

  /* ── Card ── */
  .card { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; padding: 20px;
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); }
  .card-pad-lg { padding: 26px; }

  /* ── Row card (lesson / quiz) ── */
  .row-card { display: flex; align-items: center; gap: 15px; padding: 14px 16px; background: var(--card);
    border: 1px solid var(--border-2); border-radius: 14px; margin-bottom: 10px; }
  .row-card:last-child { margin-bottom: 0; }
  .row-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
    font-size: 20px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .row-body { flex: 1; min-width: 0; }
  .row-body .t { font-size: 14px; font-weight: 800; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .row-body .m { font-size: 12px; color: var(--text-2); margin-top: 3px; }
  .row-right { font-family: 'Poppins', sans-serif; font-size: 14px; font-weight: 800; flex-shrink: 0; }

  /* ── Progress bar ── */
  .progress-wrap { width: 100%; height: 6px; background: var(--bg-2); border-radius: 999px; overflow: hidden; margin-top: 6px; }
  .progress-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #A78BFA, #7C3AED); }
  .pf-success { background: linear-gradient(90deg, #34D399, #15803D); }

  /* ── Btn ── */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; }
  .btn-brand { background: linear-gradient(135deg, #52202E, #2A0E13); color: #C49560; box-shadow: 0 6px 16px rgba(42,14,19,.25); }
  .btn-ghost { background: var(--bg-2); color: var(--text); }
  .btn-sm { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }

  /* ── Empty ── */
  .p-empty { font-size: 13px; color: var(--text-2); padding: 8px 0; }
</style>
@endpush

@section('content')
@php
  /** @var \App\Models\User $student */
  /** @var array $stats */
  /** @var array $recent_lessons */
  /** @var array $recent_quizzes */

  $attPct   = $stats['attendance_percent'] ?? 0;
  $attColor = $attPct >= 75 ? 'var(--success)' : 'var(--danger)';
  $attNote  = $attPct >= 75 ? '🙂 Good' : '⚠️ Below target';

  $scorePct   = $stats['avg_quiz_percent'] ?? 0;
  $scoreColor = $scorePct >= 60 ? 'var(--success)' : 'var(--warning)';
  $scoreNote  = $scorePct >= 75 ? '🎉 Excellent' : ($scorePct >= 50 ? '😐 Can improve' : ($scorePct > 0 ? '⚠️ Needs attention' : '— No attempts'));

  $lessonsDone  = $stats['lessons_completed'] ?? 0;
  $lessonsTotal = $stats['lessons_started'] ?? 0;
  $pendingCount = $stats['pending_assignments'] ?? 0;

  $palette = [
    ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
    ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
  ];
@endphp

<div class="breadcrumbs">
  <a href="{{ route('parent.home') }}">Dashboard</a>
  <span class="sep">/</span>
  <span>{{ $student->name }}</span>
</div>

{{-- ── Profile Hero ── --}}
<div class="profile-hero">
  @if($student->avatar)
    <img class="av-xl" src="{{ $student->avatar }}" alt="{{ $student->name }}">
  @else
    <div class="av-xl" style="background:linear-gradient(135deg,#7A1F3D,#C42060);">{{ strtoupper(mb_substr($student->name, 0, 1)) }}</div>
  @endif
  <div style="flex:1">
    <div style="font-size:12px;opacity:.6;letter-spacing:1px;font-weight:600;">YOUR CHILD</div>
    <div class="ph-name">{{ $student->name }}</div>
    <div class="ph-sub">Grade {{ $student->grade ?? '—' }}</div>
    @if($student->school)
      <div class="ph-school">🏫 {{ $student->school->name }}</div>
    @endif
  </div>
  <a class="btn btn-brand" href="{{ route('chat.with.teacher', $student) }}" style="flex-shrink:0;">
    💬 Chat with Teacher
  </a>
</div>

{{-- ── At a Glance: Metric Cards ── --}}
<div class="section-head"><h2>At a Glance</h2></div>
<div class="metric-grid">
  <a class="metric-card" href="{{ route('parent.child.attendance', $student) }}">
    <div class="mc-icon i-green">📅</div>
    <div class="mc-label">Attendance</div>
    <div class="mc-value" style="color:{{ $attColor }}">{{ $attPct }}%</div>
    <div class="mc-note">{{ $attNote }} · {{ $stats['attendance_present'] ?? 0 }}/{{ $stats['attendance_total'] ?? 0 }} days</div>
  </a>
  <a class="metric-card" href="{{ route('parent.child.performance', $student) }}">
    <div class="mc-icon i-violet">⭐</div>
    <div class="mc-label">Avg Quiz Score</div>
    <div class="mc-value">{{ $scorePct }}%</div>
    <div class="mc-note">{{ $scoreNote }} · {{ $stats['quizzes_attempted'] ?? 0 }} attempted</div>
  </a>
  <div class="metric-card" style="display:flex;flex-direction:column;">
    <div class="mc-icon i-blue">📖</div>
    <div class="mc-label">Lessons</div>
    <div class="mc-value">{{ $lessonsDone }}</div>
    <div class="mc-note">completed · {{ $lessonsTotal }} started</div>
  </div>
  <a class="metric-card" href="{{ route('parent.child.assignments', $student) }}">
    <div class="mc-icon i-amber">📝</div>
    <div class="mc-label">Pending</div>
    <div class="mc-value" style="color:{{ $pendingCount > 0 ? 'var(--warning)' : 'var(--text)' }}">{{ $pendingCount }}</div>
    <div class="mc-note">assignments due</div>
  </a>
</div>

{{-- ── Recent Lessons (full width) ── --}}
<div class="card card-pad-lg section">
    <div class="section-head">
      <h2>📖 Recent Lessons</h2>
      <a class="see-all" href="{{ route('parent.child.performance', $student) }}">View All →</a>
    </div>
    @if(empty($recent_lessons))
      <div class="p-empty">No lessons started yet.</div>
    @else
      <div class="sx-grid4">
        @foreach($recent_lessons as $i => $l)
          @php [$soft,$mid,$light] = $palette[$i % count($palette)]; @endphp
          <div class="ccard"
               style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
            <span class="accent"></span>
            <div class="ctop">
              <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">📖</div>
              <span class="cbadge" style="background:{{ $l['status'] === 'completed' ? '#DCFCE7' : $soft }};color:{{ $l['status'] === 'completed' ? '#15803D' : $mid }};">{{ $l['status'] === 'completed' ? 'Completed' : ($l['progress'] ?? 0).'%' }}</span>
            </div>
            <div class="ctitle">{{ $l['title'] }}</div>
            <div class="cmeta"><span>{{ $l['subject'] ?? '' }}@if(!empty($l['last_viewed_at'])) · {{ $l['last_viewed_at'] }}@endif</span></div>
            <div class="progress-wrap">
              <div class="progress-fill {{ $l['status'] === 'completed' ? 'pf-success' : '' }}" style="width:{{ $l['progress'] }}%"></div>
            </div>
            <div class="cgo">{{ $l['progress'] }}% complete</div>
          </div>
        @endforeach
      </div>
    @endif
</div>

{{-- ── Recent Quiz Scores (full width) ── --}}
<div class="card card-pad-lg section">
    <div class="section-head">
      <h2>⭐ Recent Quiz Scores</h2>
      <a class="see-all" href="{{ route('parent.child.performance', $student) }}">View All →</a>
    </div>
    @if(empty($recent_quizzes))
      <div class="p-empty">No quizzes taken yet.</div>
    @else
      <div class="sx-grid4">
        @foreach($recent_quizzes as $i => $q)
          @php
            [$soft,$mid,$light] = $palette[$i % count($palette)];
            $pass = ($q['percent'] ?? 0) >= 60;
          @endphp
          <div class="ccard"
               style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
            <span class="accent"></span>
            <div class="ctop">
              <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">✏️</div>
              <span class="cbadge" style="background:{{ $pass ? '#DCFCE7' : '#FEE2E2' }};color:{{ $pass ? '#15803D' : '#C42020' }};">{{ $q['percent'] }}%</span>
            </div>
            <div class="ctitle">{{ $q['title'] }}</div>
            <div class="cmeta"><span>{{ $q['subject'] ?? '' }}@if(!empty($q['submitted_at'])) · {{ $q['submitted_at'] }}@endif</span></div>
            <div class="cgo">View score →</div>
          </div>
        @endforeach
      </div>
    @endif
</div>
@endsection
