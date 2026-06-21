@extends('layouts.teacher')
@section('title', 'Schedule Live Class')

@section('content')
<div class="page-head">
  <div>
    <div class="title">Schedule Live Class</div>
    <div class="sub">Auto-generates a Jitsi room — no setup needed.</div>
  </div>
  <a class="btn btn-secondary" href="{{ route('teacher.live') }}">← Back</a>
</div>

@if ($errors->any())
  <div class="card" style="border-color:var(--danger);background:rgba(239,68,68,.08);margin-bottom:16px;">
    <strong style="color:var(--danger);">Fix these issues:</strong>
    <ul style="margin:6px 0 0 18px;color:var(--danger);">
      @foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('teacher.live.store') }}" class="card" style="max-width:760px;">
  @csrf

  <div class="form-row">
    <label>Title <span style="color:var(--danger);">*</span></label>
    <input type="text" name="title" maxlength="200" required value="{{ old('title') }}" placeholder="e.g. Algebra revision – chapter 5">
  </div>

  <div class="form-row">
    <label>Description (optional)</label>
    <textarea name="description" rows="3" maxlength="1000" placeholder="What will you cover?">{{ old('description') }}</textarea>
  </div>

  <div class="form-row">
    <label>Audience <span style="color:var(--danger);">*</span></label>
    <div style="display:flex;flex-direction:column;gap:8px;">
      <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
        <input type="radio" name="scope_type" value="class" {{ old('scope_type', 'class') === 'class' ? 'checked' : '' }} onchange="toggleScope(this.value)">
        <span>A class I teach</span>
      </label>
      <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
        <input type="radio" name="scope_type" value="syllabus" {{ old('scope_type') === 'syllabus' ? 'checked' : '' }} onchange="toggleScope(this.value)">
        <span>All students on a syllabus (B2C)</span>
      </label>
      <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
        <input type="radio" name="scope_type" value="school" {{ old('scope_type') === 'school' ? 'checked' : '' }} onchange="toggleScope(this.value)">
        <span>School-wide</span>
      </label>
    </div>
  </div>

  <div class="form-row" id="scope-class">
    <label>Class</label>
    <select name="class_id">
      <option value="">— Pick a class —</option>
      @foreach($classes as $k)
        <option value="{{ $k->id }}" {{ (string) old('class_id') === (string) $k->id ? 'selected' : '' }}>
          {{ $k->label ?? ('Grade '.$k->grade.($k->section ? ' '.$k->section : '')) }}
          ({{ $k->students_count }} students)
        </option>
      @endforeach
    </select>
  </div>

  <div class="form-row" id="scope-syllabus" style="display:none;">
    <label>Syllabus</label>
    <select name="syllabus_id">
      <option value="">— Pick a syllabus —</option>
      @foreach($syllabi as $s)
        <option value="{{ $s->id }}" {{ (string) old('syllabus_id') === (string) $s->id ? 'selected' : '' }}>
          {{ $s->board }} · Grade {{ $s->grade }}
        </option>
      @endforeach
    </select>
  </div>

  <div class="grid" style="grid-template-columns:1fr 1fr;gap:14px;">
    <div class="form-row">
      <label>Scheduled at <span style="color:var(--danger);">*</span></label>
      <input type="datetime-local" name="scheduled_at" required value="{{ old('scheduled_at') }}">
    </div>
    <div class="form-row">
      <label>Duration (minutes) <span style="color:var(--danger);">*</span></label>
      <input type="number" name="duration_min" min="5" max="480" value="{{ old('duration_min', 45) }}" required>
    </div>
  </div>

  <div class="form-row">
    <label>Meeting provider <span style="color:var(--danger);">*</span></label>
    <div style="display:flex;flex-direction:column;gap:8px;">
      <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
        <input type="radio" name="provider" value="jitsi" {{ old('provider', 'jitsi') === 'jitsi' ? 'checked' : '' }} onchange="toggleProvider(this.value)">
        <span>Jitsi Meet <span style="color:var(--text-2);font-size:13px;">(free, auto-generated link)</span></span>
      </label>
      <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
        <input type="radio" name="provider" value="external" {{ old('provider') === 'external' ? 'checked' : '' }} onchange="toggleProvider(this.value)">
        <span>External link <span style="color:var(--text-2);font-size:13px;">(Zoom, Google Meet, Teams, etc.)</span></span>
      </label>
    </div>
  </div>

  <div class="form-row" id="external-url" style="display:none;">
    <label>Meeting URL</label>
    <input type="url" name="meeting_url" maxlength="500" value="{{ old('meeting_url') }}" placeholder="https://us02web.zoom.us/j/…">
  </div>

  <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:16px;">
    <a class="btn btn-secondary" href="{{ route('teacher.live') }}">Cancel</a>
    <button type="submit" class="btn btn-primary">Schedule class</button>
  </div>
</form>

<script>
function toggleScope(val) {
  document.getElementById('scope-class').style.display    = val === 'class'    ? '' : 'none';
  document.getElementById('scope-syllabus').style.display = val === 'syllabus' ? '' : 'none';
}
function toggleProvider(val) {
  document.getElementById('external-url').style.display = val === 'external' ? '' : 'none';
}
toggleScope(document.querySelector('input[name="scope_type"]:checked').value);
toggleProvider(document.querySelector('input[name="provider"]:checked').value);
</script>
@endsection
