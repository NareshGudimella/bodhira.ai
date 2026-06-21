@extends('layouts.super')
@section('title', 'Student Enquiries')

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

  /* Filter chips */
  .filter-bar { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px; }
  .filter-chip { padding:9px 16px; border-radius:999px; font-size:13px; font-weight:700; background:var(--card); border:1px solid var(--border-2); color:var(--text-2); text-decoration:none; transition:.15s; }
  .filter-chip.active { background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); border-color:transparent; }
  .filter-chip:hover:not(.active) { border-color:var(--primary); color:var(--primary-dark); }

  /* Table */
  .tbl-wrap { background:var(--card); border:1px solid var(--border-2); border-radius:18px; overflow:hidden; box-shadow:var(--shadow-sm); }
  table { width:100%; border-collapse:collapse; }
  thead th { font-size:11px; letter-spacing:.6px; text-transform:uppercase; color:var(--text-3); font-weight:700; text-align:left; padding:15px 20px; background:var(--bg-2); border-bottom:1px solid var(--border-2); }
  tbody td { padding:14px 20px; font-size:13px; border-bottom:1px solid var(--border-2); vertical-align:top; }
  tbody tr:last-child td { border-bottom:none; }
  tbody tr:hover td { background:var(--bg-2); }

  /* User cell */
  .u-cell { display:flex; align-items:flex-start; gap:12px; }
  .u-ava  { width:38px; height:38px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:800; color:#fff; font-size:13px; flex-shrink:0; background:linear-gradient(135deg,#C42060,#7A1F3D); }

  /* Avatar */
  .av-init { width:44px; height:44px; border-radius:50%; flex-shrink:0; display:inline-flex; align-items:center; justify-content:center; font-family:'Poppins',sans-serif; font-weight:800; color:#fff; font-size:16px; }

  /* Card status select */
  .ccard .status-select { width:100%; margin-top:10px; }

  /* Pills */
  .pill { display:inline-flex; align-items:center; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-green  { background:var(--success-light); color:var(--success); }
  .pill-amber  { background:var(--warning-light); color:var(--warning); }
  .pill-gray   { background:var(--bg-2); color:var(--text-2); }
  .pill-blue   { background:#DBEAFE; color:#1D4ED8; }
  .pill-violet { background:#EDE9FE; color:#6D28D9; }

  /* Status select */
  .status-select { padding:7px 10px; border-radius:9px; border:1.5px solid var(--border); background:#fff; font-size:12px; font-family:inherit; font-weight:700; color:var(--text); cursor:pointer; }
  .status-select:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }
  .status-select.s-new       { border-color:#1D4ED8; color:#1D4ED8; }
  .status-select.s-contacted { border-color:var(--warning); color:var(--warning); }
  .status-select.s-enrolled  { border-color:var(--success); color:var(--success); }
  .status-select.s-closed    { border-color:var(--text-3); color:var(--text-3); }

  /* Empty */
  .empty { text-align:center; padding:48px 24px; color:var(--text-3); font-size:14px; }

  /* Pager */
  .pager { display:flex; justify-content:center; margin-top:20px; gap:8px; }

  @media (max-width:900px) {
    .page-head { flex-direction:column; }
    table thead { display:none; }
    tbody td { display:block; padding:8px 16px; border-bottom:none; }
    tbody tr { display:block; border-bottom:1px solid var(--border-2); padding:10px 0; }
    tbody tr:last-child { border-bottom:none; }
  }
</style>
@endpush

@section('content')
@php
  $statusPill = [
    'new'       => 'pill-blue',
    'contacted' => 'pill-amber',
    'enrolled'  => 'pill-green',
    'closed'    => 'pill-gray',
  ];
  $selectClass = [
    'new'       => 's-new',
    'contacted' => 's-contacted',
    'enrolled'  => 's-enrolled',
    'closed'    => 's-closed',
  ];
  $tabs = ['' => 'All'] + collect(\App\Models\StudentEnquiry::STATUSES)
    ->mapWithKeys(fn ($s) => [$s => ucfirst($s)])->all();
@endphp

<div class="page-head">
  <div>
    <div class="title">Student Enquiries</div>
    <div class="sub">{{ $enquiries->total() }} interested student{{ $enquiries->total() === 1 ? '' : 's' }} from the public registration form</div>
  </div>
</div>

{{-- Status filter chips --}}
<div class="filter-bar">
  @foreach($tabs as $key => $label)
    @php $count = $key === '' ? $enquiries->total() : ($counts[$key] ?? 0); @endphp
    <a href="{{ route('super.enquiries', array_filter(['status' => $key])) }}"
       class="filter-chip {{ (string) $status === (string) $key ? 'active' : '' }}">
      {{ $label }} &middot; {{ $count }}
    </a>
  @endforeach
</div>

@php
  $palette = [
    ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
    ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
  ];
@endphp

@if($enquiries->isEmpty())
  <div class="tbl-wrap">
    <div class="empty">No enquiries yet. Submissions from the public Student Registration form appear here.</div>
  </div>
@else
  <div class="sx-grid4">
    @foreach($enquiries as $i => $e)
      @php
        [$soft,$mid,$light] = $palette[$i % count($palette)];
        $initial   = strtoupper(mb_substr($e->name, 0, 1));
        $pillClass = $statusPill[$e->status]   ?? 'pill-gray';
        $selClass  = $selectClass[$e->status]  ?? '';
      @endphp
      <div class="ccard"
           style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="av-init" style="background:{{ $light }};">{{ $initial }}</div>
          <span class="cbadge {{ $pillClass }}" style="text-transform:capitalize">{{ $e->status }}</span>
        </div>
        <div class="ctitle">{{ $e->name }}</div>
        <div class="cmeta">
          <span>#{{ $e->id }} &middot; {{ $e->created_at->diffForHumans() }}</span>
          @if($e->city)<span>📍 {{ $e->city }}</span>@endif
          @if($e->email)<span>✉️ {{ $e->email }}</span>@endif
          @if($e->phone)<span>📞 {{ $e->phone }}</span>@endif
        </div>
        <div class="cmeta" style="margin-top:6px">
          @if($e->grade)<span class="pill pill-violet">Grade {{ $e->grade }}</span>@endif
          @if($e->board)<span>{{ $e->board }}</span>@endif
          @if($e->school_name)<span>{{ $e->school_name }}</span>@endif
        </div>
        @if($e->message)
          <div class="cmeta" style="margin-top:6px;color:var(--text-2)">
            <span>{{ \Illuminate\Support\Str::limit($e->message, 90) }}</span>
          </div>
        @endif
        <form method="POST" action="{{ route('super.enquiry.status', $e) }}">
          @csrf @method('PATCH')
          <select name="status" class="status-select {{ $selClass }}" onchange="this.form.submit()">
            @foreach(\App\Models\StudentEnquiry::STATUSES as $s)
              <option value="{{ $s }}" {{ $e->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
          </select>
        </form>
      </div>
    @endforeach
  </div>

  @if($enquiries->hasPages())
    <div class="pager">{{ $enquiries->links() }}</div>
  @endif
@endif
@endsection
