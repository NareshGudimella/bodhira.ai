@extends('layouts.student')
@section('title', __('My Plan'))

@php
  $cycle = $sub?->meta['cycle'] ?? 'monthly';
  $isActive = $sub && $sub->isActive();
  $renews = $sub?->current_period_end;
@endphp

@push('head')
<style>
  .plan-now { position:relative; overflow:hidden; border-radius:22px; padding:28px 30px; color:#fff; margin-bottom:24px;
    background:linear-gradient(120deg,#1A0A0C 0%,#2A0E13 50%,#3D1520 100%); box-shadow:0 26px 60px rgba(42,14,19,.28); }
  .plan-now::before { content:""; position:absolute; inset:0; background:radial-gradient(70% 120% at 100% 0%,rgba(196,149,96,.4),transparent 55%); }
  .plan-now > * { position:relative; z-index:1; }
  .plan-now .row { display:flex; align-items:center; justify-content:space-between; gap:20px; flex-wrap:wrap; }
  .pn-badge { display:inline-flex; align-items:center; gap:7px; font-size:11px; font-weight:800; letter-spacing:1px; text-transform:uppercase; color:#E2B873; }
  .pn-name { font-family:'Poppins',sans-serif; font-size:30px; font-weight:900; letter-spacing:-.02em; margin-top:6px; }
  .pn-meta { font-size:13.5px; color:rgba(255,255,255,.78); margin-top:8px; display:flex; flex-wrap:wrap; gap:8px 16px; }
  .pn-status { display:inline-flex; align-items:center; gap:7px; font-size:12px; font-weight:800; padding:6px 13px; border-radius:999px; }
  .pn-status.on { background:rgba(52,211,153,.18); color:#86EFAC; border:1px solid rgba(134,239,172,.3); }
  .pn-status.off { background:rgba(248,113,113,.18); color:#FCA5A5; border:1px solid rgba(252,165,165,.3); }
  .pn-actions { display:flex; gap:10px; flex-wrap:wrap; }
  .pn-btn { display:inline-flex; align-items:center; gap:8px; padding:13px 22px; border-radius:13px; font-size:14px; font-weight:800; cursor:pointer; border:none; font-family:inherit; text-decoration:none; transition:.15s; }
  .pn-btn.gold { background:linear-gradient(135deg,#E2B873,#C49560); color:#231405; box-shadow:0 10px 24px rgba(196,149,96,.4); }
  .pn-btn.ghost { background:rgba(255,255,255,.12); color:#fff; border:1px solid rgba(255,255,255,.2); }
  .pn-btn:hover { transform:translateY(-2px); filter:brightness(1.05); }

  .plan-toggle { display:inline-flex; background:var(--bg-2); border-radius:13px; padding:5px; gap:3px; margin-bottom:18px; }
  .plan-toggle button { border:none; background:transparent; padding:10px 20px; border-radius:9px; font-size:13px; font-weight:800; color:var(--text-2); cursor:pointer; font-family:inherit; transition:.18s; }
  .plan-toggle button.active { background:#fff; color:var(--text); box-shadow:var(--shadow-sm); }
  .plan-toggle .save { font-size:10px; color:var(--success); margin-left:5px; }

  .plan-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:18px; }
  .plan-card { position:relative; border-radius:22px; padding:26px; background:var(--card); border:1px solid var(--border-2);
    box-shadow:var(--shadow-sm); transition:transform .25s var(--ease-out), box-shadow .25s, border-color .25s; }
  .plan-card:hover { transform:translateY(-4px); box-shadow:var(--shadow-lg); }
  .plan-card.featured { border:2px solid var(--primary); box-shadow:0 18px 44px rgba(196,149,96,.22); }
  .plan-card.current { border:2px solid var(--success); }
  .pc-tag { position:absolute; top:18px; right:18px; font-size:10px; font-weight:800; letter-spacing:.5px; padding:5px 11px; border-radius:999px; }
  .pc-tag.feat { background:linear-gradient(135deg,#E2B873,#C49560); color:#231405; }
  .pc-tag.cur { background:var(--success-light); color:var(--success); border:1px solid #86EFAC; }
  .pc-name { font-size:19px; font-weight:900; font-family:'Poppins',sans-serif; }
  .pc-tagline { font-size:13px; color:var(--text-2); margin-top:3px; }
  .pc-price { margin:18px 0; display:flex; align-items:baseline; gap:4px; }
  .pc-price .amt { font-family:'Poppins',sans-serif; font-size:38px; font-weight:900; letter-spacing:-.02em; }
  .pc-price .per { font-size:14px; color:var(--text-3); font-weight:600; }
  .pc-feat { list-style:none; padding:0; margin:0 0 20px; display:flex; flex-direction:column; gap:10px; }
  .pc-feat li { display:flex; align-items:flex-start; gap:9px; font-size:13.5px; color:var(--text); }
  .pc-feat li .ck { color:var(--success); font-weight:900; flex-shrink:0; }
  .pc-btn { width:100%; display:flex; align-items:center; justify-content:center; gap:8px; padding:14px; border-radius:13px; font-size:14px; font-weight:800; cursor:pointer; border:none; font-family:inherit; transition:.15s; }
  .pc-btn.buy { background:linear-gradient(135deg,#5A1320,#2A0E13); color:var(--primary); box-shadow:0 10px 22px rgba(42,14,19,.28); }
  .pc-btn.buy:hover { filter:brightness(1.12); transform:translateY(-1px); }
  .pc-btn.cur { background:var(--success-light); color:var(--success); border:1px solid #86EFAC; cursor:default; }
  .price-m, .price-y { display:none; } .price-m.on, .price-y.on { display:flex; }
</style>
@endpush

@section('content')
<div class="sx-hero" style="margin-bottom:22px;">
  <div class="hl">
    <div class="hicon">💳</div>
    <div>
      <div class="eyebrow">{{ __('Your Membership') }}</div>
      <div class="h1">{{ __('My Plan') }}</div>
      <div class="hchips">
        <span class="hchip">{{ $current['name'] ?? __('No active plan') }}</span>
        @if($renews)<span class="hchip">🗓 {{ __('Renews') }} {{ $renews->format('M j, Y') }}</span>@endif
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">💎</span><span class="a2">⭐</span><span class="a3">🚀</span></div>
</div>

{{-- ── Current plan ── --}}
@if($current)
  <div class="plan-now">
    <div class="row">
      <div>
        <span class="pn-badge">✦ {{ __('Current Plan') }}</span>
        <div class="pn-name">{{ $current['name'] }}</div>
        <div class="pn-meta">
          <span class="pn-status {{ $isActive ? 'on' : 'off' }}">{{ $isActive ? '● '.__('Active') : '○ '.__('Lapsed') }}</span>
          <span>💠 ₹{{ number_format($current[$cycle] ?? $current['monthly']) }} / {{ $cycle === 'yearly' ? __('year') : __('month') }}</span>
          @if($renews)<span>🗓 {{ $isActive ? __('Renews on') : __('Expired on') }} {{ $renews->format('M j, Y') }}</span>@endif
        </div>
      </div>
      <div class="pn-actions">
        <form method="POST" action="{{ route('paywall.checkout') }}">
          @csrf
          <input type="hidden" name="plan" value="{{ $current['key'] }}">
          <input type="hidden" name="cycle" value="{{ $cycle }}">
          <button type="submit" class="pn-btn gold">🔄 {{ __('Renew Plan') }}</button>
        </form>
        @if($current['key'] === 'individual_basic')
          <form method="POST" action="{{ route('paywall.checkout') }}">
            @csrf
            <input type="hidden" name="plan" value="individual_premium">
            <input type="hidden" name="cycle" value="{{ $cycle }}">
            <button type="submit" class="pn-btn ghost">⬆ {{ __('Upgrade to Premium') }}</button>
          </form>
        @endif
      </div>
    </div>
  </div>
@else
  <div class="sx-empty" style="margin-bottom:22px;">
    <div class="e">💳</div>
    <div class="t">{{ __('No active plan') }}</div>
    <div class="s">{{ __('Choose a plan below to unlock your full syllabus.') }}</div>
  </div>
@endif

{{-- ── All plans ── --}}
<div class="sx-sec"><h2>{{ __('All Plans') }}</h2></div>
<div class="plan-toggle" id="plan-toggle">
  <button class="{{ $cycle === 'monthly' ? 'active' : '' }}" data-cycle="monthly">{{ __('Monthly') }}</button>
  <button class="{{ $cycle === 'yearly' ? 'active' : '' }}" data-cycle="yearly">{{ __('Yearly') }}<span class="save">{{ __('save ~30%') }}</span></button>
</div>

<div class="plan-grid">
  @foreach($plans as $key => $p)
    @php $isCurrent = $key === $currentKey; @endphp
    <div class="plan-card {{ $key === 'individual_premium' ? 'featured' : '' }} {{ $isCurrent ? 'current' : '' }}">
      @if($isCurrent)
        <span class="pc-tag cur">✓ {{ __('Your Plan') }}</span>
      @elseif($key === 'individual_premium')
        <span class="pc-tag feat">⭐ {{ __('Popular') }}</span>
      @endif
      <div class="pc-name">{{ $p['name'] }}</div>
      <div class="pc-tagline">{{ $p['tagline'] }}</div>

      <div class="pc-price price-m {{ $cycle === 'monthly' ? 'on' : '' }}">
        <span class="amt">₹{{ number_format($p['monthly']) }}</span><span class="per">/ {{ __('month') }}</span>
      </div>
      <div class="pc-price price-y {{ $cycle === 'yearly' ? 'on' : '' }}">
        <span class="amt">₹{{ number_format($p['yearly']) }}</span><span class="per">/ {{ __('year') }}</span>
      </div>

      <ul class="pc-feat">
        @foreach($p['features'] as $f)
          <li><span class="ck">✓</span> {{ $f }}</li>
        @endforeach
      </ul>

      @if($isCurrent)
        <button class="pc-btn cur" disabled>✓ {{ __('Current Plan') }}</button>
      @else
        <form method="POST" action="{{ route('paywall.checkout') }}">
          @csrf
          <input type="hidden" name="plan" value="{{ $key }}">
          <input type="hidden" name="cycle" value="{{ $cycle }}" class="plan-cycle-input">
          <button type="submit" class="pc-btn buy">{{ $currentKey === 'individual_basic' && $key === 'individual_premium' ? '⬆ '.__('Upgrade') : __('Choose Plan') }} →</button>
        </form>
      @endif
    </div>
  @endforeach
</div>

<p style="font-size:12px;color:var(--text-3);margin-top:18px;text-align:center;">
  🔒 {{ __('Secure checkout. Cancel anytime. Demo mode activates instantly until payment keys are configured.') }}
</p>
@endsection

@push('scripts')
<script>
(function () {
  var toggle = document.getElementById('plan-toggle');
  if (!toggle) return;
  toggle.querySelectorAll('button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var cycle = btn.dataset.cycle;
      toggle.querySelectorAll('button').forEach(function (b) { b.classList.toggle('active', b === btn); });
      document.querySelectorAll('.price-m').forEach(function (e) { e.classList.toggle('on', cycle === 'monthly'); });
      document.querySelectorAll('.price-y').forEach(function (e) { e.classList.toggle('on', cycle === 'yearly'); });
      document.querySelectorAll('.plan-cycle-input').forEach(function (i) { i.value = cycle; });
    });
  });
})();
</script>
@endpush
