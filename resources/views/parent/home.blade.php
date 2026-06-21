@extends('layouts.parent')
@section('title', 'Dashboard')

@php
  /** @var array $parent */
  /** @var array $children */
  /** @var array $alerts */

  $firstChild   = $children[0] ?? null;
  $primaryStats = $firstChild['stats'] ?? null;

  $attPct    = $primaryStats['attendance_percent'] ?? 0;
  $attNote   = $attPct >= 85 ? '🙂 Good · Keep it up!'
             : ($attPct >= 75 ? '😐 Acceptable' : '⚠️ Below target');

  $scorePct  = $primaryStats['avg_quiz_percent'] ?? 0;
  $scoreNote = $scorePct >= 75 ? '🎉 Excellent!'
             : ($scorePct >= 50 ? '😐 Can Improve' : '⚠️ Needs Attention');

  $lessonsDone = $primaryStats['lessons_completed'] ?? 0;
  $lessonsNote = $lessonsDone >= 5 ? '🎉 Great Progress'
               : ($lessonsDone > 0 ? '🎉 Great Start' : '📖 Not started');

  $pending     = $primaryStats['pending_assignments'] ?? 0;
  $pendingNote = $pending > 0 ? '⚠️ Needs Attention' : '✅ All done!';

  $assignmentAlert  = collect($alerts)->firstWhere('type', 'assignment');
  $attendanceAlert  = collect($alerts)->firstWhere('type', 'attendance');
  $performanceAlert = collect($alerts)->firstWhere('type', 'performance');
@endphp

@push('head')
<style>
  .page-head { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 22px; gap: 16px; flex-wrap: wrap; }
  .page-head .title { font-family: 'Poppins', sans-serif; font-size: 27px; font-weight: 800; letter-spacing: -.02em; display: flex; align-items: center; gap: 10px; }
  .page-head .sub { font-size: 13px; color: var(--text-2); margin-top: 5px; }

  .row-card { display: flex; align-items: center; gap: 15px; padding: 16px 18px;
    background: color-mix(in srgb, var(--card) 78%, transparent); backdrop-filter: blur(16px) saturate(150%); -webkit-backdrop-filter: blur(16px) saturate(150%);
    border: 1px solid var(--border-2); border-radius: 16px; box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.5); margin-bottom: 14px; position: relative; overflow: hidden; }
  .row-icon { width: 54px; height: 54px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
    font-size: 25px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .row-body { flex: 1; min-width: 0; }
  .row-body .t { font-size: 15px; font-weight: 800; }
  .row-body .d { font-size: 13px; color: var(--text-2); margin-top: 7px; }
  .i-rose   { background: linear-gradient(135deg, #FFE4E6, #FECDD3); color: #BE123C; }
  .i-amber  { background: linear-gradient(135deg, #FEF3C7, #FDE68A); color: #B45309; }

  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 14px; }
  .section-head h2 { font-size: 18px; font-weight: 800; letter-spacing: -.01em; }
  .see-all { font-size: 12px; font-weight: 700; color: var(--primary-dark); text-decoration: none; }

  .metric-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); }
  .metric-card { position: relative; display: flex; flex-direction: column; gap: 8px; padding: 18px; border-radius: 18px;
    background: color-mix(in srgb, var(--card) 76%, transparent); backdrop-filter: blur(18px) saturate(160%); -webkit-backdrop-filter: blur(18px) saturate(160%);
    border: 1px solid var(--border-2);
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); transition: transform .22s var(--ease-spring), box-shadow .22s, border-color .22s; overflow: hidden; }
  .metric-card::before { content:""; position:absolute; inset:0 0 auto 0; height:3px; background:linear-gradient(90deg, var(--gold-accent,#E2B873), transparent); opacity:.6; }
  .metric-card:hover { transform: translateY(-4px); border-color: var(--primary); box-shadow: var(--shadow-md); }
  .mc-icon  { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
    font-size: 23px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5), 0 4px 12px rgba(42,14,19,.08); }
  .mc-label { font-size: 12px; font-weight: 600; color: var(--text-3); letter-spacing: .3px; }
  .mc-value { font-family: 'Poppins', sans-serif; font-size: 30px; font-weight: 900; letter-spacing: -.02em; }
  .mc-note  { font-size: 12px; color: var(--text-2); font-weight: 600; }
  .i-green  { background: linear-gradient(135deg, #DCFCE7, #BBF7D0); color: #15803D; }
  .i-violet { background: linear-gradient(135deg, #EDE9FE, #DDD6FE); color: #6D28D9; }
  .i-blue   { background: linear-gradient(135deg, #DBEAFE, #BFDBFE); color: #1D4ED8; }

  .section { margin-top: 26px; }
  .grid { display: grid; gap: 16px; }
  .grid-2 { grid-template-columns: 1fr 1fr; gap: 20px; }
  @media (max-width: 1100px) { .grid-2 { grid-template-columns: 1fr; } }

  .card { background: color-mix(in srgb, var(--card) 76%, transparent); backdrop-filter: blur(18px) saturate(160%); -webkit-backdrop-filter: blur(18px) saturate(160%);
    border: 1px solid var(--border-2); border-radius: 18px; padding: 20px;
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); }
  .card-pad-lg { padding: 26px; }

  .pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; }
  .pill-rose { background: #FEF2F2; color: #C42020; }

  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; position: relative; overflow: hidden; }
  .btn::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(255,255,255,.32), transparent 50%); pointer-events: none; }
  .btn-brand { background: linear-gradient(135deg, #52202E, #2A0E13); color: #C49560; box-shadow: 0 6px 16px rgba(42,14,19,.25); }
  .btn-sm { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }

  .banner { display: flex; align-items: center; gap: 18px; padding: 20px 24px; border-radius: 18px;
    background: linear-gradient(135deg, #FFF8ED, var(--primary-light)); border: 1px solid var(--border); margin-top: 24px; }
  .banner .be { font-size: 40px; }
  .banner .bt { font-size: 16px; font-weight: 800; }
  .banner .bs { font-size: 13px; color: var(--text-2); margin-top: 3px; }

  .act-item { display: flex; gap: 12px; margin-bottom: 14px; align-items: flex-start; }
  .act-item:last-child { margin-bottom: 0; }
  .act-ico { font-size: 20px; flex-shrink: 0; margin-top: 2px; }
  .act-t { font-size: 13px; font-weight: 700; }
  .act-d { font-size: 11px; color: var(--text-3); margin-top: 2px; }

  .p-empty { font-size: 13px; color: var(--text-2); padding: 8px 0; }
</style>
@endpush

@section('content')
<div class="sx-hero">
  <div class="hl">
    <div class="hicon">👨‍👩‍👧</div>
    <div>
      <div class="eyebrow">Parent Dashboard</div>
      <div class="h1">Welcome back! 👋</div>
      <div class="hsub">Here's how {{ $firstChild['name'] ?? 'your child' }} is doing today.</div>
      @if($firstChild)
        <div class="hchips">
          <span class="hchip">📅 {{ $attPct }}% {{ __('attendance') }}</span>
          <span class="hchip">⭐ {{ $scorePct }}% {{ __('avg score') }}</span>
          <span class="hchip">⏱ {{ $pending }} {{ __('pending') }}</span>
        </div>
      @endif
    </div>
  </div>
  <div class="art"><span class="a1">📚</span><span class="a2">🎓</span><span class="a3">⭐</span></div>
</div>

{{-- ── Alert row-card ── --}}
@if($assignmentAlert)
<div class="row-card" style="background:linear-gradient(135deg,#FFE8EE,#FDF4E8);border-color:var(--border)">
  <div class="row-icon i-rose">📋</div>
  <div class="row-body">
    <div style="font-size:11px;font-weight:800;color:#C42020;letter-spacing:.5px">ALERT</div>
    <div class="t">{{ $assignmentAlert['child'] }} — {{ $assignmentAlert['message'] }}</div>
    <div class="d">Due soon. Check details to stay on track.</div>
  </div>
  @if($firstChild)
    <a class="btn btn-brand btn-sm" href="{{ route('parent.child.assignments', $firstChild['id']) }}">View Assignment</a>
  @endif
</div>
@elseif($attendanceAlert)
<div class="row-card" style="background:linear-gradient(135deg,#FFE8EE,#FDF4E8);border-color:var(--border)">
  <div class="row-icon i-rose">📉</div>
  <div class="row-body">
    <div style="font-size:11px;font-weight:800;color:#C42020;letter-spacing:.5px">ALERT</div>
    <div class="t">{{ $attendanceAlert['child'] }} — {{ $attendanceAlert['message'] }}</div>
    <div class="d">Please follow up to improve attendance.</div>
  </div>
  @if($firstChild)
    <a class="btn btn-brand btn-sm" href="{{ route('parent.child.attendance', $firstChild['id']) }}">View Attendance</a>
  @endif
</div>
@elseif($performanceAlert)
<div class="row-card" style="background:linear-gradient(135deg,#FFF8ED,#FDF4E8);border-color:var(--border)">
  <div class="row-icon i-amber">📊</div>
  <div class="row-body">
    <div style="font-size:11px;font-weight:800;color:#C47A20;letter-spacing:.5px">ALERT</div>
    <div class="t">{{ $performanceAlert['child'] }} — {{ $performanceAlert['message'] }}</div>
    <div class="d">Let's work together to boost those scores.</div>
  </div>
  @if($firstChild)
    <a class="btn btn-brand btn-sm" href="{{ route('parent.child.performance', $firstChild['id']) }}">View Performance</a>
  @endif
</div>
@endif

@if($firstChild)
{{-- ── Progress at a Glance ── --}}
<div class="section-head" style="margin-top:24px">
  <h2>{{ $firstChild['name'] }}'s Progress at a Glance</h2>
</div>
<div class="metric-grid">
  <div class="metric-card">
    <div class="mc-icon i-green">📅</div>
    <div class="mc-label">Attendance</div>
    <div class="mc-value">{{ $attPct }}%</div>
    <div class="mc-note">{{ $attNote }}</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-violet">⭐</div>
    <div class="mc-label">Average Score</div>
    <div class="mc-value">{{ $scorePct }}%</div>
    <div class="mc-note">{{ $scoreNote }}</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-blue">📖</div>
    <div class="mc-label">Lessons Completed</div>
    <div class="mc-value">{{ $lessonsDone }}</div>
    <div class="mc-note">{{ $lessonsNote }}</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-amber">⏱</div>
    <div class="mc-label">Pending Tasks</div>
    <div class="mc-value">{{ $pending }}</div>
    <div class="mc-note">{{ $pendingNote }}</div>
  </div>
</div>

{{-- ── Upcoming + Recent Activity ── --}}
<div class="grid grid-2 section">
  <div class="card card-pad-lg">
    <div class="section-head">
      <h2>📅 Upcoming</h2>
      <a class="see-all" href="{{ route('parent.child.assignments', $firstChild['id']) }}">View All →</a>
    </div>
    {{-- TODO: no per-child upcoming assignment rows in ParentService::dashboard() — only aggregate pending count
         via childSummary(). Full rows require calling childAssignments() separately. --}}
    @if($pending > 0)
      <div class="row-card" style="margin-bottom:0;box-shadow:none;">
        <div class="row-icon i-rose">📄</div>
        <div class="row-body">
          <div class="t" style="font-size:14px">{{ $pending }} assignment{{ $pending === 1 ? '' : 's' }} pending</div>
          <div class="d" style="margin-top:4px">Tap "View All" to see due dates</div>
        </div>
        <span class="pill pill-rose">Due soon</span>
      </div>
    @else
      <div class="p-empty">No upcoming assignments. All clear!</div>
    @endif
    {{-- TODO: no upcoming quizzes data available on parent dashboard --}}
  </div>

  <div class="card card-pad-lg">
    <div class="section-head">
      <h2>📈 Recent Activity</h2>
      <a class="see-all" href="{{ route('parent.child', $firstChild['id']) }}">View All →</a>
    </div>
    {{-- TODO: no recent-activity feed in ParentService::dashboard() — only aggregate stats via childSummary().
         Recent lesson/quiz rows require calling childOverview() per child, which is not done on the dashboard. --}}
    @if($lessonsDone > 0)
      <div class="act-item">
        <span class="act-ico">📖</span>
        <div>
          <div class="act-t">{{ $lessonsDone }} lesson{{ $lessonsDone === 1 ? '' : 's' }} completed this term</div>
          <div class="act-d">Total started: {{ $primaryStats['lessons_started'] ?? 0 }}</div>
        </div>
      </div>
    @endif
    @if(($primaryStats['quizzes_attempted'] ?? 0) > 0)
      <div class="act-item">
        <span class="act-ico">⭐</span>
        <div>
          <div class="act-t">{{ $primaryStats['quizzes_attempted'] }} quiz{{ $primaryStats['quizzes_attempted'] === 1 ? '' : 'zes' }} attempted · avg {{ $scorePct }}%</div>
          <div class="act-d">View Performance for subject breakdown</div>
        </div>
      </div>
    @endif
    @if($lessonsDone === 0 && ($primaryStats['quizzes_attempted'] ?? 0) === 0)
      <div class="p-empty">No activity recorded yet.</div>
    @endif
  </div>
</div>

{{-- ── Additional children (when more than one) ── --}}
@if(count($children) > 1)
<div class="section">
  <div class="section-head"><h2>All Children</h2></div>
  <div class="grid grid-2">
    @foreach($children as $c)
      <div class="card card-pad-lg">
        <div style="display:flex;gap:14px;align-items:center;margin-bottom:14px;">
          <div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(135deg,#C49560,#A87840);color:#2A0E13;font-weight:900;font-size:20px;font-family:Poppins,sans-serif;display:flex;align-items:center;justify-content:center;flex-shrink:0;">{{ $c['avatar_letter'] }}</div>
          <div>
            <div style="font-size:16px;font-weight:800;">{{ $c['name'] }}</div>
            <div style="font-size:12px;color:var(--text-2);">Grade {{ $c['grade'] ?? '—' }}@if($c['relation']) · {{ ucfirst($c['relation']) }}@endif</div>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px;">
          <div style="padding:10px 12px;background:var(--bg-2);border:1px solid var(--border-2);border-radius:10px;">
            <div style="font-size:10px;font-weight:700;color:var(--text-3);">✅ ATTENDANCE</div>
            <div style="font-family:Poppins,sans-serif;font-size:20px;font-weight:900;color:{{ $c['stats']['attendance_percent'] >= 75 ? '#1A7A48' : '#C42020' }};">{{ $c['stats']['attendance_percent'] }}%</div>
          </div>
          <div style="padding:10px 12px;background:var(--bg-2);border:1px solid var(--border-2);border-radius:10px;">
            <div style="font-size:10px;font-weight:700;color:var(--text-3);">⭐ AVG SCORE</div>
            <div style="font-family:Poppins,sans-serif;font-size:20px;font-weight:900;">{{ $c['stats']['avg_quiz_percent'] }}%</div>
          </div>
        </div>
        <div style="display:flex;gap:6px;flex-wrap:wrap;">
          <a class="btn btn-brand btn-sm" href="{{ route('parent.child', $c['id']) }}">Overview</a>
          <a class="btn btn-sm" style="background:var(--bg-2);color:var(--text);" href="{{ route('parent.child.performance', $c['id']) }}">Performance</a>
          <a class="btn btn-sm" style="background:var(--bg-2);color:var(--text);" href="{{ route('chat.with.teacher', $c['id']) }}">💬 Chat</a>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endif

<div class="banner">
  <span class="be">🏆</span>
  <div style="flex:1">
    <div class="bt">Small steps today, big success tomorrow! 🚀</div>
    <div class="bs">You're doing a great job supporting {{ $firstChild['name'] }}.</div>
  </div>
</div>

@else
<div style="text-align:center;padding:60px 20px;background:linear-gradient(160deg,#fff,var(--bg-2));border:1px dashed var(--border);border-radius:18px;margin-top:24px;">
  <div style="font-size:54px;margin-bottom:12px;">👨‍👩‍👧</div>
  <div style="font-size:16px;font-weight:800;">No children linked yet</div>
  <div style="font-size:13px;color:var(--text-2);margin-top:6px;">Contact your school admin to link a student to your account.</div>
</div>
@endif
@endsection
