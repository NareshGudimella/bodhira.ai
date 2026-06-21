@extends('layouts.parent')
@section('title', 'Performance · ' . $student->name)

@php
  /** @var \App\Models\User $student */
  /** @var array $by_subject */
  /** @var array $progress */
  /** @var int $overall_avg */

  $subjectCount = count($by_subject);
  $quizTotal    = collect($by_subject)->sum('attempts');

  $weakSubjects = collect($by_subject)->where('rating', 'weak')->values()->all();
  $fairSubjects = collect($by_subject)->where('rating', 'fair')->values()->all();

  $barColors = ['pf-violet', 'pf-green', 'pf-amber', 'pf-rose', 'pf-blue'];

  $subjectIconMap = [
    'mathematics' => '📐', 'math' => '📐',
    'science'     => '🧪',
    'english'     => '📖',
    'social'      => '🌍', 'social studies' => '🌍', 'history' => '🌍',
    'physics'     => '⚗️', 'chemistry' => '🔬', 'biology' => '🦠',
    'computer'    => '💻',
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

  .seg { display: inline-flex; background: var(--bg-2); border-radius: 12px; padding: 5px; }
  .seg button { border: none; background: transparent; padding: 9px 18px; border-radius: 9px; font-size: 13px;
    font-weight: 700; color: var(--text-2); font-family: inherit; cursor: default; }
  .seg button.active { background: #fff; color: var(--text); box-shadow: var(--shadow-sm); }

  .metric-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); }
  .metric-card { position: relative; display: flex; flex-direction: column; gap: 8px; padding: 18px; border-radius: 18px;
    background: var(--card); border: 1px solid var(--border-2);
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); transition: .18s; overflow: hidden; }
  .metric-card:hover { transform: translateY(-3px); border-color: var(--primary); box-shadow: var(--shadow-md); }
  .mc-icon  { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
    font-size: 23px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5), 0 4px 12px rgba(42,14,19,.08); }
  .mc-label { font-size: 12px; font-weight: 600; color: var(--text-3); letter-spacing: .3px; }
  .mc-value { font-family: 'Poppins', sans-serif; font-size: 30px; font-weight: 900; letter-spacing: -.02em; }
  .mc-note  { font-size: 12px; color: var(--text-2); font-weight: 600; }
  .i-violet { background: linear-gradient(135deg, #EDE9FE, #DDD6FE); color: #6D28D9; }
  .i-green  { background: linear-gradient(135deg, #DCFCE7, #BBF7D0); color: #15803D; }
  .i-amber  { background: linear-gradient(135deg, #FEF3C7, #FDE68A); color: #B45309; }
  .i-blue   { background: linear-gradient(135deg, #DBEAFE, #BFDBFE); color: #1D4ED8; }
  .i-rose   { background: linear-gradient(135deg, #FFE4E6, #FECDD3); color: #BE123C; }

  .section { margin-top: 26px; }
  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 14px; }
  .section-head h2 { font-size: 18px; font-weight: 800; letter-spacing: -.01em; }

  .grid { display: grid; gap: 16px; }
  .grid-2-3 { grid-template-columns: 1.6fr 1fr; gap: 20px; }
  @media (max-width: 1100px) { .grid-2-3 { grid-template-columns: 1fr; } }

  .card { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; padding: 20px;
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); }
  .card-pad-lg { padding: 26px; }

  .progress-wrap { width: 100%; height: 7px; background: var(--bg-2); border-radius: 999px; overflow: hidden; }
  .progress-fill { height: 100%; border-radius: 999px; }
  .pf-violet { background: linear-gradient(90deg, #8B5CF6, #6D28D9); box-shadow: 0 0 8px rgba(139,92,246,.4); }
  .pf-green  { background: linear-gradient(90deg, #34D399, #15803D); }
  .pf-amber  { background: linear-gradient(90deg, #FBBF24, #B45309); }
  .pf-rose   { background: linear-gradient(90deg, #FB7185, #BE123C); }
  .pf-blue   { background: linear-gradient(90deg, #60A5FA, #1D4ED8); }

  .subj-row { margin-bottom: 16px; }
  .subj-row:last-child { margin-bottom: 0; }
  .subj-row-head { display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; margin-bottom: 6px; }

  .row-card { display: flex; align-items: center; gap: 15px; padding: 16px 18px; background: var(--card);
    border: 1px solid var(--border-2); border-radius: 16px; box-shadow: var(--shadow-sm); margin-bottom: 14px; }
  .row-card:last-of-type { margin-bottom: 0; }
  .row-icon { width: 42px; height: 42px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .row-body { flex: 1; min-width: 0; }
  .row-body .t { font-size: 14px; font-weight: 800; }
  .row-body .m { font-size: 12px; color: var(--text-2); margin-top: 4px; }

  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; position: relative; overflow: hidden; }
  .btn::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(255,255,255,.32), transparent 50%); pointer-events: none; }
  .btn-brand { background: linear-gradient(135deg, #52202E, #2A0E13); color: #C49560; box-shadow: 0 6px 16px rgba(42,14,19,.25); }
  .btn-block { width: 100%; }
  .mt { margin-top: 16px; }

  .lc-section { margin-top: 22px; padding-top: 18px; border-top: 1px solid var(--border-2); }
  .lc-title { font-size: 14px; font-weight: 800; margin-bottom: 12px; }
  .lc-row { margin-bottom: 14px; }
  .lc-row:last-child { margin-bottom: 0; }
  .lc-head { display: flex; justify-content: space-between; align-items: center; font-size: 13px; font-weight: 700; margin-bottom: 6px; }
  .lc-pct  { font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 13px; }

  .p-empty { font-size: 13px; color: var(--text-2); padding: 8px 0; }

  .mc-link { color: var(--primary-dark); font-weight: 700; font-size: 12px; text-decoration: none; }

  .av-hero { width: 52px; height: 52px; border-radius: 50%; flex-shrink: 0; object-fit: cover; display: flex; align-items: center; justify-content: center;
    font-family: 'Poppins', sans-serif; font-weight: 800; color: #fff; font-size: 22px;
    box-shadow: 0 0 0 4px rgba(196,149,96,.22); }
</style>
@endpush

@section('content')
@php
  // Resolve subject icon from name, falling back to stored icon then generic
  $getIcon = function(string $name, ?string $stored) use ($subjectIconMap): string {
    if ($stored) return $stored;
    $lower = strtolower($name);
    foreach ($subjectIconMap as $key => $emoji) {
      if (str_contains($lower, $key)) return $emoji;
    }
    return '📘';
  };
@endphp

<div class="breadcrumbs">
  <a href="{{ route('parent.home') }}">Dashboard</a>
  <span class="sep">/</span>
  <a href="{{ route('parent.child', $student) }}">{{ $student->name }}</a>
  <span class="sep">/</span>
  <span>Performance</span>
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
      <div class="h1">{{ $student->name }}'s Performance</div>
      <div class="hsub">
        @if($student->grade)Grade {{ $student->grade }} · @endif
        @if($student->school){{ $student->school->name }} · @endif
        This term
      </div>
      <div class="hchips">
        <span class="hchip">⭐ {{ $overall_avg }}% overall</span>
        <span class="hchip">📚 {{ $subjectCount }} {{ $subjectCount === 1 ? 'subject' : 'subjects' }}</span>
        <span class="hchip">📋 {{ $quizTotal }} {{ $quizTotal === 1 ? 'quiz' : 'quizzes' }}</span>
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">📈</span><span class="a2">📊</span><span class="a3">🎯</span></div>
</div>

{{-- Segment: "This Term" is always active — controller has no period filter --}}
<div class="page-head">
  <div></div>
  <div class="seg">
    <button class="active">This Term</button>
    <button>Month</button>
  </div>
</div>

{{-- ── Metric cards ── --}}
<div class="metric-grid">
  <div class="metric-card">
    <div class="mc-icon i-violet">⭐</div>
    <div class="mc-label">Overall Score</div>
    <div class="mc-value">{{ $overall_avg }}%</div>
    <div class="mc-note" style="color:{{ $overall_avg >= 50 ? '#1A7A48' : '#C42020' }}">
      {{ $overall_avg >= 75 ? '▲ Strong performance'
       : ($overall_avg >= 50 ? '▲ Fair performance'
       : ($overall_avg > 0  ? '⚠ Below average' : '— No attempts yet')) }}
    </div>
  </div>
  {{-- TODO: attendance not returned by ParentService::childPerformance() — link to attendance view --}}
  <div class="metric-card">
    <div class="mc-icon i-green">📅</div>
    <div class="mc-label">Attendance</div>
    <div class="mc-value">—</div>
    <div class="mc-note">
      <a class="mc-link" href="{{ route('parent.child.attendance', $student) }}">View Attendance →</a>
    </div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-amber">📝</div>
    <div class="mc-label">Assignments</div>
    <div class="mc-value">—</div>
    <div class="mc-note">
      <a class="mc-link" href="{{ route('parent.child.assignments', $student) }}">View Assignments →</a>
    </div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-blue">📋</div>
    <div class="mc-label">Quizzes Taken</div>
    <div class="mc-value">{{ $quizTotal }}</div>
    <div class="mc-note">Avg {{ $overall_avg }}%</div>
  </div>
</div>

{{-- ── Subject scores + Needs Attention ── --}}
<div class="grid grid-2-3 section">

  {{-- Left: Subject-wise scores + lesson completion --}}
  <div class="card card-pad-lg">
    <div class="section-head"><h2>Subject-wise Scores</h2></div>

    @if(empty($by_subject))
      <div class="p-empty">No quiz attempts yet to analyse.</div>
    @else
      @foreach($by_subject as $idx => $row)
        @php
          $icon     = $getIcon($row['subject'], $row['icon'] ?? null);
          $barClass = $barColors[$idx % count($barColors)];
        @endphp
        <div class="subj-row">
          <div class="subj-row-head">
            <span>{{ $icon }} {{ $row['subject'] }}</span>
            <span>{{ $row['avg_percent'] }}%</span>
          </div>
          <div class="progress-wrap">
            <div class="progress-fill {{ $barClass }}" style="width:{{ $row['avg_percent'] }}%"></div>
          </div>
        </div>
      @endforeach
    @endif

    @if(!empty($progress))
      <div class="lc-section">
        <div class="lc-title">Lesson Completion</div>
        @foreach($progress as $row)
          @php
            $lcPct = $row['started'] > 0 ? (int) round($row['completed'] / $row['started'] * 100) : 0;
          @endphp
          <div class="lc-row">
            <div class="lc-head">
              <span>{{ $row['subject'] }}</span>
              <span class="lc-pct">{{ $row['completed'] }}/{{ $row['started'] }}</span>
            </div>
            <div class="progress-wrap">
              <div class="progress-fill pf-green" style="width:{{ $lcPct }}%"></div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>

  {{-- Right: Needs Attention --}}
  <div class="card card-pad-lg">
    <div class="section-head"><h2>⚠️ Needs Attention</h2></div>

    @foreach($weakSubjects as $row)
      @php $icon = $getIcon($row['subject'], $row['icon'] ?? null); @endphp
      <div class="row-card" style="margin-bottom:12px;box-shadow:none;background:#FEF2F2;border-color:#FECACA;">
        <div class="row-icon i-rose">{{ $icon }}</div>
        <div class="row-body">
          <div class="t">{{ $row['subject'] }}</div>
          <div class="m">Below class average · {{ $row['avg_percent'] }}%</div>
        </div>
      </div>
    @endforeach

    @foreach($fairSubjects as $row)
      @php $icon = $getIcon($row['subject'], $row['icon'] ?? null); @endphp
      <div class="row-card" style="margin-bottom:12px;box-shadow:none;">
        <div class="row-icon i-amber">{{ $icon }}</div>
        <div class="row-body">
          <div class="t">{{ $row['subject'] }}</div>
          <div class="m">Room to improve · {{ $row['avg_percent'] }}%</div>
        </div>
      </div>
    @endforeach

    @if(empty($weakSubjects) && empty($fairSubjects))
      <div class="p-empty">
        {{ $overall_avg > 0 ? 'Great job! No weak areas detected.' : 'No quiz data available yet.' }}
      </div>
    @endif

    <a class="btn btn-brand btn-block mt" href="{{ route('chat.index') }}">💬 Message Teacher</a>
  </div>

</div>
@endsection
