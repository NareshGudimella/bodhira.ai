@extends('layouts.super')
@section('title', 'AI Usage')

@push('head')
<style>
  .tw-main main { background: var(--page-bg); max-width: none; }

  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --brand-lift:#52202E; --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --success:#1A7A48; --success-light:#EDFAF4;
    --warning:#C47A20; --warning-light:#FFF8ED;
    --danger:#C42020; --danger-light:#FEF2F2;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
    --shadow-md:0 6px 18px rgba(42,14,19,.10),0 2px 5px rgba(42,14,19,.05);
  }

  /* Page head */
  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  /* Metric grid */
  .metric-grid { display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); margin-bottom:26px; }
  .metric-card { display:flex; flex-direction:column; gap:8px; padding:18px; border-radius:18px; background:var(--card); border:1px solid var(--border-2); box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); overflow:hidden; }
  .mc-icon  { width:44px; height:44px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:21px; flex-shrink:0; box-shadow:inset 0 1px 0 rgba(255,255,255,.5); }
  .mc-value { font-family:'Poppins'; font-size:28px; font-weight:900; letter-spacing:-.02em; }
  .mc-label { font-size:12px; font-weight:600; color:var(--text-3); letter-spacing:.3px; }
  .i-violet { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-amber  { background:linear-gradient(135deg,#FEF3C7,#FDE68A); color:#B45309; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }

  /* Section */
  .section { margin-top:26px; }
  .section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2 { font-size:18px; font-weight:800; letter-spacing:-.01em; }

  /* Card wrapper */
  .card-pad { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:24px; box-shadow:var(--shadow-sm); }

  /* Bar chart */
  .bar-chart-wrap { display:flex; align-items:flex-end; gap:10px; justify-content:space-between; height:220px; }
  .bar-day { flex:1; display:flex; flex-direction:column; align-items:center; gap:6px; height:100%; }
  .bar-day-bars { flex:1; width:100%; display:flex; align-items:flex-end; gap:2px; }
  .bar-bar { flex:1; border-radius:3px 3px 0 0; min-height:2px; }
  .bar-label { font-size:10px; font-weight:600; color:var(--text-3); white-space:nowrap; }
  .chart-legend { display:flex; gap:18px; margin-top:14px; font-size:11px; color:var(--text-2); flex-wrap:wrap; }
  .chart-legend span { display:inline-flex; align-items:center; gap:6px; }
  .chart-legend .dot { width:12px; height:12px; border-radius:3px; display:inline-block; }

  /* Row-cards (top AI users) */
  .row-card { display:flex; align-items:center; gap:14px; padding:14px 18px; background:var(--card); border:1px solid var(--border-2); border-radius:16px; margin-bottom:10px; box-shadow:var(--shadow-sm); }
  .row-card:last-child { margin-bottom:0; }
  .row-icon { width:44px; height:44px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; background:linear-gradient(135deg,#EDE9FE,#DDD6FE); }
  .row-body { flex:1; min-width:0; }
  .row-body .rt { font-size:14px; font-weight:700; }
  .row-body .rs { font-size:12px; color:var(--text-3); margin-top:2px; }
  .row-badge { font-family:'Poppins'; font-size:13px; font-weight:900; color:var(--primary-dark); white-space:nowrap; }

  /* Pill */
  .pill { display:inline-flex; align-items:center; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-violet { background:#EDE9FE; color:#6D28D9; }
  .pill-amber  { background:var(--warning-light); color:var(--warning); }
  .pill-green  { background:var(--success-light); color:var(--success); }
  .pill-gray   { background:var(--bg-2); color:var(--text-2); }
  .pill-blue   { background:#DBEAFE; color:#1D4ED8; }

  /* Empty */
  .empty { text-align:center; padding:40px 24px; color:var(--text-3); font-size:14px; }

  @media (max-width:760px) {
    .metric-grid { grid-template-columns:repeat(2,1fr); }
    .bar-chart-wrap { gap:5px; }
    .bar-label { font-size:8px; }
  }
</style>
@endpush

@section('content')
@php
  $roleClass = [
    'student'     => 'pill-violet',
    'teacher'     => 'pill-amber',
    'admin'       => 'pill-blue',
    'super_admin' => 'pill-green',
  ];
@endphp

<div class="page-head">
  <div>
    <div class="title">AI Usage Analytics</div>
    <div class="sub">Doubt-solver chats, content engagement, and platform learning activity.</div>
  </div>
</div>

{{-- KPI metric cards --}}
<div class="metric-grid">
  <div class="metric-card">
    <div class="mc-icon i-violet">🤖</div>
    <div class="mc-value">{{ number_format($totals['sessions']) }}</div>
    <div class="mc-label">AI Sessions</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-blue">💬</div>
    <div class="mc-value">{{ number_format($totals['messages']) }}</div>
    <div class="mc-label">Messages</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-amber">🔢</div>
    <div class="mc-value" style="font-size:20px">{{ number_format($totals['tokens']) }}</div>
    <div class="mc-label">Tokens Used</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-green">📊</div>
    <div class="mc-value">{{ $totals['avg_messages_per_session'] }}</div>
    <div class="mc-label">Avg Msgs / Session</div>
  </div>
</div>

{{-- Engagement chart — last 14 days --}}
<div class="section">
  <div class="section-head">
    <h2>Engagement — Last 14 Days</h2>
  </div>
  <div class="card-pad">
    @php
      $maxVal = 1;
      foreach ($engagement_14d as $d) {
          $maxVal = max($maxVal, $d['lessons'], $d['attempts'], $d['sessions']);
      }
    @endphp
    <div class="bar-chart-wrap">
      @foreach($engagement_14d as $d)
        @php
          $hL = max(2, round($d['lessons']  / $maxVal * 100, 2));
          $hA = max(2, round($d['attempts'] / $maxVal * 100, 2));
          $hS = max(2, round($d['sessions'] / $maxVal * 100, 2));
        @endphp
        <div class="bar-day">
          <div class="bar-day-bars">
            <div class="bar-bar" data-h="{{ $hL }}" style="background:#06B6D4" title="{{ $d['lessons'] }} lesson views"></div>
            <div class="bar-bar" data-h="{{ $hA }}" style="background:#F59E0B" title="{{ $d['attempts'] }} quiz attempts"></div>
            <div class="bar-bar" data-h="{{ $hS }}" style="background:#8B5CF6" title="{{ $d['sessions'] }} AI sessions"></div>
          </div>
          <div class="bar-label">{{ $d['date'] }}</div>
        </div>
      @endforeach
    </div>
    <div class="chart-legend">
      <span><span class="dot" style="background:#06B6D4"></span> Lesson views</span>
      <span><span class="dot" style="background:#F59E0B"></span> Quiz attempts</span>
      <span><span class="dot" style="background:#8B5CF6"></span> AI sessions</span>
    </div>
  </div>
</div>

{{-- Top AI Users --}}
<div class="section">
  <div class="section-head">
    <h2>Top AI Users</h2>
  </div>
  @if(empty($top_users))
    <div class="card-pad">
      <div class="empty">No AI sessions yet. Once students start using the doubt solver, top users will appear here.</div>
    </div>
  @else
    @php $palette = [['#EDE9FE','#7C3AED','#A78BFA'],['#DCFCE7','#15803D','#4ADE80'],['#FEF3C7','#B45309','#FBBF24'],['#FCE7F3','#BE185D','#F472B6'],['#DBEAFE','#1D4ED8','#60A5FA'],['#CCFBF1','#0F766E','#2DD4BF']]; @endphp
    <div class="sx-grid4">
      @foreach($top_users as $i => $u)
        @php [$soft,$mid,$light] = $palette[$i % count($palette)]; $rc = $roleClass[$u['role'] ?? ''] ?? 'pill-gray'; @endphp
        <div class="ccard" style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
          <span class="accent"></span>
          <div class="ctop">
            <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};font-family:'Poppins',sans-serif;font-weight:800;">{{ strtoupper(mb_substr($u['name'], 0, 1)) }}</div>
            <span class="cbadge" style="background:{{ $soft }};color:{{ $mid }};">🤖 {{ $u['sessions'] }} sessions</span>
          </div>
          <div class="ctitle">{{ $u['name'] }}</div>
          <div class="cmeta"><span class="pill {{ $rc }}" style="font-size:10px">{{ ucfirst($u['role'] ?? 'user') }}</span></div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.bar-bar[data-h]').forEach(el => {
    el.style.height = el.dataset.h + '%';
  });
</script>
@endpush
