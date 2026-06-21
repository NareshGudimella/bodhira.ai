@extends('layouts.super')
@section('title', 'Schools')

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

  /* Filter card */
  .filter-card { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:18px; box-shadow:var(--shadow-sm); margin-bottom:20px; display:grid; grid-template-columns:1fr 160px 160px 110px; gap:12px; align-items:end; }
  .input-group { display:flex; flex-direction:column; gap:6px; }
  .input-group label { font-size:11px; font-weight:700; letter-spacing:.5px; color:var(--text-3); }
  .input-group input,
  .input-group select { padding:11px 14px; border-radius:11px; border:1px solid var(--border); background:#fff; font-size:13px; font-family:inherit; color:var(--text); }
  .input-group input:focus,
  .input-group select:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }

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
  tbody td { padding:14px 20px; font-size:13px; border-bottom:1px solid var(--border-2); }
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

  /* Pagination */
  .pager { display:flex; justify-content:center; margin-top:20px; gap:8px; }

  @media (max-width:900px) {
    .filter-card { grid-template-columns:1fr 1fr; }
  }
  @media (max-width:640px) {
    .filter-card { grid-template-columns:1fr; }
    .page-head { flex-direction:column; }
  }
</style>
@endpush

@section('content')
@php
  $planPillMap = [
    'free'       => 'pill-gray',
    'starter'    => 'pill-blue',
    'pro'        => 'pill-violet',
    'enterprise' => 'pill-amber',
  ];
  $statusPillMap = [
    'active'    => 'pill-green',
    'inactive'  => 'pill-gray',
    'suspended' => 'pill-danger',
  ];
@endphp

<div class="page-head">
  <div>
    <div class="title">🏫 Schools</div>
    <div class="sub">{{ $schools->total() }} total · page {{ $schools->currentPage() }} of {{ $schools->lastPage() }}</div>
  </div>
  <a class="btn btn-brand" href="{{ route('super.school.create') }}">+ Add School</a>
</div>

<form method="GET" action="{{ route('super.schools') }}" class="filter-card">
  <div class="input-group">
    <label>SEARCH</label>
    <input type="text" name="q" value="{{ $q }}" placeholder="Name, code, or email…">
  </div>
  <div class="input-group">
    <label>STATUS</label>
    <select name="status" onchange="this.form.submit()">
      <option value="">All statuses</option>
      <option value="active"    {{ $status === 'active'    ? 'selected' : '' }}>Active</option>
      <option value="inactive"  {{ $status === 'inactive'  ? 'selected' : '' }}>Inactive</option>
      <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Suspended</option>
    </select>
  </div>
  <div class="input-group">
    <label>PLAN</label>
    <select name="plan" onchange="this.form.submit()">
      <option value="">All plans</option>
      @foreach(['free','starter','pro','enterprise'] as $p)
        <option value="{{ $p }}" {{ $plan === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
      @endforeach
    </select>
  </div>
  <button class="btn btn-brand" type="submit">Filter</button>
</form>

@php
  $palette = [
    ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
    ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
  ];
@endphp

@if($schools->isEmpty())
  <div class="tbl-wrap">
    <div class="empty">🏫 No schools match your filters.</div>
  </div>
@else
  <div class="sx-grid4">
    @foreach($schools as $i => $s)
      @php
        [$soft,$mid,$light] = $palette[$i % count($palette)];
        $statusClass = $statusPillMap[$s->status] ?? 'pill-gray';
        $location    = trim(implode(', ', array_filter([$s->city, $s->state]))) ?: '—';
      @endphp
      <a class="ccard" href="{{ route('super.school', $s) }}"
         style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">🏫</div>
          <span class="cbadge {{ $statusClass }}" style="text-transform:capitalize">{{ $s->status }}</span>
        </div>
        <div class="ctitle">{{ $s->name }}</div>
        <div class="cmeta">
          <span style="font-family:monospace;font-weight:700">{{ $s->code }}</span>
          <span style="text-transform:capitalize">{{ $s->plan }} plan</span>
          <span>📍 {{ $location }}</span>
        </div>
        <div class="cmeta" style="margin-top:6px">
          <span>👥 {{ $s->users_count }} users</span>
          <span>🏛️ {{ $s->classes_count }} classes</span>
        </div>
        <div class="cgo">Open school →</div>
      </a>
    @endforeach
  </div>

  @if($schools->hasPages())
    <div class="pager">{{ $schools->links() }}</div>
  @endif
@endif
@endsection
