@extends('layouts.super')
@section('title', 'Revenue')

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

  /* Hero card */
  .hero-card { background:linear-gradient(135deg,#1A0A0C 0%,#2A0E13 50%,#3D1520 100%); color:#fff; border-radius:22px; padding:30px; position:relative; overflow:hidden; box-shadow:0 24px 60px rgba(42,14,19,.24),0 6px 16px rgba(42,14,19,.12); margin-bottom:26px; }
  .hero-card::before { content:""; position:absolute; inset:0; background:radial-gradient(80% 70% at 100% 0%,rgba(196,149,96,.4),transparent 55%); }
  .hero-card::after  { content:""; position:absolute; right:-40px; bottom:-60px; width:240px; height:240px; border-radius:50%; background:radial-gradient(circle,rgba(196,149,96,.18),transparent 70%); }
  .hero-card > * { position:relative; z-index:1; }
  .hero-card .greet   { font-size:12px; opacity:.7; letter-spacing:1px; font-weight:700; }
  .hero-card .name    { font-family:'Poppins'; font-size:42px; font-weight:900; margin-top:4px; letter-spacing:-.02em; }
  .hero-card .tagline { opacity:.8; margin-top:8px; font-size:15px; }
  .stat-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-top:20px; }
  .stat-cell { background:rgba(255,255,255,.07); border:1px solid rgba(255,255,255,.1); border-radius:14px; padding:14px 16px; backdrop-filter:blur(8px); }
  .stat-cell .label { font-size:11px; font-weight:700; opacity:.7; letter-spacing:.5px; margin-bottom:6px; }
  .stat-cell .value { font-family:'Poppins'; font-size:26px; font-weight:900; }

  /* Section */
  .section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2 { font-size:18px; font-weight:800; letter-spacing:-.01em; }

  /* 2-col */
  .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-top:6px; }

  /* Table */
  .tbl-wrap { background:var(--card); border:1px solid var(--border-2); border-radius:18px; overflow:hidden; box-shadow:var(--shadow-sm); }
  table { width:100%; border-collapse:collapse; }
  thead th { font-size:11px; letter-spacing:.6px; text-transform:uppercase; color:var(--text-3); font-weight:700; text-align:left; padding:15px 20px; background:var(--bg-2); border-bottom:1px solid var(--border-2); }
  tbody td { padding:14px 20px; font-size:13px; border-bottom:1px solid var(--border-2); }
  tbody tr:last-child td { border-bottom:none; }
  tbody tr:hover td { background:var(--bg-2); }

  /* Pills */
  .pill { display:inline-flex; align-items:center; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-gray   { background:var(--bg-2); color:var(--text-2); }
  .pill-blue   { background:#DBEAFE; color:#1D4ED8; }
  .pill-violet { background:#EDE9FE; color:#6D28D9; }
  .pill-amber  { background:var(--warning-light); color:var(--warning); }

  /* Row-card (expiring list) */
  .row-card { display:flex; align-items:center; gap:14px; padding:14px 18px; background:var(--card); border:1px solid var(--border-2); border-radius:16px; margin-bottom:10px; text-decoration:none; color:var(--text); transition:.15s; box-shadow:var(--shadow-sm); }
  .row-card:last-child { margin-bottom:0; }
  .row-card:hover { border-color:var(--warning); transform:translateX(2px); }
  .row-icon { width:44px; height:44px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; background:var(--warning-light); }
  .row-body { flex:1; min-width:0; }
  .row-body .rt { font-size:14px; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .row-body .rs { font-size:12px; color:var(--text-3); margin-top:2px; }

  /* Progress bar */
  .progress-wrap { background:var(--bg-2); border-radius:999px; height:8px; overflow:hidden; margin-top:6px; }
  .progress-fill { height:100%; border-radius:999px; background:linear-gradient(90deg,var(--primary),var(--primary-dark)); transition:width .4s; }

  /* Empty */
  .empty { text-align:center; padding:32px 24px; color:var(--text-3); font-size:14px; }

  /* Metric cards row */
  .metric-grid { display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); margin-bottom:26px; }
  .metric-card { display:flex; flex-direction:column; gap:8px; padding:18px; border-radius:18px; background:var(--card); border:1px solid var(--border-2); box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); }
  .mc-icon  { width:48px; height:48px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:23px; box-shadow:inset 0 1px 0 rgba(255,255,255,.5); }
  .mc-value { font-family:'Poppins'; font-size:28px; font-weight:900; letter-spacing:-.02em; }
  .mc-label { font-size:12px; font-weight:600; color:var(--text-3); }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-amber  { background:linear-gradient(135deg,#FEF3C7,#FDE68A); color:#B45309; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }
  .i-rose   { background:linear-gradient(135deg,#FFE4E6,#FECDD3); color:#BE123C; }

  @media (max-width:900px) {
    .stat-grid { grid-template-columns:repeat(2,1fr); }
    .grid-2    { grid-template-columns:1fr; }
  }
  @media (max-width:640px) {
    .stat-grid { grid-template-columns:1fr 1fr; }
    .page-head { flex-direction:column; }
    .hero-card .name { font-size:30px; }
  }
</style>
@endpush

@section('content')
@php
  $fmt = fn ($n) => '₹'.number_format($n);
  $totalSchools = ($by_status['active'] ?? 0) + ($by_status['inactive'] ?? 0) + ($by_status['suspended'] ?? 0);
  $planPillMap = [
    'free'       => 'pill-gray',
    'starter'    => 'pill-blue',
    'pro'        => 'pill-violet',
    'enterprise' => 'pill-amber',
  ];
@endphp

<div class="page-head">
  <div>
    <div class="title">💰 Revenue Overview</div>
    <div class="sub">Subscription billing snapshot across the platform.</div>
  </div>
</div>

{{-- Hero --}}
<div class="hero-card">
  <div class="greet">💰 MONTHLY RECURRING REVENUE</div>
  <div class="name">{{ $fmt($mrr) }}</div>
  <div class="tagline">Monthly Recurring Revenue · {{ $fmt($arr) }} annualised (ARR)</div>
  <div class="stat-grid">
    <div class="stat-cell">
      <div class="label">✅ ACTIVE</div>
      <div class="value">{{ $by_status['active'] ?? 0 }}</div>
    </div>
    <div class="stat-cell">
      <div class="label">⏸ INACTIVE</div>
      <div class="value">{{ $by_status['inactive'] ?? 0 }}</div>
    </div>
    <div class="stat-cell">
      <div class="label">⛔ SUSPENDED</div>
      <div class="value">{{ $by_status['suspended'] ?? 0 }}</div>
    </div>
    <div class="stat-cell">
      <div class="label">⏰ EXPIRING IN 30D</div>
      <div class="value">{{ $expiring_soon->count() }}</div>
    </div>
  </div>
</div>

<div class="grid-2">

  {{-- Revenue by Plan --}}
  <div>
    <div class="section-head"><h2>Revenue by Plan</h2></div>
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Plan</th>
            <th>Schools</th>
            <th>Price / mo</th>
            <th>MRR</th>
            <th>Share</th>
          </tr>
        </thead>
        <tbody>
          @foreach($by_plan as $row)
            @php
              $pillClass = $planPillMap[$row['plan']] ?? 'pill-gray';
              $sharePct  = $mrr > 0 ? round($row['mrr_contribution'] / $mrr * 100) : 0;
            @endphp
            <tr>
              <td><span class="pill {{ $pillClass }}" style="text-transform:capitalize">{{ $row['plan'] }}</span></td>
              <td style="font-weight:800">{{ $row['count'] }}</td>
              <td style="color:var(--text-2)">{{ $fmt($row['price']) }}</td>
              <td>
                <span style="font-family:'Poppins';font-size:17px;font-weight:900;color:var(--primary-dark)">{{ $fmt($row['mrr_contribution']) }}</span>
              </td>
              <td style="min-width:80px">
                <div style="font-size:11px;font-weight:700;color:var(--text-3);margin-bottom:4px">{{ $sharePct }}%</div>
                <div class="progress-wrap" style="width:80px">
                  <div class="progress-fill" style="width:{{ $sharePct }}%"></div>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  {{-- Expiring soon --}}
  <div>
    <div class="section-head"><h2>Expiring in 30 Days</h2></div>
    @if($expiring_soon->isEmpty())
      <div class="tbl-wrap">
        <div class="empty">✅ No subscriptions expiring soon.</div>
      </div>
    @else
      @php $palette = [['#FEF3C7','#B45309','#FBBF24'],['#FFE4E6','#BE123C','#FB7185'],['#FCE7F3','#BE185D','#F472B6'],['#FEF9C3','#A16207','#FACC15'],['#FFEDD5','#C2410C','#FB923C'],['#FEE2E2','#B91C1C','#F87171']]; @endphp
      <div class="sx-grid4">
        @foreach($expiring_soon as $i => $school)
          @php [$soft,$mid,$light] = $palette[$i % count($palette)]; @endphp
          <a class="ccard" href="{{ route('super.school', $school) }}" style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
            <span class="accent"></span>
            <div class="ctop">
              <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">⏰</div>
              <span class="cbadge" style="background:{{ $soft }};color:{{ $mid }};">{{ now()->diffInDays($school->plan_expires_at) }}d left</span>
            </div>
            <div class="ctitle">{{ $school->name }}</div>
            <div class="cmeta"><span>{{ ucfirst($school->plan) }} · expires {{ $school->plan_expires_at->format('M j, Y') }}</span></div>
            <div class="cgo">View school →</div>
          </a>
        @endforeach
      </div>
    @endif
  </div>

</div>
@endsection
