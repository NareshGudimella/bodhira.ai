@extends('layouts.super')
@section('title', 'Plans')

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

  /* Buttons */
  .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; min-height:42px; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-brand   { background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); box-shadow:0 6px 16px rgba(42,14,19,.25); }
  .btn-brand:hover { filter:brightness(1.1); }
  .btn-ghost   { background:var(--bg-2); color:var(--text); }
  .btn-ghost:hover { background:var(--border); }
  .btn-primary { background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); }
  .btn-danger  { background:linear-gradient(135deg,#FCA5A5,#EF4444); color:#7F1D1D; }
  .btn-sm      { padding:6px 12px; font-size:11px; min-height:32px; border-radius:8px; }

  /* Table */
  .tbl-wrap { background:var(--card); border:1px solid var(--border-2); border-radius:18px; overflow:hidden; box-shadow:var(--shadow-sm); }
  table { width:100%; border-collapse:collapse; }
  thead th { font-size:11px; letter-spacing:.6px; text-transform:uppercase; color:var(--text-3); font-weight:700; text-align:left; padding:15px 20px; background:var(--bg-2); border-bottom:1px solid var(--border-2); }
  tbody td { padding:14px 20px; font-size:13px; border-bottom:1px solid var(--border-2); vertical-align:middle; }
  tbody tr:last-child td { border-bottom:none; }
  tbody tr:hover td { background:var(--bg-2); }

  /* Pills */
  .pill { display:inline-flex; align-items:center; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-green  { background:var(--success-light); color:var(--success); }
  .pill-amber  { background:var(--warning-light); color:var(--warning); }
  .pill-gray   { background:var(--bg-2); color:var(--text-2); }
  .pill-danger { background:var(--danger-light); color:var(--danger); }
  .pill-violet { background:#EDE9FE; color:#6D28D9; }
  .pill-blue   { background:#DBEAFE; color:#1D4ED8; }

  /* Empty */
  .empty { text-align:center; padding:48px 24px; color:var(--text-3); font-size:14px; }

  /* Action row */
  .act-row { display:flex; gap:6px; justify-content:flex-end; }

  /* Plan card extras */
  .plan-price { display:flex; gap:18px; margin-top:4px; }
  .plan-price .pp { display:flex; flex-direction:column; }
  .plan-price .pp .v { font-family:'Poppins',sans-serif; font-weight:800; font-size:16px; color:var(--text); }
  .plan-price .pp .l { font-size:10px; letter-spacing:.5px; color:var(--text-3); text-transform:uppercase; }
  .ccard .act-row { margin-top:12px; justify-content:flex-start; flex-wrap:wrap; }
  .sec-label { font-size:12px; font-weight:700; letter-spacing:.5px; color:var(--text-3); }

  /* Banner */
  .banner { display:flex; align-items:center; gap:18px; padding:20px 24px; border-radius:18px; background:linear-gradient(135deg,#FFF8ED,var(--primary-light)); border:1px solid var(--border); margin-top:24px; flex-wrap:wrap; }
  .banner .be { font-size:36px; }
  .banner .bt { font-size:15px; font-weight:800; }
  .banner .bs { font-size:13px; color:var(--text-2); margin-top:3px; }

  @media (max-width:900px) {
    .page-head { flex-direction:column; }
    thead th:nth-child(3),
    tbody td:nth-child(3) { display:none; }
  }
  @media (max-width:640px) {
    thead th:nth-child(4),
    thead th:nth-child(5),
    tbody td:nth-child(4),
    tbody td:nth-child(5) { display:none; }
  }
</style>
@endpush

@section('content')
@php
  $audPillMap = [
    'individual' => 'pill-violet',
    'school'     => 'pill-blue',
  ];
  $individualPlans = $plans->where('audience', 'individual');
  $schoolPlans     = $plans->where('audience', 'school');
@endphp

<div class="page-head">
  <div>
    <div class="title">💳 Plans</div>
    <div class="sub">Pricing for individuals and schools — edits flow into <a href="/pricing" style="color:var(--primary);">/pricing</a> and the in-app paywall immediately. {{ $plans->count() }} total plan{{ $plans->count() === 1 ? '' : 's' }}.</div>
  </div>
  <a class="btn btn-brand" href="{{ route('super.plan.create') }}">+ New Plan</a>
</div>

@if($plans->isEmpty())
  <div class="tbl-wrap">
    <div class="empty">💳 No plans yet — add one above.</div>
  </div>
@else

  @php
    $palette = [
      ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
      ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
      ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
    ];
  @endphp

  {{-- Individual Plans --}}
  @if($individualPlans->isNotEmpty())
    <div style="margin-bottom:10px;margin-top:4px;">
      <span class="sec-label">INDIVIDUAL (B2C)</span>
    </div>
    <div class="sx-grid4" style="margin-bottom:24px;">
      @foreach($individualPlans as $i => $p)
        @php [$soft,$mid,$light] = $palette[$i % count($palette)]; @endphp
        <div class="ccard"
             style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
          <span class="accent"></span>
          <div class="ctop">
            <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">💳</div>
            @if($p->is_active)
              <span class="cbadge pill-green">Active</span>
            @else
              <span class="cbadge pill-gray">Hidden</span>
            @endif
          </div>
          <div class="ctitle">{{ $p->name }}@if($p->is_featured) <span style="color:var(--primary);">★</span>@endif</div>
          @if($p->tagline)<div class="cmeta"><span>{{ $p->tagline }}</span></div>@endif
          <div class="cmeta"><span style="font-family:monospace">{{ $p->key }}</span><span>{{ $p->trial_days > 0 ? $p->trial_days.'d trial' : 'No trial' }}</span></div>
          <div class="plan-price">
            <div class="pp"><span class="v">₹{{ number_format($p->monthly_price) }}</span><span class="l">Monthly</span></div>
            <div class="pp"><span class="v">₹{{ number_format($p->yearly_price) }}</span><span class="l">Yearly</span></div>
          </div>
          <div class="act-row">
            <form method="POST" action="{{ route('super.plan.toggle', $p) }}" style="display:inline;">
              @csrf
              <button class="btn btn-sm btn-ghost" type="submit">{{ $p->is_active ? 'Hide' : 'Show' }}</button>
            </form>
            <a class="btn btn-sm btn-primary" href="{{ route('super.plan.edit', $p) }}">Edit</a>
            <form method="POST" action="{{ route('super.plan.destroy', $p) }}"
                  onsubmit="return confirm('Delete plan {{ addslashes($p->name) }}? This cannot be undone.');"
                  style="display:inline;">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" type="submit">Delete</button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @endif

  {{-- School Plans --}}
  @if($schoolPlans->isNotEmpty())
    <div style="margin-bottom:10px;">
      <span class="sec-label">SCHOOL (B2B)</span>
    </div>
    <div class="sx-grid4">
      @foreach($schoolPlans as $i => $p)
        @php [$soft,$mid,$light] = $palette[$i % count($palette)]; @endphp
        <div class="ccard"
             style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
          <span class="accent"></span>
          <div class="ctop">
            <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">🏫</div>
            @if($p->is_active)
              <span class="cbadge pill-green">Active</span>
            @else
              <span class="cbadge pill-gray">Hidden</span>
            @endif
          </div>
          <div class="ctitle">{{ $p->name }}@if($p->is_featured) <span style="color:var(--primary);">★</span>@endif</div>
          @if($p->tagline)<div class="cmeta"><span>{{ $p->tagline }}</span></div>@endif
          <div class="cmeta"><span style="font-family:monospace">{{ $p->key }}</span><span>{{ $p->trial_days > 0 ? $p->trial_days.'d trial' : 'No trial' }}</span></div>
          <div class="plan-price">
            <div class="pp"><span class="v">₹{{ number_format($p->monthly_price) }}</span><span class="l">Monthly</span></div>
            <div class="pp"><span class="v">₹{{ number_format($p->yearly_price) }}</span><span class="l">Yearly</span></div>
          </div>
          <div class="act-row">
            <form method="POST" action="{{ route('super.plan.toggle', $p) }}" style="display:inline;">
              @csrf
              <button class="btn btn-sm btn-ghost" type="submit">{{ $p->is_active ? 'Hide' : 'Show' }}</button>
            </form>
            <a class="btn btn-sm btn-primary" href="{{ route('super.plan.edit', $p) }}">Edit</a>
            <form method="POST" action="{{ route('super.plan.destroy', $p) }}"
                  onsubmit="return confirm('Delete plan {{ addslashes($p->name) }}? This cannot be undone.');"
                  style="display:inline;">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" type="submit">Delete</button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @endif

@endif

<div class="banner">
  <span class="be">💡</span>
  <div style="flex:1">
    <div class="bt">Live pricing</div>
    <div class="bs">Edits here update the public <a href="/pricing" style="color:var(--primary-dark);font-weight:700;">/pricing</a> page and the in-app paywall in real time. Mark a plan "Featured" to show the ★ ribbon on the pricing page.</div>
  </div>
</div>
@endsection
