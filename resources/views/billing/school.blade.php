@extends('layouts.admin')
@section('title', 'Billing')

@section('content')
@php
  $fmt = fn ($paise) => '₹'.number_format($paise / 100);
  $currentPlan = $school?->plan ?? 'free';
  $studentsUsed = $school ? $school->studentCount() : 0;
  $maxStudents  = $school?->max_students ?? 500;
  $nextBilling  = $school?->plan_expires_at ? $school->plan_expires_at->format('M j, Y') : '—';

  // Plan labels for the hero card
  $planLabels = [
    'free'       => 'Bodhira.ai Free',
    'starter'    => 'Bodhira.ai Starter',
    'pro'        => 'Bodhira.ai Pro 🚀',
    'enterprise' => 'Bodhira.ai Enterprise',
  ];
  $planLabel = $planLabels[$currentPlan] ?? ucfirst($currentPlan);

  // Plan taglines
  $planTaglines = [
    'free'       => '1 class · basic features · community support.',
    'starter'    => 'Up to 5 classes · email support · quizzes & assignments.',
    'pro'        => 'Up to '.$maxStudents.' students · All modules unlocked · Priority support.',
    'enterprise' => 'Multi-campus · dedicated support · custom integrations · SLA.',
  ];
  $planTagline = $planTaglines[$currentPlan] ?? 'Manage your school subscription.';

  $planPrice = $pricing[$currentPlan] ?? 0;
@endphp

<div class="page-head">
  <div>
    <div class="title">💳 Billing</div>
    <div class="sub">Manage your school's subscription and invoices.</div>
  </div>
</div>

{{-- Current plan hero + payment method --}}
<div class="grid grid-2-3" style="margin-bottom:22px">

  {{-- Hero plan card --}}
  <div class="hero-card" style="margin:0">
    <div class="greet">CURRENT PLAN</div>
    <div class="name">{{ $planLabel }}</div>
    <div class="tagline">{{ $planTagline }}</div>
    <div class="stat-grid">
      <div class="stat-cell">
        <div class="label">MONTHLY</div>
        <div class="value">{{ $planPrice === 0 ? 'Free' : $fmt($planPrice * 100) }}</div>
      </div>
      <div class="stat-cell">
        <div class="label">SEATS USED</div>
        <div class="value">{{ $studentsUsed }} / {{ $maxStudents }}</div>
      </div>
      <div class="stat-cell">
        <div class="label">NEXT BILLING</div>
        <div class="value" style="font-size:18px">{{ $nextBilling }}</div>
      </div>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:20px">
      <span class="status-badge {{ $school?->status === 'active' ? 'badge-green' : 'badge-gray' }}">
        {{ ucfirst($school?->status ?? 'unknown') }}
      </span>
      @if(!$configured)
        <span class="status-badge badge-amber">Demo mode · {{ ucfirst($gateway) }}</span>
      @endif
    </div>
  </div>

  {{-- Plan options --}}
  <div class="card card-pad-lg">
    <div class="section-head" style="margin-bottom:18px"><h2>Choose a Plan</h2></div>
    <div class="plan-grid">
      @foreach($pricing as $planKey => $rupees)
        @php $isCurrent = $currentPlan === $planKey; @endphp
        <div class="plan-opt {{ $isCurrent ? 'plan-opt-active' : '' }}">
          <div class="plan-name">{{ ucfirst($planKey) }}</div>
          <div class="plan-price">{{ $rupees === 0 ? 'Free' : '₹'.number_format($rupees / 100) }}</div>
          @if($rupees > 0)<div class="plan-period">per month</div>@endif
          @if($isCurrent)
            <div class="btn btn-ghost btn-sm btn-block mt" style="cursor:not-allowed;opacity:.6">Current Plan</div>
          @else
            <form method="POST" action="{{ route('admin.billing.checkout') }}" class="mt">
              @csrf
              <input type="hidden" name="plan" value="{{ $planKey }}"/>
              <button class="btn btn-sm btn-block {{ $rupees === 0 ? 'btn-ghost' : 'btn-primary' }}" type="submit">
                {{ $rupees === 0 ? 'Switch to Free' : 'Upgrade →' }}
              </button>
            </form>
          @endif
        </div>
      @endforeach
    </div>
  </div>

</div>

{{-- Recent Invoices / Payments --}}
<div class="section">
  <div class="section-head"><h2>Payment History</h2></div>
  @if($payments->isEmpty())
    <div class="tbl-wrap" style="padding:32px;text-align:center;color:var(--text-3)">No payments yet.</div>
  @else
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Invoice</th>
            <th>Date</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Period</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($payments as $p)
            @php
              $tone = match($p->status) {
                'paid'     => 'pill-green',
                'pending'  => 'pill-amber',
                'failed'   => 'pill-rose',
                default    => 'pill-gray',
              };
            @endphp
            <tr>
              <td style="font-weight:700">#INV-{{ str_pad($p->id, 6, '0', STR_PAD_LEFT) }}</td>
              <td>{{ $p->created_at->format('M j, Y') }}</td>
              <td style="font-family:'Poppins';font-weight:700">{{ $fmt($p->amount_paise) }}</td>
              <td><span class="pill {{ $tone }}">{{ ucfirst($p->status) }}</span></td>
              <td style="font-size:12px;color:var(--text-3)">
                @if($p->period_start && $p->period_end)
                  {{ $p->period_start->format('M j') }} – {{ $p->period_end->format('M j, Y') }}
                @else
                  —
                @endif
              </td>
              <td>
                {{-- TODO: no invoice PDF download route exists; download link is design-only --}}
                <span style="color:var(--text-3);font-size:12px">—</span>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>

@endsection

@push('head')
<style>
  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --brand-lift:#52202E; --brand-mid:#3D1520;
    --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --success:#1A7A48; --success-light:#EDFAF4;
    --warning:#C47A20; --warning-light:#FFF8ED;
    --danger:#C42020; --danger-light:#FEF2F2;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
    --shadow-md:0 6px 18px rgba(42,14,19,.10),0 2px 5px rgba(42,14,19,.05);
  }
  .tw-main main { background:var(--page-bg); max-width:none; }

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  /* Hero card */
  .hero-card { background:linear-gradient(135deg,#1A0A0C 0%,#2A0E13 50%,#3D1520 100%); color:#fff; border-radius:22px; padding:30px; position:relative; overflow:hidden; box-shadow:0 24px 60px rgba(42,14,19,.24),0 6px 16px rgba(42,14,19,.12); margin-bottom:22px; }
  .hero-card::before { content:""; position:absolute; inset:0; background:radial-gradient(80% 70% at 100% 0%,rgba(196,149,96,.4),transparent 55%); }
  .hero-card::after  { content:""; position:absolute; right:-40px; bottom:-60px; width:240px; height:240px; border-radius:50%; background:radial-gradient(circle,rgba(196,149,96,.18),transparent 70%); }
  .hero-card > * { position:relative; z-index:1; }
  .hero-card .greet   { font-size:13px; opacity:.7; letter-spacing:1px; font-weight:600; }
  .hero-card .name    { font-family:'Poppins'; font-size:28px; font-weight:800; margin-top:4px; }
  .hero-card .tagline { opacity:.8; margin-top:8px; max-width:420px; line-height:1.5; font-size:14px; }
  .stat-grid  { display:grid; grid-template-columns:repeat(auto-fit,minmax(130px,1fr)); gap:13px; margin-top:20px; }
  .stat-cell  { background:rgba(255,255,255,.07); border:1px solid rgba(255,255,255,.1); border-radius:14px; padding:15px 17px; backdrop-filter:blur(8px); }
  .stat-cell .label { font-size:11px; letter-spacing:1px; opacity:.7; font-weight:600; }
  .stat-cell .value { font-family:'Poppins'; font-size:22px; font-weight:800; margin-top:4px; }

  .status-badge { display:inline-flex; align-items:center; padding:5px 12px; border-radius:999px; font-size:11px; font-weight:700; }
  .badge-green  { background:rgba(26,122,72,.25); color:#86EFAC; }
  .badge-amber  { background:rgba(196,122,32,.25); color:#FDE68A; }
  .badge-gray   { background:rgba(255,255,255,.1); color:rgba(255,255,255,.7); }

  /* Layout */
  .grid     { display:grid; gap:16px; }
  .grid-2-3 { grid-template-columns:1.6fr 1fr; gap:20px; }
  .card     { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:20px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); }
  .card-pad-lg { padding:26px; }
  .section  { margin-top:26px; }
  .section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2 { font-size:18px; font-weight:800; letter-spacing:-.01em; }

  /* Plan option grid */
  .plan-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:10px; }
  .plan-opt  { border:1.5px solid var(--border-2); border-radius:14px; padding:14px; background:var(--bg-2); }
  .plan-opt-active { border-color:var(--primary); background:var(--primary-light); }
  .plan-name  { font-size:11px; font-weight:800; letter-spacing:.5px; color:var(--text-3); text-transform:uppercase; }
  .plan-price { font-family:'Poppins'; font-size:22px; font-weight:900; margin-top:4px; }
  .plan-period{ font-size:11px; color:var(--text-3); }

  /* Table */
  .tbl-wrap  { background:var(--card); border:1px solid var(--border-2); border-radius:18px; overflow:hidden; box-shadow:var(--shadow-sm); }
  table { width:100%; border-collapse:collapse; }
  thead th { font-size:11px; letter-spacing:.6px; text-transform:uppercase; color:var(--text-3); font-weight:700; text-align:left; padding:15px 20px; background:var(--bg-2); border-bottom:1px solid var(--border-2); }
  tbody td  { padding:15px 20px; font-size:13px; border-bottom:1px solid var(--border-2); }
  tbody tr:last-child td { border-bottom:none; }
  tbody tr:hover td { background:var(--bg-2); }

  .pill        { display:inline-flex; align-items:center; gap:5px; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-green  { background:var(--success-light); color:var(--success); }
  .pill-amber  { background:var(--warning-light); color:var(--warning); }
  .pill-rose   { background:var(--danger-light); color:var(--danger); }
  .pill-gray   { background:var(--bg-2); color:var(--text-2); }

  .btn         { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-primary { background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); box-shadow:0 6px 16px rgba(196,149,96,.4); }
  .btn-ghost   { background:var(--bg-2); color:var(--text); }
  .btn-sm      { padding:8px 14px; font-size:12px; min-height:36px; border-radius:9px; }
  .btn-block   { width:100%; }
  .mt          { margin-top:12px; }

  @media (max-width:1100px) {
    .grid-2-3 { grid-template-columns:1fr; }
  }
  @media (max-width:760px) {
    .plan-grid { grid-template-columns:1fr 1fr; }
    .stat-grid { grid-template-columns:1fr 1fr; }
  }
</style>
@endpush
