@extends('layouts.super')
@section('title', $school->name)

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

  /* Breadcrumb */
  .breadcrumb { display:flex; align-items:center; gap:6px; font-size:13px; color:var(--text-3); margin-bottom:16px; }
  .breadcrumb a { color:var(--primary-dark); font-weight:600; text-decoration:none; }
  .breadcrumb a:hover { text-decoration:underline; }
  .breadcrumb .sep { opacity:.5; }

  /* Page head */
  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-top:7px; }

  /* Metric grid */
  .metric-grid { display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); margin-bottom:26px; }
  .metric-card { position:relative; display:flex; flex-direction:column; gap:8px; padding:18px; border-radius:18px; background:var(--card); border:1px solid var(--border-2); box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); overflow:hidden; }
  .mc-icon  { width:44px; height:44px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:21px; flex-shrink:0; box-shadow:inset 0 1px 0 rgba(255,255,255,.5); }
  .mc-value { font-family:'Poppins'; font-size:28px; font-weight:900; letter-spacing:-.02em; }
  .mc-label { font-size:12px; font-weight:600; color:var(--text-3); letter-spacing:.3px; }
  .i-violet { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-amber  { background:linear-gradient(135deg,#FEF3C7,#FDE68A); color:#B45309; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }
  .i-rose   { background:linear-gradient(135deg,#FFE4E6,#FECDD3); color:#BE123C; }
  .i-teal   { background:linear-gradient(135deg,#CCFBF1,#99F6E4); color:#0F766E; }

  /* 2-col grid */
  .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:26px; }

  /* Card */
  .card-pad { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:24px; box-shadow:var(--shadow-sm); }
  .card-label { font-size:11px; font-weight:700; letter-spacing:.5px; color:var(--text-3); margin-bottom:10px; }
  .detail-row { font-size:14px; line-height:1.8; color:var(--text-2); }
  .detail-row b { color:var(--text); }

  /* Section */
  .section { margin-top:26px; }
  .section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2 { font-size:18px; font-weight:800; letter-spacing:-.01em; }

  /* Row-cards (admins list) */
  .row-card { display:flex; align-items:center; gap:14px; padding:14px 18px; background:var(--card); border:1px solid var(--border-2); border-radius:16px; margin-bottom:10px; box-shadow:var(--shadow-sm); }
  .row-card:last-child { margin-bottom:0; }
  .row-icon { width:44px; height:44px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:800; flex-shrink:0; background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); }
  .row-body { flex:1; min-width:0; }
  .row-body .rt { font-size:14px; font-weight:700; }
  .row-body .rs { font-size:12px; color:var(--text-3); margin-top:2px; }

  /* Buttons */
  .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; min-height:42px; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-ghost   { background:var(--bg-2); color:var(--text); }
  .btn-ghost:hover { background:var(--border); }
  .btn-primary { background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); }
  .btn-primary:hover { filter:brightness(1.08); }
  .btn-danger  { background:linear-gradient(135deg,#FCA5A5,#EF4444); color:#7F1D1D; }
  .btn-danger:hover { filter:brightness(1.08); }
  .btn-sm      { padding:6px 12px; font-size:11px; min-height:32px; border-radius:8px; }

  /* Pills */
  .pill { display:inline-flex; align-items:center; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-green  { background:var(--success-light); color:var(--success); }
  .pill-amber  { background:var(--warning-light); color:var(--warning); }
  .pill-gray   { background:var(--bg-2); color:var(--text-2); }
  .pill-violet { background:#EDE9FE; color:#6D28D9; }
  .pill-blue   { background:#DBEAFE; color:#1D4ED8; }

  /* Plan grant form */
  .grant-grid { display:grid; grid-template-columns:1fr 1fr 1fr 2fr auto; gap:12px; align-items:end; }
  .input-group { display:flex; flex-direction:column; gap:6px; }
  .input-group label { font-size:11px; font-weight:700; letter-spacing:.5px; color:var(--text-3); }
  .input-group input,
  .input-group select { padding:11px 14px; border-radius:11px; border:1px solid var(--border); background:#fff; font-size:13px; font-family:inherit; color:var(--text); }
  .input-group input:focus,
  .input-group select:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }
  .input-group small { font-size:10px; color:var(--text-3); }

  /* Empty */
  .empty { text-align:center; padding:32px 24px; color:var(--text-3); font-size:14px; }

  /* Avatar */
  .av-img,.av-init { width:44px; height:44px; border-radius:50%; flex-shrink:0; object-fit:cover; display:inline-flex; align-items:center; justify-content:center; font-family:'Poppins',sans-serif; font-weight:800; color:#fff; font-size:16px; }

  @media (max-width:1000px) {
    .grid-2 { grid-template-columns:1fr; }
    .grant-grid { grid-template-columns:1fr 1fr; }
  }
  @media (max-width:640px) {
    .metric-grid { grid-template-columns:repeat(2,1fr); }
    .grant-grid { grid-template-columns:1fr; }
    .page-head { flex-direction:column; }
  }
</style>
@endpush

@section('content')
@php
  $planPillMap = ['free' => 'pill-gray', 'starter' => 'pill-blue', 'pro' => 'pill-violet', 'enterprise' => 'pill-amber'];
  $statusPillMap = ['active' => 'pill-green', 'inactive' => 'pill-gray', 'suspended' => 'pill-amber'];
  $planClass   = $planPillMap[$school->plan]     ?? 'pill-gray';
  $statusClass = $statusPillMap[$school->status] ?? 'pill-gray';
@endphp

{{-- Breadcrumb --}}
<div class="breadcrumb">
  <a href="{{ route('super.schools') }}">Schools</a>
  <span class="sep">/</span>
  <span>{{ $school->name }}</span>
</div>

{{-- Page head --}}
<div class="page-head">
  <div>
    <div class="title">{{ $school->name }}</div>
    <div class="sub">
      <span class="pill pill-gray" style="font-family:monospace;font-weight:800">{{ $school->code }}</span>
      <span class="pill {{ $planClass }}" style="text-transform:capitalize">{{ $school->plan }} plan</span>
      <span class="pill {{ $statusClass }}" style="text-transform:capitalize">{{ $school->status }}</span>
    </div>
  </div>
  <div style="display:flex;gap:8px;flex-shrink:0">
    <a class="btn btn-ghost" href="{{ route('super.school.edit', $school) }}">Edit</a>
    <form method="POST" action="{{ route('super.school.toggle', $school) }}">
      @csrf
      <button class="btn {{ $school->status === 'active' ? 'btn-danger' : 'btn-primary' }}" type="submit">
        {{ $school->status === 'active' ? 'Deactivate' : 'Activate' }}
      </button>
    </form>
  </div>
</div>

{{-- KPI metric cards --}}
<div class="metric-grid">
  <div class="metric-card">
    <div class="mc-icon i-violet">🎒</div>
    <div class="mc-value">{{ $stats['students'] }}</div>
    <div class="mc-label">Students</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-amber">🧑‍🏫</div>
    <div class="mc-value">{{ $stats['teachers'] }}</div>
    <div class="mc-label">Teachers</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-green">👨‍👩‍👧</div>
    <div class="mc-value">{{ $stats['parents'] }}</div>
    <div class="mc-label">Parents</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-rose">🏛️</div>
    <div class="mc-value">{{ $stats['classes'] }}</div>
    <div class="mc-label">Classes</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-blue">📘</div>
    <div class="mc-value">{{ $stats['subjects'] }}</div>
    <div class="mc-label">Subjects</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon {{ $stats['attendance_percent'] >= 75 ? 'i-green' : 'i-rose' }}">✅</div>
    <div class="mc-value" style="color:{{ $stats['attendance_percent'] >= 75 ? 'var(--success)' : 'var(--danger)' }}">{{ $stats['attendance_percent'] }}%</div>
    <div class="mc-label">Attendance</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-teal">🎯</div>
    <div class="mc-value">{{ $stats['avg_quiz_percent'] }}%</div>
    <div class="mc-label">Avg Quiz Score</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-amber">💰</div>
    <div class="mc-value" style="font-size:20px">₹{{ number_format($stats['mrr']) }}</div>
    <div class="mc-label">MRR Contribution</div>
  </div>
</div>

{{-- Contact + Billing cards --}}
<div class="grid-2">
  <div class="card-pad">
    <div class="card-label">CONTACT</div>
    <div class="detail-row">
      <div><b>Email:</b> {{ $school->email ?? '—' }}</div>
      <div><b>Phone:</b> {{ $school->phone ?? '—' }}</div>
      <div><b>Address:</b> {{ $school->address ?? '—' }}</div>
      <div><b>Location:</b> {{ $school->city ?? '—' }}{{ $school->state ? ', '.$school->state : '' }}, {{ $school->country }}</div>
    </div>
  </div>
  <div class="card-pad">
    <div class="card-label">BILLING</div>
    <div class="detail-row">
      <div><b>Plan:</b> {{ ucfirst($school->plan) }} ({{ $stats['mrr'] === 0 ? 'Free' : '₹'.number_format($stats['mrr']).'/mo' }})</div>
      <div><b>Expires:</b> {{ $school->plan_expires_at?->format('M j, Y') ?? '—' }}</div>
      <div><b>Status:</b> {{ ucfirst($school->status) }}</div>
      <div><b>Member Since:</b> {{ $school->created_at->format('M j, Y') }}</div>
    </div>
  </div>
</div>

{{-- School Admins --}}
<div class="section">
  <div class="section-head">
    <h2>School Admins</h2>
  </div>
  @if($admins->isEmpty())
    <div class="card-pad">
      <div class="empty">No admins assigned to this school.</div>
    </div>
  @else
    @php
      $palette = [
        ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
        ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
        ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
      ];
    @endphp
    <div class="sx-grid4">
      @foreach($admins as $i => $a)
        @php
          [$soft,$mid,$light] = $palette[$i % count($palette)];
          $aStatus = $a->status === 'active' ? 'pill-green' : 'pill-gray';
        @endphp
        <div class="ccard"
             style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
          <span class="accent"></span>
          <div class="ctop">
            @if($a->avatar)
              <img class="av-img" src="{{ $a->avatar }}" alt="{{ $a->name }}">
            @else
              <div class="av-init" style="background:{{ $light }};">{{ strtoupper(mb_substr($a->name, 0, 1)) }}</div>
            @endif
            <span class="cbadge {{ $aStatus }}" style="text-transform:capitalize">{{ $a->status }}</span>
          </div>
          <div class="ctitle">{{ $a->name }}</div>
          <div class="cmeta">
            @if($a->email)<span>✉️ {{ $a->email }}</span>@endif
            @if($a->phone)<span>📞 {{ $a->phone }}</span>@endif
            @if(!$a->email && !$a->phone)<span>—</span>@endif
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>

{{-- Manual Plan Grant --}}
<div class="section">
  <div class="section-head"><h2>Manual Plan Grant</h2></div>
  <div class="card-pad">
    <p style="font-size:13px;color:var(--text-2);margin-bottom:18px">Use this for offline payments (wire transfer / cheque) or to comp a plan.</p>
    <form method="POST" action="{{ route('super.billing.grant', $school) }}" class="grant-grid">
      @csrf
      <div class="input-group">
        <label>PLAN</label>
        <select name="plan" required>
          @foreach(\App\Services\SuperAdminService::PLAN_PRICING as $p => $price)
            <option value="{{ $p }}" {{ $school->plan === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
          @endforeach
        </select>
      </div>
      <div class="input-group">
        <label>DAYS</label>
        <input type="number" name="days" value="30" min="1" max="730" required/>
      </div>
      <div class="input-group">
        <label>AMOUNT (₹ paise)</label>
        <input type="number" name="amount_paise" min="0" step="100" value="0" required/>
        <small>paise; ₹1 = 100</small>
      </div>
      <div class="input-group">
        <label>NOTE</label>
        <input type="text" name="note" maxlength="255" placeholder="Reason / reference"/>
      </div>
      <button class="btn btn-primary" type="submit" style="align-self:flex-end">Grant</button>
    </form>
  </div>
</div>
@endsection
