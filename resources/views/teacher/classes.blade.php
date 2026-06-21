@extends('layouts.teacher')
@section('title', 'My Classes')

@push('head')
<style>
  /* ── Page head ── */
  .page-head { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 22px; gap: 16px; flex-wrap: wrap; }
  .page-head .title { font-family: 'Poppins', sans-serif; font-size: 27px; font-weight: 800; letter-spacing: -.02em; }
  .page-head .sub { font-size: 13px; color: var(--text-2); margin-top: 5px; }

  /* ── Hero banner ── */
  .hero-card { background: linear-gradient(135deg, #1A0A0C 0%, #2A0E13 50%, #3D1520 100%); color: #fff;
    border-radius: 22px; padding: 26px; position: relative; overflow: hidden;
    box-shadow: 0 24px 60px rgba(42,14,19,.24), 0 6px 16px rgba(42,14,19,.12); margin-bottom: 22px;
    display: flex; align-items: center; gap: 20px; }
  .hero-card::before { content: ""; position: absolute; inset: 0; background: radial-gradient(80% 70% at 100% 0%, rgba(196,149,96,.4), transparent 55%); }
  .hero-card::after  { content: ""; position: absolute; right: -40px; bottom: -60px; width: 240px; height: 240px; border-radius: 50%; background: radial-gradient(circle, rgba(196,149,96,.18), transparent 70%); }
  .hero-card > * { position: relative; z-index: 1; }

  /* ── Section head ── */
  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 14px; }
  .section-head h2 { font-size: 18px; font-weight: 800; letter-spacing: -.01em; }

  /* ── Segmented control ── */
  .seg { display: inline-flex; background: var(--bg-2); border-radius: 12px; padding: 5px; }
  .seg button { border: none; background: transparent; padding: 9px 18px; border-radius: 9px; font-size: 13px; font-weight: 700; color: var(--text-2); font-family: inherit; cursor: pointer; }
  .seg button.active { background: #fff; color: var(--text); box-shadow: var(--shadow-sm); }

  /* ── Btn ── */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; }
  .btn-brand  { background: linear-gradient(135deg, #52202E, #2A0E13); color: #C49560; box-shadow: 0 6px 16px rgba(42,14,19,.25); }
  .btn-ghost  { background: var(--bg-2); color: var(--text); }
  .btn-sm     { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }

  /* ── Class card ── */
  .t-class-card { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; padding: 20px;
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); margin-bottom: 14px; }
  .sc-icon { display: flex; align-items: center; justify-content: center; border-radius: 15px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.5), 0 4px 12px rgba(42,14,19,.08); }
  .i-blue { background: linear-gradient(135deg, #DBEAFE, #BFDBFE); color: #1D4ED8; }

  /* ── Empty state ── */
  .t-empty { text-align: center; padding: 30px 20px; background: linear-gradient(160deg,#fff,var(--bg-2));
    border: 1px dashed var(--border); border-radius: 18px; font-size: 13px; color: var(--text-3); }

  /* ── Class card extras ── */
  .ccard .cl-meta { display: flex; flex-direction: column; align-items: flex-start; gap: 5px; }
  .cl-actions { display: flex; gap: 8px; margin-top: 14px; flex-wrap: wrap; }
</style>
@endpush

@section('content')
@php $count = $classes->count(); @endphp

{{-- ── Page heading ── --}}
<div class="page-head">
  <div>
    <div class="title">My Classes</div>
    <div class="sub">{{ $count }} class{{ $count === 1 ? '' : 'es' }}</div>
  </div>
</div>

{{-- ── Hero banner ── --}}
<div class="hero-card">
  <div style="font-size:54px;">🏫</div>
  <div style="flex:1;">
    <div style="font-family:'Poppins',sans-serif;font-size:22px;font-weight:800;">Manage your classes with ease</div>
    <div style="opacity:.8;margin-top:6px;">View class details, track attendance and engage better with your students.</div>
  </div>
  <div style="font-size:60px;">📚</div>
</div>

{{-- ── Section head ── --}}
<div class="section-head">
  <h2>Your Classes</h2>
</div>

@if($classes->isEmpty())
  <div class="t-empty">No classes assigned yet. Contact your admin to be assigned a class.</div>
@else
  @php $palette = [['#EDE9FE','#7C3AED','#A78BFA'],['#DCFCE7','#15803D','#4ADE80'],['#FEF3C7','#B45309','#FBBF24'],['#FCE7F3','#BE185D','#F472B6'],['#DBEAFE','#1D4ED8','#60A5FA'],['#CCFBF1','#0F766E','#2DD4BF']]; @endphp
  <div class="sx-grid4">
    @foreach($classes as $i => $c)
      @php [$soft,$mid,$light] = $palette[$i % count($palette)]; @endphp
      <div class="ccard" style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">🏫</div>
          <span class="cbadge" style="background:{{ $soft }};color:{{ $mid }};">{{ $c->students_count }} {{ $c->students_count === 1 ? 'student' : 'students' }}</span>
        </div>
        <div class="ctitle">{{ $c->label }}</div>
        <div class="cmeta cl-meta">
          <span>📅 A.Y {{ $c->academic_year ?? date('Y').'-'.(date('Y')+1) }}</span>
          <span>👤 {{ $c->classTeacher?->name ?? auth()->user()->name }}</span>
        </div>
        <div class="cl-actions">
          <a class="btn btn-brand btn-sm" href="{{ route('teacher.class', $c) }}">📊 Overview</a>
          <a class="btn btn-ghost btn-sm" href="{{ route('teacher.attendance', $c) }}">👥 Attendance</a>
        </div>
      </div>
    @endforeach
  </div>
@endif
@endsection
