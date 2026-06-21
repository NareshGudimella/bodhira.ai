@extends('layouts.teacher')
@section('title', $class->label)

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
  .metric-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); margin-bottom: 22px; }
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

  /* ── Row card (students list) ── */
  .row-card { display: flex; align-items: center; gap: 15px; padding: 14px 18px; background: var(--card);
    border: 1px solid var(--border-2); border-radius: 16px; box-shadow: var(--shadow-sm); margin-bottom: 10px; }
  .row-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
    font-size: 17px; font-weight: 800; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .row-body { flex: 1; min-width: 0; }
  .row-body .t { font-size: 14px; font-weight: 800; }
  .row-body .m { font-size: 12px; color: var(--text-2); margin-top: 3px; }

  /* ── Progress bar ── */
  .progress-wrap { width: 100%; height: 7px; background: var(--bg-2); border-radius: 999px; overflow: hidden; margin-top: 8px; }
  .progress-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, var(--primary), var(--primary-dark)); box-shadow: 0 0 8px rgba(196,149,96,.4); }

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
  .btn-brand   { background: linear-gradient(135deg, #52202E, #2A0E13); color: #C49560; box-shadow: 0 6px 16px rgba(42,14,19,.25); }
  .btn-ghost   { background: var(--bg-2); color: var(--text); }
  .btn-outline { background: #fff; color: var(--brand); border: 1.5px solid var(--primary); }
  .btn-sm      { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }

  /* ── Empty state ── */
  .t-empty { text-align: center; padding: 30px 20px; background: linear-gradient(160deg,#fff,var(--bg-2));
    border: 1px dashed var(--border); border-radius: 18px; font-size: 13px; color: var(--text-3); }

  /* ── Table wrap ── */
  .tbl-wrap { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; overflow: hidden; box-shadow: var(--shadow-sm); }
  .tbl-wrap table { width: 100%; border-collapse: collapse; }
  .tbl-wrap thead th { font-size: 11px; letter-spacing: .6px; text-transform: uppercase; color: var(--text-3); font-weight: 700;
    text-align: left; padding: 14px 18px; background: var(--bg-2); border-bottom: 1px solid var(--border-2); }
  .tbl-wrap tbody td { padding: 13px 18px; font-size: 13px; border-bottom: 1px solid var(--border-2); }
  .tbl-wrap tbody tr:last-child td { border-bottom: none; }

  /* ── Avatars ── */
  .av-img,.av-init{width:46px;height:46px;border-radius:50%;flex-shrink:0;object-fit:cover;display:flex;align-items:center;justify-content:center;font-family:'Poppins',sans-serif;font-weight:800;color:#fff;font-size:17px;box-shadow:0 3px 8px rgba(42,14,19,.18);}
  .av-30.av-img,.av-30.av-init{width:30px;height:30px;font-size:13px;box-shadow:0 2px 5px rgba(42,14,19,.16);}
  .av-52.av-img,.av-52.av-init{width:52px;height:52px;font-size:20px;}
  .tbl-name{display:flex;align-items:center;gap:10px;}

  /* ── Recent assignments grid (no shrink-clip in the narrow column) ── */
  .asg-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;}
  .asg-grid .ccard .ctop{gap:8px;}
  .asg-grid .cbadge{white-space:nowrap;flex-shrink:0;}

  /* ── Student person card ── */
  .stu-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;}
  .stu-card{background:var(--card);border:1px solid var(--border-2);border-radius:16px;padding:16px;box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55);transition:transform .2s,box-shadow .2s,border-color .2s;}
  .stu-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-md);border-color:var(--primary);}
  .stu-head{display:flex;align-items:center;gap:12px;}
  .stu-head .info{min-width:0;flex:1;}
  .stu-name{font-size:15px;font-weight:800;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
  .stu-roll{font-size:12px;color:var(--text-3);font-weight:600;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
  .stu-actions{display:flex;gap:8px;margin-top:14px;}
  .stu-actions .btn{flex:1;white-space:nowrap;}

  /* ── Count chip + show-all controls ── */
  .count-chip{display:inline-flex;align-items:center;justify-content:center;min-width:24px;height:22px;padding:0 8px;border-radius:999px;background:var(--bg-2);color:var(--primary-dark);font-size:12px;font-weight:800;font-family:'Poppins',sans-serif;margin-left:6px;vertical-align:middle;}
  .see-all-link{border:none;background:none;color:var(--primary-dark);font-size:13px;font-weight:800;cursor:pointer;font-family:inherit;}
  .see-all-link:hover{text-decoration:underline;}
  .stu-more{display:block;width:100%;margin-top:14px;padding:12px;border:1px dashed var(--border);border-radius:13px;background:var(--bg);color:var(--primary-dark);font-size:13px;font-weight:800;cursor:pointer;font-family:inherit;transition:.15s;}
  .stu-more:hover{background:var(--primary-light);border-color:var(--primary);transform:translateY(-1px);}

  /* ── All-students modal ── */
  .stu-modal-ov{position:fixed;inset:0;z-index:2000;display:none;align-items:center;justify-content:center;padding:20px;background:rgba(20,8,10,.55);backdrop-filter:blur(5px);}
  .stu-modal-ov.open{display:flex;animation:stuFade .2s ease;}
  @keyframes stuFade{from{opacity:0}to{opacity:1}}
  .stu-modal{background:var(--card);border:1px solid var(--border-2);border-radius:20px;width:100%;max-width:840px;max-height:86vh;display:flex;flex-direction:column;box-shadow:var(--shadow-md);overflow:hidden;animation:stuPop .28s cubic-bezier(.22,1,.36,1);}
  @keyframes stuPop{from{opacity:0;transform:translateY(16px) scale(.97)}to{opacity:1;transform:none}}
  .stu-modal-head{display:flex;align-items:center;justify-content:space-between;padding:18px 22px;border-bottom:1px solid var(--border-2);}
  .stu-modal-head h3{font-size:17px;font-weight:800;display:flex;align-items:center;gap:6px;}
  .stu-modal-x{border:none;background:var(--bg-2);width:32px;height:32px;border-radius:10px;font-size:15px;cursor:pointer;color:var(--text-2);}
  .stu-modal-tools{display:flex;align-items:center;gap:10px;padding:14px 22px;border-bottom:1px solid var(--border-2);flex-wrap:wrap;background:var(--bg);}
  .stu-search-wrap{position:relative;flex:1;min-width:200px;}
  .stu-search-wrap .si{position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:13px;opacity:.5;pointer-events:none;}
  .stu-search{width:100%;padding:10px 14px 10px 34px;border-radius:11px;border:1px solid var(--border);background:var(--card);font-size:13px;font-family:inherit;outline:none;color:var(--text);}
  .stu-search:focus{border-color:var(--primary);box-shadow:0 0 0 4px rgba(196,149,96,.13);}
  .stu-sort{padding:10px 12px;border-radius:11px;border:1px solid var(--border);background:var(--card);font-size:13px;font-family:inherit;font-weight:700;color:var(--text);cursor:pointer;outline:none;}
  .stu-sort:focus{border-color:var(--primary);}
  .stu-shown{font-size:12px;color:var(--text-3);font-weight:700;margin-left:auto;}
  .stu-modal-body{padding:18px 22px 22px;overflow-y:auto;}
  .stu-modal-body .stu-grid{grid-template-columns:repeat(auto-fit,minmax(230px,1fr));}
  .stu-noresults{text-align:center;padding:40px 20px;color:var(--text-3);font-size:14px;}

  /* ── Add-student form ── */
  .add-form .fld{margin-bottom:13px;}
  .add-form .fld-2{display:grid;grid-template-columns:1fr 1fr;gap:13px;}
  .add-form label{display:block;font-size:11px;font-weight:800;letter-spacing:.4px;color:var(--text-3);text-transform:uppercase;margin-bottom:5px;}
  .add-form input,.add-form select{width:100%;padding:11px 13px;border-radius:11px;border:1px solid var(--border);background:var(--card);font-size:14px;font-family:inherit;color:var(--text);}
  .add-form input:focus,.add-form select:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 4px rgba(196,149,96,.13);}
  .add-foot{display:flex;gap:10px;justify-content:flex-end;margin-top:18px;}
  .form-err{background:var(--danger-light);color:var(--danger);border:1px solid #FECACA;padding:10px 13px;border-radius:10px;font-size:12.5px;font-weight:600;margin-bottom:14px;}
  .form-hint{font-size:11.5px;color:var(--text-3);margin-top:-4px;margin-bottom:13px;}

  /* ── Per-student manage controls ── */
  .stu-head{position:relative;}
  .stu-actions .sq{flex:0 0 auto;width:40px;padding:8px 0;font-size:15px;}
  .stu-manage{border:1px solid var(--border-2);}
  .stu-state{position:absolute;top:-2px;right:0;font-size:10px;font-weight:800;letter-spacing:.3px;padding:3px 8px;border-radius:999px;text-transform:uppercase;}
  .stu-state.st-hold{background:var(--warning-light);color:var(--warning);}
  .stu-state.st-block{background:#FEF2F2;color:#C42020;}
  .stu-card.is-blocked,.stu-card.is-on_hold{opacity:.92;}
  .stu-card.is-blocked{border-color:#FECACA;}
  .stu-card.is-on_hold{border-color:#FCE7C7;}

  .mng-label{font-size:11px;font-weight:800;letter-spacing:.5px;color:var(--text-3);text-transform:uppercase;margin-bottom:10px;}
  .mng-actions{display:flex;gap:8px;flex-wrap:wrap;}
  .mng-divider{height:1px;background:var(--border-2);margin:20px 0;}
  .btn-amber{background:linear-gradient(135deg,#FDE68A,#F59E0B);color:#5A3000;}
  .btn-danger{background:linear-gradient(135deg,#FCA5A5,#DC2626);color:#fff;}
</style>
@endpush

@section('content')

{{-- ── Breadcrumbs ── --}}
<div class="breadcrumbs">
  <a href="{{ route('teacher.classes') }}">My Classes</a>
  <span class="sep">/</span>
  <span>{{ $class->label }}</span>
</div>

{{-- ── Page heading ── --}}
<div class="page-head">
  <div>
    <div class="title">{{ $class->label }}</div>
    <div class="sub">{{ $stats['students'] }} students · {{ $stats['subjects'] }} subjects · {{ $stats['assignments_count'] }} assignments</div>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    <a class="btn btn-primary" href="{{ route('teacher.attendance', $class) }}">📋 Mark Attendance</a>
    <a class="btn btn-ghost" href="{{ route('teacher.assignments') }}">📝 Assignments</a>
  </div>
</div>

{{-- ── Metric cards ── --}}
<div class="metric-grid">
  <div class="metric-card">
    <div class="mc-icon i-blue">👥</div>
    <div class="mc-label">Students</div>
    <div class="mc-value">{{ $stats['students'] }}</div>
    <div class="mc-note">Enrolled</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-violet">📚</div>
    <div class="mc-label">Subjects</div>
    <div class="mc-value">{{ $stats['subjects'] }}</div>
    <div class="mc-note">Taught this class</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-green">✅</div>
    <div class="mc-label">Attendance</div>
    <div class="mc-value">{{ $stats['attendance_percent'] }}%</div>
    <div class="mc-note">Overall rate</div>
    <div class="progress-wrap">
      <div class="progress-fill" style="width: {{ $stats['attendance_percent'] }}%;"></div>
    </div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-rose">📝</div>
    <div class="mc-label">Assignments</div>
    <div class="mc-value">{{ $stats['assignments_count'] }}</div>
    <div class="mc-note">Created</div>
  </div>
</div>

{{-- ── Two-column: students + quiz scores ── --}}
<div class="t-grid-2">

  {{-- Students column --}}
  <div>
    @php
      $students    = $class->students;
      $stuCount    = $students->count();
      $stuPreview  = $students->take(6);
    @endphp
    <div class="section-head">
      <h2>👥 Students <span class="count-chip">{{ $stuCount }}</span></h2>
      <div style="display:flex;align-items:center;gap:12px;">
        @if($stuCount > 6)
          <button type="button" class="see-all-link" onclick="document.getElementById('stu-modal').classList.add('open')">Show all →</button>
        @endif
        <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('add-stu-modal').classList.add('open')">+ Add Student</button>
      </div>
    </div>

    @if($students->isEmpty())
      <div class="t-empty">No students enrolled in this class yet.</div>
    @else
      <div class="stu-grid">
        @foreach($stuPreview as $i => $s)
          @include('teacher.partials.student-card', ['s' => $s, 'i' => $i, 'class' => $class])
        @endforeach
      </div>
      @if($stuCount > 6)
        <button type="button" class="stu-more" onclick="document.getElementById('stu-modal').classList.add('open')">
          ▾ Show all {{ $stuCount }} students
        </button>
      @endif
    @endif
  </div>

  {{-- Right column: quiz scores + recent assignments ── --}}
  <div>
    <div class="section-head">
      <h2>✏️ Recent Quiz Scores</h2>
    </div>

    @if(empty($recent_scores))
      <div class="t-empty" style="margin-bottom:20px;">No quiz attempts yet.</div>
    @else
      <div class="tbl-wrap" style="margin-bottom:20px;">
        <table>
          <thead>
            <tr>
              <th>Student</th>
              <th>Score</th>
              <th>%</th>
              <th>When</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recent_scores as $row)
              <tr>
                <td style="font-weight:700;">
                  <div class="tbl-name">
                    <div class="av-init av-30" style="background:linear-gradient(135deg,#A78BFA,#7C3AED);">{{ strtoupper(mb_substr($row['student'] ?? '?', 0, 1)) }}</div>
                    <span>{{ $row['student'] }}</span>
                  </div>
                </td>
                <td style="font-family:'Poppins',sans-serif;font-weight:800;">{{ $row['score'] }}/{{ $row['total'] }}</td>
                <td>
                  <span class="pill {{ $row['percent'] >= 60 ? 'pill-green' : 'pill-amber' }}">{{ $row['percent'] }}%</span>
                </td>
                <td style="font-size:12px;color:var(--text-2);">{{ $row['submitted_at'] }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif

    <div class="section-head">
      <h2>📋 Recent Assignments</h2>
      <a class="btn btn-brand btn-sm" href="{{ route('teacher.assignment.create') }}">+ New</a>
    </div>

    @if($assignments->isEmpty())
      <div class="t-empty">No assignments yet for this class.</div>
    @else
      @php
        $asPalette = [
          ['#FCE7F3','#BE185D','#F472B6'], ['#FEF3C7','#B45309','#FBBF24'],
          ['#EDE9FE','#7C3AED','#A78BFA'], ['#DBEAFE','#1D4ED8','#60A5FA'],
        ];
      @endphp
      <div class="asg-grid">
        @foreach($assignments as $i => $a)
          @php [$soft,$mid,$light] = $asPalette[$i % count($asPalette)]; @endphp
          <a class="ccard" href="{{ route('teacher.assignment', $a) }}"
             style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
            <span class="accent"></span>
            <div class="ctop">
              <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">📄</div>
              <span class="cbadge" style="background:{{ $soft }};color:{{ $mid }};">📋 {{ $a->max_marks }} marks</span>
            </div>
            <div class="ctitle">{{ $a->title }}</div>
            <div class="cmeta"><span>📅 Due {{ $a->due_date?->format('M d, Y') ?? '—' }}</span></div>
            <div class="cgo">View →</div>
          </a>
        @endforeach
      </div>
    @endif
  </div>

</div>

{{-- ── All Students modal (search + sort filters) ── --}}
@if($class->students->count() > 6)
<div class="stu-modal-ov" id="stu-modal" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="stu-modal">
    <div class="stu-modal-head">
      <h3>👥 {{ $class->label }} — Students <span class="count-chip">{{ $class->students->count() }}</span></h3>
      <button type="button" class="stu-modal-x" onclick="document.getElementById('stu-modal').classList.remove('open')">✕</button>
    </div>
    <div class="stu-modal-tools">
      <div class="stu-search-wrap">
        <span class="si">🔍</span>
        <input type="search" id="stu-search" class="stu-search" placeholder="Search by name or roll no…" aria-label="Search students">
      </div>
      <select id="stu-sort" class="stu-sort" aria-label="Sort students">
        <option value="name">Sort: Name (A–Z)</option>
        <option value="roll">Sort: Roll No</option>
      </select>
      <span class="stu-shown" id="stu-shown"></span>
    </div>
    <div class="stu-modal-body">
      <div class="stu-grid" id="stu-modal-grid">
        @foreach($class->students as $i => $s)
          @include('teacher.partials.student-card', ['s' => $s, 'i' => $i, 'class' => $class])
        @endforeach
      </div>
      <div class="stu-noresults" id="stu-noresults" style="display:none;">🔍 No students match your search.</div>
    </div>
  </div>
</div>
@endif

{{-- ── Add Student modal ── --}}
<div class="stu-modal-ov" id="add-stu-modal" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="stu-modal" style="max-width:520px;">
    <div class="stu-modal-head">
      <h3>➕ Add Student — {{ $class->label }}</h3>
      <button type="button" class="stu-modal-x" onclick="document.getElementById('add-stu-modal').classList.remove('open')">✕</button>
    </div>
    <div class="stu-modal-body">
      @if($errors->addStudent->any())
        <div class="form-err">{{ $errors->addStudent->first() }}</div>
      @endif
      <form method="POST" action="{{ route('teacher.class.student.store', $class) }}" enctype="multipart/form-data" class="add-form">
        @csrf
        <div class="fld">
          <label>Full Name *</label>
          <input type="text" name="name" value="{{ old('name') }}" required autocomplete="off" placeholder="e.g. Aarav Sharma">
        </div>
        <div class="fld-2">
          <div class="fld"><label>Roll No</label><input type="text" name="roll_no" value="{{ old('roll_no') }}" placeholder="e.g. 09A44"></div>
          <div class="fld"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="optional"></div>
        </div>
        <div class="fld-2">
          <div class="fld"><label>Phone</label><input type="text" name="phone" value="{{ old('phone') }}" placeholder="optional"></div>
          <div class="fld">
            <label>Gender</label>
            <select name="gender">
              <option value="">—</option>
              @foreach(['male'=>'Male','female'=>'Female','other'=>'Other'] as $g => $gl)
                <option value="{{ $g }}" @selected(old('gender')===$g)>{{ $gl }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="fld-2">
          <div class="fld"><label>Date of Birth</label><input type="date" name="dob" value="{{ old('dob') }}"></div>
          <div class="fld"><label>Password</label><input type="password" name="password" autocomplete="new-password" placeholder="optional"></div>
        </div>
        <div class="fld"><label>Profile Photo</label><input type="file" name="avatar" accept="image/*"></div>
        <div class="form-hint">A school login username is generated automatically. Grade is set to <b>{{ $class->grade }}</b> from this class.</div>
        <div class="add-foot">
          <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('add-stu-modal').classList.remove('open')">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm">➕ Add Student</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- ── Manage Student modal (edit · hold · block · delete) ── --}}
<div class="stu-modal-ov" id="manage-stu-modal" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="stu-modal" style="max-width:540px;">
    <div class="stu-modal-head">
      <h3>⚙️ Manage — <span id="m-name">Student</span> <span id="m-badge" class="pill"></span></h3>
      <button type="button" class="stu-modal-x" onclick="document.getElementById('manage-stu-modal').classList.remove('open')">✕</button>
    </div>
    <div class="stu-modal-body">
      {{-- Account status --}}
      <div class="mng-label">Account status</div>
      <div class="mng-actions">
        <button type="button" class="btn btn-sm btn-ghost" data-set-status="active">✓ Activate</button>
        <button type="button" class="btn btn-sm btn-amber" data-set-status="on_hold">⏸ Hold</button>
        <button type="button" class="btn btn-sm btn-danger" data-set-status="blocked">🚫 Block</button>
      </div>
      <div class="form-hint" style="margin-top:8px;">Hold pauses sign-in temporarily · Block denies access. Both are reversible with Activate.</div>

      <div class="mng-divider"></div>

      {{-- Edit profile --}}
      <div class="mng-label">Edit profile</div>
      <form id="m-edit-form" method="POST" enctype="multipart/form-data" class="add-form">
        @csrf
        @method('PUT')
        <div class="fld"><label>Full Name *</label><input type="text" name="name" id="m-f-name" required autocomplete="off"></div>
        <div class="fld-2">
          <div class="fld"><label>Roll No</label><input type="text" name="roll_no" id="m-f-roll"></div>
          <div class="fld"><label>Email</label><input type="email" name="email" id="m-f-email"></div>
        </div>
        <div class="fld-2">
          <div class="fld"><label>Phone</label><input type="text" name="phone" id="m-f-phone"></div>
          <div class="fld">
            <label>Gender</label>
            <select name="gender" id="m-f-gender">
              <option value="">—</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option>
            </select>
          </div>
        </div>
        <div class="fld-2">
          <div class="fld"><label>Date of Birth</label><input type="date" name="dob" id="m-f-dob"></div>
          <div class="fld"><label>New Password</label><input type="password" name="password" autocomplete="new-password" placeholder="leave blank to keep"></div>
        </div>
        <div class="fld"><label>Profile Photo</label><input type="file" name="avatar" accept="image/*"></div>
        <div class="add-foot" style="justify-content:space-between;">
          <button type="button" class="btn btn-sm btn-danger" onclick="stuDelete()">🗑 Delete</button>
          <button type="submit" class="btn btn-sm btn-primary">Save changes</button>
        </div>
      </form>

      {{-- hidden action forms --}}
      <form id="m-status-form" method="POST" style="display:none;">@csrf @method('PATCH')<input type="hidden" name="status" id="m-status-input"></form>
      <form id="m-delete-form" method="POST" style="display:none;">@csrf @method('DELETE')</form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    var modal = document.getElementById('stu-modal');
    if (!modal) return;
    var search = document.getElementById('stu-search');
    var sortSel = document.getElementById('stu-sort');
    var grid = document.getElementById('stu-modal-grid');
    var nores = document.getElementById('stu-noresults');
    var shown = document.getElementById('stu-shown');
    var total = grid.querySelectorAll('.stu-card').length;

    function applyFilter() {
      var q = (search.value || '').trim().toLowerCase();
      var visible = 0;
      grid.querySelectorAll('.stu-card').forEach(function (c) {
        var m = !q || (c.dataset.name || '').indexOf(q) !== -1 || (c.dataset.roll || '').indexOf(q) !== -1;
        c.style.display = m ? '' : 'none';
        if (m) visible++;
      });
      nores.style.display = visible ? 'none' : '';
      if (shown) shown.textContent = visible === total ? (total + ' students') : (visible + ' of ' + total);
    }
    function applySort() {
      var by = sortSel.value;
      var cards = [].slice.call(grid.querySelectorAll('.stu-card'));
      cards.sort(function (a, b) {
        return (a.dataset[by] || '').localeCompare((b.dataset[by] || ''), undefined, { numeric: true, sensitivity: 'base' });
      });
      cards.forEach(function (c) { grid.appendChild(c); });
    }
    if (search) search.addEventListener('input', applyFilter);
    if (sortSel) sortSel.addEventListener('change', applySort);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') modal.classList.remove('open'); });
    applyFilter();
  })();

  // Add-student modal: Esc to close, and re-open if the form had validation errors.
  (function () {
    var add = document.getElementById('add-stu-modal');
    if (!add) return;
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') add.classList.remove('open'); });
    @if($errors->addStudent->any()) add.classList.add('open'); @endif
  })();

  // ── Manage student (edit / hold / block / delete) ──
  function stuManage(btn) {
    var c = btn.closest('.stu-card'); if (!c) return;
    var st = c.dataset.status || 'active';
    document.getElementById('m-name').textContent = c.dataset.sname || 'Student';
    var badge = document.getElementById('m-badge');
    badge.className = 'pill ' + (st === 'blocked' ? 'pill-rose' : (st === 'on_hold' ? 'pill-amber' : 'pill-green'));
    badge.textContent = st === 'blocked' ? 'Blocked' : (st === 'on_hold' ? 'On hold' : 'Active');
    document.getElementById('m-edit-form').setAttribute('action', c.dataset.update);
    document.getElementById('m-status-form').setAttribute('action', c.dataset.statusurl);
    document.getElementById('m-delete-form').setAttribute('action', c.dataset.delete);
    document.getElementById('m-f-name').value = c.dataset.sname || '';
    document.getElementById('m-f-roll').value = c.dataset.rollno || '';
    document.getElementById('m-f-email').value = c.dataset.email || '';
    document.getElementById('m-f-phone').value = c.dataset.phone || '';
    document.getElementById('m-f-dob').value = c.dataset.dob || '';
    document.getElementById('m-f-gender').value = c.dataset.gender || '';
    document.querySelectorAll('#manage-stu-modal [data-set-status]').forEach(function (b) {
      b.style.display = b.getAttribute('data-set-status') === st ? 'none' : '';
    });
    document.getElementById('manage-stu-modal').classList.add('open');
  }
  function stuDelete() {
    if (confirm('Permanently delete this student account? This cannot be undone.')) {
      document.getElementById('m-delete-form').submit();
    }
  }
  (function () {
    var mm = document.getElementById('manage-stu-modal'); if (!mm) return;
    mm.querySelectorAll('[data-set-status]').forEach(function (b) {
      b.addEventListener('click', function () {
        var ns = b.getAttribute('data-set-status');
        var msg = ns === 'blocked' ? 'Block this student? They will not be able to sign in until reactivated.'
          : (ns === 'on_hold' ? 'Put this student on hold? Sign-in will be paused.' : 'Re-activate this student?');
        if (!confirm(msg)) return;
        document.getElementById('m-status-input').value = ns;
        document.getElementById('m-status-form').submit();
      });
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') mm.classList.remove('open'); });
  })();
</script>
@endpush
