@extends('layouts.teacher')
@section('title', 'Attendance · ' . $class->label)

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

  /* ── Input group ── */
  .input-group { margin-bottom: 16px; }
  .input-group label { display: block; font-size: 11px; font-weight: 700; color: var(--text-3); letter-spacing: .6px; margin-bottom: 6px; text-transform: uppercase; }
  .input-group input, .input-group select { width: 100%; padding: 13px 14px; border-radius: 11px; border: 1px solid var(--border);
    background: var(--card); font-size: 14px; font-family: inherit; color: var(--text); }
  .input-group input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(196,149,96,.15); }

  /* ── Btn ── */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; }
  .btn-primary { background: linear-gradient(135deg, #D8A86C, var(--primary)); color: var(--brand); box-shadow: 0 6px 16px rgba(196,149,96,.4); }
  .btn-ghost   { background: var(--bg-2); color: var(--text); }
  .btn-sm      { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }

  /* ── Banner ── */
  .t-banner { display: flex; align-items: center; gap: 18px; padding: 20px 24px; border-radius: 18px;
    background: linear-gradient(135deg, #FFF8ED, var(--primary-light)); border: 1px solid var(--border); margin-bottom: 22px; }
  .t-banner .be { font-size: 40px; }
  .t-banner .bt { font-size: 16px; font-weight: 800; }
  .t-banner .bs { font-size: 13px; color: var(--text-2); margin-top: 3px; }

  /* ── Table wrap ── */
  .tbl-wrap { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; overflow: hidden; box-shadow: var(--shadow-sm); }
  .tbl-wrap table { width: 100%; border-collapse: collapse; }
  .tbl-wrap thead th { font-size: 11px; letter-spacing: .6px; text-transform: uppercase; color: var(--text-3); font-weight: 700;
    text-align: left; padding: 14px 18px; background: var(--bg-2); border-bottom: 1px solid var(--border-2); }
  .tbl-wrap thead th:not(:first-child):not(:nth-child(2)) { text-align: center; }
  .tbl-wrap tbody td { padding: 13px 18px; font-size: 13px; border-bottom: 1px solid var(--border-2); vertical-align: middle; }
  .tbl-wrap tbody tr:last-child td { border-bottom: none; }
  .tbl-wrap tbody tr:hover { background: var(--bg); }

  /* ── Radio pill row ── */
  .radio-cell { text-align: center; }
  .radio-cell label { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px;
    border-radius: 10px; cursor: pointer; border: 1.5px solid var(--border-2); background: #fff; transition: .15s; font-size: 14px; }
  .radio-cell input[type="radio"] { display: none; }
  .radio-cell input[type="radio"]:checked + .r-lbl-present { background: var(--success-light); border-color: var(--success); color: var(--success); }
  .radio-cell input[type="radio"]:checked + .r-lbl-absent  { background: var(--danger-light);  border-color: var(--danger);  color: var(--danger);  }
  .radio-cell input[type="radio"]:checked + .r-lbl-late    { background: var(--warning-light); border-color: var(--warning); color: var(--warning); }
  .radio-cell input[type="radio"]:checked + .r-lbl-excused { background: var(--bg-2); border-color: var(--text-3); color: var(--text-3); }

  /* ── Status badge (for existing records) ── */
  .pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; }
  .pill-green { background: var(--success-light); color: var(--success); }
  .pill-amber { background: var(--warning-light); color: var(--warning); }
  .pill-gray  { background: var(--bg-2); color: var(--text-2); }

  /* ── Avatar (table) ── */
  .av-img,.av-init{width:30px;height:30px;border-radius:50%;flex-shrink:0;object-fit:cover;display:flex;align-items:center;justify-content:center;font-family:'Poppins',sans-serif;font-weight:800;color:#fff;font-size:13px;box-shadow:0 2px 5px rgba(42,14,19,.16);}
  .tbl-name{display:flex;align-items:center;gap:10px;}

  @media (max-width: 700px) {
    .tbl-wrap table { font-size: 12px; }
    .tbl-wrap thead th, .tbl-wrap tbody td { padding: 10px 10px; }
  }
</style>
@endpush

@section('content')

{{-- ── Breadcrumbs ── --}}
<div class="breadcrumbs">
  <a href="{{ route('teacher.classes') }}">Classes</a>
  <span class="sep">/</span>
  <a href="{{ route('teacher.class', $class) }}">{{ $class->label }}</a>
  <span class="sep">/</span>
  <span>Attendance</span>
</div>

{{-- ── Premium hero ── --}}
<div class="sx-hero">
  <div class="hl">
    <div class="hicon">📋</div>
    <div>
      <div class="eyebrow">Teacher</div>
      <div class="h1">Mark Attendance</div>
      <div class="hsub">{{ $class->label }} — mark each student then save.</div>
      <div class="hchips">
        <span class="hchip">👥 {{ count($records) }} {{ count($records) === 1 ? 'student' : 'students' }}</span>
        <span class="hchip">📅 {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</span>
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">✅</span><span class="a2">❌</span><span class="a3">⏰</span></div>
</div>

{{-- ── Page heading + date picker ── --}}
<div class="page-head">
  <div>
    <div class="title">📋 Mark Attendance</div>
    <div class="sub">{{ $class->label }} · {{ count($records) }} student{{ count($records) === 1 ? '' : 's' }}</div>
  </div>
  <form method="GET" action="{{ route('teacher.attendance', $class) }}">
    <div class="input-group" style="margin-bottom:0;min-width:200px;">
      <label>Date</label>
      <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"/>
    </div>
  </form>
</div>

@if(session('status'))
  <div class="t-banner" style="margin-bottom:22px;">
    <span class="be">✅</span>
    <div>
      <div class="bt">Attendance Saved</div>
      <div class="bs">{{ session('status') }}</div>
    </div>
  </div>
@endif

{{-- ── Banner info ── --}}
<div class="t-banner">
  <span class="be">📅</span>
  <div style="flex:1;">
    <div class="bt">Attendance for {{ \Carbon\Carbon::parse($date)->format('l, d M Y') }}</div>
    <div class="bs">Select a status for each student then click Save Attendance.</div>
  </div>
</div>

<form method="POST" action="{{ route('teacher.attendance.save', $class) }}">
  @csrf
  <input type="hidden" name="date" value="{{ $date }}"/>

  {{-- Bulk-set buttons ── --}}
  <div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
    <button type="button" class="btn btn-ghost btn-sm" onclick="setAll('present')">✅ Mark all Present</button>
    <button type="button" class="btn btn-ghost btn-sm" onclick="setAll('absent')">❌ Mark all Absent</button>
  </div>

  @if(empty($records))
    <div style="text-align:center;padding:40px 20px;background:linear-gradient(160deg,#fff,var(--bg-2));border:1px dashed var(--border);border-radius:18px;font-size:13px;color:var(--text-3);">
      No students enrolled in this class yet.
    </div>
  @else
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th style="width:60px;">Roll</th>
            <th>Student</th>
            <th style="text-align:center;">Present</th>
            <th style="text-align:center;">Absent</th>
            <th style="text-align:center;">Late</th>
            <th style="text-align:center;">Excused</th>
          </tr>
        </thead>
        <tbody>
          @foreach($records as $r)
            <tr>
              <td style="font-weight:700;color:var(--text-3);">{{ $r['roll_no'] ?? '—' }}</td>
              <td style="font-weight:700;">
                <div class="tbl-name">
                  <div class="av-init" style="background:linear-gradient(135deg,#A78BFA,#7C3AED);">{{ strtoupper(mb_substr($r['name'] ?? '?', 0, 1)) }}</div>
                  <span>{{ $r['name'] }}</span>
                </div>
              </td>
              @foreach([
                'present' => ['emoji' => '✅', 'cls' => 'r-lbl-present'],
                'absent'  => ['emoji' => '❌', 'cls' => 'r-lbl-absent'],
                'late'    => ['emoji' => '⏰', 'cls' => 'r-lbl-late'],
                'excused' => ['emoji' => '📝', 'cls' => 'r-lbl-excused'],
              ] as $s => $opts)
                <td class="radio-cell">
                  <input type="radio"
                    id="att_{{ $r['student_id'] }}_{{ $s }}"
                    name="records[{{ $r['student_id'] }}]"
                    value="{{ $s }}"
                    {{ ($r['status'] ?? '') === $s ? 'checked' : '' }}/>
                  <label for="att_{{ $r['student_id'] }}_{{ $s }}" class="{{ $opts['cls'] }}">{{ $opts['emoji'] }}</label>
                </td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div style="display:flex;justify-content:flex-end;margin-top:18px;">
      <button class="btn btn-primary" type="submit">💾 Save Attendance</button>
    </div>
  @endif
</form>

@push('scripts')
<script>
function setAll(status) {
  document.querySelectorAll(`input[type=radio][value="${status}"]`).forEach(r => {
    r.checked = true;
  });
}
</script>
@endpush
@endsection
