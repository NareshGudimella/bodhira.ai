@extends('layouts.teacher')
@section('title', $assignment->title)

@push('head')
<style>
  /* ── Page head ── */
  .page-head { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 22px; gap: 16px; flex-wrap: wrap; }
  .page-head .title { font-family: 'Poppins', sans-serif; font-size: 27px; font-weight: 800; letter-spacing: -.02em; }
  .page-head .sub { font-size: 13px; color: var(--text-2); margin-top: 5px; }

  /* ── Breadcrumbs ── */
  .breadcrumbs { font-size: 12px; color: var(--text-2); margin-bottom: 12px; font-weight: 600; }
  .breadcrumbs a { color: var(--primary-dark); }
  .breadcrumbs .sep { margin: 0 8px; color: var(--text-3); }

  /* ── Metric grid ── */
  .metric-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 22px; }
  .metric-card { position: relative; display: flex; flex-direction: column; gap: 8px; padding: 18px; border-radius: 18px;
    background: var(--card); border: 1px solid var(--border-2); box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55);
    transition: .18s; }
  .metric-card:hover { transform: translateY(-3px); border-color: var(--primary); box-shadow: var(--shadow-md); }
  .mc-icon { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
    font-size: 23px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5), 0 4px 12px rgba(42,14,19,.08); }
  .mc-label { font-size: 12px; font-weight: 600; color: var(--text-3); letter-spacing: .3px; }
  .mc-value { font-family: 'Poppins', sans-serif; font-size: 30px; font-weight: 900; letter-spacing: -.02em; }
  .mc-note  { font-size: 12px; color: var(--text-2); font-weight: 600; }
  .i-rose   { background: linear-gradient(135deg, #FFE4E6, #FECDD3); color: #BE123C; }
  .i-violet { background: linear-gradient(135deg, #EDE9FE, #DDD6FE); color: #6D28D9; }
  .i-amber  { background: linear-gradient(135deg, #FEF3C7, #FDE68A); color: #B45309; }
  .i-green  { background: linear-gradient(135deg, #DCFCE7, #BBF7D0); color: #15803D; }

  /* ── Section head ── */
  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 14px; }
  .section-head h2 { font-size: 18px; font-weight: 800; letter-spacing: -.01em; }

  /* ── Banner ── */
  .t-banner { display: flex; align-items: center; gap: 18px; padding: 20px 24px; border-radius: 18px;
    background: linear-gradient(135deg, #FFF8ED, var(--primary-light)); border: 1px solid var(--border); margin-bottom: 22px; }
  .t-banner .be { font-size: 40px; }
  .t-banner .bt { font-size: 16px; font-weight: 800; }
  .t-banner .bs { font-size: 13px; color: var(--text-2); margin-top: 3px; }

  /* ── Table wrap ── */
  .tbl-wrap { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; overflow: hidden; box-shadow: var(--shadow-sm); }
  .tbl-wrap table { width: 100%; border-collapse: collapse; }
  .tbl-wrap thead th { font-size: 11px; letter-spacing: .6px; text-transform: uppercase; color: var(--text-3); font-weight: 700;
    text-align: left; padding: 14px 18px; background: var(--bg-2); border-bottom: 1px solid var(--border-2); }
  .tbl-wrap tbody td { padding: 13px 18px; font-size: 13px; border-bottom: 1px solid var(--border-2); vertical-align: middle; }
  .tbl-wrap tbody tr:last-child td { border-bottom: none; }
  .tbl-wrap tbody tr:hover { background: var(--bg); }

  /* ── Pills ── */
  .pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; }
  .pill-green { background: var(--success-light); color: var(--success); }
  .pill-amber { background: var(--warning-light); color: var(--warning); }
  .pill-gray  { background: var(--bg-2); color: var(--text-2); }

  /* ── Btn ── */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; }
  .btn-primary { background: linear-gradient(135deg, #D8A86C, var(--primary)); color: var(--brand); box-shadow: 0 6px 16px rgba(196,149,96,.4); }
  .btn-ghost   { background: var(--bg-2); color: var(--text); }
  .btn-sm      { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }

  /* ── Avatar (table) ── */
  .av-img,.av-init{width:30px;height:30px;border-radius:50%;flex-shrink:0;object-fit:cover;display:flex;align-items:center;justify-content:center;font-family:'Poppins',sans-serif;font-weight:800;color:#fff;font-size:13px;box-shadow:0 2px 5px rgba(42,14,19,.16);}
  .tbl-name{display:flex;align-items:center;gap:10px;}

  @media (max-width: 700px) {
    .tbl-wrap table, .tbl-wrap thead, .tbl-wrap tbody, .tbl-wrap tr, .tbl-wrap th, .tbl-wrap td { display: block; }
    .tbl-wrap thead { display: none; }
    .tbl-wrap tbody td { padding: 8px 14px; border-bottom: none; }
    .tbl-wrap tbody tr { border-bottom: 1px solid var(--border-2); padding: 10px 0; }
  }
</style>
@endpush

@section('content')
@php
  $rosterCol    = collect($roster);
  $gradedCount  = $rosterCol->where('graded', true)->count();
  $submittedCount = $rosterCol->whereNotNull('submission_id')->count();
  $totalCount   = count($roster);
@endphp

{{-- ── Breadcrumbs ── --}}
<div class="breadcrumbs">
  <a href="{{ route('teacher.assignments') }}">Assignments</a>
  <span class="sep">/</span>
  <span>{{ $assignment->title }}</span>
</div>

{{-- ── Page heading ── --}}
<div class="page-head">
  <div>
    <div class="title">{{ $assignment->title }}</div>
    <div class="sub">
      {{ $assignment->klass?->label }}
      @if($assignment->subject) · {{ $assignment->subject->name }} @endif
      · Due {{ $assignment->due_date?->format('M d, Y h:i A') ?? 'No deadline' }}
      · {{ $assignment->max_marks }} marks
    </div>
  </div>
</div>

{{-- ── Metric summary ── --}}
<div class="metric-grid">
  <div class="metric-card">
    <div class="mc-icon i-green">✅</div>
    <div class="mc-label">Graded</div>
    <div class="mc-value">{{ $gradedCount }}</div>
    <div class="mc-note">of {{ $totalCount }} students</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-amber">📬</div>
    <div class="mc-label">Submitted</div>
    <div class="mc-value">{{ $submittedCount }}</div>
    <div class="mc-note">Awaiting review</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-violet">⏳</div>
    <div class="mc-label">Pending</div>
    <div class="mc-value">{{ $totalCount - $submittedCount }}</div>
    <div class="mc-note">Not submitted yet</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-rose">📋</div>
    <div class="mc-label">Max Marks</div>
    <div class="mc-value">{{ $assignment->max_marks }}</div>
    <div class="mc-note">Per student</div>
  </div>
</div>

{{-- ── Description ── --}}
@if($assignment->description)
  <div class="t-banner" style="margin-bottom:22px;">
    <span class="be">📄</span>
    <div style="flex:1;">
      <div class="bt">Assignment Instructions</div>
      <div class="bs">{{ $assignment->description }}</div>
    </div>
  </div>
@endif

{{-- ── Submissions table ── --}}
<div class="section-head">
  <h2>📋 Submissions</h2>
  <span style="font-size:13px;color:var(--text-2);">{{ $gradedCount }} graded / {{ $submittedCount }} submitted / {{ $totalCount }} students</span>
</div>

<div class="tbl-wrap">
  <table>
    <thead>
      <tr>
        <th>Student</th>
        <th>Status</th>
        <th>Score</th>
        <th>Submitted</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @foreach($roster as $r)
        <tr>
          <td style="font-weight:700;">
            <div class="tbl-name">
              <div class="av-init" style="background:linear-gradient(135deg,#A78BFA,#7C3AED);">{{ strtoupper(mb_substr($r['name'] ?? '?', 0, 1)) }}</div>
              <span>{{ $r['name'] }}</span>
            </div>
          </td>
          <td>
            @if($r['status'] === 'graded')
              <span class="pill pill-green">✅ Graded</span>
            @elseif($r['status'] === 'submitted')
              <span class="pill pill-amber">📬 Submitted</span>
            @else
              <span class="pill pill-gray">⏳ Pending</span>
            @endif
          </td>
          <td style="font-family:'Poppins',sans-serif;font-weight:800;">
            @if($r['score'] !== null)
              {{ $r['score'] }}/{{ $assignment->max_marks }}
            @else
              —
            @endif
          </td>
          <td style="font-size:12px;color:var(--text-2);">{{ $r['submitted_at'] ?? '—' }}</td>
          <td>
            @if($r['submission_id'])
              <a class="btn btn-sm {{ $r['graded'] ? 'btn-ghost' : 'btn-primary' }}"
                 href="{{ route('teacher.grade', $r['submission_id']) }}">
                {{ $r['graded'] ? '✏️ Review' : '✍️ Grade →' }}
              </a>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
