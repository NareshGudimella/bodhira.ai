@extends('layouts.super')
@section('title', 'Platform Syllabi')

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

  /* Subject-card grid */
  .sc-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:18px; }

  .subject-card { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:20px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); transition:.2s; text-decoration:none; color:var(--text); display:flex; flex-direction:column; gap:0; }
  .subject-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-md); border-color:var(--primary); }

  .sc-head { display:flex; align-items:center; gap:13px; margin-bottom:14px; }
  .sc-icon  { width:54px; height:54px; border-radius:15px; display:flex; align-items:center; justify-content:center; font-size:15px; font-weight:800; font-family:'Poppins',sans-serif; box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 4px 12px rgba(42,14,19,.08); flex-shrink:0; background:linear-gradient(135deg,#FDF4E8,#F0E0C8); color:var(--brand); letter-spacing:-.5px; }
  .sc-name  { font-size:16px; font-weight:800; }
  .sc-grade { font-size:11px; color:var(--text-3); font-weight:700; letter-spacing:.4px; margin-top:2px; }

  .sc-pills { display:flex; gap:8px; flex-wrap:wrap; border-top:1px solid var(--border-2); padding-top:12px; margin-top:auto; }

  .i-violet { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-amber  { background:linear-gradient(135deg,#FEF3C7,#FDE68A); color:#B45309; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }
  .i-rose   { background:linear-gradient(135deg,#FFE4E6,#FECDD3); color:#BE123C; }

  /* Pills */
  .pill { display:inline-flex; align-items:center; gap:5px; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-green  { background:var(--success-light); color:var(--success); }
  .pill-amber  { background:var(--warning-light); color:var(--warning); }
  .pill-gray   { background:var(--bg-2); color:var(--text-2); }
  .pill-danger { background:var(--danger-light); color:var(--danger); }
  .pill-violet { background:#EDE9FE; color:#6D28D9; }
  .pill-blue   { background:#DBEAFE; color:#1D4ED8; }

  /* Buttons */
  .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; min-height:42px; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-brand  { background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); box-shadow:0 6px 16px rgba(42,14,19,.25); }
  .btn-brand:hover { filter:brightness(1.1); }

  /* Empty */
  .empty-state { text-align:center; padding:60px 20px; background:linear-gradient(160deg,#fff,var(--bg-2)); border:1px dashed var(--border); border-radius:18px; }

  /* Banner */
  .banner { display:flex; align-items:flex-start; gap:18px; padding:20px 24px; border-radius:18px; background:linear-gradient(135deg,#FFF8ED,var(--primary-light)); border:1px solid var(--border); margin-top:24px; }
  .banner .be { font-size:30px; flex-shrink:0; }
  .banner .bt { font-size:15px; font-weight:800; }
  .banner .bs { font-size:13px; color:var(--text-2); margin-top:3px; line-height:1.5; }

  @media (max-width:640px) {
    .sc-grid { grid-template-columns:1fr; }
    .page-head { flex-direction:column; }
  }
</style>
@endpush

@section('content')
@php
  $iconCycles = ['i-blue','i-green','i-amber','i-rose','i-violet'];
@endphp

<div class="page-head">
  <div>
    <div class="title">📗 Platform Syllabi</div>
    <div class="sub">The catalogue spine — schools can opt in; individual students subscribe directly. {{ $syllabi->count() }} {{ $syllabi->count() === 1 ? 'syllabus' : 'syllabi' }} published.</div>
  </div>
  <a class="btn btn-brand" href="{{ route('super.syllabus.create') }}">+ New Syllabus</a>
</div>

@if($syllabi->isEmpty())
  <div class="empty-state">
    <div style="font-size:54px">📗</div>
    <div style="font-weight:800;font-size:16px;margin-top:12px">No syllabi yet</div>
    <div style="font-size:13px;color:var(--text-2);margin-top:6px">Create the first one — schools and students will subscribe to it.</div>
    <a class="btn btn-brand" href="{{ route('super.syllabus.create') }}" style="margin-top:18px;display:inline-flex;">+ Create First Syllabus</a>
  </div>
@else
  <div class="sc-grid">
    @foreach($syllabi as $s)
      @php
        $colorClass = $iconCycles[$loop->index % count($iconCycles)];
        $boardAbbr  = mb_strtoupper(mb_substr($s->board, 0, 4));
      @endphp
      <a class="subject-card" href="{{ route('super.syllabus.show', $s) }}">
        <div class="sc-head">
          <div class="sc-icon {{ $colorClass }}">{{ $boardAbbr }}</div>
          <div>
            <div class="sc-name">{{ $s->name }}</div>
            <div class="sc-grade">{{ $s->board_label }} &middot; GRADE {{ $s->grade }}</div>
          </div>
        </div>
        <div class="sc-pills">
          <span class="pill pill-gray">{{ $s->subjects_count }} {{ $s->subjects_count === 1 ? 'subject' : 'subjects' }}</span>
          <span class="pill pill-violet">{{ $s->schools_count }} {{ $s->schools_count === 1 ? 'school' : 'schools' }}</span>
          @if(! $s->is_active)
            <span class="pill pill-danger">Inactive</span>
          @else
            <span class="pill pill-green">Active</span>
          @endif
        </div>
      </a>
    @endforeach
  </div>
@endif

<div class="banner">
  <span class="be">💡</span>
  <div>
    <div class="bt">How it works</div>
    <div class="bs">Each syllabus is a board + grade pair (e.g. CBSE Grade 9). Add subjects and chapters inside. Schools subscribe to offer them to their students; individual subscribers access them directly through their plan.</div>
  </div>
</div>
@endsection
