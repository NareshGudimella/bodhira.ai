@extends('layouts.super')
@section('title', 'System Health')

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

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; min-height:42px; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-ghost { background:var(--bg-2); color:var(--text); }
  .btn-ghost:hover { background:var(--border); }

  /* Status banner — colours applied via inline style in Blade, not compound CSS selectors */
  .status-banner { display:flex; align-items:center; gap:20px; padding:24px 28px; border-radius:20px; margin-bottom:26px; border:1px solid transparent; flex-wrap:wrap; }
  .status-emoji  { font-size:52px; line-height:1; }
  .status-meta   { flex:1; min-width:180px; }
  .status-label  { font-size:11px; font-weight:700; letter-spacing:1px; margin-bottom:4px; }
  .status-value  { font-family:'Poppins'; font-size:34px; font-weight:900; text-transform:capitalize; }
  .status-env    { text-align:right; font-size:13px; color:var(--text-2); line-height:1.8; }
  .status-env b  { color:var(--text); }

  .section-head    { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2 { font-size:18px; font-weight:800; letter-spacing:-.01em; }

  .checks-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:14px; }

  /* Check card — accent border applied via inline style in Blade */
  .check-card       { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:22px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); transition:.15s; border-left-width:4px; }
  .check-card:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); }

  .check-header { display:flex; align-items:center; gap:12px; margin-bottom:12px; }
  .check-ico    { width:46px; height:46px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:24px; flex-shrink:0; }
  .check-name   { font-size:15px; font-weight:800; }
  .check-badge  { font-size:11px; font-weight:700; letter-spacing:.5px; text-transform:uppercase; margin-top:3px; }
  .check-detail { font-size:13px; color:var(--text-2); line-height:1.5; word-break:break-all; }
  .check-latency { font-size:11px; color:var(--text-3); margin-top:8px; }

  @media (max-width:640px) {
    .page-head    { flex-direction:column; }
    .status-banner { flex-direction:column; align-items:flex-start; }
    .status-env   { text-align:left; }
    .checks-grid  { grid-template-columns:1fr; }
  }
</style>
@endpush

@section('content')
@php
  /* Colour maps keyed by status — drive ALL status-specific colours from PHP,
     so the CSS needs zero compound selectors. */
  $statusColor = [
    'healthy'  => '#1A7A48',
    'degraded' => '#C47A20',
    'down'     => '#C42020',
  ];
  $statusBg = [
    'healthy'  => '#EDFAF4',
    'degraded' => '#FFF8ED',
    'down'     => '#FEF2F2',
  ];
  $statusBorder = [
    'healthy'  => 'rgba(26,122,72,.2)',
    'degraded' => 'rgba(196,122,32,.2)',
    'down'     => 'rgba(196,32,32,.2)',
  ];
  $statusIcoBg = [
    'healthy'  => '#EDFAF4',
    'degraded' => '#FFF8ED',
    'down'     => '#FEF2F2',
  ];
  $statusIcons = [
    'healthy'  => '✅',
    'degraded' => '⚠️',
    'down'     => '🔴',
  ];
  $serviceIcons = [
    'MySQL Database' => '🗄️',
    'Cache'          => '⚡',
    'Queue'          => '📨',
    'Storage'        => '💾',
  ];

  $overallColor  = $statusColor[$overall]  ?? '#A8896A';
  $overallBg     = $statusBg[$overall]     ?? '#F7F0E6';
  $overallBorder = $statusBorder[$overall] ?? '#E8D4B8';
@endphp

<div class="page-head">
  <div>
    <div class="title">❤️ System Health</div>
    <div class="sub">Live status of platform services · checked {{ \Carbon\Carbon::parse($checked_at)->diffForHumans() }}</div>
  </div>
  <a class="btn btn-ghost" href="{{ route('super.health') }}">↻ Refresh</a>
</div>

{{-- Overall status banner --}}
<div class="status-banner" style="background:{{ $overallBg }};border-color:{{ $overallBorder }}">
  <div class="status-emoji">{{ $statusIcons[$overall] ?? '—' }}</div>
  <div class="status-meta">
    <div class="status-label" style="color:{{ $overallColor }}">OVERALL STATUS</div>
    <div class="status-value" style="color:{{ $overallColor }}">{{ $overall }}</div>
  </div>
  <div class="status-env">
    <div><b>Env:</b> {{ $environment }}</div>
    <div><b>Laravel:</b> {{ $laravel_version }}</div>
    <div><b>PHP:</b> {{ $php_version }}</div>
    <div><b>URL:</b> {{ $app_url }}</div>
  </div>
</div>

{{-- Service checks --}}
<div class="section-head"><h2>Service Checks</h2></div>
<div class="checks-grid">
  @foreach($checks as $c)
    @php
      $svc      = $c['status'];
      $color    = $statusColor[$svc]  ?? '#A8896A';
      $icoBg    = $statusIcoBg[$svc]  ?? '#F7F0E6';
      $icon     = $statusIcons[$svc]  ?? '—';
      $svcIcon  = $serviceIcons[$c['name']] ?? '🔧';
    @endphp
    <div class="check-card" style="border-left-color:{{ $color }}">
      <div class="check-header">
        <div class="check-ico" style="background:{{ $icoBg }}">{{ $svcIcon }}</div>
        <div>
          <div class="check-name">{{ $c['name'] }}</div>
          <div class="check-badge" style="color:{{ $color }}">{{ $icon }} {{ $c['status'] }}</div>
        </div>
      </div>
      <div class="check-detail">{{ $c['detail'] }}</div>
      @if(isset($c['latency_ms']) && $c['latency_ms'] !== null)
        <div class="check-latency">⏱ {{ $c['latency_ms'] }} ms response time</div>
      @endif
    </div>
  @endforeach
</div>
@endsection
