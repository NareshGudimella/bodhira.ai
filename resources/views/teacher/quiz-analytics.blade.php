@extends('layouts.teacher')
@section('title', 'Quiz Analytics · ' . $quiz->title)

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

  /* ── Hero banner ── */
  .hero-card { background: linear-gradient(135deg, #1A0A0C 0%, #2A0E13 50%, #3D1520 100%); color: #fff;
    border-radius: 22px; padding: 26px; position: relative; overflow: hidden;
    box-shadow: 0 24px 60px rgba(42,14,19,.24), 0 6px 16px rgba(42,14,19,.12); margin-bottom: 22px;
    display: flex; align-items: center; gap: 20px; }
  .hero-card::before { content: ""; position: absolute; inset: 0; background: radial-gradient(80% 70% at 100% 0%, rgba(196,149,96,.4), transparent 55%); }
  .hero-card::after  { content: ""; position: absolute; right: -40px; bottom: -60px; width: 240px; height: 240px; border-radius: 50%; background: radial-gradient(circle, rgba(196,149,96,.18), transparent 70%); }
  .hero-card > * { position: relative; z-index: 1; }

  /* ── Metric grid ── */
  .metric-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(185px, 1fr)); margin-bottom: 22px; }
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
  .i-blue   { background: linear-gradient(135deg, #DBEAFE, #BFDBFE); color: #1D4ED8; }

  /* ── Progress bar ── */
  .progress-wrap { width: 100%; height: 7px; background: var(--bg-2); border-radius: 999px; overflow: hidden; margin-top: 8px; }
  .progress-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, var(--primary), var(--primary-dark)); box-shadow: 0 0 8px rgba(196,149,96,.4); }

  /* ── Section head ── */
  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 14px; }
  .section-head h2 { font-size: 18px; font-weight: 800; letter-spacing: -.01em; }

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
  .pill-rose  { background: var(--danger-light); color: var(--danger); }
  .pill-gray  { background: var(--bg-2); color: var(--text-2); }

  /* ── Empty state ── */
  .t-empty { text-align: center; padding: 50px 20px; background: linear-gradient(160deg,#fff,var(--bg-2));
    border: 1px dashed var(--border); border-radius: 18px; }
  .t-empty .e { font-size: 54px; margin-bottom: 12px; }
  .t-empty .t { font-size: 16px; font-weight: 800; }
  .t-empty .s { font-size: 13px; color: var(--text-2); margin-top: 6px; }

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

{{-- ── Breadcrumbs ── --}}
<div class="breadcrumbs">
  <a href="{{ route('teacher.quizzes') }}">Quizzes</a>
  <span class="sep">/</span>
  <span>{{ $quiz->title }}</span>
</div>

{{-- ── Page heading ── --}}
<div class="page-head">
  <div>
    <div class="title">📊 Quiz Analytics</div>
    <div class="sub">
      {{ $quiz->title }}
      @if($quiz->subject) · {{ $quiz->subject->name }} @endif
      @if($quiz->chapter) · {{ $quiz->chapter->title }} @endif
    </div>
  </div>
</div>

{{-- ── Hero banner ── --}}
<div class="hero-card">
  <div style="font-size:54px;">✏️</div>
  <div style="flex:1;">
    <div style="font-family:'Poppins',sans-serif;font-size:20px;font-weight:800;">{{ $quiz->title }}</div>
    @if($quiz->subject || $quiz->chapter)
      <div style="opacity:.8;margin-top:4px;font-size:14px;">
        @if($quiz->subject){{ $quiz->subject->name }}@endif
        @if($quiz->subject && $quiz->chapter) · @endif
        @if($quiz->chapter){{ $quiz->chapter->title }}@endif
      </div>
    @endif
    <div style="margin-top:14px;display:flex;gap:20px;flex-wrap:wrap;font-size:13px;opacity:.8;">
      <span>📥 {{ $stats['attempts'] }} attempt{{ $stats['attempts'] === 1 ? '' : 's' }}</span>
      <span>🎯 {{ $stats['avg_percent'] }}% average</span>
      <span>🏆 {{ $stats['pass_rate'] }}% pass rate</span>
      @if($quiz->pass_marks)<span>✅ Pass mark: {{ $quiz->pass_marks }}</span>@endif
    </div>
  </div>
</div>

{{-- ── Metric cards ── --}}
<div class="metric-grid">
  <div class="metric-card">
    <div class="mc-icon i-blue">📥</div>
    <div class="mc-label">Total Attempts</div>
    <div class="mc-value">{{ $stats['attempts'] }}</div>
    <div class="mc-note">Submitted</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-amber">🎯</div>
    <div class="mc-label">Avg Score</div>
    <div class="mc-value">{{ $stats['avg_percent'] }}%</div>
    <div class="mc-note">Class average</div>
    <div class="progress-wrap">
      <div class="progress-fill" style="width: {{ $stats['avg_percent'] }}%;"></div>
    </div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-green">🏆</div>
    <div class="mc-label">Pass Rate</div>
    <div class="mc-value">{{ $stats['pass_rate'] }}%</div>
    <div class="mc-note">
      @if($quiz->pass_marks) Pass mark: {{ $quiz->pass_marks }}
      @else Of total attempts
      @endif
    </div>
    <div class="progress-wrap">
      <div class="progress-fill" style="width: {{ $stats['pass_rate'] }}%; background:linear-gradient(90deg,#34D399,#15803D);"></div>
    </div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-violet">⬆️</div>
    <div class="mc-label">Highest</div>
    <div class="mc-value">{{ $stats['highest'] }}</div>
    <div class="mc-note">Best score</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-rose">⬇️</div>
    <div class="mc-label">Lowest</div>
    <div class="mc-value">{{ $stats['lowest'] }}</div>
    <div class="mc-note">Weakest score</div>
  </div>
</div>

{{-- ── Attempts table ── --}}
<div class="section-head">
  <h2>All Attempts</h2>
  @if($stats['attempts'] > 0)
    <span style="font-size:13px;color:var(--text-2);">{{ $stats['attempts'] }} total</span>
  @endif
</div>

@if(empty($attempts))
  <div class="t-empty">
    <div class="e">✏️</div>
    <div class="t">No attempts yet</div>
    <div class="s">Students haven't taken this quiz yet.</div>
  </div>
@else
  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th>Student</th>
          <th>Score</th>
          <th>Percentage</th>
          <th>Result</th>
          <th>Submitted</th>
        </tr>
      </thead>
      <tbody>
        @foreach($attempts as $a)
          <tr>
            <td style="font-weight:700;">
              <div class="tbl-name">
                <div class="av-init" style="background:linear-gradient(135deg,#A78BFA,#7C3AED);">{{ strtoupper(mb_substr($a['student'] ?? '?', 0, 1)) }}</div>
                <span>{{ $a['student'] }}</span>
              </div>
            </td>
            <td style="font-family:'Poppins',sans-serif;font-weight:800;">{{ $a['score'] }}/{{ $a['total'] }}</td>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-weight:800;min-width:36px;color: {{ $a['percent'] >= 60 ? 'var(--success)' : 'var(--danger)' }};">{{ $a['percent'] }}%</span>
                <div style="flex:1;height:6px;background:var(--bg-2);border-radius:999px;overflow:hidden;min-width:60px;">
                  <div style="height:100%;border-radius:999px;width:{{ $a['percent'] }}%;background:{{ $a['percent'] >= 60 ? 'linear-gradient(90deg,#34D399,#15803D)' : 'linear-gradient(90deg,#FB7185,#BE123C)' }};"></div>
                </div>
              </div>
            </td>
            <td>
              @if($quiz->pass_marks !== null)
                @if($a['score'] >= $quiz->pass_marks)
                  <span class="pill pill-green">Pass</span>
                @else
                  <span class="pill pill-rose">Fail</span>
                @endif
              @else
                <span class="pill {{ $a['percent'] >= 60 ? 'pill-green' : 'pill-amber' }}">{{ $a['percent'] >= 60 ? 'Good' : 'Needs work' }}</span>
              @endif
            </td>
            <td style="font-size:12px;color:var(--text-2);">{{ $a['submitted_at'] }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endif
@endsection
