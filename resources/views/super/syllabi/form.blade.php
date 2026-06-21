@extends('layouts.super')
@section('title', $syllabus ? 'Edit '.$syllabus->name : 'New Syllabus')

@push('head')
<style>
  .tw-main main { background: var(--page-bg); max-width: none; }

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

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  /* Breadcrumb */
  .breadcrumb { display:flex; align-items:center; gap:8px; font-size:13px; color:var(--text-3); margin-bottom:18px; flex-wrap:wrap; }
  .breadcrumb a { color:var(--primary-dark); font-weight:700; text-decoration:none; }
  .breadcrumb a:hover { text-decoration:underline; }
  .breadcrumb .sep { color:var(--border); }

  /* Card */
  .form-card { background:var(--card); border:1px solid var(--border-2); border-radius:20px; padding:28px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.6); max-width:760px; }

  /* Input group */
  .input-group { margin-bottom:18px; }
  .input-group label { display:block; font-size:11px; font-weight:700; color:var(--text-3); letter-spacing:.6px; margin-bottom:6px; text-transform:uppercase; }
  .input-group input,
  .input-group select,
  .input-group textarea {
    width:100%; padding:13px 14px; border-radius:11px; border:1px solid var(--border);
    background:#fff; font-size:14px; font-family:inherit; color:var(--text); resize:vertical;
    box-sizing:border-box;
  }
  .input-group input:focus,
  .input-group select:focus,
  .input-group textarea:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }
  .input-group .hint  { font-size:11px; color:var(--text-3); margin-top:5px; }
  .input-group .error { font-size:11px; color:var(--danger); margin-top:5px; font-weight:600; }

  /* Grid helpers */
  .g-board { display:grid; grid-template-columns:1fr 100px; gap:14px; }
  .g2-sort  { display:grid; grid-template-columns:120px 1fr; gap:14px; }

  /* Buttons */
  .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; min-height:42px; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-primary { background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); box-shadow:0 6px 16px rgba(196,149,96,.4); }
  .btn-ghost   { background:var(--bg-2); color:var(--text); }
  .btn-ghost:hover { background:var(--border); }

  /* Section divider */
  .form-section { font-size:11px; font-weight:700; letter-spacing:.6px; color:var(--text-3); text-transform:uppercase; padding-bottom:10px; border-bottom:1px solid var(--border-2); margin-bottom:16px; margin-top:24px; }
  .form-section:first-of-type { margin-top:0; }

  /* Info hint banner */
  .info-hint { display:flex; gap:12px; align-items:flex-start; padding:14px 16px; border-radius:12px; background:linear-gradient(135deg,#FFF8ED,var(--primary-light)); border:1px solid var(--border); margin-bottom:20px; font-size:13px; color:var(--text-2); }

  @media (max-width:640px) {
    .g-board, .g2-sort { grid-template-columns:1fr; }
    .form-card { padding:20px; }
  }
</style>
@endpush

@section('content')

<div class="breadcrumb">
  <a href="{{ route('super.syllabi') }}">Syllabi</a>
  <span class="sep">/</span>
  <span>{{ $syllabus ? 'Edit '.$syllabus->name : 'Create' }}</span>
</div>

<div class="page-head">
  <div>
    <div class="title">{{ $syllabus ? '✏️ Edit Syllabus' : '📗 New Syllabus' }}</div>
    <div class="sub">Pick board + grade. A unique (board, grade) pair makes one syllabus.</div>
  </div>
</div>

<div class="info-hint">
  <span style="font-size:18px;flex-shrink:0">💡</span>
  <div>After creating the syllabus you can add subjects and chapters from the detail page. Schools then subscribe to offer the content to their students.</div>
</div>

<div class="form-card">
  <form method="POST" action="{{ $syllabus ? route('super.syllabus.update', $syllabus) : route('super.syllabus.store') }}">
    @csrf
    @if($syllabus) @method('PATCH') @endif

    <div class="form-section">Board &amp; Grade</div>

    <div class="g-board">
      <div class="input-group">
        <label>Board</label>
        <select name="board" required>
          @php $current = old('board', $syllabus?->board); @endphp
          @foreach(['CBSE','ICSE','IB','CAMBRIDGE','STATE_MH','STATE_KA','STATE_TN','STATE_TG','STATE_AP','STATE_UP','STATE_WB','STATE_DL'] as $b)
            <option value="{{ $b }}" {{ $current === $b ? 'selected' : '' }}>
              {{ str_replace('STATE_', 'State · ', $b) }}
            </option>
          @endforeach
        </select>
        @error('board') <div class="error">{{ $message }}</div> @enderror
      </div>
      <div class="input-group">
        <label>Grade</label>
        <input type="text" name="grade" required maxlength="10"
               value="{{ old('grade', $syllabus?->grade) }}" placeholder="9"/>
        @error('grade') <div class="error">{{ $message }}</div> @enderror
      </div>
    </div>

    <div class="form-section">Identity</div>

    <div class="input-group">
      <label>Display Name</label>
      <input type="text" name="name" required maxlength="120"
             value="{{ old('name', $syllabus?->name) }}" placeholder="e.g. CBSE Grade 9"/>
      <div class="hint">Shown on the catalogue, pricing page, and school dashboards.</div>
      @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="input-group">
      <label>Description</label>
      <textarea name="description" rows="3" placeholder="Optional — briefly describe what this syllabus covers.">{{ old('description', $syllabus?->description) }}</textarea>
      @error('description') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-section">Display &amp; Visibility</div>

    <div class="g2-sort">
      <div class="input-group">
        <label>Sort Order</label>
        <input type="number" name="sort_order" min="0" max="9999"
               value="{{ old('sort_order', $syllabus?->sort_order ?? 0) }}"/>
        <div class="hint">Lower = listed first.</div>
        @error('sort_order') <div class="error">{{ $message }}</div> @enderror
      </div>
      <div class="input-group">
        <label>Status</label>
        <select name="is_active">
          <option value="1" {{ old('is_active', $syllabus?->is_active ?? true) ? 'selected' : '' }}>Active (visible to schools &amp; students)</option>
          <option value="0" {{ ! old('is_active', $syllabus?->is_active ?? true) ? 'selected' : '' }}>Inactive (hidden)</option>
        </select>
        @error('is_active') <div class="error">{{ $message }}</div> @enderror
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
      <a class="btn btn-ghost" href="{{ route('super.syllabi') }}">Cancel</a>
      <button class="btn btn-primary" type="submit">{{ $syllabus ? 'Save Changes' : 'Create Syllabus' }}</button>
    </div>

  </form>
</div>

@endsection
