@extends('layouts.teacher')
@section('title', 'Assignments')

@push('head')
<style>
  /* ── Page head ── */
  .page-head { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 22px; gap: 16px; flex-wrap: wrap; }
  .page-head .title { font-family: 'Poppins', sans-serif; font-size: 27px; font-weight: 800; letter-spacing: -.02em; }
  .page-head .sub { font-size: 13px; color: var(--text-2); margin-top: 5px; }

  /* ── Assignment card meta ── */
  .as-meta { display: flex; flex-wrap: wrap; gap: 6px 10px; }
  .as-meta span { font-size: 11.5px; color: var(--text-2); display: inline-flex; align-items: center; gap: 4px; }
  .as-sub { margin-top: 10px; }

  /* ── Pills ── */
  .pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; }
  .pill-green { background: var(--success-light); color: var(--success); }
  .pill-amber { background: var(--warning-light); color: var(--warning); }
  .pill-gray  { background: var(--bg-2); color: var(--text-2); }

  /* ── Btn ── */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; }
  .btn-brand { background: linear-gradient(135deg, #52202E, #2A0E13); color: #C49560; box-shadow: 0 6px 16px rgba(42,14,19,.25); }

  /* ── Empty state ── */
  .t-empty { text-align: center; padding: 50px 20px; background: linear-gradient(160deg,#fff,var(--bg-2));
    border: 1px dashed var(--border); border-radius: 18px; }
  .t-empty .e { font-size: 54px; margin-bottom: 12px; }
  .t-empty .t { font-size: 16px; font-weight: 800; }
  .t-empty .s { font-size: 13px; color: var(--text-2); margin-top: 6px; }
</style>
@endpush

@section('content')
@php
  $total = $assignments->count();
  $palette = [
    ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
    ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
  ];
@endphp

{{-- ── Premium hero ── --}}
<div class="sx-hero">
  <div class="hl">
    <div class="hicon">📋</div>
    <div>
      <div class="eyebrow">Teacher</div>
      <div class="h1">Assignments</div>
      <div class="hsub">Create and manage assignments — track submissions and keep your class on track.</div>
      <div class="hchips">
        <span class="hchip">📋 {{ $total }} {{ $total === 1 ? 'assignment' : 'assignments' }}</span>
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">📄</span><span class="a2">✅</span><span class="a3">📬</span></div>
</div>

<div style="display:flex;justify-content:flex-end;margin-bottom:18px;">
  <a class="btn btn-brand" href="{{ route('teacher.assignment.create') }}">+ New Assignment</a>
</div>

@if($assignments->isEmpty())
  <div class="t-empty">
    <div class="e">📋</div>
    <div class="t">No assignments yet</div>
    <div class="s">Create your first assignment to get started.</div>
  </div>
@else
  <div class="sx-grid4">
    @foreach($assignments as $i => $a)
      @php [$soft,$mid,$light] = $palette[$i % count($palette)]; @endphp
      <a class="ccard" href="{{ route('teacher.assignment', $a) }}"
         style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">📄</div>
          <span class="cbadge" style="background:{{ $soft }};color:{{ $mid }};">{{ $a->subject?->name ?? ($a->klass?->label ?? 'Assignment') }}</span>
        </div>
        <div class="ctitle">{{ $a->title }}</div>
        <div class="cmeta as-meta">
          <span>🏫 {{ $a->klass?->label ?? '—' }}</span>
          <span>📅 Due {{ $a->due_date?->format('M d, Y') ?? '—' }}</span>
          <span>📋 {{ $a->max_marks }} marks</span>
        </div>
        <div class="as-sub">
          <span class="cbadge" style="background:{{ $a->submissions_count > 0 ? '#DCFCE7' : '#FEF3C7' }};color:{{ $a->submissions_count > 0 ? '#15803D' : '#B45309' }};">
            📬 {{ $a->submissions_count }} {{ $a->submissions_count === 1 ? 'submission' : 'submissions' }}
          </span>
        </div>
        <div class="cgo">View submissions →</div>
      </a>
    @endforeach
  </div>
@endif
@endsection
