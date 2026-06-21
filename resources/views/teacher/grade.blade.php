@extends('layouts.teacher')
@section('title', 'Grade · ' . $submission->student?->name)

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

  /* ── Two-col grid ── */
  .t-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  @media (max-width: 900px) { .t-grid-2 { grid-template-columns: 1fr; } }

  /* ── Card ── */
  .t-card { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; padding: 24px;
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); }

  /* ── Input group ── */
  .input-group { margin-bottom: 16px; }
  .input-group label { display: block; font-size: 11px; font-weight: 700; color: var(--text-3); letter-spacing: .6px; margin-bottom: 6px; text-transform: uppercase; }
  .input-group input, .input-group select { width: 100%; padding: 13px 14px; border-radius: 11px; border: 1px solid var(--border);
    background: var(--card); font-size: 14px; font-family: inherit; color: var(--text); }
  .input-group input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(196,149,96,.15); }
  .input-group textarea { width: 100%; padding: 13px 14px; border-radius: 11px; border: 1px solid var(--border);
    background: var(--card); font-size: 14px; font-family: inherit; color: var(--text); resize: vertical; }
  .input-group textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(196,149,96,.15); }

  /* ── Btn ── */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; }
  .btn-primary { background: linear-gradient(135deg, #D8A86C, var(--primary)); color: var(--brand); box-shadow: 0 6px 16px rgba(196,149,96,.4); }
  .btn-outline  { background: #fff; color: var(--brand); border: 1.5px solid var(--primary); }
  .btn-block    { width: 100%; }
  .btn-sm       { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }

  /* ── Pill ── */
  .pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; }
  .pill-green { background: var(--success-light); color: var(--success); }
  .pill-amber { background: var(--warning-light); color: var(--warning); }
  .pill-gray  { background: var(--bg-2); color: var(--text-2); }

  /* ── Student note area ── */
  .note-box { background: var(--bg); border: 1px solid var(--border-2); border-radius: 14px; padding: 18px; font-size: 14px; line-height: 1.65; color: var(--text-2); }

  /* ── Validation errors ── */
  .error-list { background: var(--danger-light); border: 1px solid #FCA5A5; border-radius: 12px; padding: 14px 18px; margin-bottom: 18px; }
  .error-list li { font-size: 13px; color: var(--danger); margin-bottom: 4px; }
  .error-list li:last-child { margin-bottom: 0; }
</style>
@endpush

@section('content')

{{-- ── Breadcrumbs ── --}}
<div class="breadcrumbs">
  <a href="{{ route('teacher.assignments') }}">Assignments</a>
  <span class="sep">/</span>
  <a href="{{ route('teacher.assignment', $submission->assignment_id) }}">{{ $submission->assignment?->title }}</a>
  <span class="sep">/</span>
  <span>Grade {{ $submission->student?->name }}</span>
</div>

{{-- ── Page heading ── --}}
<div class="page-head">
  <div>
    <div class="title">Grade Submission</div>
    <div class="sub">
      {{ $submission->student?->name }}
      · submitted {{ $submission->submitted_at?->diffForHumans() ?? 'recently' }}
      @if($submission->graded_at)
        · <span class="pill pill-green">Graded</span>
      @else
        · <span class="pill pill-amber">Awaiting grade</span>
      @endif
    </div>
  </div>
</div>

{{-- ── Validation errors ── --}}
@if($errors->any())
  <ul class="error-list">
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<div class="t-grid-2">

  {{-- Left: student's submission ── --}}
  <div>
    <div class="t-card">
      <div style="font-size:11px;font-weight:700;color:var(--text-3);letter-spacing:.5px;margin-bottom:12px;">STUDENT'S NOTE</div>

      <div class="note-box">
        {{ $submission->note ?? 'No note attached by the student.' }}
      </div>

      @if($submission->file_url)
        <div style="margin-top:16px;">
          <a class="btn btn-outline btn-sm" target="_blank" rel="noopener" href="{{ $submission->file_url }}">
            📎 Open attached file ↗
          </a>
        </div>
      @endif

      {{-- Assignment meta ── --}}
      <div style="margin-top:22px;border-top:1px solid var(--border-2);padding-top:16px;">
        <div style="font-size:11px;font-weight:700;color:var(--text-3);letter-spacing:.5px;margin-bottom:10px;">ASSIGNMENT DETAILS</div>
        <div style="display:flex;flex-direction:column;gap:7px;font-size:13px;">
          <div><span style="color:var(--text-3);font-weight:600;">Title:</span> <span style="font-weight:700;">{{ $submission->assignment?->title }}</span></div>
          <div><span style="color:var(--text-3);font-weight:600;">Max marks:</span> <span style="font-weight:700;">{{ $submission->assignment?->max_marks }}</span></div>
          @if($submission->assignment?->due_date)
            <div><span style="color:var(--text-3);font-weight:600;">Due:</span> <span style="font-weight:700;">{{ $submission->assignment->due_date->format('d M Y, h:i A') }}</span></div>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- Right: grading form ── --}}
  <div>
    <form method="POST" action="{{ route('teacher.grade.save', $submission) }}">
      @csrf
      <div class="t-card">
        <div style="font-size:11px;font-weight:700;color:var(--text-3);letter-spacing:.5px;margin-bottom:18px;">GRADING</div>

        <div class="input-group">
          <label>Score (max: {{ $submission->assignment?->max_marks }})</label>
          <input type="number"
            name="score"
            min="0"
            max="{{ $submission->assignment?->max_marks }}"
            value="{{ old('score', $submission->score) }}"
            placeholder="0"
            required/>
        </div>

        <div class="input-group">
          <label>Feedback</label>
          <textarea name="feedback" rows="7" placeholder="Constructive feedback for the student…">{{ old('feedback', $submission->feedback) }}</textarea>
        </div>

        <button class="btn btn-primary btn-block" type="submit">💾 Save Grade</button>

        @if($submission->graded_at)
          <div style="text-align:center;margin-top:12px;font-size:12px;color:var(--text-3);">
            Previously graded {{ $submission->graded_at->diffForHumans() }}
          </div>
        @endif
      </div>
    </form>
  </div>

</div>
@endsection
