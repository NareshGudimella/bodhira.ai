@extends('layouts.admin')
@section('title', $user ? 'Edit '.$user->name : 'New User')

@section('content')

<div class="breadcrumbs">
  <a href="{{ route('admin.users') }}">Users</a>
  <span class="sep">/</span>
  <span>{{ $user ? 'Edit '.$user->name : 'Create' }}</span>
</div>

<div class="page-head">
  <div>
    <div class="title">{{ $user ? '✏️ Edit User' : '🧑‍💼 Create User' }}</div>
    <div class="sub">{{ $user ? 'Update the user record.' : 'Add a new student, teacher, or parent to your school.' }}</div>
  </div>
</div>

{{-- Seat capacity banner (create mode only) --}}
@isset($seats)
  @if($seats)
    @php
      $seatRows = [
        ['label' => 'Teachers', 'used' => $seats['teachers_used'], 'max' => $seats['teachers_max']],
        ['label' => 'Students', 'used' => $seats['students_used'], 'max' => $seats['students_max']],
      ];
    @endphp
    <div class="card" style="max-width:840px;margin-bottom:18px">
      <div class="section-head" style="margin-bottom:14px"><h2>Seat Usage</h2></div>
      <div style="display:flex;gap:24px;flex-wrap:wrap">
        @foreach($seatRows as $row)
          @php
            $full = $row['used'] >= $row['max'];
            $pct  = $row['max'] > 0 ? min(100, round($row['used'] / $row['max'] * 100)) : 100;
          @endphp
          <div style="flex:1;min-width:200px">
            <div style="font-size:11px;font-weight:700;letter-spacing:.5px;color:var(--text-3);text-transform:uppercase;margin-bottom:4px">{{ $row['label'] }} Seats</div>
            <div style="font-family:'Poppins',sans-serif;font-size:24px;font-weight:900;color:{{ $full ? 'var(--danger)' : 'var(--text)' }}">{{ $row['used'] }} / {{ $row['max'] }}</div>
            <div class="progress-wrap" style="margin-top:8px">
              <div class="progress-fill" style="width:{{ $pct }}%;{{ $full ? 'background:var(--danger);box-shadow:none' : '' }}"></div>
            </div>
            @if($full)
              <div style="font-size:11px;color:var(--danger);font-weight:700;margin-top:5px">Limit reached — contact the platform admin to raise it.</div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  @endif
@endisset

@if($errors->any())
  <div class="alert-error" style="max-width:840px;margin-bottom:16px">
    <strong>Please fix the following:</strong>
    <ul style="margin-top:6px;padding-left:18px">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

{{-- Main form card --}}
<div class="card card-pad-lg" style="max-width:840px">
  <form method="POST" action="{{ $user ? route('admin.user.update', $user) : route('admin.user.store') }}">
    @csrf
    @if($user) @method('PATCH') @endif

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
      <div class="input-group">
        <label>Full Name</label>
        <input type="text" name="name" value="{{ old('name', $user?->name) }}" required maxlength="120" placeholder="e.g. Rahul Sharma"/>
        @error('name')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>Role</label>
        <select name="role" required {{ $user ? 'disabled' : '' }} id="role-select">
          <option value="">— Select —</option>
          <option value="student" {{ old('role', $user?->role?->value) === 'student' ? 'selected' : '' }}>Student</option>
          <option value="teacher" {{ old('role', $user?->role?->value) === 'teacher' ? 'selected' : '' }}>Teacher</option>
          <option value="parent"  {{ old('role', $user?->role?->value) === 'parent'  ? 'selected' : '' }}>Parent</option>
        </select>
        @if($user)
          <input type="hidden" name="role" value="{{ $user->role?->value }}"/>
        @endif
        @error('role')<div class="field-error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
      <div class="input-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $user?->email) }}" maxlength="160" placeholder="optional"/>
        @error('email')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $user?->phone) }}" maxlength="20" placeholder="optional"/>
        @error('phone')<div class="field-error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="input-group">
      <label>Username / Login ID @if(!$user)<span style="color:var(--text-3);font-weight:500;text-transform:none">(leave blank to auto-generate for students)</span>@endif</label>
      <input type="text" name="username" value="{{ old('username', $user?->username) }}" maxlength="40" pattern="[a-zA-Z0-9._\-]+" placeholder="{{ $user ? '' : 'e.g. bdh001-9-rahul' }}"/>
      <small style="display:block;font-size:11px;color:var(--text-3);margin-top:5px">Letters, digits, dot, hyphen, underscore. Used as an alternative login ID — handy when families share one phone.</small>
      @error('username')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px">
      <div class="input-group" id="grade-group">
        <label>Grade</label>
        <input type="text" name="grade" value="{{ old('grade', $user?->grade) }}" maxlength="10" placeholder="e.g. 9"/>
        @error('grade')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>Gender</label>
        <select name="gender">
          <option value="">—</option>
          <option value="male"   {{ old('gender', $user?->gender) === 'male'   ? 'selected' : '' }}>Male</option>
          <option value="female" {{ old('gender', $user?->gender) === 'female' ? 'selected' : '' }}>Female</option>
          <option value="other"  {{ old('gender', $user?->gender) === 'other'  ? 'selected' : '' }}>Other</option>
        </select>
        @error('gender')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>Date of Birth</label>
        <input type="date" name="dob" value="{{ old('dob', $user?->dob?->toDateString()) }}"/>
        @error('dob')<div class="field-error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="input-group">
      <label>{{ $user ? 'New Password (leave blank to keep)' : 'Password' }}</label>
      <input type="password" name="password" autocomplete="new-password" {{ $user ? '' : 'required' }} minlength="6"/>
      @error('password')<div class="field-error">{{ $message }}</div>@enderror
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:4px">
      <a href="{{ route('admin.users') }}" class="btn btn-ghost">Cancel</a>
      <button class="btn btn-primary" type="submit">{{ $user ? 'Save Changes' : 'Create User' }}</button>
    </div>
  </form>
</div>

{{-- Parent ↔ Student links (edit mode) --}}
@isset($linkable)
  @if($user && in_array($user->role?->value, ['parent', 'student']))
    @php
      $links = $user->role?->value === 'parent' ? $user->children()->get() : $user->parents()->get();
    @endphp
    <div class="card card-pad-lg" style="max-width:840px;margin-top:20px">
      <div class="section-head">
        <h2>{{ $user->role?->value === 'parent' ? 'Linked Children' : 'Linked Parents' }}</h2>
      </div>

      @if($links->isEmpty())
        <div class="empty" style="margin-bottom:16px">
          <div class="e">🔗</div>
          <div class="t">No links yet</div>
          <div class="s">Use the form below to add a link.</div>
        </div>
      @else
        <div class="grid grid-list" style="margin-bottom:16px">
          @foreach($links as $linked)
            <div class="lesson-row">
              <div class="type-icon" style="font-size:16px;font-weight:800;color:var(--brand);background:var(--primary-light)">{{ strtoupper(mb_substr($linked->name,0,1)) }}</div>
              <div class="body">
                <div class="title">{{ $linked->name }}</div>
                <div class="sub">
                  @if($linked->pivot->relation) {{ ucfirst($linked->pivot->relation) }} · @endif
                  {{ $linked->role?->label() }}
                </div>
              </div>
              <form method="POST" action="{{ route('admin.user.unlink', ['user' => $user, 'other' => $linked->id]) }}">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" type="submit">Remove</button>
              </form>
            </div>
          @endforeach
        </div>
      @endif

      @if(! $linkable->isEmpty())
        <form method="POST" action="{{ route('admin.user.link', $user) }}">
          @csrf
          <div style="display:grid;grid-template-columns:1fr 200px 120px;gap:14px;align-items:end">
            <div class="input-group" style="margin-bottom:0">
              <label>{{ $user->role?->value === 'parent' ? 'Add Child' : 'Add Parent' }}</label>
              <select name="{{ $user->role?->value === 'parent' ? 'student_id' : 'parent_id' }}" required>
                <option value="">— Select —</option>
                @foreach($linkable as $opt)
                  <option value="{{ $opt->id }}">{{ $opt->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="input-group" style="margin-bottom:0">
              <label>Relation</label>
              <input type="text" name="relation" placeholder="father / mother / guardian"/>
            </div>
            <button class="btn btn-primary" type="submit">Link</button>
          </div>
        </form>
      @endif
    </div>
  @endif
@endisset

@push('scripts')
<script>
  const sel = document.getElementById('role-select');
  const gradeGroup = document.getElementById('grade-group');
  function toggleGrade() {
    if (!sel || !gradeGroup) return;
    gradeGroup.style.display = sel.value === 'student' ? '' : 'none';
  }
  sel?.addEventListener('change', toggleGrade);
  toggleGrade();
</script>
@endpush

@endsection

@push('head')
<style>
  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --brand-lift:#52202E; --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --success:#1A7A48; --success-light:#EDFAF4;
    --danger:#C42020; --danger-light:#FEF2F2;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
    --shadow-md:0 6px 18px rgba(42,14,19,.10),0 2px 5px rgba(42,14,19,.05);
  }
  .tw-main main { background:var(--page-bg); max-width:none; }

  /* ── Shell ── */
  .breadcrumbs { font-size:12px; color:var(--text-2); margin-bottom:12px; font-weight:600; }
  .breadcrumbs a { color:var(--primary-dark); }
  .breadcrumbs .sep { margin:0 8px; color:var(--text-3); }

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  /* ── Cards ── */
  .card        { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:20px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); }
  .card-pad-lg { padding:26px; }

  /* ── Progress bar (seat usage) ── */
  .progress-wrap { width:100%; height:7px; background:var(--bg-2); border-radius:999px; overflow:hidden; }
  .progress-fill { height:100%; border-radius:999px; background:linear-gradient(90deg,#D8A86C,var(--primary)); box-shadow:0 0 8px rgba(196,149,96,.4); }

  /* ── Section head ── */
  .section-head    { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2 { font-size:18px; font-weight:800; letter-spacing:-.01em; }

  /* ── Form inputs ── */
  .input-group { margin-bottom:16px; }
  .input-group label { display:block; font-size:11px; font-weight:700; color:var(--text-3); letter-spacing:.6px; margin-bottom:6px; text-transform:uppercase; }
  .input-group input,
  .input-group select { width:100%; padding:13px 14px; border-radius:11px; border:1px solid var(--border); background:var(--card); font-size:14px; font-family:inherit; color:var(--text); }
  .input-group input:focus,
  .input-group select:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }
  .input-group input[type="password"] { letter-spacing:.1em; }

  /* ── Validation feedback ── */
  .field-error { font-size:12px; color:var(--danger); margin-top:5px; font-weight:600; }
  .alert-error { background:var(--danger-light); color:#7F1D1D; border:1px solid #FECACA; padding:12px 16px; border-radius:12px; font-size:13px; }

  /* ── Lesson rows (link list) ── */
  .grid { display:grid; gap:16px; }
  .grid-list { grid-template-columns:1fr; }
  .lesson-row { display:flex; align-items:center; gap:14px; padding:14px 16px; background:var(--card); border:1px solid var(--border-2); border-radius:14px; transition:transform .15s,border-color .15s; }
  .lesson-row:hover { transform:translateY(-1px); border-color:var(--primary); box-shadow:var(--shadow-sm); }
  .lesson-row .type-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 4px 12px rgba(42,14,19,.08); }
  .lesson-row .body  { flex:1; min-width:0; }
  .lesson-row .title { font-size:14px; font-weight:700; }
  .lesson-row .sub   { font-size:12px; color:var(--text-2); margin-top:2px; }

  /* ── Empty state ── */
  .empty { text-align:center; padding:36px 20px; background:linear-gradient(160deg,#fff,var(--bg-2)); border:1px dashed var(--border); border-radius:18px; }
  .empty .e { font-size:42px; margin-bottom:10px; }
  .empty .t { font-size:16px; font-weight:800; }
  .empty .s { font-size:13px; color:var(--text-2); margin-top:5px; }

  /* ── Buttons ── */
  .btn         { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-primary { background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); box-shadow:0 6px 16px rgba(196,149,96,.4); }
  .btn-ghost   { background:var(--bg-2); color:var(--text); }
  .btn-danger  { background:linear-gradient(135deg,#FCA5A5,#EF4444); color:#7F1D1D; }
  .btn-sm      { padding:7px 13px; font-size:12px; min-height:34px; border-radius:9px; }

  @media (max-width:760px) {
    .card-pad-lg { padding:18px; }
    .page-head   { flex-direction:column; }
    [style*="grid-template-columns:1fr 1fr"],
    [style*="grid-template-columns:1fr 1fr 1fr"],
    [style*="grid-template-columns:1fr 200px 120px"] { grid-template-columns:1fr !important; }
  }
</style>
@endpush
