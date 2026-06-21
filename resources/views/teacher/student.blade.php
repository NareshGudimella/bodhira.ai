@extends('layouts.teacher')
@section('title', $student->name)

@push('head')
<style>
  /* ── Breadcrumbs ── */
  .breadcrumbs { font-size: 12px; color: var(--text-2); margin-bottom: 12px; font-weight: 600; }
  .breadcrumbs a { color: var(--primary-dark); }
  .breadcrumbs .sep { margin: 0 8px; color: var(--text-3); }

  /* ── Hero card ── */
  .hero-card { background: linear-gradient(135deg, #1A0A0C 0%, #2A0E13 50%, #3D1520 100%); color: #fff;
    border-radius: 22px; padding: 26px 30px; position: relative; overflow: hidden;
    box-shadow: 0 24px 60px rgba(42,14,19,.24), 0 6px 16px rgba(42,14,19,.12); margin-bottom: 22px;
    display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
  .hero-card::before { content: ""; position: absolute; inset: 0; background: radial-gradient(80% 70% at 100% 0%, rgba(196,149,96,.4), transparent 55%); }
  .hero-card::after  { content: ""; position: absolute; right: -40px; bottom: -60px; width: 240px; height: 240px; border-radius: 50%; background: radial-gradient(circle, rgba(196,149,96,.18), transparent 70%); }
  .hero-card > * { position: relative; z-index: 1; }

  /* ── Metric grid ── */
  .metric-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 22px; }
  .metric-card { position: relative; display: flex; flex-direction: column; gap: 8px; padding: 18px; border-radius: 18px;
    background: var(--card); border: 1px solid var(--border-2); box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55);
    transition: .18s; overflow: hidden; }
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

  /* ── Section head ── */
  .section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 14px; }
  .section-head h2 { font-size: 18px; font-weight: 800; letter-spacing: -.01em; }

  /* ── Two-col grid ── */
  .t-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  @media (max-width: 1100px) { .t-grid-2 { grid-template-columns: 1fr; } }

  /* ── Card ── */
  .t-card { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; padding: 20px;
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); }

  /* ── Subject grid ── */
  .subject-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 22px; }
  @media (max-width: 860px) { .subject-grid { grid-template-columns: repeat(2, 1fr); } }
  @media (max-width: 560px) { .subject-grid { grid-template-columns: 1fr; } }

  .subject-card { display: flex; flex-direction: column; gap: 6px; min-height: 150px; padding: 16px; border-radius: 16px;
    background: var(--card); border: 1px solid var(--border-2); box-shadow: var(--shadow-sm); transition: .18s; }
  .subject-card:hover { transform: translateY(-2px); border-color: var(--primary); box-shadow: var(--shadow-md); }
  .subject-card .sc-top { display: flex; align-items: center; justify-content: space-between; }
  .subject-card .sc-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center;
    justify-content: center; font-size: 22px; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .subject-card .sc-name { font-size: 15px; font-weight: 800; }
  .subject-card .sc-meta { font-size: 12px; color: var(--text-2); }
  .subject-card .sc-score { font-family: 'Poppins', sans-serif; font-size: 28px; font-weight: 900; letter-spacing: -0.02em; margin-top: 2px; }

  /* ── Progress bar ── */
  .progress-wrap { width: 100%; height: 7px; background: var(--bg-2); border-radius: 999px; overflow: hidden; margin-top: 8px; }
  .progress-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, var(--primary), var(--primary-dark)); box-shadow: 0 0 8px rgba(196,149,96,.4); }

  /* ── Pills ── */
  .pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; }
  .pill-green { background: var(--success-light); color: var(--success); }
  .pill-amber { background: var(--warning-light); color: var(--warning); }
  .pill-rose  { background: var(--danger-light); color: var(--danger); }

  /* ── Row card ── */
  .row-card { display: flex; align-items: center; gap: 15px; padding: 14px 18px; background: var(--card);
    border: 1px solid var(--border-2); border-radius: 16px; box-shadow: var(--shadow-sm); margin-bottom: 10px; }
  .row-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
    font-size: 20px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .row-body { flex: 1; min-width: 0; }
  .row-body .t { font-size: 14px; font-weight: 800; }
  .row-body .m { font-size: 12px; color: var(--text-2); margin-top: 3px; }

  /* ── Attendance tally ── */
  .att-tally { display: flex; gap: 10px; flex-wrap: wrap; }
  .att-cell { flex: 1; min-width: 70px; text-align: center; padding: 12px 8px; background: var(--bg-2); border-radius: 12px; }
  .att-cell .av { font-family: 'Poppins', sans-serif; font-size: 26px; font-weight: 900; }
  .att-cell .al { font-size: 10px; font-weight: 700; letter-spacing: .5px; color: var(--text-3); text-transform: uppercase; margin-top: 2px; }

  /* ── Btn ── */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; }
  .btn-primary { background: linear-gradient(135deg, #D8A86C, var(--primary)); color: var(--brand); box-shadow: 0 6px 16px rgba(196,149,96,.4); }
  .btn-ghost   { background: var(--bg-2); color: var(--text); }
  .btn-sm      { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }

  /* ── Empty state ── */
  .t-empty { text-align: center; padding: 24px 20px; background: linear-gradient(160deg,#fff,var(--bg-2));
    border: 1px dashed var(--border); border-radius: 18px; font-size: 13px; color: var(--text-3); margin-bottom: 20px; }

  /* ── Avatars ── */
  .av-img,.av-init{width:46px;height:46px;border-radius:50%;flex-shrink:0;object-fit:cover;display:flex;align-items:center;justify-content:center;font-family:'Poppins',sans-serif;font-weight:800;color:#fff;font-size:17px;box-shadow:0 3px 8px rgba(42,14,19,.18);}
  .av-xl{width:96px;height:96px;border-radius:50%;object-fit:cover;display:flex;align-items:center;justify-content:center;font-family:'Poppins',sans-serif;font-weight:900;color:#fff;font-size:36px;flex-shrink:0;box-shadow:0 6px 18px rgba(42,14,19,.28);border:2px solid rgba(255,255,255,.18);}
</style>
@endpush

@section('content')
@php
  $ratingColors = [
    'strong' => ['bg' => 'var(--success-light)', 'c' => 'var(--success)'],
    'fair'   => ['bg' => 'var(--warning-light)', 'c' => 'var(--warning)'],
    'weak'   => ['bg' => 'var(--danger-light)',  'c' => 'var(--danger)'],
  ];
@endphp

{{-- ── Breadcrumbs ── --}}
<div class="breadcrumbs">
  <a href="{{ route('teacher.classes') }}">My Classes</a>
  <span class="sep">/</span>
  <span>{{ $student->name }}</span>
</div>

{{-- ── Hero: identity ── --}}
<div class="hero-card">
  @if($student->avatar)
    <img class="av-xl" src="{{ $student->avatar }}" alt="{{ $student->name }}">
  @else
    <div class="av-xl" style="background:linear-gradient(135deg,rgba(196,149,96,.55),rgba(196,149,96,.2));color:#F5E6CE;">{{ strtoupper(mb_substr($student->name, 0, 1)) }}</div>
  @endif
  <div style="flex:1;min-width:200px;">
    <div style="font-size:12px;font-weight:700;letter-spacing:1.5px;opacity:.7;">STUDENT PROFILE</div>
    <div style="font-family:'Poppins',sans-serif;font-size:26px;font-weight:800;margin-top:4px;">{{ $student->name }}</div>
    <div style="opacity:.8;margin-top:6px;font-size:14px;">
      Grade {{ $student->grade ?? '—' }}
      @if($student->school) · {{ $student->school->name }} @endif
      @if($student->gender) · {{ ucfirst($student->gender) }} @endif
    </div>
    <div style="display:flex;gap:16px;flex-wrap:wrap;margin-top:10px;font-size:13px;opacity:.75;">
      @if($student->email)<span>✉️ {{ $student->email }}</span>@endif
      @if($student->phone)<span>📞 {{ $student->phone }}</span>@endif
      <span>🕑 Last login: {{ $student->last_login_at?->diffForHumans() ?? 'never' }}</span>
    </div>
  </div>
</div>

{{-- ── Key stats ── --}}
<div class="metric-grid">
  <div class="metric-card">
    <div class="mc-icon i-green">✅</div>
    <div class="mc-label">Attendance</div>
    <div class="mc-value" style="color: {{ $stats['attendance_percent'] >= 75 ? 'var(--success)' : 'var(--danger)' }};">{{ $stats['attendance_percent'] }}%</div>
    <div class="mc-note">{{ $stats['attendance_percent'] >= 75 ? 'Good standing' : 'Below 75% threshold' }}</div>
    <div class="progress-wrap">
      <div class="progress-fill" style="width: {{ $stats['attendance_percent'] }}%;"></div>
    </div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-amber">🎯</div>
    <div class="mc-label">Avg Quiz Score</div>
    <div class="mc-value">{{ $stats['avg_quiz_percent'] }}%</div>
    <div class="mc-note">Quiz performance</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-blue">📚</div>
    <div class="mc-label">Lessons Completed</div>
    <div class="mc-value">{{ $stats['lessons_completed'] }}</div>
    <div class="mc-note">Total lessons done</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-rose">📝</div>
    <div class="mc-label">Pending Assignments</div>
    <div class="mc-value" style="color: {{ $stats['pending_assignments'] > 0 ? 'var(--warning)' : 'var(--text)' }};">{{ $stats['pending_assignments'] }}</div>
    <div class="mc-note">{{ $stats['pending_assignments'] > 0 ? 'Needs attention' : 'All caught up' }}</div>
  </div>
</div>

{{-- ── Subject performance ── --}}
<div class="section-head">
  <h2>📊 Subject Performance</h2>
  @if($overall_avg)<span style="font-size:13px;font-weight:700;color:var(--text-2);">Overall avg: {{ $overall_avg }}%</span>@endif
</div>

@if(empty($subjects))
  <div class="t-empty">No quiz attempts yet to show performance.</div>
@else
  <div class="subject-grid">
    @foreach($subjects as $row)
      @php
        $color  = $row['color'] ?: '#C49560';
        $rating = $row['rating'];
        $rc     = $ratingColors[$rating] ?? $ratingColors['weak'];
      @endphp
      <div class="subject-card">
        <div class="sc-top">
          <div class="sc-icon" style="background: {{ $color }}20; color: {{ $color }};">{{ $row['icon'] ?: '📘' }}</div>
          <span class="pill" style="background:{{ $rc['bg'] }};color:{{ $rc['c'] }};">{{ ucfirst($rating) }}</span>
        </div>
        <div class="sc-name">{{ $row['subject'] }}</div>
        <div class="sc-meta">{{ $row['attempts'] }} attempts · highest {{ $row['highest'] }}</div>
        <div class="sc-score" style="color: {{ $color }};">{{ $row['avg_percent'] }}%</div>
        <div class="progress-wrap" style="margin-top:auto;">
          <div class="progress-fill" style="width: {{ $row['avg_percent'] }}%; background: {{ $color }};"></div>
        </div>
      </div>
    @endforeach
  </div>
@endif

{{-- ── Two-column: attendance + lessons | parents + quiz scores + AI activity ── --}}
<div class="t-grid-2">

  <div>
    {{-- Attendance breakdown ── --}}
    <div class="section-head"><h2>🗓️ Attendance · {{ $attendance['month_label'] }}</h2></div>
    <div class="t-card" style="margin-bottom:20px;">
      <div class="att-tally">
        @foreach(['present' => 'var(--success)', 'absent' => 'var(--danger)', 'late' => 'var(--warning)', 'excused' => 'var(--text-3)'] as $key => $c)
          <div class="att-cell">
            <div class="av" style="color:{{ $c }};">{{ $attendance['totals'][$key] }}</div>
            <div class="al">{{ $key }}</div>
          </div>
        @endforeach
      </div>
    </div>

    {{-- Recent lessons ── --}}
    <div class="section-head"><h2>📖 Recent Lessons</h2></div>
    @if(empty($recent_lessons))
      <div class="t-empty">No lessons started yet.</div>
    @else
      @php
        $lsnPalette = [
          ['#DBEAFE','#1D4ED8','#60A5FA'], ['#EDE9FE','#7C3AED','#A78BFA'],
          ['#DCFCE7','#15803D','#4ADE80'], ['#FEF3C7','#B45309','#FBBF24'],
        ];
      @endphp
      <div class="sx-grid4">
        @foreach($recent_lessons as $i => $l)
          @php [$soft,$mid,$light] = $lsnPalette[$i % count($lsnPalette)]; @endphp
          <div class="ccard" style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
            <span class="accent"></span>
            <div class="ctop">
              <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">📖</div>
              <span class="cbadge" style="background:{{ $soft }};color:{{ $mid }};">{{ $l['progress'] }}%</span>
            </div>
            <div class="ctitle">{{ $l['title'] }}</div>
            <div class="cmeta"><span>📚 {{ $l['subject'] }}</span><span>🕑 {{ $l['last_viewed_at'] }}</span></div>
            <div class="progress-wrap" style="margin-top:10px;">
              <div class="progress-fill" style="width: {{ $l['progress'] }}%;{{ $l['status'] === 'completed' ? 'background:linear-gradient(90deg,#34D399,#15803D);' : '' }}"></div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>

  <div>
    {{-- Parent / guardian ── --}}
    <div class="section-head"><h2>👪 Parent / Guardian</h2></div>
    @if(empty($parents))
      <div class="t-empty">No parent linked to this student.</div>
    @else
      @foreach($parents as $p)
        <div class="t-card" style="margin-bottom:12px;">
          <div style="display:flex;align-items:center;gap:12px;">
            @if(!empty($p['avatar']))
              <img class="av-img" src="{{ $p['avatar'] }}" alt="{{ $p['name'] }}">
            @else
              <div class="av-init" style="background:linear-gradient(135deg,#A78BFA,#6D28D9);">{{ strtoupper(mb_substr($p['name'], 0, 1)) }}</div>
            @endif
            <div style="flex:1;min-width:0;">
              <div style="font-size:15px;font-weight:800;">{{ $p['name'] }}</div>
              <div style="font-size:12px;color:var(--text-2);">{{ $p['relation'] ? ucfirst($p['relation']) : 'Guardian' }}</div>
            </div>
          </div>
          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;">
            <a class="btn btn-primary btn-sm" href="{{ route('chat.with.parent', $student->id) }}">💬 Chat</a>
            @if($p['phone'])<a class="btn btn-ghost btn-sm" href="tel:{{ $p['phone'] }}">📞 Call</a>@endif
            @if($p['email'])<a class="btn btn-ghost btn-sm" href="mailto:{{ $p['email'] }}">✉️ Email</a>@endif
          </div>
          @if($p['phone'] || $p['email'])
            <div style="font-size:12px;color:var(--text-3);margin-top:10px;">
              {{ $p['phone'] }}{{ $p['phone'] && $p['email'] ? ' · ' : '' }}{{ $p['email'] }}
            </div>
          @endif
        </div>
      @endforeach
    @endif

    {{-- Recent quiz scores ── --}}
    <div class="section-head" style="margin-top:22px;"><h2>✏️ Recent Quiz Scores</h2></div>
    @if(empty($recent_quizzes))
      <div class="t-empty">No quizzes taken yet.</div>
    @else
      @php
        $qzPalette = [
          ['#FEF3C7','#B45309','#FBBF24'], ['#EDE9FE','#7C3AED','#A78BFA'],
          ['#DCFCE7','#15803D','#4ADE80'], ['#FCE7F3','#BE185D','#F472B6'],
        ];
      @endphp
      <div class="sx-grid4">
        @foreach($recent_quizzes as $i => $q)
          @php [$soft,$mid,$light] = $qzPalette[$i % count($qzPalette)]; @endphp
          <div class="ccard" style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
            <span class="accent"></span>
            <div class="ctop">
              <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">✏️</div>
              <span class="cbadge {{ $q['percent'] >= 60 ? 'pill-green' : 'pill-amber' }}">{{ $q['percent'] }}%</span>
            </div>
            <div class="ctitle">{{ $q['title'] }}</div>
            <div class="cmeta"><span>📚 {{ $q['subject'] }}</span><span>🕑 {{ $q['submitted_at'] }}</span></div>
          </div>
        @endforeach
      </div>
    @endif

    {{-- AI tutor activity ── --}}
    <div class="section-head" style="margin-top:22px;"><h2>🤖 AI Tutor Activity</h2></div>
    @if(empty($ai_activity))
      <div class="t-empty">Hasn't used the AI tutor yet.</div>
    @else
      <div class="sx-grid4">
        @foreach($ai_activity as $a)
          <div class="ccard" style="--c-soft:#EEF2FF;--c-mid:#4338CA;--c-grad:linear-gradient(135deg,#A5B4FC,#4338CA);--c-glow:#4338CA33;">
            <span class="accent"></span>
            <div class="ctop">
              <div class="ctile" style="background:#EEF2FF;color:#4338CA;">🤖</div>
              <span class="cbadge" style="background:#EEF2FF;color:#4338CA;">{{ ucfirst($a['mode']) }}</span>
            </div>
            <div class="ctitle">{{ $a['title'] }}</div>
            <div class="cmeta"><span>💬 {{ $a['messages_count'] }} messages</span><span>🕑 {{ $a['last_at'] }}</span></div>
          </div>
        @endforeach
      </div>
    @endif
  </div>

</div>
@endsection
