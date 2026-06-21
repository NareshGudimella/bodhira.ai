@extends('layouts.student')
@section('title', __('Dashboard'))

@section('content')
@php
  $st   = $stats;
  $perf = $performance ?? null;

  // Greeting
  $greet = now()->hour < 12 ? 'GOOD MORNING' : (now()->hour < 17 ? 'GOOD AFTERNOON' : 'GOOD EVENING');

  // XP / level (70 XP per level)
  $xp        = (int) $st['xp'];
  $levelSize = 70;
  $level     = intdiv($xp, $levelSize);
  $nextAt    = ($level + 1) * $levelSize;
  $toNext    = $nextAt - $xp;
  $levelPct  = $nextAt > 0 ? round($xp / $nextAt * 100) : 0;

  // Weekly sparkline (7 values, Mon→Sun)
  $weekly  = $perf['weekly'] ?? [];
  $weekMax = max(1, collect($weekly)->max('value') ?: 1);

  // Course completion donut
  $total = (int) $st['lessons_total'];
  $done  = (int) $st['lessons_completed'];
  $inprog = min(max(0, $total - $done), count($continue_learning ?? []));
  $notstd = max(0, $total - $done - $inprog);
  $doneP  = $total > 0 ? round($done  / $total * 100) : 0;
  $inP    = $total > 0 ? round($inprog / $total * 100) : 0;
  $nsP    = max(0, 100 - $doneP - $inP);

  // Subject-wise scores
  $subjectScores = $perf['subject_scores'] ?? [];

  // Profile completion
  $u = auth()->user();
  $pfields = [$st && $student['name'] ?? null, $student['avatar'] ?? null, $student['grade'] ?? null, $student['school'] ?? null, $u?->email, $u?->phone ?? null];
  $pfilled = count(array_filter($pfields, fn($v) => !empty($v)));
  $profilePct = (int) round($pfilled / max(1, count($pfields)) * 100);

  // Achievements (derived from real stats)
  $ach = [];
  if (($st['streak_days'] ?? 0) >= 7)        $ach[] = ['🏅', 'Consistency King', $st['streak_days'].' day streak', '+50 XP', '#7C3AED', '#EDE9FE'];
  if (($perf['overall_score'] ?? 0) >= 80)   $ach[] = ['🎯', 'Subject Master', 'Top score '.$perf['overall_score'].'%', '+40 XP', '#1A7A48', '#DCFCE7'];
  if (($st['lessons_completed'] ?? 0) >= 5)  $ach[] = ['⚡', 'Quick Learner', $st['lessons_completed'].' lessons done', '+30 XP', '#C47A20', '#FEF3C7'];
  $ach = array_slice($ach, 0, 3);

  $sparkColors = [
    'subjects'  => ['#A78BFA', '#7C3AED'],
    'completed' => ['#34D399', '#1A7A48'],
    'xp'        => ['#E2B873', '#C49560'],
    'streak'    => ['#FB923C', '#EA580C'],
  ];
@endphp

{{-- ── Greeting ── --}}
@php
  $resume = $continue_learning instanceof \Illuminate\Support\Collection
    ? $continue_learning->first()
    : ($continue_learning[0] ?? null);
@endphp
<div class="dash-greet">
  <div class="dg-eyebrow">{{ __($greet) }}</div>
  <div class="dg-name">{{ $student['name'] }} <span class="dg-wave">👋</span></div>
  <div class="dg-sub">
    @if($total > 0)
      You've completed {{ $done }}/{{ $total }} lessons ({{ $st['completion_percent'] }}%) — keep going!
    @else
      Pick a subject to start your learning streak today.
    @endif
  </div>

  <div class="dg-welcome">
    <span class="wc-chip"><span class="ic">⭐</span> <b class="wc-xp" data-to="{{ $xp }}">0</b>&nbsp;XP · {{ __('Level') }} {{ $level }}</span>
    <span class="wc-chip"><span class="ic">🔥</span> {{ $st['streak_days'] }} {{ __('day streak') }}</span>
    @if($resume)
      <a class="wc-resume" href="{{ route('student.lesson', $resume['lesson_id']) }}">
        <span class="ic">📖</span> {{ __('Jump back into') }} <b>{{ \Illuminate\Support\Str::limit($resume['title'], 38) }}</b> <span class="arr">→</span>
      </a>
    @endif
  </div>
</div>

{{-- ── Sparkline stat cards ── --}}
<div class="s4grid">
  @php
    $cards = [
      ['ico'=>'📚','tone'=>'subjects','label'=>'SUBJECTS','value'=>$st['subjects_count'],'cap'=>'Enrolled Subjects'],
      ['ico'=>'✅','tone'=>'completed','label'=>'COMPLETED','value'=>$done,'cap'=>'Lessons Completed'],
      ['ico'=>'⭐','tone'=>'xp','label'=>'XP POINTS','value'=>number_format($xp),'cap'=>'Total XP Earned'],
      ['ico'=>'🔥','tone'=>'streak','label'=>'STREAK','value'=>$st['streak_days'],'cap'=>'Day Streak'],
    ];
  @endphp
  @foreach($cards as $c)
    @php [$c1,$c2] = $sparkColors[$c['tone']]; @endphp
    <div class="s4card">
      <div class="s4top">
        <div class="s4ico" style="background:rgba(255,255,255,.06);">{{ $c['ico'] }}</div>
        <div class="s4label">{{ __($c['label']) }}</div>
      </div>
      <div class="s4value">{{ $c['value'] }}</div>
      <div class="s4cap">{{ __($c['cap']) }}</div>
      <div class="s4spark">
        @forelse($weekly as $d)
          <div class="s4bar" style="height: {{ max(14, round($d['value'] / $weekMax * 100)) }}%; background: linear-gradient(180deg, {{ $c1 }}, {{ $c2 }});"></div>
        @empty
          @for($i=0;$i<7;$i++)<div class="s4bar" style="height:{{ [40,60,45,80,55,30,50][$i] }}%; background: linear-gradient(180deg, {{ $c1 }}, {{ $c2 }});"></div>@endfor
        @endforelse
      </div>
      <div class="s4days"><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span><span>S</span></div>
    </div>
  @endforeach
</div>

{{-- ── Performance overview ── --}}
<div class="pov-grid">
  <div class="pov-main">
    <div class="card pov-card">
      <div class="pov-head">
        <h2>📊 {{ __('Performance Overview') }}</h2>
        <span class="pov-period">🗓 {{ __('This Week') }} ▾</span>
      </div>

      <div class="pov-row">
        {{-- Donut --}}
        <div class="pov-donut-box">
          <div class="pov-block-t">{{ __('Course Completion Status') }}</div>
          <div class="donut-wrap">
            <div class="donut" style="background: conic-gradient(#1A7A48 0 {{ $doneP }}%, #E0A93B {{ $doneP }}% {{ $doneP + $inP }}%, #E2DACE {{ $doneP + $inP }}% 100%);">
              <div class="donut-hole"><div class="dh-num">{{ $doneP }}%</div><div class="dh-cap">{{ __('Completed') }}</div></div>
            </div>
            <div class="donut-legend">
              <div class="dl"><span class="dot" style="background:#1A7A48"></span> {{ __('Completed') }} <b>{{ $doneP }}% ({{ $done }})</b></div>
              <div class="dl"><span class="dot" style="background:#E0A93B"></span> {{ __('In Progress') }} <b>{{ $inP }}% ({{ $inprog }})</b></div>
              <div class="dl"><span class="dot" style="background:#E2DACE"></span> {{ __('Not Started') }} <b>{{ $nsP }}% ({{ $notstd }})</b></div>
            </div>
          </div>
        </div>

        {{-- Subject score bars --}}
        <div class="pov-bars-box">
          <div class="pov-block-t">{{ __('Performance Overview (Subject-wise Scores)') }}</div>
          @if(count($subjectScores))
            <div class="vbars">
              @foreach($subjectScores as $s)
                <div class="vbar-col">
                  <div class="vbar-pct">{{ $s['percent'] }}%</div>
                  <div class="vbar-track"><div class="vbar-fill" style="height: {{ max(6, $s['percent']) }}%; background: linear-gradient(180deg,#A78BFA,#7C3AED);"></div></div>
                  <div class="vbar-lbl">{{ $s['name'] }}</div>
                </div>
              @endforeach
            </div>
          @else
            <p class="pov-empty">{{ __('Take a quiz to see your subject-wise scores here.') }}</p>
          @endif
        </div>
      </div>

      {{-- Mini metrics --}}
      <div class="pov-mini">
        <div class="pm-card">
          <div class="pm-top"><div class="pm-ico" style="background:#EDE9FE;color:#7C3AED">📘</div><div><div class="pm-lbl">{{ __('ENROLLED SUBJECTS') }}</div><div class="pm-val">{{ $st['subjects_count'] }}</div></div></div>
          <div class="pm-sub">{{ $st['completion_percent'] }}% {{ __('of lessons complete') }}</div>
          <div class="progress-wrap"><div class="progress-fill" style="width:{{ $st['completion_percent'] }}%;background:linear-gradient(90deg,#A78BFA,#7C3AED);"></div></div>
        </div>
        <div class="pm-card">
          <div class="pm-top"><div class="pm-ico" style="background:#FEF3C7;color:#B45309">⭐</div><div><div class="pm-lbl">{{ __('AVERAGE SCORE') }}</div><div class="pm-val">{{ $perf['overall_score'] ?? 0 }}%</div></div></div>
          <div class="pm-sub">{{ __('Keep up the great work!') }}</div>
          <div class="progress-wrap"><div class="progress-fill warning" style="width:{{ $perf['overall_score'] ?? 0 }}%"></div></div>
        </div>
        <div class="pm-card">
          <div class="pm-top"><div class="pm-ico" style="background:#DCFCE7;color:#15803D">🏅</div><div><div class="pm-lbl">{{ __('TOTAL XP EARNED') }}</div><div class="pm-val">{{ number_format($xp) }} XP</div></div></div>
          <div class="pm-sub">{{ __('Level') }} {{ $level }} · {{ __('Next level in') }} {{ $toNext }} XP</div>
          <div class="progress-wrap"><div class="progress-fill success" style="width:{{ $levelPct }}%"></div></div>
        </div>
      </div>
    </div>
  </div>

  {{-- Side column --}}
  <div class="pov-side">
    <div class="card pside-card">
      <div class="pside-t">{{ __('Profile Completion') }}</div>
      @php $pc = max(0, min(100, $profilePct)); $circ = 326.726; $dash = $circ * (1 - $pc/100); @endphp
      <div class="pcomp">
        <svg viewBox="0 0 120 120" width="116" height="116">
          <circle cx="60" cy="60" r="52" fill="none" stroke="var(--bg-2)" stroke-width="11"/>
          <circle cx="60" cy="60" r="52" fill="none" stroke="#7C3AED" stroke-width="11" stroke-linecap="round"
            stroke-dasharray="{{ $circ }}" stroke-dashoffset="{{ $dash }}" transform="rotate(-90 60 60)"/>
        </svg>
        <div class="pcomp-lbl"><div class="n">{{ $pc }}%</div></div>
      </div>
      <div class="pside-sub">{{ __('Complete your profile to unlock more features.') }}</div>
      <a href="{{ route('student.profile') }}" class="btn-violet">{{ __('Complete Profile') }}</a>
    </div>

    <div class="card ach-card">
      <div class="pside-t">{{ __('Recent Achievements') }}</div>
      @if(count($ach))
        @foreach($ach as $a)
          <div class="ach-row">
            <div class="ach-ico" style="background:{{ $a[5] }};color:{{ $a[4] }}">{{ $a[0] }}</div>
            <div class="ach-body"><div class="ach-name">{{ $a[1] }}</div><div class="ach-sub">{{ $a[2] }}</div></div>
            <div class="ach-xp">{{ $a[3] }}</div>
          </div>
        @endforeach
        <a href="{{ route('student.profile') }}" class="ach-all">{{ __('View all') }} →</a>
      @else
        <div class="ach-empty"><div class="e">🏆</div><div class="t">{{ __('Start your journey!') }}</div><div class="s">{{ __('Complete lessons & quizzes to earn badges.') }}</div></div>
      @endif
    </div>
  </div>
</div>

{{-- ── Continue learning + Upcoming quizzes ── --}}
<div class="pov-bottom">
  @php
    $clAll = $continue_learning instanceof \Illuminate\Support\Collection ? $continue_learning->all() : ($continue_learning ?? []);
    $clShown = array_slice($clAll, 0, 5);
    $clMore = max(0, count($clAll) - 5);
  @endphp
  <div class="card pb-card">
    <div class="pb-head"><h2>{{ __('Continue Learning') }}</h2><a class="see-all" href="{{ route('student.subjects') }}">{{ __('View all') }}</a></div>
    @if(!empty($clShown))
      @foreach($clShown as $row)
        <a class="cl-row" href="{{ route('student.lesson', $row['lesson_id']) }}">
          <div class="cl-ic">{{ $row['type'] === 'pdf' ? '📄' : '▶️' }}</div>
          <div class="cl-bd"><div class="cl-tt">{{ $row['title'] }}</div><div class="cl-ss">{{ $row['subject'] }} · {{ $row['chapter'] }}</div>
            <div class="progress-wrap" style="margin-top:8px"><div class="progress-fill" style="width:{{ $row['progress_percent'] }}%;background:linear-gradient(90deg,#A78BFA,#7C3AED)"></div></div>
          </div>
          <div class="cl-pc">{{ $row['progress_percent'] }}%</div>
        </a>
      @endforeach
      @if($clMore > 0)
        <button type="button" class="cl-more" onclick="document.getElementById('cl-modal').classList.add('open')">
          ▾ {{ __('View more') }} ({{ $clMore }} {{ __('more') }})
        </button>
      @endif
    @else
      <div class="ach-empty" style="padding:24px"><div class="e">📚</div><div class="s">{{ __('Nothing in progress yet — open a subject to begin.') }}</div></div>
    @endif
  </div>

  <div class="card pb-card">
    <div class="pb-head"><h2>{{ __('Upcoming Quizzes') }}</h2><a class="see-all" href="{{ route('student.quizzes') }}">{{ __('View all') }}</a></div>
    @if(!empty($upcoming_quizzes))
      @foreach($upcoming_quizzes as $q)
        <a class="cl-row" href="{{ route('student.quiz', $q['id']) }}">
          <div class="cl-ic" style="background:linear-gradient(135deg,#FFFBEB,#FDE68A)">✏️</div>
          <div class="cl-bd"><div class="cl-tt">{{ $q['title'] }}</div><div class="cl-ss">{{ $q['subject'] }} · {{ $q['questions_count'] }} Q · {{ $q['duration_min'] }} min</div></div>
          <div class="cl-pc" style="color:var(--text-3)">{{ $q['total_marks'] }} marks</div>
        </a>
      @endforeach
    @else
      <div class="ach-empty" style="padding:24px"><div class="e">✏️</div><div class="s">{{ __('No quizzes available right now.') }}</div></div>
    @endif
  </div>
</div>

{{-- ── Your subjects ── --}}
<div class="section">
  <div class="section-head">
    <h2>{{ __('Your Subjects') }}</h2>
    <a class="see-all" href="{{ route('student.subjects') }}">{{ __('See all') }} →</a>
  </div>
  @php
    $subjectList = is_array($subjects) ? array_slice($subjects, 0, 8) : collect($subjects)->take(8);
    $sxPalette = [
      ['#EDE9FE','#7C3AED','#A78BFA'], ['#DCFCE7','#15803D','#4ADE80'],
      ['#FEF3C7','#B45309','#FBBF24'], ['#FCE7F3','#BE185D','#F472B6'],
      ['#DBEAFE','#1D4ED8','#60A5FA'], ['#CCFBF1','#0F766E','#2DD4BF'],
    ]; // colorful palette — shown only in "colorful" card mode
  @endphp
  @if(count($subjectList))
  <div class="sx-grid4">
    @foreach($subjectList as $i => $s)
      @php
        $sid = is_array($s) ? ($s['id'] ?? null) : $s->id;
        $sName = is_array($s) ? ($s['name'] ?? '') : $s->name;
        $sIcon = is_array($s) ? ($s['icon'] ?? '📘') : ($s->icon ?? '📘');
        $sColor = is_array($s) ? ($s['color'] ?? null) : ($s->color ?? null);
        $sGrade = is_array($s) ? ($s['grade'] ?? null) : ($s->grade ?? null);
        $cc = is_array($s) ? ($s['chapters_count'] ?? null) : ($s->chapters_count ?? null);
        [$soft,$mid,$light] = $sxPalette[$i % count($sxPalette)];
      @endphp
      <a class="ccard" href="{{ route('student.subject', $sid) }}"
         style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile" style="{{ $sColor ? 'background:'.$sColor.'18;color:'.$sColor.';' : '' }}">{{ $sIcon }}</div>
          <span class="cbadge gen-badge" style="background:{{ $soft }};color:{{ $mid }};">{{ $sGrade ? __('Grade').' '.$sGrade : __('Subject') }}</span>
        </div>
        <div class="ctitle">{{ $sName }}</div>
        <div class="cmeta">
          @if($cc !== null)<span>📚 {{ $cc }} {{ $cc == 1 ? __('chapter') : __('chapters') }}</span>@else<span>✨ {{ __('Ready to explore') }}</span>@endif
        </div>
        <div class="cgo">{{ __('Open') }} →</div>
      </a>
    @endforeach
  </div>
  @else
    <div class="sx-empty"><div class="e">📚</div><div class="t">{{ __('No subjects yet') }}</div><div class="s">{{ __('No subjects assigned to your grade yet.') }}</div></div>
  @endif
</div>

{{-- ── Continue Learning modal (full list) ── --}}
@if(count($clAll) > 5)
<div class="cl-modal-ov" id="cl-modal" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="cl-modal">
    <div class="cl-modal-head">
      <h3>▶️ {{ __('Continue Learning') }} <span class="cl-count">{{ count($clAll) }}</span></h3>
      <button type="button" class="cl-modal-x" onclick="document.getElementById('cl-modal').classList.remove('open')">✕</button>
    </div>
    <div class="cl-modal-body">
      @foreach($clAll as $row)
        <a class="cl-row" href="{{ route('student.lesson', $row['lesson_id']) }}">
          <div class="cl-ic">{{ $row['type'] === 'pdf' ? '📄' : '▶️' }}</div>
          <div class="cl-bd">
            <div class="cl-tt">{{ $row['title'] }}</div>
            <div class="cl-ss">{{ $row['subject'] }} · {{ $row['chapter'] }}@if(!empty($row['last_viewed_at'])) · {{ $row['last_viewed_at'] }}@endif</div>
            <div class="progress-wrap" style="margin-top:8px"><div class="progress-fill" style="width:{{ $row['progress_percent'] }}%;background:linear-gradient(90deg,#A78BFA,#7C3AED)"></div></div>
          </div>
          <div class="cl-pc">{{ $row['progress_percent'] }}%</div>
        </a>
      @endforeach
    </div>
  </div>
</div>
@endif
@endsection

@push('head')
<style>
  .dash-greet { margin-bottom: 22px; }
  .dash-greet .dg-eyebrow { font-size: 12px; font-weight: 800; letter-spacing: 2px; color: var(--text-3); }
  .dash-greet .dg-name { font-family: 'Poppins', sans-serif; font-size: 32px; font-weight: 900; letter-spacing: -0.02em; margin-top: 2px; }
  .dash-greet .dg-sub { font-size: 14px; color: var(--text-2); margin-top: 4px; }
  .dg-wave { display: inline-block; transform-origin: 72% 78%; animation: dgWave 2.6s ease-in-out infinite; }
  @keyframes dgWave { 0%,55%,100%{transform:rotate(0)} 8%{transform:rotate(15deg)} 16%{transform:rotate(-9deg)} 24%{transform:rotate(15deg)} 32%{transform:rotate(-5deg)} 40%{transform:rotate(11deg)} 48%{transform:rotate(0)} }
  .dg-welcome { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: 15px; }
  .wc-chip { display: inline-flex; align-items: center; gap: 7px; font-size: 13px; font-weight: 700; color: var(--text-2);
    background: rgba(255,255,255,.6); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,.65);
    padding: 9px 15px; border-radius: 999px; box-shadow: var(--shadow-sm); animation: pmFadeUp .55s var(--ease-out) both; }
  .wc-chip .ic { font-size: 15px; }
  .wc-chip b { color: var(--primary-dark); font-family: 'Poppins', sans-serif; font-weight: 900; }
  .dg-welcome .wc-chip:nth-child(1) { animation-delay: .1s; }
  .dg-welcome .wc-chip:nth-child(2) { animation-delay: .2s; }
  .dg-welcome .wc-chip:nth-child(1) .ic { display: inline-block; animation: pmFloat 2.8s ease-in-out infinite; }
  .wc-resume { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; text-decoration: none; color: #fff;
    background: linear-gradient(135deg,#8B5CF6,#6D28D9); padding: 9px 17px; border-radius: 999px; box-shadow: 0 8px 20px rgba(124,58,237,.32);
    animation: pmFadeUp .55s .3s var(--ease-out) both; transition: transform .15s, filter .15s; position: relative; overflow: hidden; }
  .wc-resume::after { content: ""; position: absolute; top: 0; left: -40%; width: 35%; height: 100%;
    background: linear-gradient(100deg, transparent, rgba(255,255,255,.5), transparent); transform: skewX(-18deg); animation: wcShine 3.4s 1s ease-in-out infinite; }
  @keyframes wcShine { 0%{ left:-40%; } 45%,100%{ left:130%; } }
  .wc-resume:hover { transform: translateY(-2px); filter: brightness(1.07); }
  .wc-resume b { font-weight: 800; }
  .wc-resume .ic { display: inline-block; animation: pmFloat 3s ease-in-out infinite; }
  .wc-resume .arr { transition: transform .2s; } .wc-resume:hover .arr { transform: translateX(4px); }

  /* Sparkline stat cards */
  .s4grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 22px; }
  .s4card { background: linear-gradient(160deg, #2A1118 0%, #170A0E 100%); border: 1px solid rgba(196,149,96,.18);
    border-radius: 18px; padding: 18px; color: #F5E6CE; box-shadow: 0 10px 26px rgba(42,14,19,.18); }
  .s4top { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
  .s4ico { width: 34px; height: 34px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 17px; border: 1px solid rgba(196,149,96,.2); }
  .s4label { font-size: 11px; font-weight: 800; letter-spacing: 1px; color: rgba(245,230,206,.7); }
  .s4value { font-family: 'Poppins', sans-serif; font-size: 30px; font-weight: 900; letter-spacing: -0.02em; color: #fff; }
  .s4cap { font-size: 11px; color: rgba(245,230,206,.55); margin-top: 2px; }
  .s4spark { display: flex; align-items: flex-end; gap: 5px; height: 46px; margin-top: 14px; }
  .s4bar { flex: 1; border-radius: 4px 4px 2px 2px; min-height: 6px; }
  .s4days { display: flex; gap: 5px; margin-top: 6px; }
  .s4days span { flex: 1; text-align: center; font-size: 10px; color: rgba(245,230,206,.4); font-weight: 600; }

  /* Performance overview grid */
  .pov-grid { display: grid; grid-template-columns: 1fr 300px; gap: 18px; }
  .pov-card { padding: 22px; }
  .pov-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
  .pov-head h2 { font-size: 18px; font-weight: 800; }
  .pov-period { font-size: 12px; font-weight: 700; color: var(--text-2); background: var(--bg-2); padding: 8px 12px; border-radius: 10px; }
  .pov-row { display: grid; grid-template-columns: 280px 1fr; gap: 22px; }
  .pov-block-t { font-size: 13px; font-weight: 800; margin-bottom: 16px; }

  .donut-wrap { display: flex; flex-direction: column; gap: 16px; align-items: center; }
  .donut { width: 168px; height: 168px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.6), 0 6px 16px rgba(42,14,19,.08); }
  .donut-hole { width: 112px; height: 112px; border-radius: 50%; background: var(--card); display: flex; flex-direction: column; align-items: center; justify-content: center; }
  .dh-num { font-family: 'Poppins', sans-serif; font-size: 30px; font-weight: 900; color: #1A7A48; letter-spacing: -0.02em; }
  .dh-cap { font-size: 11px; color: var(--text-3); font-weight: 700; }
  .donut-legend { width: 100%; display: flex; flex-direction: column; gap: 9px; }
  .donut-legend .dl { display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--text-2); }
  .donut-legend .dl b { margin-left: auto; color: var(--text); font-weight: 800; }
  .donut-legend .dot { width: 11px; height: 11px; border-radius: 50%; flex-shrink: 0; }

  .vbars { display: flex; align-items: flex-end; justify-content: space-between; gap: 10px; height: 184px; padding-top: 8px; }
  .vbar-col { flex: 1; display: flex; flex-direction: column; align-items: center; height: 100%; }
  .vbar-pct { font-size: 11px; font-weight: 800; color: var(--text-2); margin-bottom: 4px; }
  .vbar-track { flex: 1; width: 100%; max-width: 30px; display: flex; align-items: flex-end; }
  .vbar-fill { width: 100%; border-radius: 7px 7px 3px 3px; min-height: 6px; box-shadow: inset 0 1px 0 rgba(255,255,255,.3); transition: height .5s ease; }
  .vbar-lbl { font-size: 10px; color: var(--text-3); font-weight: 600; margin-top: 8px; text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%; }
  .pov-empty { font-size: 13px; color: var(--text-3); }

  .pov-mini { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-top: 22px; }
  .pm-card { background: var(--bg); border: 1px solid var(--border-2); border-radius: 16px; padding: 16px; }
  .pm-top { display: flex; align-items: center; gap: 12px; }
  .pm-ico { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .pm-lbl { font-size: 10px; font-weight: 800; letter-spacing: .5px; color: var(--text-3); }
  .pm-val { font-family: 'Poppins', sans-serif; font-size: 22px; font-weight: 900; letter-spacing: -0.02em; }
  .pm-sub { font-size: 11px; color: var(--text-2); margin: 10px 0 8px; }

  /* Side column */
  .pside-card, .ach-card { padding: 20px; }
  .ach-card { margin-top: 18px; }
  .pside-t { font-size: 14px; font-weight: 800; margin-bottom: 14px; }
  .pcomp { position: relative; width: 116px; height: 116px; margin: 0 auto 14px; }
  .pcomp svg circle { transition: stroke-dashoffset .6s ease; }
  .pcomp-lbl { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; }
  .pcomp-lbl .n { font-family: 'Poppins', sans-serif; font-size: 26px; font-weight: 900; color: #7C3AED; }
  .pside-sub { font-size: 12px; color: var(--text-2); text-align: center; line-height: 1.5; margin-bottom: 14px; }
  .btn-violet { display: block; text-align: center; padding: 12px; border-radius: 12px; font-size: 13px; font-weight: 800;
    color: #fff; background: linear-gradient(135deg, #8B5CF6, #6D28D9); box-shadow: 0 6px 16px rgba(124,58,237,.35); }
  .ach-row { display: flex; align-items: center; gap: 12px; padding: 11px 0; border-bottom: 1px solid var(--border-2); }
  .ach-row:last-of-type { border-bottom: none; }
  .ach-ico { width: 38px; height: 38px; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
  .ach-body { flex: 1; min-width: 0; }
  .ach-name { font-size: 13px; font-weight: 800; }
  .ach-sub { font-size: 11px; color: var(--text-3); }
  .ach-xp { font-family: 'Poppins', sans-serif; font-size: 12px; font-weight: 800; color: var(--primary-dark); }
  .ach-all { display: block; text-align: right; font-size: 12px; font-weight: 800; color: var(--primary-dark); margin-top: 12px; }
  .ach-empty { text-align: center; padding: 10px; }
  .ach-empty .e { font-size: 40px; }
  .ach-empty .t { font-size: 14px; font-weight: 800; margin-top: 6px; }
  .ach-empty .s { font-size: 12px; color: var(--text-2); margin-top: 4px; }

  /* Bottom row */
  .pov-bottom { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-top: 18px; }
  .pb-card { padding: 20px; }
  .pb-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
  .pb-head h2 { font-size: 16px; font-weight: 800; }
  .cl-row { display: flex; align-items: center; gap: 13px; padding: 12px; border-radius: 13px; text-decoration: none; color: var(--text); transition: background .15s; }
  .cl-row:hover { background: var(--bg); }
  .cl-ic { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0; background: linear-gradient(135deg, #EDE9FE, #DDD6FE); }
  .cl-bd { flex: 1; min-width: 0; }
  .cl-tt { font-size: 13px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .cl-ss { font-size: 11px; color: var(--text-3); }
  .cl-pc { font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 800; color: #6D28D9; flex-shrink: 0; }

  /* View more + Continue Learning modal */
  .cl-more { display: block; width: 100%; margin-top: 8px; padding: 11px; border: 1px dashed var(--border); border-radius: 12px;
    background: var(--bg); color: var(--primary-dark); font-size: 13px; font-weight: 800; cursor: pointer; font-family: inherit; transition: .15s; }
  .cl-more:hover { background: var(--primary-light); border-color: var(--primary); transform: translateY(-1px); }
  .cl-modal-ov { position: fixed; inset: 0; z-index: 2000; display: none; align-items: center; justify-content: center; padding: 20px;
    background: rgba(20,8,10,.55); backdrop-filter: blur(5px); }
  .cl-modal-ov.open { display: flex; animation: clFade .2s ease; }
  @keyframes clFade { from { opacity: 0; } to { opacity: 1; } }
  .cl-modal { background: var(--card); border: 1px solid var(--border-2); border-radius: 20px; width: 100%; max-width: 560px;
    max-height: 82vh; display: flex; flex-direction: column; box-shadow: var(--shadow-lg); overflow: hidden;
    animation: clPop .28s cubic-bezier(.22,1,.36,1); }
  @keyframes clPop { from { opacity: 0; transform: translateY(16px) scale(.97); } to { opacity: 1; transform: none; } }
  .cl-modal-head { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px; border-bottom: 1px solid var(--border-2); }
  .cl-modal-head h3 { font-size: 17px; font-weight: 800; display: flex; align-items: center; gap: 9px; }
  .cl-count { font-size: 12px; font-weight: 800; color: var(--primary-dark); background: var(--bg-2); padding: 3px 10px; border-radius: 999px; }
  .cl-modal-x { border: none; background: var(--bg-2); width: 32px; height: 32px; border-radius: 10px; font-size: 15px; cursor: pointer; color: var(--text-2); }
  .cl-modal-body { padding: 14px 18px 20px; overflow-y: auto; }
  .cl-modal-body .cl-row { border: 1px solid var(--border-2); margin-bottom: 8px; }

  @media (max-width: 1100px) {
    .pov-grid { grid-template-columns: 1fr; }
    .pov-row { grid-template-columns: 1fr; }
    .pov-bottom { grid-template-columns: 1fr; }
  }
  @media (max-width: 760px) {
    .s4grid { grid-template-columns: repeat(2, 1fr); }
    .pov-mini { grid-template-columns: 1fr; }
  }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { var m = document.getElementById('cl-modal'); if (m) m.classList.remove('open'); } });
// Welcome XP count-up
(function () {
  var el = document.querySelector('.wc-xp[data-to]');
  if (!el) return;
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { el.textContent = (+el.getAttribute('data-to')||0).toLocaleString(); return; }
  var to = +el.getAttribute('data-to') || 0, st = null, dur = 1200;
  function step(ts){ if(st===null)st=ts; var p=Math.min(1,(ts-st)/dur); el.textContent=Math.round((1-Math.pow(1-p,3))*to).toLocaleString(); if(p<1)requestAnimationFrame(step); }
  setTimeout(function(){ requestAnimationFrame(step); }, 250);
})();
</script>
@endpush
