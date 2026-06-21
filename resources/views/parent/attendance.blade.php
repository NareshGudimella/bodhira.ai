@extends('layouts.parent')
@section('title', 'Attendance · ' . $student->name)

@php
  /** @var \App\Models\User $student */
  /** @var string $month */
  /** @var string $month_label */
  /** @var array $totals */
  /** @var array $records */

  $pct      = $totals['percent'];
  $pctGood  = $pct >= 75;
  $pctColor = $pctGood ? '#1A7A48' : '#C42020';
  $pctBg    = $pctGood ? '#EDFAF4' : '#FEF2F2';
  $pctFill  = $pctGood ? 'linear-gradient(90deg,#34D399,#15803D)' : 'linear-gradient(90deg,#FB7185,#BE123C)';
  $pctNote  = $pct >= 85
    ? '🙂 Excellent attendance'
    : ($pct >= 75 ? '😐 Acceptable' : '⚠️ Below target — 75% minimum required');

  $statusMeta = [
    'present' => ['icon' => '✅', 'label' => 'Present', 'bg' => '#EDFAF4', 'color' => '#1A7A48'],
    'absent'  => ['icon' => '❌', 'label' => 'Absent',  'bg' => '#FEF2F2', 'color' => '#C42020'],
    'late'    => ['icon' => '⏰', 'label' => 'Late',    'bg' => '#FFF8ED', 'color' => '#C47A20'],
    'excused' => ['icon' => '📋', 'label' => 'Excused', 'bg' => '#F0F9FF', 'color' => '#1E3A8A'],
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

  .metric-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); margin-bottom: 26px; }
  .metric-card { display: flex; flex-direction: column; gap: 6px; padding: 18px; border-radius: 18px; text-align: center;
    background: var(--card); border: 1px solid var(--border-2);
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); }
  .mc-icon { font-size: 28px; margin-bottom: 4px; }
  .mc-label { font-size: 11px; font-weight: 700; color: var(--text-3); letter-spacing: .5px; }
  .mc-value { font-family: 'Poppins', sans-serif; font-size: 28px; font-weight: 900; letter-spacing: -.02em; }

  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 14px; }
  .section-head h2 { font-size: 18px; font-weight: 800; letter-spacing: -.01em; }

  .rate-card { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; padding: 20px 26px;
    margin-bottom: 26px; box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); }
  .rate-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
  .rate-title { font-size: 14px; font-weight: 800; }
  .rate-pct { font-family: 'Poppins', sans-serif; font-size: 20px; font-weight: 900; }
  .rate-bar-track { width: 100%; height: 8px; background: var(--bg-2); border-radius: 999px; overflow: hidden; }
  .rate-bar-fill { height: 100%; border-radius: 999px; }
  .rate-note { font-size: 12px; color: var(--text-2); margin-top: 8px; font-weight: 600; }

  .att-card { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; overflow: hidden;
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); }
  .att-head { display: grid; grid-template-columns: 1fr 150px 1fr; gap: 12px; padding: 14px 20px;
    background: var(--bg-2); border-bottom: 1px solid var(--border-2);
    font-size: 11px; font-weight: 700; letter-spacing: .5px; color: var(--text-3); }
  .att-row { display: grid; grid-template-columns: 1fr 150px 1fr; gap: 12px; padding: 13px 20px;
    align-items: center; border-bottom: 1px solid var(--border-2); font-size: 13px; }
  .att-row:last-child { border-bottom: none; }
  .att-row:hover { background: var(--bg); }
  .att-date { font-weight: 700; }
  .att-remarks { color: var(--text-2); }

  .pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; }

  .month-input { padding: 10px 14px; border-radius: 11px; border: 1px solid var(--border); background: var(--card);
    font-size: 14px; font-family: inherit; color: var(--text); }
  .month-label-txt { display: block; font-size: 11px; font-weight: 700; color: var(--text-3);
    letter-spacing: .6px; margin-bottom: 6px; text-transform: uppercase; }

  .att-empty { text-align: center; padding: 50px 20px; background: var(--card); border: 1px solid var(--border-2);
    border-radius: 18px; box-shadow: var(--shadow-sm); }
  .att-empty .e { font-size: 48px; margin-bottom: 12px; }
  .att-empty .t { font-size: 15px; font-weight: 800; }
  .att-empty .s { font-size: 13px; color: var(--text-2); margin-top: 6px; }
</style>
@endpush

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('parent.home') }}">Dashboard</a>
  <span class="sep">/</span>
  <a href="{{ route('parent.child', $student) }}">{{ $student->name }}</a>
  <span class="sep">/</span>
  <span>Attendance</span>
</div>

<div class="page-head">
  <div>
    <div class="title">📅 {{ $student->name }}'s Attendance</div>
    <div class="sub">{{ $month_label }}</div>
  </div>
  <form method="GET" action="{{ route('parent.child.attendance', $student) }}" style="display:flex;gap:8px;align-items:flex-end;">
    <div style="margin-bottom:0;">
      <label class="month-label-txt" for="att-month">Month</label>
      <input class="month-input" id="att-month" type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"/>
    </div>
  </form>
</div>

{{-- ── Summary metric cards ── --}}
<div class="metric-grid">
  <div class="metric-card">
    <div class="mc-icon">✅</div>
    <div class="mc-label">Present</div>
    <div class="mc-value" style="color:#1A7A48">{{ $totals['present'] }}</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon">❌</div>
    <div class="mc-label">Absent</div>
    <div class="mc-value" style="color:#C42020">{{ $totals['absent'] }}</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon">⏰</div>
    <div class="mc-label">Late</div>
    <div class="mc-value" style="color:#C47A20">{{ $totals['late'] }}</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon">📋</div>
    <div class="mc-label">Excused</div>
    <div class="mc-value">{{ $totals['excused'] }}</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon">📊</div>
    <div class="mc-label">Attendance Rate</div>
    <div class="mc-value" style="color:{{ $pctColor }}">{{ $pct }}%</div>
  </div>
</div>

{{-- ── Attendance rate bar ── --}}
@if($totals['total'] > 0)
<div class="rate-card">
  <div class="rate-head">
    <div class="rate-title">Overall Attendance Rate</div>
    <div class="rate-pct" style="color:{{ $pctColor }}">{{ $pct }}%</div>
  </div>
  <div class="rate-bar-track">
    <div class="rate-bar-fill" style="width:{{ $pct }}%;background:{{ $pctFill }}"></div>
  </div>
  <div class="rate-note">{{ $pctNote }}</div>
</div>
@endif

{{-- ── Daily log ── --}}
<div class="section-head">
  <h2>Daily Log</h2>
</div>

@if(empty($records))
  <div class="att-empty">
    <div class="e">📅</div>
    <div class="t">No attendance recorded</div>
    <div class="s">No records found for {{ $month_label }}.</div>
  </div>
@else
  <div class="att-card">
    <div class="att-head">
      <div>DATE</div>
      <div>STATUS</div>
      <div>REMARKS</div>
    </div>
    @foreach($records as $r)
      @php
        $m = $statusMeta[$r['status']] ?? ['icon' => '—', 'label' => ucfirst($r['status']), 'bg' => '#F3F4F6', 'color' => '#6B7280'];
      @endphp
      <div class="att-row">
        <div class="att-date">{{ $r['date_label'] }}</div>
        <div>
          <span class="pill" style="background:{{ $m['bg'] }};color:{{ $m['color'] }};">
            {{ $m['icon'] }} {{ $m['label'] }}
          </span>
        </div>
        <div class="att-remarks">{{ $r['remarks'] ?? '—' }}</div>
      </div>
    @endforeach
  </div>
@endif
@endsection
