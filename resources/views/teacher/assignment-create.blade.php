@extends('layouts.teacher')
@section('title', 'New Assignment')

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

  /* ── Card ── */
  .t-card { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; padding: 26px;
    box-shadow: var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.55); }

  /* ── Input group ── */
  .input-group { margin-bottom: 16px; }
  .input-group label { display: block; font-size: 11px; font-weight: 700; color: var(--text-3); letter-spacing: .6px; margin-bottom: 6px; text-transform: uppercase; }
  .input-group input, .input-group select { width: 100%; padding: 13px 14px; border-radius: 11px; border: 1px solid var(--border);
    background: var(--card); font-size: 14px; font-family: inherit; color: var(--text); }
  .input-group input:focus, .input-group select:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(196,149,96,.15); }
  .input-group textarea { width: 100%; padding: 13px 14px; border-radius: 11px; border: 1px solid var(--border);
    background: var(--card); font-size: 14px; font-family: inherit; color: var(--text); resize: vertical; }
  .input-group textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(196,149,96,.15); }
  .input-group .field-hint { font-size: 11px; color: var(--text-3); margin-top: 5px; }

  /* ── Two-col inline grid ── */
  .form-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  @media (max-width: 600px) { .form-2col { grid-template-columns: 1fr; } }

  /* ── Btn ── */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px;
    border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; min-height: 42px;
    font-family: inherit; transition: .15s; text-decoration: none; }
  .btn-primary { background: linear-gradient(135deg, #D8A86C, var(--primary)); color: var(--brand); box-shadow: 0 6px 16px rgba(196,149,96,.4); }
  .btn-ghost   { background: var(--bg-2); color: var(--text); }

  /* ── Banner ── */
  .t-banner { display: flex; align-items: center; gap: 18px; padding: 20px 24px; border-radius: 18px;
    background: linear-gradient(135deg, #FFF8ED, var(--primary-light)); border: 1px solid var(--border); margin-bottom: 22px; }
  .t-banner .be { font-size: 40px; }
  .t-banner .bt { font-size: 16px; font-weight: 800; }
  .t-banner .bs { font-size: 13px; color: var(--text-2); margin-top: 3px; }

  /* ── Validation errors ── */
  .error-list { background: var(--danger-light); border: 1px solid #FCA5A5; border-radius: 12px; padding: 14px 18px; margin-bottom: 18px; }
  .error-list li { font-size: 13px; color: var(--danger); margin-bottom: 4px; }
  .error-list li:last-child { margin-bottom: 0; }
  .field-error { font-size: 12px; color: var(--danger); margin-top: 5px; font-weight: 600; }
</style>
@endpush

@section('content')

{{-- ── Breadcrumbs ── --}}
<div class="breadcrumbs">
  <a href="{{ route('teacher.assignments') }}">Assignments</a>
  <span class="sep">/</span>
  <span>Create</span>
</div>

{{-- ── Page heading ── --}}
<div class="page-head">
  <div>
    <div class="title">New Assignment</div>
    <div class="sub">Create and publish an assignment for one of your classes.</div>
  </div>
</div>

{{-- ── Banner ── --}}
<div class="t-banner">
  <span class="be">📋</span>
  <div style="flex:1;">
    <div class="bt">Assignment will be published immediately</div>
    <div class="bs">All enrolled students will receive a notification once created.</div>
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

<div class="t-card" style="max-width:800px;">
  <form method="POST" action="{{ route('teacher.assignment.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="input-group">
      <label>Title</label>
      <input type="text" name="title" value="{{ old('title') }}" required maxlength="160" placeholder="e.g. Chapter 2 Practice Sheet"/>
      @error('title')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-2col">
      <div class="input-group">
        <label>Class</label>
        <select name="class_id" required>
          <option value="">— Select class —</option>
          @foreach($classes as $c)
            <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->label }}</option>
          @endforeach
        </select>
        @error('class_id')<div class="field-error">{{ $message }}</div>@enderror
      </div>

      <div class="input-group">
        <label>Subject (optional)</label>
        <select name="subject_id">
          <option value="">— No subject —</option>
          @foreach($subjects as $s)
            <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }} (G{{ $s->grade }})</option>
          @endforeach
        </select>
        @error('subject_id')<div class="field-error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="input-group">
      <label>Description</label>
      <textarea name="description" rows="5" placeholder="Detailed instructions for students…">{{ old('description') }}</textarea>
      @error('description')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-2col">
      <div class="input-group">
        <label>Due Date</label>
        <input type="datetime-local" name="due_date" value="{{ old('due_date') }}"/>
        @error('due_date')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>Max Marks</label>
        <input type="number" name="max_marks" value="{{ old('max_marks', 100) }}" min="1" max="1000" required/>
        @error('max_marks')<div class="field-error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="input-group">
      <label>Attachment (optional)</label>
      <input type="file" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip"/>
      <div class="field-hint">Max 50 MB · PDF / Office / ZIP</div>
      @error('attachment')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
      <a class="btn btn-ghost" href="{{ route('teacher.assignments') }}">Cancel</a>
      <button class="btn btn-primary" type="submit">📤 Publish Assignment →</button>
    </div>
  </form>
</div>
@endsection
