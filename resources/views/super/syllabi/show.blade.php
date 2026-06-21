@extends('layouts.super')
@section('title', $syllabus->name)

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

  /* Section head */
  .section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2 { font-size:18px; font-weight:800; letter-spacing:-.01em; }

  /* 2-col layout */
  .grid-2 { display:grid; grid-template-columns:1fr 360px; gap:22px; align-items:start; }

  /* Subject row cards */
  .subject-row { display:flex; align-items:center; gap:14px; padding:16px 18px; background:var(--card); border:1px solid var(--border-2); border-radius:16px; margin-bottom:12px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,0.5); transition:0.18s; }
  .subject-row:last-child { margin-bottom:0; }
  .subject-row:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); border-color:var(--primary); }

  .sub-icon { width:48px; height:48px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:24px; flex-shrink:0; box-shadow:inset 0 1px 0 rgba(255,255,255,.5); }
  .sub-body { flex:1; min-width:0; }
  .sub-body .rt { font-size:14px; font-weight:800; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .sub-body .rs { font-size:12px; color:var(--text-3); margin-top:2px; }

  /* Inline form card (aside) */
  .form-card { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:24px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.6); }

  /* Input group */
  .input-group { margin-bottom:16px; }
  .input-group label { display:block; font-size:11px; font-weight:700; color:var(--text-3); letter-spacing:.6px; margin-bottom:6px; text-transform:uppercase; }
  .input-group input,
  .input-group select,
  .input-group textarea {
    width:100%; padding:12px 14px; border-radius:11px; border:1px solid var(--border);
    background:#fff; font-size:14px; font-family:inherit; color:var(--text); resize:vertical;
    box-sizing:border-box;
  }
  .input-group input:focus,
  .input-group select:focus,
  .input-group textarea:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }

  /* Buttons */
  .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; min-height:42px; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-brand   { background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); box-shadow:0 6px 16px rgba(42,14,19,.25); }
  .btn-primary { background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); box-shadow:0 6px 16px rgba(196,149,96,.4); }
  .btn-ghost   { background:var(--bg-2); color:var(--text); }
  .btn-ghost:hover { background:var(--border); }
  .btn-danger  { background:linear-gradient(135deg,#FCA5A5,#EF4444); color:#7F1D1D; }
  .btn-sm      { padding:6px 12px; font-size:11px; min-height:32px; border-radius:8px; }
  .btn-block   { width:100%; }

  /* Pills */
  .pill { display:inline-flex; align-items:center; gap:5px; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-green { background:var(--success-light); color:var(--success); }
  .pill-gray  { background:var(--bg-2); color:var(--text-2); }

  /* Empty */
  .empty { text-align:center; padding:40px 24px; color:var(--text-3); font-size:14px; background:var(--card); border:1px dashed var(--border); border-radius:16px; }

  /* Description card */
  .desc-card { background:var(--card); border:1px solid var(--border-2); border-radius:16px; padding:18px 22px; margin-bottom:20px; font-size:14px; color:var(--text-2); line-height:1.65; box-shadow:var(--shadow-sm); }

  /* Icon color helpers */
  .i-violet { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-amber  { background:linear-gradient(135deg,#FEF3C7,#FDE68A); color:#B45309; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }
  .i-rose   { background:linear-gradient(135deg,#FFE4E6,#FECDD3); color:#BE123C; }

  .icon-grid { display:grid; grid-template-columns:80px 1fr; gap:10px; }

  @media (max-width:1000px) {
    .grid-2 { grid-template-columns:1fr; }
  }
  @media (max-width:640px) {
    .page-head { flex-direction:column; }
  }
</style>
@endpush

@section('content')
@php
  $iconCycles = ['i-blue','i-green','i-amber','i-rose','i-violet'];
@endphp

<div class="breadcrumb">
  <a href="{{ route('super.syllabi') }}">Syllabi</a>
  <span class="sep">/</span>
  <span>{{ $syllabus->name }}</span>
</div>

<div class="page-head">
  <div>
    <div class="title">📗 {{ $syllabus->name }}</div>
    <div class="sub">{{ $syllabus->board_label }} &middot; Grade {{ $syllabus->grade }} &middot; {{ $subjects->count() }} {{ $subjects->count() === 1 ? 'subject' : 'subjects' }}</div>
  </div>
  <div style="display:flex;gap:8px;">
    <a class="btn btn-ghost" href="{{ route('super.syllabus.edit', $syllabus) }}">✏️ Edit</a>
  </div>
</div>

@if($syllabus->description)
  <div class="desc-card">{{ $syllabus->description }}</div>
@endif

<div class="grid-2">

  {{-- Left: Subject list --}}
  <div>
    <div class="section-head">
      <h2>Subjects</h2>
      <span style="font-size:12px;color:var(--text-3);">{{ $subjects->count() }} total</span>
    </div>

    @if($subjects->isEmpty())
      <div class="empty">No subjects in this syllabus yet — add the first one using the form.</div>
    @else
      @foreach($subjects as $sub)
        @php
          $cc = $iconCycles[$loop->index % count($iconCycles)];
        @endphp
        <div class="subject-row">
          <div class="sub-icon {{ $cc }}" style="{{ $sub->color ? 'background:'.htmlspecialchars($sub->color).'20;color:'.htmlspecialchars($sub->color).';' : '' }}">
            {{ $sub->icon ?? '📘' }}
          </div>
          <div class="sub-body">
            <div class="rt">{{ $sub->name }}</div>
            <div class="rs">{{ $sub->chapters_count }} {{ $sub->chapters_count === 1 ? 'chapter' : 'chapters' }}</div>
          </div>
          <div style="display:flex;gap:6px;flex-shrink:0;">
            <a class="btn btn-sm btn-primary" href="{{ route('super.syllabus.subject', ['syllabus' => $syllabus, 'subject' => $sub]) }}">Open</a>
            <form method="POST" action="{{ route('super.syllabus.subject.destroy', ['syllabus' => $syllabus, 'subject' => $sub]) }}"
                  onsubmit="return confirm('Delete {{ addslashes($sub->name) }} and all its chapters &amp; lessons?');">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" type="submit">×</button>
            </form>
          </div>
        </div>
      @endforeach
    @endif
  </div>

  {{-- Right: Add Subject form --}}
  <aside>
    <div class="form-card">
      <div class="section-head" style="margin-bottom:16px;"><h2>+ New Subject</h2></div>
      <form method="POST" action="{{ route('super.syllabus.subject.store', $syllabus) }}">
        @csrf
        <div class="input-group">
          <label>Name</label>
          <input type="text" name="name" required maxlength="120" placeholder="e.g. Mathematics"/>
          @error('name') <div style="font-size:11px;color:var(--danger);margin-top:4px;font-weight:600;">{{ $message }}</div> @enderror
        </div>
        <div class="icon-grid">
          <div class="input-group">
            <label>Icon</label>
            <input type="text" name="icon" value="📘" maxlength="4"/>
          </div>
          <div class="input-group">
            <label>Color (hex)</label>
            <input type="text" name="color" value="#C49560" maxlength="20" placeholder="#C49560"/>
          </div>
        </div>
        <div class="input-group">
          <label>Description</label>
          <textarea name="description" rows="2" placeholder="Optional"></textarea>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Add Subject</button>
      </form>
    </div>
  </aside>

</div>
@endsection
