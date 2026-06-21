@extends('layouts.student')
@section('title', __('Profile'))

@php
  $xpVal = (int) $xp;
  $level = intdiv($xpVal, 70);
  $student->loadMissing('syllabus');
  $board = $student->syllabus?->board;
  $isIndividual = ! $student->school_id;
@endphp

@push('head')
<style>
  .pf-hero { position:relative; overflow:hidden; border-radius:24px; padding:30px 32px; color:#fff; margin-bottom:22px;
    background:linear-gradient(120deg,#1A0A0C 0%,#2A0E13 50%,#3D1520 100%); box-shadow:0 28px 64px rgba(42,14,19,.28); }
  .pf-hero::before { content:""; position:absolute; inset:0; background:radial-gradient(70% 120% at 100% 0%,rgba(196,149,96,.4),transparent 55%); }
  .pf-hero > * { position:relative; z-index:1; }
  .pf-hero-top { display:flex; align-items:center; gap:22px; flex-wrap:wrap; }
  .pf-avatar { width:96px; height:96px; border-radius:26px; flex-shrink:0; display:flex; align-items:center; justify-content:center;
    font-family:'Poppins',sans-serif; font-weight:900; font-size:38px; object-fit:cover;
    background:linear-gradient(135deg,#7A1F3D,#C42060); box-shadow:0 0 0 5px rgba(196,149,96,.22), 0 14px 30px rgba(0,0,0,.3); }
  .pf-role { display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:800; letter-spacing:1px; text-transform:uppercase;
    color:#E2B873; background:rgba(196,149,96,.16); border:1px solid rgba(196,149,96,.3); padding:5px 12px; border-radius:999px; }
  .pf-name { font-family:'Poppins',sans-serif; font-size:30px; font-weight:900; letter-spacing:-.02em; margin-top:8px; }
  .pf-actions { margin-left:auto; display:flex; gap:10px; flex-wrap:wrap; }
  .pf-btn { display:inline-flex; align-items:center; gap:8px; padding:12px 18px; border-radius:12px; font-size:13px; font-weight:800; cursor:pointer; border:none; font-family:inherit; text-decoration:none; transition:.15s; }
  .pf-btn.gold { background:linear-gradient(135deg,#E2B873,#C49560); color:#231405; box-shadow:0 8px 20px rgba(196,149,96,.38); }
  .pf-btn.ghost { background:rgba(255,255,255,.12); color:#fff; border:1px solid rgba(255,255,255,.2); }
  .pf-btn:hover { transform:translateY(-2px); filter:brightness(1.05); }
  .pf-details { display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:14px 22px; margin-top:24px; padding-top:22px; border-top:1px solid rgba(255,255,255,.1); }
  .pf-det .l { font-size:10.5px; font-weight:800; letter-spacing:.6px; color:rgba(226,184,115,.85); text-transform:uppercase; }
  .pf-det .v { font-size:14px; font-weight:700; margin-top:3px; color:#FBF1E2; word-break:break-word; }

  .sec-head { display:flex; align-items:center; justify-content:space-between; margin:26px 2px 14px; gap:12px; flex-wrap:wrap; }
  .sec-head h2 { font-size:19px; font-weight:800; letter-spacing:-.01em; }
  .sec-head .act { font-size:13px; font-weight:800; color:var(--primary-dark); text-decoration:none; display:inline-flex; align-items:center; gap:6px; }

  /* stats — auto-fit so 6 cards stretch to fill (no right-side gap) */
  .pf-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(140px,1fr)); gap:14px; }
  @media (min-width:900px){ .pf-stats { grid-template-columns:repeat(6,1fr); } }

  /* ── Attendance calendar ── */
  .cal-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; }
  .cal-title { font-family:'Poppins',sans-serif; font-size:16px; font-weight:800; }
  .cal-nav { width:34px; height:34px; border-radius:10px; border:1px solid var(--border-2); background:var(--bg); color:var(--text-2); font-size:18px; cursor:pointer; transition:.15s; line-height:1; }
  .cal-nav:hover { background:var(--primary-light); border-color:var(--primary); color:var(--primary-dark); transform:translateY(-1px); }
  .cal-week { display:grid; grid-template-columns:repeat(7,1fr); gap:6px; margin-bottom:7px; }
  .cal-week span { text-align:center; font-size:10px; font-weight:800; letter-spacing:.4px; color:var(--text-3); text-transform:uppercase; }
  .cal-grid { display:grid; grid-template-columns:repeat(7,1fr); gap:6px; }
  .cal-cell { aspect-ratio:1; display:flex; align-items:center; justify-content:center; border-radius:11px; font-size:13px; font-weight:700; color:var(--text-2); background:var(--bg-2); transition:transform .12s var(--ease-out); }
  .cal-cell.empty { background:transparent; }
  .cal-cell.has { color:#fff; box-shadow:inset 0 1px 0 rgba(255,255,255,.25); }
  .cal-cell.present { background:linear-gradient(135deg,#34D399,#15803D); }
  .cal-cell.absent  { background:linear-gradient(135deg,#FB7185,#BE123C); }
  .cal-cell.late    { background:linear-gradient(135deg,#FBBF24,#B45309); }
  .cal-cell.excused { background:linear-gradient(135deg,#60A5FA,#1D4ED8); }
  .cal-cell.has:hover { transform:scale(1.1); }
  .cal-cell.today { outline:2px solid var(--primary); outline-offset:1px; font-weight:900; }
  .cal-legend { display:flex; flex-wrap:wrap; gap:13px; margin-top:15px; font-size:11px; color:var(--text-2); font-weight:600; }
  .cal-legend i { width:11px; height:11px; border-radius:4px; display:inline-block; margin-right:5px; vertical-align:-1px; }
  .cal-legend i.present{background:#15803D} .cal-legend i.absent{background:#BE123C} .cal-legend i.late{background:#B45309} .cal-legend i.excused{background:#1D4ED8}
  .cal-foot { font-size:12px; color:var(--text-3); margin-top:11px; text-align:center; }

  /* compact attendance summary */
  .att-sum { display:flex; align-items:center; gap:20px; margin-bottom:14px; flex-wrap:wrap; }
  .att-pct { font-family:'Poppins',sans-serif; font-size:42px; font-weight:900; color:#15803D; line-height:1; }
  .att-pct small { font-size:18px; }
  .att-pct-l { font-size:11px; font-weight:800; color:var(--text-3); letter-spacing:.5px; text-transform:uppercase; }
  .att-counts { display:grid; grid-template-columns:1fr 1fr; gap:8px 16px; }
  .amc { font-size:12.5px; color:var(--text-2); font-weight:600; display:inline-flex; align-items:center; gap:7px; }
  .amc::before { content:""; width:10px; height:10px; border-radius:3px; flex-shrink:0; }
  .amc.present::before{background:#15803D} .amc.absent::before{background:#BE123C} .amc.late::before{background:#B45309} .amc.excused::before{background:#1D4ED8}
  .att-strip { display:flex; flex-wrap:wrap; gap:5px; }
  .att-strip i { width:15px; height:15px; border-radius:4px; background:var(--bg-2); transition:transform .12s; }
  .att-strip i:hover { transform:scale(1.25); }
  .att-strip i.present{background:#15803D} .att-strip i.absent{background:#BE123C} .att-strip i.late{background:#B45309} .att-strip i.excused{background:#1D4ED8}
  .att-toggle { margin-top:14px; width:100%; padding:11px; border:1px dashed var(--border); border-radius:12px; background:var(--bg);
    color:var(--primary-dark); font-weight:800; font-size:12.5px; cursor:pointer; font-family:inherit; transition:.15s; }
  .att-toggle:hover { background:var(--primary-light); border-color:var(--primary); }

  /* equal-width two-up (attendance + AI usage same size) */
  .pf-two { display:grid; grid-template-columns:1fr 1fr; gap:18px; align-items:stretch; }
  @media (max-width:820px){ .pf-two { grid-template-columns:1fr; } }
  /* tighten calendar cells so the month fits the half-width card */
  #att-cal .cal-cell { font-size:12px; border-radius:9px; }
  #att-cal .cal-grid, #att-cal .cal-week { gap:5px; }

  /* ── AI Tutor Usage card ── */
  .ai-card { display:flex; flex-direction:column; gap:16px; }
  .ai-bot { position:relative; width:84px; height:84px; margin:2px auto 2px; display:flex; align-items:center; justify-content:center; }
  .ai-bot .bot-face { font-size:46px; display:inline-block; animation:aiFloat 3.6s ease-in-out infinite; filter:drop-shadow(0 8px 14px rgba(124,58,237,.35)); z-index:2; }
  @keyframes aiFloat { 0%,100%{ transform:translateY(0) rotate(0); } 50%{ transform:translateY(-7px) rotate(3deg); } }
  .ai-bot .bot-ring { position:absolute; inset:6px; border-radius:50%; border:2px solid rgba(124,58,237,.35); animation:aiPulse 2.4s ease-out infinite; }
  .ai-bot .bot-ring.r2 { animation-delay:1.2s; }
  @keyframes aiPulse { 0%{ transform:scale(.7); opacity:.9; } 100%{ transform:scale(1.5); opacity:0; } }
  .ai-twin { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
  .ai-mini { display:flex; align-items:center; gap:11px; padding:13px; border-radius:14px; background:var(--bg); border:1px solid var(--border-2); }
  .ai-mini .ic { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:20px; box-shadow:inset 0 1px 0 rgba(255,255,255,.5); flex-shrink:0; }
  .ai-mini .v { font-family:'Poppins',sans-serif; font-size:22px; font-weight:900; line-height:1; }
  .ai-mini .l { font-size:11px; color:var(--text-2); font-weight:600; margin-top:3px; }

  .ai-credits { padding:14px 15px; border-radius:14px; background:linear-gradient(135deg,#FFFBEB,#FDF4E8); border:1px solid var(--border); }
  .ai-cred-top { display:flex; justify-content:space-between; align-items:center; font-size:12px; font-weight:800; color:var(--text-2); }
  .ai-cred-top b { font-family:'Poppins',sans-serif; color:var(--primary-dark); }
  .ai-cred-bar { height:9px; border-radius:999px; background:rgba(0,0,0,.07); overflow:hidden; margin:8px 0 6px; }
  .ai-cred-bar > i { display:block; height:100%; border-radius:999px; transform-origin:left; animation:pmBarX 1s var(--ease-out) both;
    background:linear-gradient(90deg,#34D399,#15803D); box-shadow:0 0 10px rgba(52,211,153,.5); }
  .ai-cred-sub { font-size:11px; color:var(--text-3); }

  .ai-split-head { font-size:12.5px; font-weight:800; margin-bottom:8px; }
  .ai-split-bar { display:flex; height:14px; border-radius:999px; overflow:hidden; background:var(--bg-2); }
  .ai-split-bar .seg { transition:width .9s var(--ease-out); }
  .ai-split-bar .seg.subj { background:linear-gradient(90deg,#A78BFA,#6D28D9); }
  .ai-split-bar .seg.other { background:linear-gradient(90deg,#FBBF24,#B45309); }
  .ai-split-legend { display:flex; flex-wrap:wrap; gap:8px 16px; margin-top:9px; font-size:12px; color:var(--text-2); }
  .ai-split-legend i { width:10px; height:10px; border-radius:3px; display:inline-block; margin-right:5px; vertical-align:-1px; }
  .ai-split-legend i.subj{background:#6D28D9} .ai-split-legend i.other{background:#B45309}
  .ai-split-legend b { color:var(--text); font-weight:800; }
  .ai-open { display:inline-flex; align-items:center; justify-content:center; gap:8px; margin-top:auto; padding:12px; border-radius:12px;
    font-size:13px; font-weight:800; color:#fff; text-decoration:none; background:linear-gradient(135deg,#5A1320,#2A0E13);
    box-shadow:0 8px 18px rgba(42,14,19,.28); transition:.15s; }
  .ai-open:hover { filter:brightness(1.12); transform:translateY(-1px); }
  .pf-stat { padding:18px; border-radius:18px; display:flex; flex-direction:column; gap:6px; }
  .pf-stat .ic { width:44px; height:44px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:21px; box-shadow:inset 0 1px 0 rgba(255,255,255,.5); }
  .pf-stat .v { font-family:'Poppins',sans-serif; font-size:26px; font-weight:900; letter-spacing:-.02em; }
  .pf-stat .l { font-size:12px; color:var(--text-2); font-weight:600; }

  /* report table */
  .rep-wrap { border-radius:18px; overflow:hidden auto; border:1px solid var(--border-2); max-height:330px; }
  .rep-table { width:100%; border-collapse:collapse; font-size:13px; }
  .rep-table th { text-align:left; font-size:10.5px; font-weight:800; letter-spacing:.5px; text-transform:uppercase; color:var(--text-3);
    padding:10px 14px; background:var(--bg-2); white-space:nowrap; position:sticky; top:0; z-index:1; }
  .rep-table td { padding:10px 14px; border-top:1px solid var(--border-2); }
  .rep-table tr:hover td { background:var(--primary-light); }
  .rep-q { font-weight:800; } .rep-sub { font-size:12px; color:var(--text-3); }
  .rep-score { font-family:'Poppins',sans-serif; font-weight:900; }
  .rep-pill { font-size:11px; font-weight:800; padding:4px 10px; border-radius:999px; white-space:nowrap; }
  .rep-pill.pass { background:var(--success-light); color:var(--success); } .rep-pill.fail { background:var(--danger-light); color:var(--danger); }
  .rep-view { font-size:12px; font-weight:800; color:var(--primary-dark); text-decoration:none; }
  @media (max-width:760px){ .rep-hide { display:none; } }

  /* attendance */
  .att-grid { display:grid; grid-template-columns:240px 1fr; gap:18px; }
  @media (max-width:760px){ .att-grid { grid-template-columns:1fr; } }
  .att-ring { position:relative; width:150px; height:150px; margin:0 auto; }
  .att-ring .n { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; }
  .att-ring .n b { font-family:'Poppins',sans-serif; font-size:32px; font-weight:900; color:#15803D; }
  .att-ring .n s { font-size:11px; color:var(--text-3); text-decoration:none; font-weight:700; }
  .att-legend { display:flex; flex-direction:column; gap:10px; margin-top:8px; }
  .att-leg { display:flex; align-items:center; justify-content:space-between; font-size:13px; }
  .att-leg .d { display:inline-flex; align-items:center; gap:8px; color:var(--text-2); font-weight:600; }
  .att-leg .dot { width:11px; height:11px; border-radius:50%; }
  .att-recent { display:flex; flex-direction:column; gap:8px; }
  .att-row { display:flex; align-items:center; justify-content:space-between; padding:11px 14px; border-radius:12px; background:var(--bg); border:1px solid var(--border-2); font-size:13px; }
  .att-tag { font-size:11px; font-weight:800; padding:3px 10px; border-radius:999px; }

  .empty-mini { text-align:center; padding:30px 18px; color:var(--text-3); }
  .empty-mini .e { font-size:38px; }
</style>
@endpush

@section('content')
{{-- ── Hero with full details ── --}}
<div class="pf-hero">
  <div class="pf-hero-top">
    @if($student->avatar)
      <img class="pf-avatar" src="{{ $student->avatar }}" alt="{{ $student->name }}"/>
    @else
      <div class="pf-avatar">{{ strtoupper(mb_substr($student->name, 0, 1)) }}</div>
    @endif
    <div>
      <span class="pf-role">🎓 {{ $student->role?->label() ?? __('Student') }}</span>
      <div class="pf-name">{{ $student->name }}</div>
      <div style="font-size:13px;color:rgba(255,255,255,.7);margin-top:4px;">⭐ {{ number_format($xpVal) }} XP · {{ __('Level') }} {{ $level }} · 🔥 {{ $streak_days }} {{ __('day streak') }}</div>
    </div>
    <div class="pf-actions">
      <a href="{{ route('student.profile.report') }}" class="pf-btn gold">⬇ {{ __('Download Report') }}</a>
      <a href="{{ route('student.settings') }}" class="pf-btn ghost">✏️ {{ __('Edit Profile') }}</a>
    </div>
  </div>
  <div class="pf-details">
    <div class="pf-det"><div class="l">{{ __('Grade') }}</div><div class="v">{{ $student->grade ? __('Grade').' '.$student->grade : '—' }}{{ $student->section ? ' · '.$student->section : '' }}</div></div>
    <div class="pf-det"><div class="l">{{ __('Board / Syllabus') }}</div><div class="v">{{ $board ?? ($student->syllabus?->name ?? '—') }}</div></div>
    <div class="pf-det"><div class="l">{{ $isIndividual ? __('Membership') : __('School') }}</div><div class="v">{{ $isIndividual ? __('Individual Learner') : ($student->school?->name ?? 'Bodhira.ai') }}</div></div>
    <div class="pf-det"><div class="l">{{ __('Email') }}</div><div class="v">{{ $student->email ?? '—' }}</div></div>
    <div class="pf-det"><div class="l">{{ __('Phone') }}</div><div class="v">{{ $student->phone ?? '—' }}</div></div>
    <div class="pf-det"><div class="l">{{ __('Member Since') }}</div><div class="v">{{ $student->created_at?->format('M Y') ?? '—' }}</div></div>
  </div>
</div>

{{-- ── Statistics ── --}}
<div class="sec-head"><h2>📊 {{ __('Statistics') }}</h2></div>
<div class="pf-stats">
  <div class="card pf-stat"><div class="ic" style="background:#FEF3C7;color:#B45309;">⭐</div><div class="v">{{ number_format($xpVal) }}</div><div class="l">{{ __('XP · Level') }} {{ $level }}</div></div>
  <div class="card pf-stat"><div class="ic" style="background:#FFE4E6;color:#BE123C;">🔥</div><div class="v">{{ $streak_days }}</div><div class="l">{{ __('Day Streak') }}</div></div>
  <div class="card pf-stat"><div class="ic" style="background:#DCFCE7;color:#15803D;">✅</div><div class="v">{{ $lessons_completed }}</div><div class="l">{{ __('Lessons Done') }}</div></div>
  <div class="card pf-stat"><div class="ic" style="background:#EDE9FE;color:#6D28D9;">📋</div><div class="v">{{ $quizzes_attempted }}</div><div class="l">{{ __('Quizzes Taken') }}</div></div>
  <div class="card pf-stat"><div class="ic" style="background:#DBEAFE;color:#1D4ED8;">🎯</div><div class="v">{{ $avg_score_percent }}%</div><div class="l">{{ __('Average Score') }}</div></div>
  <div class="card pf-stat"><div class="ic" style="background:#F0DFC2;color:#A87840;">🏅</div><div class="v">{{ $badges_count }}</div><div class="l">{{ __('Badges Earned') }}</div></div>
</div>

{{-- ── Quiz / Test reports ── --}}
<div class="sec-head">
  <h2>📝 {{ __('Test & Quiz Reports') }}</h2>
  <a href="{{ route('student.profile.report') }}" class="act">⬇ {{ __('Download all (PDF)') }}</a>
</div>
@if($attempts->isNotEmpty())
  <div class="card" style="padding:0;">
    <div class="rep-wrap" style="border:none;">
      <table class="rep-table">
        <thead><tr>
          <th>{{ __('Test') }}</th><th class="rep-hide">{{ __('Subject') }}</th><th>{{ __('Score') }}</th>
          <th>{{ __('Result') }}</th><th class="rep-hide">{{ __('Date') }}</th><th></th>
        </tr></thead>
        <tbody>
          @foreach($attempts as $a)
            @php
              $pct = $a->total_marks > 0 ? (int) round($a->score / $a->total_marks * 100) : 0;
              $passed = $a->quiz && $a->score >= $a->quiz->pass_marks;
            @endphp
            <tr>
              <td><div class="rep-q">{{ $a->quiz?->title ?? __('Quiz') }}</div><div class="rep-sub rep-hide">{{ $a->quiz?->subject?->name }}</div></td>
              <td class="rep-hide">{{ $a->quiz?->subject?->name ?? '—' }}</td>
              <td><span class="rep-score" style="color:{{ $passed ? 'var(--success)' : 'var(--danger)' }};">{{ $a->score }}/{{ $a->total_marks }}</span> <span style="color:var(--text-3);font-size:12px;">({{ $pct }}%)</span></td>
              <td><span class="rep-pill {{ $passed ? 'pass' : 'fail' }}">{{ $passed ? '✓ '.__('Passed') : '✗ '.__('Failed') }}</span></td>
              <td class="rep-hide" style="color:var(--text-3);">{{ $a->submitted_at?->format('M j, Y') }}</td>
              <td style="text-align:right;"><a href="{{ route('student.quiz.result', $a) }}" class="rep-view">{{ __('View') }} →</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@else
  <div class="card"><div class="empty-mini"><div class="e">📝</div><div style="font-weight:800;margin-top:6px;">{{ __('No test reports yet') }}</div><div style="font-size:13px;margin-top:4px;">{{ __('Take a quiz to see your results here.') }}</div></div></div>
@endif

{{-- ── Attendance + AI usage ── --}}
<div class="pf-two" style="margin-top:4px;">
  <div style="display:flex;flex-direction:column;">
    <div class="sec-head"><h2>🗓 {{ __('Attendance') }}</h2></div>
    <div class="card card-pad-lg" style="height:100%;">
      @if($attendance['total'] > 0)
        <div id="att-cal" data-records='@json($attendance['records'])'>
          <div class="cal-head">
            <button type="button" class="cal-nav" data-dir="-1" aria-label="{{ __('Previous month') }}">‹</button>
            <div class="cal-title" id="cal-title">—</div>
            <button type="button" class="cal-nav" data-dir="1" aria-label="{{ __('Next month') }}">›</button>
          </div>
          <div class="cal-week"><span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span></div>
          <div class="cal-grid" id="cal-grid"></div>
          <div class="cal-legend">
            <span><i class="present"></i>{{ __('Present') }}</span><span><i class="absent"></i>{{ __('Absent') }}</span>
            <span><i class="late"></i>{{ __('Late') }}</span><span><i class="excused"></i>{{ __('Excused') }}</span>
          </div>
          <div class="cal-foot">📊 {{ $attendance['percent'] }}% {{ __('present') }} · {{ $attendance['total'] }} {{ __('days tracked') }}</div>
        </div>
      @else
        <div class="empty-mini"><div class="e">🗓</div><div style="font-weight:800;margin-top:6px;">{{ __('No attendance records') }}</div><div style="font-size:13px;margin-top:4px;">{{ $isIndividual ? __('Attendance applies to school programs.') : __('Your attendance will appear here.') }}</div></div>
      @endif
    </div>
  </div>

  <div style="display:flex;flex-direction:column;">
    <div class="sec-head"><h2>🤖 {{ __('AI Tutor Usage') }}</h2></div>
    <div class="card card-pad-lg ai-card" style="height:100%;">
      <div class="ai-bot"><span class="bot-face">🤖</span><span class="bot-ring"></span><span class="bot-ring r2"></span></div>

      <div class="ai-twin">
        <div class="ai-mini"><div class="ic" style="background:#EDE9FE;color:#6D28D9;">💬</div><div><div class="v">{{ number_format($aiUsage['sessions']) }}</div><div class="l">{{ __('Conversations') }}</div></div></div>
        <div class="ai-mini"><div class="ic" style="background:#DBEAFE;color:#1D4ED8;">✉️</div><div><div class="v">{{ number_format($aiUsage['messages']) }}</div><div class="l">{{ __('Messages') }}</div></div></div>
      </div>

      {{-- Remaining credits --}}
      <div class="ai-credits">
        <div class="ai-cred-top"><span>⚡ {{ __('AI Credits Left Today') }}</span><b>{{ number_format($aiUsage['remaining']) }} / {{ number_format($aiUsage['limit']) }}</b></div>
        <div class="ai-cred-bar"><i style="width:{{ max(2, 100 - $aiUsage['used_percent']) }}%"></i></div>
        <div class="ai-cred-sub">{{ $aiUsage['used_percent'] }}% {{ __('used') }} · {{ number_format($aiUsage['tokens']) }} {{ __('tokens spent') }} · {{ __('resets tomorrow') }}</div>
      </div>

      {{-- What he asks about --}}
      <div class="ai-split">
        <div class="ai-split-head"><span>🎯 {{ __('What you ask about') }}</span></div>
        <div class="ai-split-bar">
          <span class="seg subj" style="width:{{ $aiUsage['subject_pct'] }}%"></span>
          <span class="seg other" style="width:{{ $aiUsage['other_pct'] }}%"></span>
        </div>
        <div class="ai-split-legend">
          <span><i class="subj"></i> {{ __('Subject doubts') }} <b>{{ $aiUsage['subject_pct'] }}%</b> ({{ $aiUsage['subject_count'] }})</span>
          <span><i class="other"></i> {{ __('Other doubts') }} <b>{{ $aiUsage['other_pct'] }}%</b> ({{ $aiUsage['other_count'] }})</span>
        </div>
      </div>

      <a href="{{ route('student.ai') }}" class="ai-open">{{ __('Open AI Doubt Solver') }} →</a>
    </div>
  </div>
</div>

{{-- ── Achievements ── --}}
<div class="sec-head">
  <h2>🏅 {{ __('Recent Achievements') }}</h2>
  <a href="{{ route('student.badges') }}" class="act">{{ __('View all badges') }} →</a>
</div>
<div class="card card-pad-lg">
  @if($achievements->isEmpty())
    <div class="empty-mini"><div class="e">🏆</div><div style="font-weight:800;margin-top:6px;">{{ __('Start your journey!') }}</div><div style="font-size:13px;margin-top:4px;">{{ __('Complete lessons and quizzes to earn badges.') }}</div></div>
  @else
    <div class="pf-badges">
      @foreach($achievements as $a)
        @php $tier = $a->meta['tier'] ?? 'bronze'; $tm = \App\Support\BadgeCatalog::tier($tier); [$s1,$s2,$s3] = $tm['stops']; @endphp
        <div class="pf-badge" style="--t1:{{ $s1 }};--t2:{{ $s2 }};--t3:{{ $s3 }};--glow:{{ $tm['glow'] }};" tabindex="0" title="{{ $a->meta['desc'] ?? $a->title }}">
          <div class="pf-medal"><span>{{ $a->icon ?? '🏆' }}</span></div>
          <div class="pf-b-title">{{ $a->title }}</div>
          <div class="pf-b-tier">{{ $tm['label'] }}@if(!empty($a->meta['xp'])) · +{{ $a->meta['xp'] }} XP @endif</div>
          <div class="pf-b-date">{{ $a->earned_at?->diffForHumans() }}</div>
        </div>
      @endforeach
    </div>
  @endif
</div>

<style>
  .pf-badges { display:flex; flex-wrap:wrap; gap:14px; justify-content:center; }
  .pf-badge { flex:1 1 150px; max-width:210px; position:relative; display:flex; flex-direction:column; align-items:center; text-align:center; padding:18px 14px; border-radius:18px;
    border:1px solid var(--border-2); background:linear-gradient(180deg, color-mix(in srgb,var(--t1) 14%, var(--card)), var(--card));
    box-shadow:var(--shadow-sm); transition:transform .25s cubic-bezier(.22,1,.36,1), box-shadow .25s, border-color .25s;
    animation:pmPop .5s var(--ease-spring) both; }
  .pf-badge:nth-child(2){animation-delay:.06s} .pf-badge:nth-child(3){animation-delay:.12s} .pf-badge:nth-child(4){animation-delay:.18s}
  .pf-badge:nth-child(5){animation-delay:.24s} .pf-badge:nth-child(6){animation-delay:.30s} .pf-badge:nth-child(n+7){animation-delay:.36s}
  .pf-badge:hover, .pf-badge:focus { transform:translateY(-5px) rotate(-1deg); box-shadow:0 18px 36px rgba(42,14,19,.16), 0 0 30px var(--glow); border-color:var(--t2); outline:none; }
  .pf-medal { position:relative; overflow:hidden; width:62px; height:62px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:30px; margin-bottom:10px;
    background:radial-gradient(60% 55% at 35% 28%, #fff, var(--t1) 26%, var(--t2) 62%, var(--t3) 100%);
    box-shadow:inset 0 3px 7px rgba(255,255,255,.6), inset 0 -6px 14px rgba(0,0,0,.28), 0 8px 20px rgba(0,0,0,.18), 0 0 0 4px color-mix(in srgb,var(--t2) 80%, #000 4%), 0 0 0 6px color-mix(in srgb,var(--t3) 60%, #000);
    animation:pfFloat 4s ease-in-out infinite; }
  .pf-badge:nth-child(odd) .pf-medal { animation-delay:.4s; }
  @keyframes pfFloat { 0%,100%{ transform:translateY(0); } 50%{ transform:translateY(-5px); } }
  .pf-medal::after { content:""; position:absolute; top:-30%; left:-60%; width:45%; height:160%; pointer-events:none;
    background:linear-gradient(100deg,transparent,rgba(255,255,255,.7),transparent); transform:rotate(18deg); animation:pfShine 3.6s ease-in-out infinite; }
  @keyframes pfShine { 0%{ left:-60%; } 45%,100%{ left:150%; } }
  .pf-medal span { position:relative; z-index:1; transition:transform .25s cubic-bezier(.34,1.56,.64,1); } .pf-badge:hover .pf-medal span { transform:scale(1.16) rotate(8deg); }
  .pf-b-title { font-size:13.5px; font-weight:800; } .pf-b-tier { font-size:11px; font-weight:800; color:var(--t3); margin-top:3px; text-transform:uppercase; }
  .pf-b-date { font-size:11px; color:var(--text-3); margin-top:7px; }
</style>

@push('scripts')
<script>
(function () {
  var cal = document.getElementById('att-cal');
  if (!cal) return;
  var records = {};
  try { records = JSON.parse(cal.getAttribute('data-records') || '{}'); } catch (e) {}
  var grid = document.getElementById('cal-grid');
  var title = document.getElementById('cal-title');
  var months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
  var view = new Date(); view.setDate(1);
  function pad(n){ return n < 10 ? '0' + n : '' + n; }
  function render() {
    var y = view.getFullYear(), m = view.getMonth();
    title.textContent = months[m] + ' ' + y;
    var first = new Date(y, m, 1).getDay();          // 0 = Sunday
    var days = new Date(y, m + 1, 0).getDate();
    var today = new Date();
    var tstr = today.getFullYear() + '-' + pad(today.getMonth() + 1) + '-' + pad(today.getDate());
    var h = '';
    for (var i = 0; i < first; i++) h += '<div class="cal-cell empty"></div>';
    for (var d = 1; d <= days; d++) {
      var date = y + '-' + pad(m + 1) + '-' + pad(d);
      var st = records[date];
      var cls = 'cal-cell' + (st ? (' has ' + st) : '') + (date === tstr ? ' today' : '');
      var label = st ? (st.charAt(0).toUpperCase() + st.slice(1)) : '';
      h += '<div class="' + cls + '" title="' + date + (label ? ' — ' + label : '') + '">' + d + '</div>';
    }
    grid.innerHTML = h;
  }
  cal.querySelectorAll('.cal-nav').forEach(function (b) {
    b.addEventListener('click', function () { view.setMonth(view.getMonth() + parseInt(b.dataset.dir, 10)); render(); });
  });
  render();

  // compact "last 28 days" strip
  var strip = document.getElementById('att-strip');
  if (strip) {
    var h = '', day = new Date(); day.setDate(day.getDate() - 27);
    for (var k = 0; k < 28; k++) {
      var ds = day.getFullYear() + '-' + pad(day.getMonth() + 1) + '-' + pad(day.getDate());
      var s = records[ds];
      h += '<i class="' + (s || '') + '" title="' + ds + (s ? ' — ' + s : '') + '"></i>';
      day.setDate(day.getDate() + 1);
    }
    strip.innerHTML = h;
  }

  // calendar toggle
  var tgl = document.getElementById('att-toggle');
  if (tgl) tgl.addEventListener('click', function () {
    var open = cal.style.display !== 'none';
    cal.style.display = open ? 'none' : 'block';
    tgl.textContent = (open ? '📅 ' : '✕ ') + (open ? @json(__('View full calendar')) : @json(__('Hide calendar')));
  });
})();
</script>
@endpush
@endsection
