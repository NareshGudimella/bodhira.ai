@extends('layouts.admin')
@section('title', 'Classes')

@section('content')

<div class="page-head">
  <div>
    <div class="title">🏫 Classes</div>
    <div class="sub">Create and manage classes &amp; sections.</div>
  </div>
  <a class="btn btn-brand" href="{{ route('admin.class.create') }}">+ Add Class</a>
</div>

<div class="grid grid-3">
  @foreach($classes as $k)
    @php
      $colors = ['i-blue','i-green','i-amber','i-violet','i-rose'];
      $colorClass = $colors[$loop->index % count($colors)];
      $teacherName = $k->classTeacher?->name ?? 'Unassigned';
    @endphp
    <div class="subject-card">
      <div class="sc-head">
        <div class="sc-icon {{ $colorClass }}" style="font-size:30px">🏫</div>
        <div>
          <div class="sc-name">{{ $k->label }}</div>
          <div class="sc-grade">A.Y {{ $k->academic_year ?? '—' }}</div>
        </div>
      </div>
      <div class="sc-stats">
        <span class="sc-stat">👥 {{ $k->students_count }} {{ $k->students_count === 1 ? 'Student' : 'Students' }}</span>
        <span class="sc-stat">👤 {{ $teacherName }}</span>
      </div>
      <a class="btn btn-outline btn-sm btn-block mt" href="{{ route('admin.class', $k) }}">Manage →</a>
    </div>
  @endforeach

  {{-- Add new class card --}}
  <a class="subject-card add-card" href="{{ route('admin.class.create') }}">
    <div style="font-size:40px">➕</div>
    <div style="font-weight:800;margin-top:8px">Add New Class</div>
    <div style="font-size:12px;color:var(--text-3)">Create a class or section</div>
  </a>
</div>

@endsection

@push('head')
<style>
  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --brand-lift:#52202E; --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
    --shadow-md:0 6px 18px rgba(42,14,19,.10),0 2px 5px rgba(42,14,19,.05);
  }
  .tw-main main { background:var(--page-bg); max-width:none; }

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  .grid      { display:grid; gap:16px; }
  .grid-3    { grid-template-columns:repeat(3,1fr); gap:20px; }

  .subject-card { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:18px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); transition:.2s; }
  .subject-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-md); border-color:var(--primary); }
  .sc-head  { display:flex; align-items:center; gap:13px; }
  .sc-icon  { width:54px; height:54px; border-radius:15px; display:flex; align-items:center; justify-content:center; font-size:27px; box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 4px 12px rgba(42,14,19,.08); flex-shrink:0; }
  .sc-name  { font-size:16px; font-weight:800; }
  .sc-grade { font-size:11px; color:var(--text-3); font-weight:700; letter-spacing:.4px; }
  .sc-stats { display:flex; gap:18px; margin-top:14px; border-top:1px solid var(--border-2); padding-top:12px; }
  .sc-stat  { font-size:12px; color:var(--text-2); font-weight:600; }

  .add-card { border-style:dashed; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; min-height:180px; text-decoration:none; color:var(--text); }
  .add-card:hover { border-color:var(--primary); background:var(--primary-light); }

  .i-violet { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-amber  { background:linear-gradient(135deg,#FEF3C7,#FDE68A); color:#B45309; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }
  .i-rose   { background:linear-gradient(135deg,#FFE4E6,#FECDD3); color:#BE123C; }

  .btn       { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; font-family:inherit; transition:.15s; text-decoration:none; position:relative; overflow:hidden; }
  .btn-brand  { background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); box-shadow:0 6px 16px rgba(42,14,19,.25); }
  .btn-outline{ background:#fff; color:var(--brand); border:1.5px solid var(--primary); }
  .btn-outline:hover { background:var(--primary-light); }
  .btn-sm    { padding:8px 14px; font-size:12px; min-height:36px; border-radius:9px; }
  .btn-block { width:100%; }
  .mt        { margin-top:16px; }

  @media (max-width:1100px) { .grid-3 { grid-template-columns:repeat(2,1fr); } }
  @media (max-width:760px)  { .grid-3 { grid-template-columns:1fr; } }
</style>
@endpush
