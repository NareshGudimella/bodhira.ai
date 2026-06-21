@extends('layouts.admin')
@section('title', 'Analytics')

@section('content')

<div class="page-head">
  <div>
    <div class="title">📊 Analytics</div>
    <div class="sub">Track school-wide performance and engagement trends.</div>
  </div>
  <div class="seg">
    <button class="active">This Term</button>
    <button>Month</button>
    <button>Week</button>
  </div>
</div>

{{-- Top metric cards --}}
<div class="metric-grid" style="margin-bottom:22px">
  <div class="metric-card">
    <div class="mc-icon i-violet">⭐</div>
    <div class="mc-label">Average Score</div>
    <div class="mc-value">{{ $totals['avg_quiz_percent'] }}%</div>
    {{-- TODO: no previous-term comparison in analytics() service, so trend arrow is unavailable --}}
    <div class="mc-note" style="color:var(--text-3)">All-time average</div>
  </div>
  <div class="metric-card">
    {{-- TODO: analytics() returns daily attendance_trend but no aggregated avg attendance % --}}
    <div class="mc-icon i-green">📅</div>
    <div class="mc-label">Avg Attendance</div>
    @php
      $trend = $attendance_trend ?? [];
      $avgAtt = count($trend) ? (int) round(array_sum(array_column($trend,'percent')) / count($trend)) : 0;
    @endphp
    <div class="mc-value">{{ $avgAtt }}%</div>
    <div class="mc-note" style="color:var(--text-3)">Last 7 days avg</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-amber">📝</div>
    <div class="mc-label">Quiz Attempts</div>
    <div class="mc-value">{{ $totals['quiz_attempts'] }}</div>
    <div class="mc-note" style="color:var(--text-3)">Total submitted</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-blue">🎯</div>
    <div class="mc-label">Lessons Completed</div>
    <div class="mc-value">{{ $totals['lessons_completed'] }}</div>
    <div class="mc-note">Platform-wide</div>
  </div>
</div>

{{-- Performance Trend + Subject Mastery --}}
<div class="grid grid-2-3 section">

  {{-- Attendance trend bar chart --}}
  <div class="card card-pad-lg">
    <div class="section-head"><h2>Attendance Trend</h2><span class="see-all">Last 7 days</span></div>
    <div style="display:flex;align-items:flex-end;gap:14px;height:200px;padding:14px 0">
      @foreach($attendance_trend as $day)
        @php $h = max(10, (int) $day['percent']); @endphp
        <div style="flex:1;text-align:center">
          <div style="position:relative;height:{{ $h }}%;background:linear-gradient(180deg,#A78BFA,#6D28D9);border-radius:8px 8px 0 0;min-height:10px">
            <div style="position:absolute;top:-22px;left:50%;transform:translateX(-50%);font-size:10px;font-weight:800;color:#6D28D9;white-space:nowrap">{{ $day['percent'] }}%</div>
          </div>
          <div style="font-size:11px;color:var(--text-3);margin-top:6px">{{ $day['date'] }}</div>
        </div>
      @endforeach
    </div>
  </div>

  {{-- Class performance --}}
  <div class="card card-pad-lg">
    <div class="section-head"><h2>Class Performance</h2></div>
    @if(empty($classes))
      <p style="color:var(--text-2);font-size:13px">No classes yet.</p>
    @else
      @foreach($classes as $c)
        @php $attColor = $c['attendance_percent'] >= 75 ? '#1A7A48' : '#C42020'; $quizColor = $c['avg_quiz_percent'] >= 60 ? '#1A7A48' : '#C47A20'; @endphp
        <div style="margin-bottom:16px">
          <div class="flex between" style="font-size:13px;font-weight:700;margin-bottom:6px">
            <span>🏫 {{ $c['label'] }}</span>
            <span style="font-size:12px;color:var(--text-3)">{{ $c['students'] }} students</span>
          </div>
          <div style="display:flex;gap:12px;margin-bottom:8px">
            <div class="flex between" style="font-size:12px;font-weight:700;margin-bottom:6px;flex:1">
              <span style="color:var(--text-3)">Attendance</span>
              <span style="color:{{ $attColor }}">{{ $c['attendance_percent'] }}%</span>
            </div>
            <div class="flex between" style="font-size:12px;font-weight:700;margin-bottom:6px;flex:1">
              <span style="color:var(--text-3)">Quiz Avg</span>
              <span style="color:{{ $quizColor }}">{{ $c['avg_quiz_percent'] }}%</span>
            </div>
          </div>
          <div class="progress-wrap"><div class="progress-fill pf-violet" style="width:{{ $c['avg_quiz_percent'] }}%"></div></div>
          <div style="text-align:right;margin-top:6px">
            <a class="see-all" href="{{ route('admin.class', $c['id']) }}">Open →</a>
          </div>
        </div>
      @endforeach
    @endif
  </div>

</div>

@endsection

@push('head')
<style>
  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --success:#1A7A48; --warning:#C47A20; --danger:#C42020;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
    --shadow-md:0 6px 18px rgba(42,14,19,.10),0 2px 5px rgba(42,14,19,.05);
  }
  .tw-main main { background:var(--page-bg); max-width:none; }

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  .seg { display:inline-flex; background:var(--bg-2); border-radius:12px; padding:5px; }
  .seg button { border:none; background:transparent; padding:9px 18px; border-radius:9px; font-size:13px; font-weight:700; color:var(--text-2); font-family:inherit; cursor:pointer; }
  .seg button.active { background:#fff; color:var(--text); box-shadow:var(--shadow-sm); }

  .metric-grid { display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); }
  .metric-card { position:relative; display:flex; flex-direction:column; gap:8px; padding:18px; border-radius:18px; background:var(--card); border:1px solid var(--border-2); box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); transition:.18s; overflow:hidden; }
  .metric-card:hover { transform:translateY(-3px); border-color:var(--primary); box-shadow:var(--shadow-md); }
  .mc-icon  { width:48px; height:48px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:23px; flex-shrink:0; box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 4px 12px rgba(42,14,19,.08); }
  .mc-label { font-size:12px; font-weight:600; color:var(--text-3); letter-spacing:.3px; }
  .mc-value { font-family:'Poppins'; font-size:30px; font-weight:900; letter-spacing:-.02em; }
  .mc-note  { font-size:12px; color:var(--text-2); font-weight:600; }
  .i-violet { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-amber  { background:linear-gradient(135deg,#FEF3C7,#FDE68A); color:#B45309; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }

  .section { margin-top:26px; }
  .section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2 { font-size:18px; font-weight:800; letter-spacing:-.01em; }
  .see-all { font-size:12px; font-weight:700; color:var(--primary-dark); text-decoration:none; }

  .grid { display:grid; gap:16px; }
  .grid-2-3 { grid-template-columns:1.6fr 1fr; gap:20px; }
  .card { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:20px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); }
  .card-pad-lg { padding:26px; }

  .progress-wrap { width:100%; height:7px; background:var(--bg-2); border-radius:999px; overflow:hidden; }
  .progress-fill { height:100%; border-radius:999px; background:linear-gradient(90deg,var(--primary),var(--primary-dark)); }
  .pf-violet { background:linear-gradient(90deg,#8B5CF6,#6D28D9); box-shadow:0 0 8px rgba(139,92,246,.4); }

  .flex    { display:flex; }
  .between { justify-content:space-between; }

  @media (max-width:1100px) { .grid-2-3 { grid-template-columns:1fr; } }
</style>
@endpush
