@extends('layouts.super')
@section('title', 'Platform Dashboard')

@push('head')
<style>
  /* ── Reset Tailwind shell so web-screens styles take over ── */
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

  /* Hero card */
  .hero-card { background:linear-gradient(135deg,#1A0A0C 0%,#2A0E13 50%,#3D1520 100%); color:#fff; border-radius:22px; padding:30px; position:relative; overflow:hidden; box-shadow:0 24px 60px rgba(42,14,19,.24),0 6px 16px rgba(42,14,19,.12); margin-bottom:22px; }
  .hero-card::before { content:""; position:absolute; inset:0; background:radial-gradient(80% 70% at 100% 0%,rgba(196,149,96,.4),transparent 55%); }
  .hero-card::after  { content:""; position:absolute; right:-40px; bottom:-60px; width:240px; height:240px; border-radius:50%; background:radial-gradient(circle,rgba(196,149,96,.18),transparent 70%); }
  .hero-card > * { position:relative; z-index:1; }
  .hero-card .greet   { font-size:13px; opacity:.7; letter-spacing:1px; font-weight:600; }
  .hero-card .name    { font-family:'Poppins'; font-size:30px; font-weight:800; margin-top:4px; }
  .hero-card .tagline { opacity:.8; margin-top:8px; max-width:540px; line-height:1.5; }
  .hero-illu { position:absolute; right:30px; top:50%; transform:translateY(-50%); font-size:88px; opacity:.85; filter:drop-shadow(0 10px 24px rgba(0,0,0,.35)); z-index:1; animation:supHeroPulse 3.5s ease-in-out infinite; }
  @keyframes supHeroPulse { 0%,100%{transform:translateY(-50%) scale(1);opacity:.85} 50%{transform:translateY(-54%) scale(1.08);opacity:1;filter:drop-shadow(0 10px 30px rgba(226,184,115,.5))} }
  .stat-cell { background:rgba(255,255,255,.07); border:1px solid rgba(255,255,255,.1); border-radius:14px; padding:10px 14px; backdrop-filter:blur(8px); font-size:13px; }
  .flex-row { display:flex; flex-wrap:wrap; gap:12px; margin-top:16px; }

  /* Metric grid */
  .metric-grid { display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); margin-bottom:22px; }
  .metric-card { position:relative; display:flex; flex-direction:column; gap:8px; padding:18px; border-radius:18px; background:color-mix(in srgb,var(--card) 80%,transparent); backdrop-filter:blur(16px) saturate(150%); -webkit-backdrop-filter:blur(16px) saturate(150%); border:1px solid var(--border-2); box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); transition:transform .22s cubic-bezier(.34,1.56,.64,1),box-shadow .22s,border-color .22s; overflow:hidden; text-decoration:none; color:var(--text); }
  .metric-card::before { content:""; position:absolute; inset:0 0 auto 0; height:3px; background:linear-gradient(90deg,#E2B873,transparent); opacity:.55; }
  .metric-card:hover { transform:translateY(-4px); border-color:var(--primary); box-shadow:0 12px 28px rgba(42,14,19,.14),0 3px 8px rgba(42,14,19,.06); }
  .mc-icon  { width:48px; height:48px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:23px; flex-shrink:0; box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 4px 12px rgba(42,14,19,.08); }
  .mc-value { font-family:'Poppins'; font-size:30px; font-weight:900; letter-spacing:-.02em; }
  .mc-label { font-size:12px; font-weight:600; color:var(--text-3); letter-spacing:.3px; }
  .mc-note  { font-size:11px; color:var(--text-3); }
  .see-all  { font-size:12px; font-weight:700; color:var(--primary-dark); }
  .i-violet { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-amber  { background:linear-gradient(135deg,#FEF3C7,#FDE68A); color:#B45309; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }
  .i-rose   { background:linear-gradient(135deg,#FFE4E6,#FECDD3); color:#BE123C; }

  /* Section + quick actions */
  .section      { margin-top:26px; }
  .section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2 { font-size:18px; font-weight:800; letter-spacing:-.01em; }
  .qa-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; }
  .qa-card { display:flex; flex-direction:column; gap:8px; padding:18px; border-radius:16px; background:color-mix(in srgb,var(--card) 80%,transparent); backdrop-filter:blur(16px) saturate(150%); -webkit-backdrop-filter:blur(16px) saturate(150%); border:1px solid var(--border-2); box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); text-decoration:none; color:var(--text); transition:transform .22s cubic-bezier(.34,1.56,.64,1),box-shadow .22s,border-color .22s; }
  .qa-card:hover { transform:translateY(-4px); border-color:var(--primary); box-shadow:var(--shadow-md); }
  .qa-card:hover .qa-ico { transform:scale(1.12) rotate(-5deg); }
  .qa-ico { width:46px; height:46px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:22px; box-shadow:inset 0 1px 0 rgba(255,255,255,.5); transition:transform .25s cubic-bezier(.34,1.56,.64,1); }
  .qa-t { font-size:14px; font-weight:800; }
  .qa-s { font-size:12px; color:var(--text-2); }

  /* Banner */
  .banner { display:flex; align-items:center; gap:18px; padding:20px 24px; border-radius:18px; background:linear-gradient(135deg,#FFF8ED,var(--primary-light)); border:1px solid var(--border); margin-top:24px; flex-wrap:wrap; }
  .banner .be { font-size:40px; }
  .banner .bt { font-size:16px; font-weight:800; }
  .banner .bs { font-size:13px; color:var(--text-2); margin-top:3px; }
  .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; min-height:42px; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-outline { background:#fff; color:var(--brand); border:1.5px solid var(--primary); }
  .btn-outline:hover { background:var(--primary-light); }

  /* 2-col layout + table */
  .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
  .tbl-wrap { background:var(--card); border:1px solid var(--border-2); border-radius:18px; overflow:hidden; box-shadow:var(--shadow-sm); }
  table { width:100%; border-collapse:collapse; }
  thead th { font-size:11px; letter-spacing:.6px; text-transform:uppercase; color:var(--text-3); font-weight:700; text-align:left; padding:15px 20px; background:var(--bg-2); border-bottom:1px solid var(--border-2); }
  tbody td { padding:15px 20px; font-size:13px; border-bottom:1px solid var(--border-2); }
  tbody tr:last-child td { border-bottom:none; }
  tbody tr:hover td { background:var(--bg-2); }
  .u-cell { display:flex; align-items:center; gap:12px; }
  .u-ava  { width:38px; height:38px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:800; color:#fff; font-size:13px; flex-shrink:0; }
  .pill { display:inline-flex; align-items:center; gap:5px; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-violet { background:#EDE9FE; color:#6D28D9; }
  .pill-amber  { background:var(--warning-light); color:var(--warning); }
  .pill-green  { background:var(--success-light); color:var(--success); }
  .pill-gray   { background:var(--bg-2); color:var(--text-2); }
  .pill-rose   { background:#FFE4E6; color:#BE123C; }

  /* Row-card list (top schools) */
  .row-card { display:flex; align-items:center; gap:14px; padding:14px 18px; background:var(--card); border:1px solid var(--border-2); border-radius:16px; margin-bottom:10px; text-decoration:none; color:var(--text); transition:.15s; box-shadow:var(--shadow-sm); }
  .row-card:last-child { margin-bottom:0; }
  .row-card:hover { border-color:var(--primary); transform:translateX(2px); }
  .row-icon { width:44px; height:44px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; font-family:monospace; font-weight:800; font-size:13px; background:var(--bg-2); color:var(--primary-dark); }
  .row-body { flex:1; min-width:0; }
  .row-body .rt { font-size:14px; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .row-body .rs { font-size:12px; color:var(--text-3); margin-top:2px; }

  /* Growth bars grow-in */
  [data-h] { height:2px; transition:height .9s cubic-bezier(.34,1.56,.64,1); }

  /* Responsive */
  @media (max-width:1100px) {
    .qa-grid { grid-template-columns:repeat(2,1fr); }
    .grid-2  { grid-template-columns:1fr; }
  }
  @media (max-width:760px) {
    .qa-grid { grid-template-columns:1fr; }
    .metric-grid { grid-template-columns:repeat(2,1fr); }
    .hero-illu { display:none; }
  }
</style>
@endpush

@section('content')
@php
  $fmt = fn ($n) => '₹'.number_format($n);
@endphp

{{-- Hero card --}}
<div class="hero-card">
  <div class="greet">⚡ PLATFORM DASHBOARD</div>
  <div class="name">Platform Overview</div>
  <div class="tagline">{{ $platform['schools_active'] }} active schools · {{ number_format($platform['users_total']) }} total users · {{ $fmt($platform['mrr']) }} MRR · {{ $fmt($platform['arr_projection']) }} ARR projection</div>
  <div class="flex-row">
    <span class="stat-cell">📅 Today · {{ now()->format('M j, Y') }}</span>
    <span class="stat-cell">🕐 {{ now()->format('g:i A') }}</span>
    <span class="stat-cell">🏫 {{ $platform['schools_active'] }} / {{ $platform['schools_total'] }} schools active</span>
  </div>
  <div class="hero-illu">⚡</div>
</div>

{{-- Platform KPI cards --}}
<div class="section-head"><h2>Platform Metrics</h2></div>
<div class="metric-grid">
  <a class="metric-card" href="{{ route('super.schools') }}">
    <div class="mc-icon i-rose">🏫</div>
    <div class="mc-value">{{ $platform['schools_total'] }}</div>
    <div class="mc-label">Total Schools</div>
    <div class="mc-note">{{ $platform['schools_active'] }} active →</div>
  </a>
  <a class="metric-card" href="{{ route('super.users') }}">
    <div class="mc-icon i-violet">👥</div>
    <div class="mc-value">{{ number_format($platform['users_total']) }}</div>
    <div class="mc-label">Total Users</div>
    <div class="mc-note">+{{ $platform['signups_30d'] }} in 30 days</div>
  </a>
  <a class="metric-card" href="{{ route('super.users') }}?role=student">
    <div class="mc-icon i-blue">🎒</div>
    <div class="mc-value">{{ number_format($platform['students']) }}</div>
    <div class="mc-label">Students</div>
    <span class="see-all">View all →</span>
  </a>
  <a class="metric-card" href="{{ route('super.users') }}?role=teacher">
    <div class="mc-icon i-green">🧑‍🏫</div>
    <div class="mc-value">{{ number_format($platform['teachers']) }}</div>
    <div class="mc-label">Teachers</div>
    <span class="see-all">View all →</span>
  </a>
  <div class="metric-card">
    <div class="mc-icon i-amber">🏛️</div>
    <div class="mc-value">{{ number_format($platform['classes']) }}</div>
    <div class="mc-label">Classes</div>
    <div class="mc-note">Platform-wide</div>
  </div>
  <a class="metric-card" href="{{ route('super.revenue') }}">
    <div class="mc-icon i-green">💰</div>
    <div class="mc-value">{{ $fmt($platform['mrr']) }}</div>
    <div class="mc-label">MRR</div>
    <div class="mc-note">{{ $fmt($platform['arr_projection']) }} ARR →</div>
  </a>
  <div class="metric-card">
    <div class="mc-icon i-violet">🤖</div>
    <div class="mc-value">{{ number_format($platform['ai_sessions']) }}</div>
    <div class="mc-label">AI Sessions</div>
    <div class="mc-note">{{ number_format($platform['ai_messages']) }} messages</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-blue">📖</div>
    <div class="mc-value">{{ number_format($platform['lesson_views']) }}</div>
    <div class="mc-label">Lesson Views</div>
    <div class="mc-note">All time</div>
  </div>
</div>

{{-- Quick Actions --}}
<div class="section">
  <div class="section-head"><h2>Quick Actions</h2></div>
  <div class="qa-grid">
    <a class="qa-card" href="{{ route('super.school.create') }}">
      <div class="qa-ico i-rose">🏫</div>
      <div class="qa-t">Add School</div>
      <div class="qa-s">Onboard a new institution →</div>
    </a>
    <a class="qa-card" href="{{ route('super.users') }}">
      <div class="qa-ico i-violet">👥</div>
      <div class="qa-t">All Users</div>
      <div class="qa-s">Browse platform-wide users →</div>
    </a>
    <a class="qa-card" href="{{ route('super.revenue') }}">
      <div class="qa-ico i-green">💰</div>
      <div class="qa-t">Revenue</div>
      <div class="qa-s">MRR, ARR, plan breakdown →</div>
    </a>
    <a class="qa-card" href="{{ route('super.health') }}">
      <div class="qa-ico i-amber">❤️</div>
      <div class="qa-t">System Health</div>
      <div class="qa-s">Live service status →</div>
    </a>
  </div>
</div>

{{-- Banner --}}
<div class="banner">
  <span class="be">📈</span>
  <div style="flex:1">
    <div class="bt">Platform at a glance</div>
    <div class="bs">Monitor all schools, revenue, and engagement in one place.</div>
  </div>
  <div style="display:flex;gap:24px">
    <div style="text-align:center">
      <div style="font-family:'Poppins';font-weight:900;font-size:22px;color:var(--primary-dark)">+{{ $platform['signups_7d'] }}</div>
      <div style="font-size:11px;color:var(--text-3)">New (7d)</div>
    </div>
    <div style="text-align:center">
      <div style="font-family:'Poppins';font-weight:900;font-size:22px;color:var(--success)">{{ $platform['schools_active'] }}</div>
      <div style="font-size:11px;color:var(--text-3)">Active schools</div>
    </div>
    <div style="text-align:center">
      <div style="font-family:'Poppins';font-weight:900;font-size:22px;color:var(--warning)">{{ number_format($platform['ai_sessions']) }}</div>
      <div style="font-size:11px;color:var(--text-3)">AI Sessions</div>
    </div>
  </div>
  <a class="btn btn-outline" href="{{ route('super.revenue') }}">View Revenue →</a>
</div>

{{-- Growth chart + Top Schools --}}
<div class="grid-2 section">

  {{-- Growth chart --}}
  <div>
    <div class="section-head">
      <h2>Platform Growth — Last 7 Days</h2>
    </div>
    <div class="tbl-wrap" style="padding:20px">
      @php $maxVal = max(1, max(collect($growth)->max('users'), collect($growth)->max('attempts'))); @endphp
      <div style="display:flex;align-items:flex-end;gap:10px;height:160px;margin-bottom:12px">
        @foreach($growth as $g)
          <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;height:100%">
            <div style="flex:1;width:100%;display:flex;align-items:flex-end;gap:3px">
              <div style="flex:1;border-radius:5px 5px 0 0;background:linear-gradient(180deg,#C49560,#A87840);min-height:3px" title="{{ $g['users'] }} signups"
                   style="height:{{ max(2, $g['users']/$maxVal*100) }}%"
                   data-h="{{ max(2, $g['users']/$maxVal*100) }}"></div>
              <div style="flex:1;border-radius:5px 5px 0 0;background:linear-gradient(180deg,#818CF8,#6D28D9);min-height:3px" title="{{ $g['attempts'] }} attempts"
                   data-h="{{ max(2, $g['attempts']/$maxVal*100) }}"></div>
            </div>
            <div style="font-size:10px;font-weight:600;color:var(--text-3);white-space:nowrap">{{ $g['date'] }}</div>
          </div>
        @endforeach
      </div>
      <div style="display:flex;gap:16px;font-size:11px;color:var(--text-2)">
        <span style="display:flex;align-items:center;gap:6px"><span style="width:12px;height:12px;border-radius:3px;background:linear-gradient(135deg,#C49560,#A87840);display:inline-block"></span> New signups</span>
        <span style="display:flex;align-items:center;gap:6px"><span style="width:12px;height:12px;border-radius:3px;background:linear-gradient(135deg,#818CF8,#6D28D9);display:inline-block"></span> Quiz attempts</span>
      </div>
    </div>
  </div>

  {{-- Top Schools --}}
  <div>
    <div class="section-head">
      <h2>Top Schools</h2>
      <a class="see-all" href="{{ route('super.schools') }}">All schools →</a>
    </div>
    @forelse($top_schools as $s)
      @php
        $stClass = $s['status'] === 'active' ? 'pill-green' : 'pill-gray';
      @endphp
      <a class="row-card" href="{{ route('super.school', $s['id']) }}">
        <div class="row-icon">{{ strtoupper(mb_substr($s['code'] ?? $s['name'], 0, 3)) }}</div>
        <div class="row-body">
          <div class="rt">{{ $s['name'] }}</div>
          <div class="rs">{{ ucfirst($s['plan']) }} · {{ $s['users_count'] }} users · {{ $s['classes_count'] }} classes</div>
        </div>
        <span class="pill {{ $stClass }}" style="text-transform:capitalize">{{ $s['status'] }}</span>
      </a>
    @empty
      <div class="tbl-wrap" style="text-align:center;padding:32px;color:var(--text-3)">No schools yet.</div>
    @endforelse
  </div>

</div>
@endsection

@push('scripts')
<script>
  // Apply computed bar heights, deferred a frame so the CSS transition animates them up.
  requestAnimationFrame(() => requestAnimationFrame(() => {
    document.querySelectorAll('[data-h]').forEach(el => {
      el.style.height = el.dataset.h + '%';
    });
  }));
</script>
@endpush
