@extends('layouts.teacher')
@section('title', 'Dashboard')

@push('head')
<style>
  /* ── Page head ── */
  .t-page-head { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 22px; gap: 16px; flex-wrap: wrap; }
  .t-page-head .sub { font-size: 13px; color: var(--text-3); margin: 0; }
  .t-page-head .title { font-family: 'Poppins', sans-serif; font-size: 27px; font-weight: 800; letter-spacing: -.02em; }

  /* ── Metric grid ── */
  .metric-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); margin-bottom: 22px; }
  .metric-card { position: relative; display: flex; flex-direction: column; gap: 8px; padding: 18px; border-radius: 18px;
    background: color-mix(in srgb, var(--card) 76%, transparent); backdrop-filter: blur(18px) saturate(160%); -webkit-backdrop-filter: blur(18px) saturate(160%);
    border: 1px solid var(--border-2); box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55);
    transition: transform .22s var(--ease-spring), box-shadow .22s, border-color .22s; overflow: hidden; }
  .metric-card::before { content:""; position:absolute; inset:0 0 auto 0; height:3px; background:linear-gradient(90deg, var(--gold-accent,#E2B873), transparent); opacity:.6; }
  .metric-card:hover { transform: translateY(-4px); border-color: var(--primary); box-shadow: var(--shadow-md); }
  .mc-icon { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
    font-size: 23px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5), 0 4px 12px rgba(42,14,19,.08); }
  .mc-label { font-size: 12px; font-weight: 600; color: var(--text-3); letter-spacing: .3px; }
  .mc-value { font-family: 'Poppins', sans-serif; font-size: 30px; font-weight: 900; letter-spacing: -.02em; }
  .mc-note  { font-size: 12px; color: var(--text-2); font-weight: 600; }
  .i-rose   { background: linear-gradient(135deg, #FFE4E6, #FECDD3); color: #BE123C; }
  .i-violet { background: linear-gradient(135deg, #EDE9FE, #DDD6FE); color: #6D28D9; }
  .i-amber  { background: linear-gradient(135deg, #FEF3C7, #FDE68A); color: #B45309; }
  .i-green  { background: linear-gradient(135deg, #DCFCE7, #BBF7D0); color: #15803D; }

  /* ── Two-col section grid (classes left, submissions right) ── */
  .t-twin { display: grid; grid-template-columns: 1.6fr 1fr; gap: 20px; margin-bottom: 22px; }
  @media (max-width: 1100px) { .t-twin { grid-template-columns: 1fr; } }

  /* ── Class card ── */
  .t-class-card { background: color-mix(in srgb, var(--card) 76%, transparent); backdrop-filter: blur(18px) saturate(160%); -webkit-backdrop-filter: blur(18px) saturate(160%);
    border: 1px solid var(--border-2); border-radius: 18px; padding: 20px;
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); transition: transform .22s var(--ease-spring), box-shadow .22s, border-color .22s; }
  .t-class-card:hover { transform: translateY(-3px); border-color: var(--primary); box-shadow: var(--shadow-md); }
  .cl-thumb { width: 130px; height: 120px; border-radius: 14px; display: flex; align-items: center;
    justify-content: center; font-size: 46px; color: #fff; box-shadow: 0 6px 16px rgba(42,14,19,.15); flex-shrink: 0; }

  /* ── Section head ── */
  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 14px; }
  .section-head h2 { font-size: 18px; font-weight: 800; letter-spacing: -.01em; }
  .see-all { font-size: 12px; font-weight: 700; color: var(--primary-dark); }

  /* ── Row card (submissions) ── */
  .row-card { display: flex; align-items: center; gap: 15px; padding: 16px 18px;
    background: color-mix(in srgb, var(--card) 78%, transparent); backdrop-filter: blur(16px) saturate(150%); -webkit-backdrop-filter: blur(16px) saturate(150%);
    border: 1px solid var(--border-2); border-radius: 16px; box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.5); margin-bottom: 0; transition: transform .2s, box-shadow .2s; }
  .row-card:hover { transform: translateX(3px); box-shadow: var(--shadow-md); }
  .row-icon { width: 54px; height: 54px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
    font-size: 25px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .row-body { flex: 1; min-width: 0; }
  .row-body .t { font-size: 15px; font-weight: 800; }
  .row-body .m { font-size: 12px; color: var(--text-2); margin-top: 4px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }

  /* ── Pills ── */
  .pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; }
  .pill-green  { background: var(--success-light); color: var(--success); }
  .pill-amber  { background: var(--warning-light); color: var(--warning); }
  .pill-gray   { background: var(--bg-2); color: var(--text-2); }

  /* ── Progress bar ── */
  .progress-wrap { width: 100%; height: 7px; background: var(--bg-2); border-radius: 999px; overflow: hidden; margin-top: 12px; }
  .progress-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, var(--primary), var(--primary-dark)); box-shadow: 0 0 8px rgba(196,149,96,.4); }

  /* ── Btn ── */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; }
  .btn-brand { background: linear-gradient(135deg, #52202E, #2A0E13); color: #C49560; box-shadow: 0 6px 16px rgba(42,14,19,.25); }
  .btn-sm    { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }
  .btn-block { width: 100%; }
  .mt { margin-top: 16px; }

  /* ── Quick actions grid ── */
  .qa-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
  @media (max-width: 1100px) { .qa-grid { grid-template-columns: repeat(2, 1fr); } }
  .qa-card { display: flex; flex-direction: column; gap: 8px; padding: 18px; border-radius: 16px;
    background: color-mix(in srgb, var(--card) 76%, transparent); backdrop-filter: blur(18px) saturate(160%); -webkit-backdrop-filter: blur(18px) saturate(160%);
    border: 1px solid var(--border-2); box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); text-decoration: none; color: var(--text); transition: transform .22s var(--ease-spring), box-shadow .22s, border-color .22s; }
  .qa-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: var(--primary); }
  .qa-ico { width: 46px; height: 46px; border-radius: 13px; display: flex; align-items: center; justify-content: center;
    font-size: 22px; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .qa-t { font-size: 14px; font-weight: 800; }
  .qa-s { font-size: 12px; color: var(--text-2); }

  /* ── Notification float (scoped to avoid conflicts) ── */
  .notif-float { position: absolute; top: 26px; right: 32px; }

  /* ── Empty state ── */
  .t-empty { text-align: center; padding: 30px 20px; background: linear-gradient(160deg,#fff,var(--bg-2));
    border: 1px dashed var(--border); border-radius: 18px; font-size: 13px; color: var(--text-3); }

  /* ── Submissions grid ── */
  .sub-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
  @media (max-width: 760px) { .sub-grid { grid-template-columns: 1fr; } }

  /* ── Show-all button ── */
  .cl-more { display: block; width: 100%; margin-top: 14px; padding: 12px; border: 1px dashed var(--border); border-radius: 13px;
    background: var(--bg); color: var(--primary-dark); font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; transition: .15s; }
  .cl-more:hover { background: var(--primary-light); border-color: var(--primary); transform: translateY(-1px); }

  /* ── All-classes modal ── */
  .cls-modal-ov { position: fixed; inset: 0; z-index: 2000; display: none; align-items: center; justify-content: center; padding: 20px;
    background: rgba(20,8,10,.55); backdrop-filter: blur(5px); }
  .cls-modal-ov.open { display: flex; animation: clsFade .2s ease; }
  @keyframes clsFade { from{opacity:0} to{opacity:1} }
  .cls-modal { background: var(--card); border: 1px solid var(--border-2); border-radius: 20px; width: 100%; max-width: 760px;
    max-height: 84vh; display: flex; flex-direction: column; box-shadow: var(--shadow-lg); overflow: hidden;
    animation: clsPop .28s cubic-bezier(.22,1,.36,1); }
  @keyframes clsPop { from{opacity:0;transform:translateY(16px) scale(.97)} to{opacity:1;transform:none} }
  .cls-modal-head { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px; border-bottom: 1px solid var(--border-2); }
  .cls-modal-head h3 { font-size: 17px; font-weight: 800; display: flex; align-items: center; gap: 9px; }
  .cls-count { font-size: 12px; font-weight: 800; color: var(--primary-dark); background: var(--bg-2); padding: 3px 10px; border-radius: 999px; }
  .cls-modal-x { border: none; background: var(--bg-2); width: 32px; height: 32px; border-radius: 10px; font-size: 15px; cursor: pointer; color: var(--text-2); }
  .cls-modal-body { padding: 20px; overflow-y: auto; }
</style>
@endpush

@section('content')
@php
  $u = auth()->user();
  $classes_count  = $stats['classes_count'] ?? 0;
  $students_count = $stats['students_count'] ?? 0;
@endphp

{{-- ── Premium hero ── --}}
<div class="sx-hero">
  <div class="hl">
    <div class="hicon">👨‍🏫</div>
    <div>
      <div class="eyebrow">Teacher Dashboard</div>
      <div class="h1">Welcome back, {{ \Illuminate\Support\Str::of($teacher['name'])->explode(' ')->first() }}! 👋</div>
      <div class="hsub">🏫 {{ $teacher['school'] ?? 'Bodhira.ai' }} — let's shape today's lessons.</div>
      <div class="hchips">
        <span class="hchip">📖 {{ $classes_count }} {{ $classes_count === 1 ? 'class' : 'classes' }}</span>
        <span class="hchip">🎓 {{ $students_count }} {{ $students_count === 1 ? 'student' : 'students' }}</span>
        <span class="hchip">📋 {{ $stats['pending_grading'] }} to grade</span>
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">📚</span><span class="a2">✏️</span><span class="a3">🎯</span></div>
</div>

{{-- ── Metric cards ── --}}
<div class="metric-grid">
  <div class="metric-card">
    <div class="mc-icon i-rose">📋</div>
    <div class="mc-label">Pending Grading</div>
    <div class="mc-value">{{ $stats['pending_grading'] }}</div>
    <div class="mc-note">Needs your review</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-violet">📑</div>
    <div class="mc-label">Active Assignments</div>
    <div class="mc-value">{{ $stats['assignments_active'] }}</div>
    <div class="mc-note">In progress</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-amber">✏️</div>
    <div class="mc-label">Published Quizzes</div>
    <div class="mc-value">{{ $stats['quizzes_published'] }}</div>
    <div class="mc-note">Total quizzes</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-green">✅</div>
    <div class="mc-label">Marked Today</div>
    <div class="mc-value">{{ $stats['attendance_today'] }}</div>
    <div class="mc-note">Submissions</div>
  </div>
</div>

{{-- ── Your Classes (compact cards + show all) ── --}}
@php
  $tPalette = [
    ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
    ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
  ];
  $tIcons   = ['📘','📗','📙','📕','📒','📔'];
  $classesAll   = $classes ?? [];
  $classesShown = array_slice($classesAll, 0, 3);
  $classesMore  = max(0, count($classesAll) - 3);
@endphp
<div class="section-head" style="margin-top:6px;">
  <h2>📖 Your Classes</h2>
  <a class="see-all" href="{{ route('teacher.classes') }}">See all classes →</a>
</div>

@if(empty($classesAll))
  <div class="t-empty">No classes assigned yet.</div>
@else
  <div class="sx-grid4">
    @foreach($classesShown as $i => $c)
      @php [$soft,$mid,$light] = $tPalette[$i % count($tPalette)]; @endphp
      <a class="ccard" href="{{ route('teacher.class', $c['id']) }}"
         style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">{{ $tIcons[$i % count($tIcons)] }}</div>
          <span class="cbadge" style="background:{{ $soft }};color:{{ $mid }};">{{ $c['students_count'] }} {{ $c['students_count'] === 1 ? 'student' : 'students' }}</span>
        </div>
        <div class="ctitle">{{ $c['label'] }}</div>
        <div class="cmeta"><span>👥 {{ $c['students_count'] }} enrolled</span></div>
        <div class="cgo">Open class →</div>
      </a>
    @endforeach
  </div>
  @if($classesMore > 0)
    <button type="button" class="cl-more" onclick="document.getElementById('cls-modal').classList.add('open')">
      ▾ Show all classes ({{ count($classesAll) }})
    </button>
  @endif
@endif

{{-- ── Recent Submissions ── --}}
<div class="section-head" style="margin-top:26px;">
  <h2>📂 Recent Submissions</h2>
  <a class="see-all" href="{{ route('teacher.assignments') }}">View all →</a>
</div>
@if(empty($recent_submissions))
  <div class="t-empty">No submissions yet.</div>
@else
  <div class="sub-grid">
    @foreach($recent_submissions as $s)
      <div class="row-card">
        <div class="row-icon i-rose">📄</div>
        <div class="row-body">
          <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
            <div class="t" style="font-size:14px;">{{ $s['assignment_title'] }}</div>
            <span class="pill {{ $s['graded'] ? 'pill-green' : 'pill-amber' }}">{{ $s['graded'] ? 'Graded' : 'Submitted' }}</span>
          </div>
          <div class="m">{{ $s['student'] }} · {{ $s['class'] }}</div>
          <div style="font-size:11px;color:var(--text-3);margin-top:6px;">{{ $s['submitted_at'] }}</div>
        </div>
      </div>
    @endforeach
  </div>
@endif

{{-- ── All Classes modal ── --}}
@if(($classesMore ?? 0) > 0)
<div class="cls-modal-ov" id="cls-modal" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="cls-modal">
    <div class="cls-modal-head">
      <h3>📖 All Classes <span class="cls-count">{{ count($classesAll) }}</span></h3>
      <button type="button" class="cls-modal-x" onclick="document.getElementById('cls-modal').classList.remove('open')">✕</button>
    </div>
    <div class="cls-modal-body">
      <div class="sx-grid4">
        @foreach($classesAll as $i => $c)
          @php [$soft,$mid,$light] = $tPalette[$i % count($tPalette)]; @endphp
          <a class="ccard" href="{{ route('teacher.class', $c['id']) }}"
             style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
            <span class="accent"></span>
            <div class="ctop">
              <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">{{ $tIcons[$i % count($tIcons)] }}</div>
              <span class="cbadge" style="background:{{ $soft }};color:{{ $mid }};">{{ $c['students_count'] }} {{ $c['students_count'] === 1 ? 'student' : 'students' }}</span>
            </div>
            <div class="ctitle">{{ $c['label'] }}</div>
            <div class="cmeta"><span>👥 {{ $c['students_count'] }} enrolled</span></div>
            <div class="cgo">Open class →</div>
          </a>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endif

{{-- ── Quick Actions ── --}}
<div style="margin-top:6px;">
  <div class="section-head">
    <h2>✨ Quick Actions</h2>
  </div>
  <div class="qa-grid">
    <a class="qa-card" href="{{ route('teacher.assignment.create') }}">
      <div class="qa-ico i-rose">📝</div>
      <div class="qa-t">Create Assignment</div>
      <div class="qa-s">Assign tasks to students →</div>
    </a>
    {{-- TODO: no direct "create quiz" route exists in web routes; quiz creation is via content/super-admin. Link to quizzes list. --}}
    <a class="qa-card" href="{{ route('teacher.quizzes') }}">
      <div class="qa-ico i-violet">❓</div>
      <div class="qa-t">My Quizzes</div>
      <div class="qa-s">View published quizzes →</div>
    </a>
    <a class="qa-card" href="{{ route('teacher.live.create') }}">
      <div class="qa-ico i-green">📹</div>
      <div class="qa-t">Schedule Live Class</div>
      <div class="qa-s">Plan and host a session →</div>
    </a>
    <a class="qa-card" href="{{ route('teacher.classes') }}">
      <div class="qa-ico i-amber">📊</div>
      <div class="qa-t">View Reports</div>
      <div class="qa-s">Track progress →</div>
    </a>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { var m = document.getElementById('cls-modal'); if (m) m.classList.remove('open'); }
  });
</script>
@endpush
