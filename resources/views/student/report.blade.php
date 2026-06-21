<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
@php
  $xpVal = (int) $xp; $level = intdiv($xpVal, 70);
  $student->loadMissing('syllabus','school');
  $board = $student->syllabus?->board ?? $student->syllabus?->name;
@endphp
<style>
  * { font-family: DejaVu Sans, sans-serif; }
  body { color: #1A0A0C; font-size: 12px; margin: 0; }
  .head { background: #2A0E13; color: #fff; padding: 22px 26px; }
  .head .brand { font-size: 11px; letter-spacing: 2px; color: #E2B873; text-transform: uppercase; }
  .head h1 { margin: 4px 0 0; font-size: 24px; }
  .head .sub { color: #E8D4B8; font-size: 11px; margin-top: 4px; }
  .wrap { padding: 22px 26px; }
  h2 { font-size: 14px; color: #2A0E13; border-bottom: 2px solid #E2B873; padding-bottom: 5px; margin: 22px 0 10px; }
  table { width: 100%; border-collapse: collapse; }
  .kv td { padding: 5px 8px; font-size: 12px; }
  .kv td.k { color: #6B4A38; width: 32%; font-weight: bold; }
  .stats td { width: 16.6%; text-align: center; padding: 12px 4px; border: 1px solid #E8D4B8; background: #FBF6EF; }
  .stats .v { font-size: 20px; font-weight: bold; color: #2A0E13; }
  .stats .l { font-size: 9px; color: #6B4A38; text-transform: uppercase; }
  .data th { background: #F0E0C8; color: #6B4A38; font-size: 9px; text-transform: uppercase; text-align: left; padding: 8px; }
  .data td { padding: 8px; border-bottom: 1px solid #EEE; font-size: 11px; }
  .pass { color: #15803D; font-weight: bold; } .fail { color: #BE123C; font-weight: bold; }
  .foot { margin-top: 24px; padding-top: 10px; border-top: 1px solid #E8D4B8; font-size: 9px; color: #A8896A; text-align: center; }
</style>
</head>
<body>
<div class="head">
  <div class="brand">Bodhira.ai — Student Report</div>
  <h1>{{ $student->name }}</h1>
  <div class="sub">
    {{ $student->grade ? 'Grade '.$student->grade : '' }}{{ $board ? ' · '.$board : '' }}
    · {{ $student->school?->name ?? 'Individual Learner' }} · Generated {{ $generated_at->format('M j, Y · g:i A') }}
  </div>
</div>

<div class="wrap">
  <h2>Student Details</h2>
  <table class="kv">
    <tr><td class="k">Name</td><td>{{ $student->name }}</td><td class="k">Email</td><td>{{ $student->email ?? '—' }}</td></tr>
    <tr><td class="k">Grade</td><td>{{ $student->grade ? 'Grade '.$student->grade : '—' }}{{ $student->section ? ' · '.$student->section : '' }}</td><td class="k">Phone</td><td>{{ $student->phone ?? '—' }}</td></tr>
    <tr><td class="k">Board / Syllabus</td><td>{{ $board ?? '—' }}</td><td class="k">Member Since</td><td>{{ $student->created_at?->format('M Y') ?? '—' }}</td></tr>
  </table>

  <h2>Statistics</h2>
  <table class="stats"><tr>
    <td><div class="v">{{ number_format($xpVal) }}</div><div class="l">XP · Lvl {{ $level }}</div></td>
    <td><div class="v">{{ $streak_days }}</div><div class="l">Day Streak</div></td>
    <td><div class="v">{{ $lessons_completed }}</div><div class="l">Lessons</div></td>
    <td><div class="v">{{ $quizzes_attempted }}</div><div class="l">Quizzes</div></td>
    <td><div class="v">{{ $avg_score_percent }}%</div><div class="l">Avg Score</div></td>
    <td><div class="v">{{ $badges_count }}</div><div class="l">Badges</div></td>
  </tr></table>

  <h2>Test &amp; Quiz Results ({{ $attempts->count() }})</h2>
  @if($attempts->isNotEmpty())
    <table class="data">
      <thead><tr><th>Test</th><th>Subject</th><th>Score</th><th>%</th><th>Result</th><th>Date</th></tr></thead>
      <tbody>
        @foreach($attempts as $a)
          @php $pct = $a->total_marks > 0 ? (int) round($a->score/$a->total_marks*100) : 0; $passed = $a->quiz && $a->score >= $a->quiz->pass_marks; @endphp
          <tr>
            <td>{{ $a->quiz?->title ?? 'Quiz' }}</td>
            <td>{{ $a->quiz?->subject?->name ?? '—' }}</td>
            <td>{{ $a->score }}/{{ $a->total_marks }}</td>
            <td>{{ $pct }}%</td>
            <td class="{{ $passed ? 'pass' : 'fail' }}">{{ $passed ? 'Passed' : 'Failed' }}</td>
            <td>{{ $a->submitted_at?->format('M j, Y') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @else
    <p style="color:#6B4A38;">No quiz attempts yet.</p>
  @endif

  <h2>Attendance</h2>
  @if($attendance['total'] > 0)
    <table class="stats"><tr>
      <td><div class="v">{{ $attendance['percent'] }}%</div><div class="l">Present</div></td>
      <td><div class="v">{{ $attendance['present'] }}</div><div class="l">Present</div></td>
      <td><div class="v">{{ $attendance['late'] }}</div><div class="l">Late</div></td>
      <td><div class="v">{{ $attendance['excused'] }}</div><div class="l">Excused</div></td>
      <td><div class="v">{{ $attendance['absent'] }}</div><div class="l">Absent</div></td>
      <td><div class="v">{{ $attendance['total'] }}</div><div class="l">Total Days</div></td>
    </tr></table>
  @else
    <p style="color:#6B4A38;">No attendance records.</p>
  @endif

  <h2>AI Tutor Usage</h2>
  <table class="stats"><tr>
    <td><div class="v">{{ number_format($aiUsage['sessions']) }}</div><div class="l">Conversations</div></td>
    <td><div class="v">{{ number_format($aiUsage['messages']) }}</div><div class="l">Messages</div></td>
    <td><div class="v">{{ number_format($aiUsage['tokens']) }}</div><div class="l">Tokens Used</div></td>
  </tr></table>

  <div class="foot">This report was generated by Bodhira.ai on {{ $generated_at->format('M j, Y \a\t g:i A') }}. © {{ $generated_at->format('Y') }} Bodhira.ai.</div>
</div>
</body>
</html>
