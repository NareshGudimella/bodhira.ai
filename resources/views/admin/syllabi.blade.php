@extends('layouts.admin')
@section('title', 'Syllabus')

@section('content')

@php $total = $syllabi->count(); $subscribed = count($optedIds); @endphp

{{-- ── Premium hero ── --}}
<div class="sx-hero">
  <div class="hl">
    <div class="hicon">📗</div>
    <div>
      <div class="eyebrow">Admin</div>
      <div class="h1">Syllabus</div>
      <div class="hsub">Subscribe to platform-maintained syllabi · subject structure.</div>
      <div class="hchips">
        <span class="hchip">📚 {{ $total }} {{ $total === 1 ? 'syllabus' : 'syllabi' }}</span>
        <span class="hchip">✅ {{ $subscribed }} subscribed</span>
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">📘</span><span class="a2">📗</span><span class="a3">📙</span></div>
</div>

@if($syllabi->isEmpty())
  <div class="empty-state">
    <div style="font-size:54px">📗</div>
    <div style="font-weight:800;font-size:16px;margin-top:12px">No platform syllabi available yet</div>
    <div style="font-size:13px;color:var(--text-2);margin-top:6px">Your super admin needs to publish syllabi first.</div>
  </div>
@else
  @php $palette=[['#EDE9FE','#7C3AED','#A78BFA'],['#DCFCE7','#15803D','#4ADE80'],['#FEF3C7','#B45309','#FBBF24'],['#FCE7F3','#BE185D','#F472B6'],['#DBEAFE','#1D4ED8','#60A5FA'],['#CCFBF1','#0F766E','#2DD4BF']]; @endphp
  <div class="sx-grid4">
  @foreach($syllabi as $s)
    @php
      [$soft,$mid,$light] = $palette[$loop->index % count($palette)];
      $isOpted   = in_array($s->id, $optedIds);
      $chapCount = $s->subjects()->whereNull('school_id')->count();
    @endphp
    <div class="ccard" style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
      <span class="accent"></span>
      <div class="ctop">
        <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">📗</div>
        <span class="cbadge" style="background:{{ $isOpted ? '#DCFCE7' : $soft }};color:{{ $isOpted ? '#15803D' : $mid }};">{{ $isOpted ? 'Subscribed' : 'Not subscribed' }}</span>
      </div>
      <div class="ctitle">{{ $s->name }}</div>
      <div class="cmeta" style="flex-wrap:wrap">
        <span>📚 {{ $chapCount }} {{ $chapCount === 1 ? 'subject' : 'subjects' }}</span>
        <span>🏷 {{ $s->board ?? $s->board_label ?? 'Board' }}</span>
        <span>🎓 Grade {{ $s->grade }}</span>
      </div>
      @if($s->description)
        <div class="cmeta" style="margin-top:6px"><span>{{ \Illuminate\Support\Str::limit($s->description, 60) }}</span></div>
      @endif
      <form method="POST" action="{{ route('admin.syllabus.toggle', $s) }}" style="margin-top:12px">
        @csrf
        @if($isOpted)
          <button class="btn btn-ghost btn-sm" type="submit">Unsubscribe</button>
        @else
          <button class="btn btn-brand btn-sm" type="submit">Subscribe</button>
        @endif
      </form>
    </div>
  @endforeach
  </div>
@endif

<div class="info-banner">
  <span style="font-size:20px">💡</span>
  <div>
    <div style="font-weight:800;font-size:14px">How it works</div>
    <div style="font-size:13px;color:var(--text-2);margin-top:3px">
      Subjects in platform syllabi are read-only for your school — the super admin owns them.
      Your students will see both your school's own subjects and platform subjects in their dashboard.
    </div>
  </div>
</div>

@endsection

@push('head')
<style>
  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --brand-lift:#52202E; --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --success:#1A7A48; --success-light:#EDFAF4; --warning:#C47A20; --warning-light:#FFF8ED;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
    --shadow-md:0 6px 18px rgba(42,14,19,.10),0 2px 5px rgba(42,14,19,.05);
  }
  .tw-main main { background:var(--page-bg); max-width:none; }

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  .chapter-row {
    display:flex; align-items:center; justify-content:space-between;
    background:var(--card); border:1px solid var(--border-2); border-radius:18px;
    padding:18px 22px; margin-bottom:14px;
    box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55);
    transition:.18s; gap:16px; flex-wrap:wrap;
  }
  .chapter-row:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); border-color:var(--primary); }

  .row-icon {
    width:54px; height:54px; border-radius:14px; display:flex; align-items:center; justify-content:center;
    font-size:20px; font-weight:800; flex-shrink:0;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.5);
  }
  .i-violet { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-amber  { background:linear-gradient(135deg,#FEF3C7,#FDE68A); color:#B45309; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }
  .i-rose   { background:linear-gradient(135deg,#FFE4E6,#FECDD3); color:#BE123C; }

  .pill         { display:inline-flex; align-items:center; gap:5px; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-green   { background:var(--success-light); color:var(--success); }
  .pill-amber   { background:var(--warning-light); color:var(--warning); }
  .pill-gray    { background:var(--bg-2); color:var(--text-2); }

  .btn        { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-brand  { background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); box-shadow:0 6px 16px rgba(42,14,19,.25); }
  .btn-ghost  { background:var(--bg-2); color:var(--text); }
  .btn-sm     { padding:8px 14px; font-size:12px; min-height:36px; border-radius:9px; }

  .info-banner {
    display:flex; align-items:flex-start; gap:14px; margin-top:24px;
    padding:18px 22px; border-radius:16px;
    background:linear-gradient(135deg,#FFF8ED,var(--primary-light));
    border:1px solid var(--border);
  }

  .empty-state { text-align:center; padding:60px 20px; background:linear-gradient(160deg,#fff,var(--bg-2)); border:1px dashed var(--border); border-radius:18px; }

  .flex        { display:flex; }
  .items-center{ align-items:center; }
  .gap         { gap:12px; }
</style>
@endpush
