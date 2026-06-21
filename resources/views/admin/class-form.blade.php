@extends('layouts.admin')
@section('title', isset($class) ? 'Edit Class' : 'New Class')

@section('content')

<div class="breadcrumbs">
  <a href="{{ route('admin.classes') }}">Classes</a>
  <span class="sep">/</span>
  <span>{{ isset($class) ? 'Edit '.$class->label : 'Create' }}</span>
</div>

<div class="page-head">
  <div>
    <div class="title">🏫 {{ isset($class) ? 'Edit Class' : 'Create Class' }}</div>
    <div class="sub">{{ isset($class) ? 'Update class details.' : 'Add a new class or section to your school.' }}</div>
  </div>
</div>

@if($errors->any())
  <div class="alert-error" style="max-width:640px;margin-bottom:16px">
    <strong>Please fix the following:</strong>
    <ul style="margin-top:6px;padding-left:18px">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card card-pad-lg" style="max-width:640px">
  <form method="POST" action="{{ isset($class) ? route('admin.class.update', $class) : route('admin.class.store') }}">
    @csrf
    @isset($class) @method('PATCH') @endisset

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
      <div class="input-group">
        <label>Grade</label>
        <input type="text" name="grade" value="{{ old('grade', $class->grade ?? '') }}" required maxlength="10" placeholder="e.g. 9"/>
        @error('grade')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>Section</label>
        <input type="text" name="section" value="{{ old('section', $class->section ?? '') }}" required maxlength="10" placeholder="e.g. A"/>
        @error('section')<div class="field-error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
      <div class="input-group">
        <label>Academic Year</label>
        <input type="text" name="academic_year" value="{{ old('academic_year', $class->academic_year ?? date('Y').'-'.substr(date('Y')+1,-2)) }}" maxlength="9" placeholder="e.g. 2025-26"/>
        @error('academic_year')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>Class Teacher</label>
        <select name="class_teacher_id">
          <option value="">— Unassigned —</option>
          @foreach($teachers as $t)
            <option value="{{ $t->id }}" {{ old('class_teacher_id', $class->class_teacher_id ?? '') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
          @endforeach
        </select>
        @error('class_teacher_id')<div class="field-error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:4px">
      <a class="btn btn-ghost" href="{{ route('admin.classes') }}">Cancel</a>
      <button class="btn btn-primary" type="submit">{{ isset($class) ? 'Save Changes' : 'Create Class →' }}</button>
    </div>
  </form>
</div>

@endsection

@push('head')
<style>
  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --brand-lift:#52202E; --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --danger:#C42020; --danger-light:#FEF2F2;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
  }
  .tw-main main { background:var(--page-bg); max-width:none; }

  .breadcrumbs { font-size:12px; color:var(--text-2); margin-bottom:12px; font-weight:600; }
  .breadcrumbs a { color:var(--primary-dark); }
  .breadcrumbs .sep { margin:0 8px; color:var(--text-3); }

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  .card        { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:20px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); }
  .card-pad-lg { padding:26px; }

  .input-group { margin-bottom:16px; }
  .input-group label { display:block; font-size:11px; font-weight:700; color:var(--text-3); letter-spacing:.6px; margin-bottom:6px; text-transform:uppercase; }
  .input-group input,
  .input-group select { width:100%; padding:13px 14px; border-radius:11px; border:1px solid var(--border); background:var(--card); font-size:14px; font-family:inherit; color:var(--text); }
  .input-group input:focus,
  .input-group select:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }

  .field-error { font-size:12px; color:var(--danger); margin-top:5px; font-weight:600; }

  .alert-error { background:var(--danger-light); color:#7F1D1D; border:1px solid #FECACA; padding:12px 16px; border-radius:12px; font-size:13px; }

  .btn         { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-primary { background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); box-shadow:0 6px 16px rgba(196,149,96,.4); }
  .btn-ghost   { background:var(--bg-2); color:var(--text); }

  @media (max-width:760px) {
    .card-pad-lg { padding:18px; }
  }
</style>
@endpush
