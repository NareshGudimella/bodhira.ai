@extends('layouts.admin')
@section('title', $class->label)

@section('content')

<div class="breadcrumbs">
  <a href="{{ route('admin.classes') }}">Classes</a>
  <span class="sep">/</span>
  <span>{{ $class->label }}</span>
</div>

<div class="page-head">
  <div>
    <div class="title">🏫 {{ $class->label }}</div>
    <div class="sub">
      A.Y {{ $class->academic_year ?? '—' }} · Class Teacher: {{ $class->classTeacher?->name ?? 'Unassigned' }}
    </div>
  </div>
  <a class="btn btn-brand" href="{{ route('admin.class.create') }}">+ Add Class</a>
</div>

{{-- Summary metric strip --}}
<div class="metric-grid" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr));margin-bottom:22px">
  <div class="metric-card">
    <div class="mc-icon i-violet">👥</div>
    <div class="mc-value">{{ $class->students->count() }}</div>
    <div class="mc-label">Students</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-blue">📚</div>
    <div class="mc-value">{{ $class->subjects->count() }}</div>
    <div class="mc-label">Subjects</div>
  </div>
  <div class="metric-card">
    <div class="mc-icon i-green">👤</div>
    <div class="mc-value" style="font-size:18px;padding-top:4px">{{ $class->classTeacher?->name ?? '—' }}</div>
    <div class="mc-label">Class Teacher</div>
  </div>
</div>

{{-- ── STUDENTS (full width) ── --}}
<div class="stu-block">
    @php
      $students   = $class->students;
      $stuCount   = $students->count();
      $stuPreview = $students->take(8);
    @endphp
    <div class="section-head">
      <h2>Students ({{ $stuCount }})</h2>
      @if($stuCount > 8)
        <button type="button" class="see-all-btn" onclick="document.getElementById('adm-stu-modal').classList.add('open')">Show all →</button>
      @endif
    </div>

    @if($students->isEmpty())
      <div class="empty" style="margin-bottom:14px">
        <div class="e">👥</div>
        <div class="t">No students enrolled</div>
        <div class="s">Use the form below to add the first student.</div>
      </div>
    @else
      <div class="tbl-wrap" style="margin-bottom:14px">
        <table>
          <thead>
            <tr>
              <th>Roll</th>
              <th>Student</th>
              <th>Grade</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @foreach($stuPreview as $s)
              <tr>
                <td style="font-weight:700;color:var(--text-3)">{{ $s->pivot->roll_no ?? '—' }}</td>
                <td>
                  <div class="u-cell">
                    @if($s->avatar)<img class="av-img" src="{{ $s->avatar }}" alt="{{ $s->name }}">@else<div class="av-init u-ava" style="background:linear-gradient(135deg,#C42060,#7A1F3D)">{{ strtoupper(mb_substr($s->name,0,1)) }}</div>@endif
                    <div style="font-weight:700">{{ $s->name }}</div>
                  </div>
                </td>
                <td style="color:var(--text-2)">{{ $s->grade ? 'G'.$s->grade : '—' }}</td>
                <td>
                  <form method="POST" action="{{ route('admin.class.unenroll', ['class' => $class, 'student' => $s->id]) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit" title="Remove student">Remove</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @if($stuCount > 8)
        <button type="button" class="stu-more-btn" onclick="document.getElementById('adm-stu-modal').classList.add('open')">▾ Show all {{ $stuCount }} students</button>
      @endif
    @endif

    {{-- Enroll form --}}
    @if($available_students->isNotEmpty())
      <div class="card card-pad-lg">
        <div class="section-head" style="margin-bottom:14px"><h2>Enroll Student</h2></div>
        <form method="POST" action="{{ route('admin.class.enroll', $class) }}">
          @csrf
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
            <div class="input-group" style="margin-bottom:0">
              <label>Student</label>
              <select name="student_id" required>
                <option value="">— Select —</option>
                @foreach($available_students as $s)
                  <option value="{{ $s->id }}">{{ $s->name }} (G{{ $s->grade ?? '—' }})</option>
                @endforeach
              </select>
            </div>
            <div class="input-group" style="margin-bottom:0">
              <label>Roll No</label>
              <input type="text" name="roll_no" maxlength="20" placeholder="optional"/>
            </div>
          </div>
          <div style="display:flex;justify-content:flex-end;margin-top:14px">
            <button class="btn btn-primary" type="submit">+ Enroll</button>
          </div>
        </form>
      </div>
    @endif
</div>

{{-- ── SUBJECTS (full width) ── --}}
<div class="subj-block">
    <div class="section-head">
      <h2>Subjects ({{ $class->subjects->count() }})</h2>
    </div>

    @if($class->subjects->isEmpty())
      <div class="empty" style="margin-bottom:14px">
        <div class="e">📚</div>
        <div class="t">No subjects linked</div>
        <div class="s">Link a subject using the form below.</div>
      </div>
    @else
      @php $subPalette=[['#EDE9FE','#7C3AED','#A78BFA'],['#DCFCE7','#15803D','#4ADE80'],['#FEF3C7','#B45309','#FBBF24'],['#FCE7F3','#BE185D','#F472B6'],['#DBEAFE','#1D4ED8','#60A5FA'],['#CCFBF1','#0F766E','#2DD4BF']]; @endphp
      <div class="sx-grid4" style="margin-bottom:14px">
        @foreach($class->subjects as $i => $sub)
          @php
            [$soft,$mid,$light] = $subPalette[$i % count($subPalette)];
            $tid = $sub->pivot->teacher_id;
            $teacherName = $tid ? $teachers->firstWhere('id', $tid)?->name : null;
          @endphp
          <div class="ccard" style="--c-soft:{{ $soft }};--c-mid:{{ $mid }};--c-grad:linear-gradient(135deg,{{ $light }},{{ $mid }});--c-glow:{{ $mid }}33;">
            <span class="accent"></span>
            <div class="ctop">
              <div class="ctile" style="background:{{ $soft }};color:{{ $mid }};">{{ $sub->icon ?? '📘' }}</div>
              @if($sub->grade)<span class="cbadge" style="background:{{ $soft }};color:{{ $mid }};">Grade {{ $sub->grade }}</span>@endif
            </div>
            <div class="ctitle">{{ $sub->name }}</div>
            <div class="cmeta"><span>👤 {{ $teacherName ?? 'Unassigned' }}</span></div>
            <form method="POST" action="{{ route('admin.class.unlink.subject', ['class' => $class, 'subject' => $sub->id]) }}" style="margin-top:12px">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" type="submit" title="Unlink subject">Remove</button>
            </form>
          </div>
        @endforeach
      </div>
    @endif

    {{-- Link subject form --}}
    @if($available_subjects->isNotEmpty())
      <div class="card card-pad-lg">
        <div class="section-head" style="margin-bottom:14px"><h2>Link Subject</h2></div>
        <form method="POST" action="{{ route('admin.class.link.subject', $class) }}">
          @csrf
          <div class="input-group">
            <label>Subject</label>
            <select name="subject_id" required>
              <option value="">— Select —</option>
              @foreach($available_subjects as $s)
                <option value="{{ $s->id }}">{{ $s->icon ?? '' }} {{ $s->name }}@if($s->grade) (G{{ $s->grade }})@endif</option>
              @endforeach
            </select>
          </div>
          <div class="input-group">
            <label>Assign Teacher</label>
            <select name="teacher_id">
              <option value="">— Unassigned —</option>
              @foreach($teachers as $t)
                <option value="{{ $t->id }}">{{ $t->name }}</option>
              @endforeach
            </select>
          </div>
          <div style="display:flex;justify-content:flex-end">
            <button class="btn btn-primary" type="submit">+ Link</button>
          </div>
        </form>
      </div>
    @endif
</div>

{{-- ── All Students modal (search) ── --}}
@if($class->students->count() > 8)
<div class="adm-modal-ov" id="adm-stu-modal" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="adm-modal">
    <div class="adm-modal-head">
      <h3>👥 Students — {{ $class->label }} <span class="cnt">{{ $class->students->count() }}</span></h3>
      <button type="button" class="adm-modal-x" onclick="document.getElementById('adm-stu-modal').classList.remove('open')">✕</button>
    </div>
    <div class="adm-modal-tools">
      <input type="search" id="adm-stu-search" placeholder="🔍 Search by name or roll no…" aria-label="Search students"/>
      <span id="adm-stu-shown" class="adm-shown"></span>
    </div>
    <div class="adm-modal-body">
      <div class="tbl-wrap">
        <table>
          <thead><tr><th>Roll</th><th>Student</th><th>Grade</th><th></th></tr></thead>
          <tbody id="adm-stu-tbody">
            @foreach($class->students as $s)
              <tr data-name="{{ strtolower($s->name) }}" data-roll="{{ strtolower($s->pivot->roll_no ?? '') }}">
                <td style="font-weight:700;color:var(--text-3)">{{ $s->pivot->roll_no ?? '—' }}</td>
                <td>
                  <div class="u-cell">
                    @if($s->avatar)<img class="av-img" src="{{ $s->avatar }}" alt="{{ $s->name }}">@else<div class="av-init u-ava" style="background:linear-gradient(135deg,#C42060,#7A1F3D)">{{ strtoupper(mb_substr($s->name,0,1)) }}</div>@endif
                    <div style="font-weight:700">{{ $s->name }}</div>
                  </div>
                </td>
                <td style="color:var(--text-2)">{{ $s->grade ? 'G'.$s->grade : '—' }}</td>
                <td>
                  <form method="POST" action="{{ route('admin.class.unenroll', ['class' => $class, 'student' => $s->id]) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit" title="Remove student">Remove</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div id="adm-stu-noresults" class="empty" style="display:none;margin-top:14px">🔍 No students match your search.</div>
    </div>
  </div>
</div>
@endif

@endsection

@push('scripts')
<script>
  (function () {
    var modal = document.getElementById('adm-stu-modal');
    if (!modal) return;
    var search = document.getElementById('adm-stu-search');
    var tbody  = document.getElementById('adm-stu-tbody');
    var nores  = document.getElementById('adm-stu-noresults');
    var shown  = document.getElementById('adm-stu-shown');
    var total  = tbody.querySelectorAll('tr').length;
    function applyFilter() {
      var q = (search.value || '').trim().toLowerCase(), v = 0;
      tbody.querySelectorAll('tr').forEach(function (r) {
        var ok = !q || (r.dataset.name || '').indexOf(q) !== -1 || (r.dataset.roll || '').indexOf(q) !== -1;
        r.style.display = ok ? '' : 'none';
        if (ok) v++;
      });
      nores.style.display = v ? 'none' : '';
      if (shown) shown.textContent = v === total ? (total + ' students') : (v + ' of ' + total);
    }
    search.addEventListener('input', applyFilter);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') modal.classList.remove('open'); });
    applyFilter();
  })();
</script>
@endpush

@push('head')
<style>
  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --brand-lift:#52202E; --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --success:#1A7A48; --success-light:#EDFAF4;
    --warning:#C47A20; --warning-light:#FFF8ED;
    --danger:#C42020; --danger-light:#FEF2F2;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
    --shadow-md:0 6px 18px rgba(42,14,19,.10),0 2px 5px rgba(42,14,19,.05);
  }
  .tw-main main { background:var(--page-bg); max-width:none; }

  /* ── Page shell ── */
  .breadcrumbs { font-size:12px; color:var(--text-2); margin-bottom:12px; font-weight:600; }
  .breadcrumbs a { color:var(--primary-dark); }
  .breadcrumbs .sep { margin:0 8px; color:var(--text-3); }

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  /* ── Metric strip ── */
  .metric-grid { display:grid; gap:14px; }
  .metric-card { display:flex; flex-direction:column; gap:8px; padding:18px; border-radius:18px; background:var(--card); border:1px solid var(--border-2); box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); }
  .mc-icon  { width:48px; height:48px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:23px; box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 4px 12px rgba(42,14,19,.08); }
  .mc-value { font-family:'Poppins'; font-size:30px; font-weight:900; letter-spacing:-.02em; }
  .mc-label { font-size:12px; font-weight:600; color:var(--text-3); letter-spacing:.3px; }
  .i-violet { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }

  /* ── Layout grid ── */
  .grid       { display:grid; gap:16px; }
  .grid-2     { grid-template-columns:1fr 1fr; gap:20px; }
  .grid-list  { grid-template-columns:1fr; }

  /* ── Section head ── */
  .section-head    { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2 { font-size:18px; font-weight:800; letter-spacing:-.01em; }

  /* ── Table ── */
  .tbl-wrap { background:var(--card); border:1px solid var(--border-2); border-radius:18px; overflow:hidden; box-shadow:var(--shadow-sm); }
  table { width:100%; border-collapse:collapse; }
  thead th { font-size:11px; letter-spacing:.6px; text-transform:uppercase; color:var(--text-3); font-weight:700; text-align:left; padding:15px 20px; background:var(--bg-2); border-bottom:1px solid var(--border-2); }
  tbody td  { padding:13px 20px; font-size:13px; border-bottom:1px solid var(--border-2); }
  tbody tr:last-child td { border-bottom:none; }
  tbody tr:hover td { background:var(--bg-2); }
  .u-cell { display:flex; align-items:center; gap:12px; }
  .u-ava  { width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:800; color:#fff; font-size:13px; flex-shrink:0; }
  .av-img,.av-init{width:36px;height:36px;border-radius:50%;flex-shrink:0;object-fit:cover;display:inline-flex;align-items:center;justify-content:center;font-family:'Poppins',sans-serif;font-weight:800;color:#fff;font-size:14px;}

  /* ── Lesson rows (subjects list) ── */
  .lesson-row { display:flex; align-items:center; gap:14px; padding:14px 16px; background:var(--card); border:1px solid var(--border-2); border-radius:14px; transition:transform .15s,border-color .15s,box-shadow .15s; }
  .lesson-row:hover { transform:translateY(-1px); border-color:var(--primary); box-shadow:var(--shadow-sm); }
  .lesson-row .type-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 4px 12px rgba(42,14,19,.08); }
  .lesson-row .body  { flex:1; min-width:0; }
  .lesson-row .title { font-size:14px; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .lesson-row .sub   { font-size:12px; color:var(--text-2); margin-top:2px; }

  /* ── Card ── */
  .card        { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:20px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); }
  .card-pad-lg { padding:26px; }

  /* ── Empty state ── */
  .empty { text-align:center; padding:40px 20px; background:linear-gradient(160deg,#fff,var(--bg-2)); border:1px dashed var(--border); border-radius:18px; }
  .empty .e { font-size:46px; margin-bottom:10px; }
  .empty .t { font-size:16px; font-weight:800; }
  .empty .s { font-size:13px; color:var(--text-2); margin-top:6px; }

  /* ── Form inputs ── */
  .input-group { margin-bottom:16px; }
  .input-group label { display:block; font-size:11px; font-weight:700; color:var(--text-3); letter-spacing:.6px; margin-bottom:6px; text-transform:uppercase; }
  .input-group input,
  .input-group select { width:100%; padding:13px 14px; border-radius:11px; border:1px solid var(--border); background:var(--card); font-size:14px; font-family:inherit; color:var(--text); }
  .input-group input:focus,
  .input-group select:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }

  /* ── Buttons ── */
  .btn         { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-brand   { background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); box-shadow:0 6px 16px rgba(42,14,19,.25); }
  .btn-primary { background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); box-shadow:0 6px 16px rgba(196,149,96,.4); }
  .btn-danger  { background:linear-gradient(135deg,#FCA5A5,#EF4444); color:#7F1D1D; }
  .btn-sm      { padding:7px 13px; font-size:12px; min-height:34px; border-radius:9px; }

  @media (max-width:1100px) { .grid-2 { grid-template-columns:1fr; } }
  @media (max-width:760px)  { .metric-grid { grid-template-columns:repeat(2,1fr); } }

  /* ── Stacked full-width blocks ── */
  .stu-block { margin-bottom: 26px; }
  .subj-block { margin-top: 8px; }
  .subj-block .sx-grid4 { margin-bottom: 16px; }
  .subj-block .card { max-width: 560px; }

  /* ── Show-all controls + students modal ── */
  .see-all-btn { border:none; background:none; color:var(--primary-dark); font-size:13px; font-weight:800; cursor:pointer; font-family:inherit; }
  .see-all-btn:hover { text-decoration:underline; }
  .stu-more-btn { display:block; width:100%; margin-bottom:14px; padding:12px; border:1px dashed var(--border); border-radius:13px; background:var(--bg-2); color:var(--primary-dark); font-size:13px; font-weight:800; cursor:pointer; font-family:inherit; transition:.15s; }
  .stu-more-btn:hover { background:var(--primary-light); border-color:var(--primary); }
  .adm-modal-ov { position:fixed; inset:0; z-index:2000; display:none; align-items:center; justify-content:center; padding:20px; background:rgba(20,8,10,.55); backdrop-filter:blur(5px); }
  .adm-modal-ov.open { display:flex; }
  .adm-modal { background:var(--card); border:1px solid var(--border-2); border-radius:20px; width:100%; max-width:720px; max-height:86vh; display:flex; flex-direction:column; overflow:hidden; box-shadow:var(--shadow-md); animation:admPop .25s cubic-bezier(.22,1,.36,1); }
  @keyframes admPop { from{opacity:0;transform:translateY(14px) scale(.98)} to{opacity:1;transform:none} }
  .adm-modal-head { display:flex; align-items:center; justify-content:space-between; padding:18px 22px; border-bottom:1px solid var(--border-2); }
  .adm-modal-head h3 { font-size:17px; font-weight:800; display:flex; align-items:center; gap:8px; }
  .adm-modal-head .cnt { font-size:12px; font-weight:800; color:var(--primary-dark); background:var(--bg-2); padding:3px 10px; border-radius:999px; }
  .adm-modal-x { border:none; background:var(--bg-2); width:32px; height:32px; border-radius:10px; font-size:15px; cursor:pointer; color:var(--text-2); }
  .adm-modal-tools { display:flex; align-items:center; gap:12px; padding:14px 22px; border-bottom:1px solid var(--border-2); background:var(--bg-2); flex-wrap:wrap; }
  #adm-stu-search { flex:1; min-width:200px; padding:10px 14px; border-radius:11px; border:1px solid var(--border); background:var(--card); font-size:13px; font-family:inherit; outline:none; color:var(--text); }
  #adm-stu-search:focus { border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.13); }
  .adm-shown { font-size:12px; color:var(--text-3); font-weight:700; margin-left:auto; }
  .adm-modal-body { padding:18px 22px 22px; overflow-y:auto; }
</style>
@endpush
