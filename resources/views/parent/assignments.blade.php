@extends('layouts.parent')
@section('title', 'Assignments · ' . $student->name)

@php
  /** @var \App\Models\User $student */
  /** @var array $assignments */
  /** @var array $totals */

  $statusMap = [
    'graded'    => ['icon' => '✅', 'label' => 'Graded',    'bg' => '#EDFAF4', 'color' => '#1A7A48'],
    'submitted' => ['icon' => '📥', 'label' => 'Submitted', 'bg' => '#EFF6FF', 'color' => '#1E3A8A'],
    'pending'   => ['icon' => '⏳', 'label' => 'Pending',   'bg' => '#FFF8ED', 'color' => '#C47A20'],
    'missed'    => ['icon' => '❌', 'label' => 'Missed',    'bg' => '#FEF2F2', 'color' => '#C42020'],
  ];

  $palette = [
    ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
    ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
    ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
  ];
@endphp

@push('head')
<style>
  .breadcrumbs { font-size: 12px; color: var(--text-2); margin-bottom: 12px; font-weight: 600; }
  .breadcrumbs a { color: var(--primary-dark); text-decoration: none; }
  .breadcrumbs .sep { margin: 0 8px; color: var(--text-3); }

  .page-head { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 22px; gap: 16px; flex-wrap: wrap; }
  .page-head .title { font-family: 'Poppins', sans-serif; font-size: 27px; font-weight: 800; letter-spacing: -.02em; }
  .page-head .sub { font-size: 13px; color: var(--text-2); margin-top: 5px; }

  .metric-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); margin-bottom: 26px; }
  .metric-card { display: flex; flex-direction: column; gap: 6px; padding: 18px; border-radius: 18px; text-align: center;
    background: var(--card); border: 1px solid var(--border-2);
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); }
  .mc-icon  { font-size: 26px; margin-bottom: 2px; }
  .mc-label { font-size: 11px; font-weight: 700; color: var(--text-3); letter-spacing: .5px; }
  .mc-value { font-family: 'Poppins', sans-serif; font-size: 26px; font-weight: 900; letter-spacing: -.02em; }

  .row-card { display: flex; align-items: flex-start; gap: 15px; padding: 18px 20px; background: var(--card);
    border: 1px solid var(--border-2); border-radius: 16px;
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); margin-bottom: 12px; }
  .row-card:last-child { margin-bottom: 0; }
  .row-icon { width: 46px; height: 46px; border-radius: 13px; display: flex; align-items: center; justify-content: center;
    font-size: 21px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5);
    background: linear-gradient(135deg, #FEF3C7, #FDE68A); color: #B45309; }
  .row-body { flex: 1; min-width: 0; }
  .row-title { font-size: 15px; font-weight: 800; }
  .row-meta  { font-size: 12px; color: var(--text-2); margin-top: 5px; display: flex; gap: 10px; flex-wrap: wrap; }
  .row-feedback { font-size: 13px; color: var(--text-2); background: var(--bg-2); padding: 8px 12px;
    border-radius: 8px; margin-top: 8px; }
  .row-right { display: flex; flex-direction: column; gap: 6px; align-items: flex-end; flex-shrink: 0; }
  .row-score { font-family: 'Poppins', sans-serif; font-size: 18px; font-weight: 900; }

  .pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; }

  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; gap: 14px; }
  .section-head h2 { font-size: 18px; font-weight: 800; letter-spacing: -.01em; }

  .empty-state { text-align: center; padding: 50px 20px; background: var(--card); border: 1px solid var(--border-2);
    border-radius: 18px; box-shadow: var(--shadow-sm); }
  .empty-state .e { font-size: 48px; margin-bottom: 12px; }
  .empty-state .t { font-size: 15px; font-weight: 800; }
  .empty-state .s { font-size: 13px; color: var(--text-2); margin-top: 6px; }

  .av-hero { width: 52px; height: 52px; border-radius: 50%; flex-shrink: 0; object-fit: cover; display: flex; align-items: center; justify-content: center;
    font-family: 'Poppins', sans-serif; font-weight: 800; color: #fff; font-size: 22px;
    box-shadow: 0 0 0 4px rgba(196,149,96,.22); }
</style>
@endpush

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('parent.home') }}">Dashboard</a>
  <span class="sep">/</span>
  <a href="{{ route('parent.child', $student) }}">{{ $student->name }}</a>
  <span class="sep">/</span>
  <span>Assignments</span>
</div>

<div class="sx-hero">
  <div class="hl">
    @if($student->avatar)
      <img class="av-hero" src="{{ $student->avatar }}" alt="{{ $student->name }}">
    @else
      <div class="av-hero" style="background:linear-gradient(135deg,#7A1F3D,#C42060);">{{ strtoupper(mb_substr($student->name, 0, 1)) }}</div>
    @endif
    <div>
      <div class="eyebrow">Parent</div>
      <div class="h1">{{ $student->name }}'s Assignments</div>
      <div class="hsub">{{ $totals['total'] }} total assignment{{ $totals['total'] === 1 ? '' : 's' }} — track submissions, grades and feedback.</div>
      <div class="hchips">
        <span class="hchip">✅ {{ $totals['graded'] }} graded</span>
        <span class="hchip">⏳ {{ $totals['pending'] }} pending</span>
        <span class="hchip">❌ {{ $totals['missed'] }} missed</span>
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">📝</span><span class="a2">📚</span><span class="a3">⭐</span></div>
</div>

<div class="metric-grid">
  <div class="metric-card">
    <div class="mc-icon">📚</div>
    <div class="mc-label">Total</div>
    <div class="mc-value">{{ $totals['total'] }}</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon">✅</div>
    <div class="mc-label">Graded</div>
    <div class="mc-value" style="color:#1A7A48">{{ $totals['graded'] }}</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon">📥</div>
    <div class="mc-label">Submitted</div>
    <div class="mc-value" style="color:#1E3A8A">{{ $totals['submitted'] }}</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon">⏳</div>
    <div class="mc-label">Pending</div>
    <div class="mc-value" style="color:#C47A20">{{ $totals['pending'] }}</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon">❌</div>
    <div class="mc-label">Missed</div>
    <div class="mc-value" style="color:#C42020">{{ $totals['missed'] }}</div>
  </div>
</div>

<div class="section-head">
  <h2>All Assignments</h2>
</div>

@if(empty($assignments))
  <div class="empty-state">
    <div class="e">📝</div>
    <div class="t">No assignments yet</div>
    <div class="s">Assignments will appear here once they are published.</div>
  </div>
@else
  <div class="sx-grid4">
    @foreach($assignments as $i => $a)
      @php
        $sm    = $statusMap[$a['status']] ?? ['icon' => '—', 'label' => ucfirst($a['status']), 'bg' => '#F3F4F6', 'color' => '#6B7280'];
        $score = $a['score'] !== null ? $a['score'] . '/' . $a['max_marks'] : null;
        [$soft,$mid,$light] = $palette[$i % count($palette)];
      @endphp
      <div class="ccard"
           style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">📝</div>
          <span class="cbadge" style="background:{{ $sm['bg'] }};color:{{ $sm['color'] }};">{{ $sm['icon'] }} {{ $sm['label'] }}</span>
        </div>
        <div class="ctitle">{{ $a['title'] }}</div>
        <div class="cmeta">
          @if($a['subject'])<span>{{ $a['subject'] }}</span>@endif
          @if($a['class'])<span>{{ $a['class'] }}</span>@endif
          @if($a['due_date'])<span>Due {{ $a['due_date'] }}</span>@endif
          <span>{{ $a['max_marks'] }} marks</span>
          @if($a['submitted_at'])<span>Submitted {{ $a['submitted_at'] }}</span>@endif
        </div>
        @if($a['feedback'])
          <div class="row-feedback">💬 {{ $a['feedback'] }}</div>
        @endif
        <div class="cgo">
          @if($score !== null)<span style="color:{{ $sm['color'] }};font-weight:900;">{{ $score }}</span>@else {{ $sm['label'] }} @endif
        </div>
      </div>
    @endforeach
  </div>
@endif
@endsection
