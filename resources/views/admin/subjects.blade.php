@extends('layouts.admin')
@section('title', 'Subjects')

@section('content')

<div class="page-head">
  <div>
    <div class="title">📚 Subjects</div>
    <div class="sub">Manage the subject catalogue for your school.</div>
  </div>
  <button class="btn btn-brand" onclick="document.getElementById('add-subject-modal').style.display='flex'">+ Add Subject</button>
</div>

@php
  $iconColors = [
    'i-blue', 'i-green', 'i-amber', 'i-rose', 'i-violet', 'i-blue',
  ];
@endphp

<div class="grid grid-3">
  @forelse($subjects as $s)
    @php
      $colorClass = $iconColors[$loop->index % count($iconColors)];
      $chapCount  = $s->chapters_count ?? 0;
      // lessons_count not available from subjectsList(); only chapters_count is loaded.
    @endphp
    <div class="subject-card">
      <div class="sc-head">
        <div class="sc-icon {{ $colorClass }}">{{ $s->icon ?? '📘' }}</div>
        <div>
          <div class="sc-name">{{ $s->name }}</div>
          <div class="sc-grade">{{ $chapCount }} {{ $chapCount === 1 ? 'CHAPTER' : 'CHAPTERS' }}{{-- TODO: lesson count not returned by subjectsList(); only chapters_count is eager-loaded --}}</div>
        </div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;border-top:1px solid var(--border-2);padding-top:12px">
        @if($s->grade)
          <span class="pill pill-gray">Grade {{ $s->grade }}</span>
        @endif
        <span class="pill {{ $s->is_active ? 'pill-green' : 'pill-gray' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span>
      </div>
      <div style="display:flex;gap:8px;margin-top:12px">
        <a class="btn btn-ghost btn-sm btn-block" href="{{ route('admin.syllabi') }}">Manage Syllabus →</a>
        <form method="POST" action="{{ route('admin.subject.delete', $s) }}"
              onsubmit="return confirm('Delete {{ addslashes($s->name) }}? Chapters and lessons will be removed too.')">
          @csrf @method('DELETE')
          <button class="btn btn-danger btn-sm" type="submit">Delete</button>
        </form>
      </div>
    </div>
  @empty
    <div class="subject-card add-card">
      <div style="font-size:40px">📚</div>
      <div style="font-weight:800;margin-top:8px">No subjects yet</div>
      <div style="font-size:12px;color:var(--text-3)">Add a subject using the button above</div>
    </div>
  @endforelse

  {{-- Add new subject card --}}
  <button class="subject-card add-card" onclick="document.getElementById('add-subject-modal').style.display='flex'" style="cursor:pointer">
    <div style="font-size:40px">➕</div>
    <div style="font-weight:800;margin-top:8px">Add New Subject</div>
    <div style="font-size:12px;color:var(--text-3)">Create a subject for your school</div>
  </button>
</div>

{{-- Add Subject Modal --}}
<div id="add-subject-modal" style="display:none;position:fixed;inset:0;background:rgba(26,10,12,.5);backdrop-filter:blur(4px);z-index:100;align-items:center;justify-content:center">
  <div class="card" style="width:100%;max-width:480px;padding:28px;position:relative">
    <button onclick="document.getElementById('add-subject-modal').style.display='none'"
            style="position:absolute;top:16px;right:16px;background:var(--bg-2);border:none;width:32px;height:32px;border-radius:50%;font-size:16px;cursor:pointer;font-family:inherit">✕</button>
    <div class="section-head" style="margin-bottom:18px"><h2>+ New Subject</h2></div>
    <form method="POST" action="{{ route('admin.subject.store') }}">
      @csrf
      <div class="input-group">
        <label>NAME</label>
        <input type="text" name="name" required maxlength="120" placeholder="e.g. Physics" value="{{ old('name') }}"/>
      </div>
      <div style="display:grid;grid-template-columns:80px 80px 1fr;gap:10px">
        <div class="input-group">
          <label>ICON</label>
          <input type="text" name="icon" value="{{ old('icon', '📘') }}" maxlength="4"/>
        </div>
        <div class="input-group">
          <label>COLOR</label>
          <input type="text" name="color" value="{{ old('color', '#C49560') }}" maxlength="20"/>
        </div>
        <div class="input-group">
          <label>GRADE</label>
          <input type="text" name="grade" maxlength="10" placeholder="9" value="{{ old('grade') }}"/>
        </div>
      </div>
      <div class="input-group">
        <label>DESCRIPTION</label>
        <textarea name="description" rows="3" placeholder="Optional">{{ old('description') }}</textarea>
      </div>
      <button class="btn btn-primary btn-block" type="submit">Create Subject</button>
    </form>
  </div>
</div>

@if(session('status'))
  <script>/* status flash handled by layout */</script>
@endif

@endsection

@push('head')
<style>
  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --brand-lift:#52202E; --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --success:#1A7A48; --success-light:#EDFAF4;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
    --shadow-md:0 6px 18px rgba(42,14,19,.10),0 2px 5px rgba(42,14,19,.05);
  }
  .tw-main main { background:var(--page-bg); max-width:none; }

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  .grid   { display:grid; gap:16px; }
  .grid-3 { grid-template-columns:repeat(3,1fr); gap:20px; }

  .subject-card { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:18px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); transition:.2s; }
  .subject-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-md); border-color:var(--primary); }
  .sc-head  { display:flex; align-items:center; gap:13px; }
  .sc-icon  { width:54px; height:54px; border-radius:15px; display:flex; align-items:center; justify-content:center; font-size:27px; box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 4px 12px rgba(42,14,19,.08); flex-shrink:0; }
  .sc-name  { font-size:16px; font-weight:800; }
  .sc-grade { font-size:11px; color:var(--text-3); font-weight:700; letter-spacing:.4px; }

  .add-card { border-style:dashed; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; min-height:180px; background:transparent; }
  .add-card:hover { border-color:var(--primary); background:var(--primary-light); }
  button.add-card { width:100%; color:var(--text); cursor:pointer; }

  .i-violet { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-amber  { background:linear-gradient(135deg,#FEF3C7,#FDE68A); color:#B45309; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }
  .i-rose   { background:linear-gradient(135deg,#FFE4E6,#FECDD3); color:#BE123C; }

  .pill         { display:inline-flex; align-items:center; gap:5px; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-green   { background:var(--success-light); color:var(--success); }
  .pill-gray    { background:var(--bg-2); color:var(--text-2); }

  .section-head   { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2{ font-size:18px; font-weight:800; letter-spacing:-.01em; }

  .input-group { margin-bottom:16px; }
  .input-group label { display:block; font-size:11px; font-weight:700; color:var(--text-3); letter-spacing:.6px; margin-bottom:6px; text-transform:uppercase; }
  .input-group input,
  .input-group textarea { width:100%; padding:13px 14px; border-radius:11px; border:1px solid var(--border); background:var(--card); font-size:14px; font-family:inherit; color:var(--text); resize:vertical; }
  .input-group input:focus,
  .input-group textarea:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }

  .btn        { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-brand  { background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); box-shadow:0 6px 16px rgba(42,14,19,.25); }
  .btn-primary{ background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); box-shadow:0 6px 16px rgba(196,149,96,.4); }
  .btn-ghost  { background:var(--bg-2); color:var(--text); }
  .btn-danger { background:linear-gradient(135deg,#FCA5A5,#EF4444); color:#7F1D1D; }
  .btn-sm     { padding:8px 14px; font-size:12px; min-height:36px; border-radius:9px; }
  .btn-block  { width:100%; }

  @media (max-width:1100px) { .grid-3 { grid-template-columns:repeat(2,1fr); } }
  @media (max-width:760px)  { .grid-3 { grid-template-columns:1fr; } }
</style>
@endpush
