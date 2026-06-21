@extends('layouts.admin')
@section('title', 'Users')

@section('content')

<div class="page-head">
  <div>
    <div class="title">👥 Users</div>
    <div class="sub">Manage students, teachers and parents.</div>
  </div>
  <a class="btn btn-brand" href="{{ route('admin.user.create') }}">+ Add User</a>
</div>

{{-- Filter chips --}}
<form method="GET" action="{{ route('admin.users') }}" id="filter-form">
  <div class="filter-bar">
    <a class="filter-chip {{ !$role ? 'active' : '' }}" href="{{ route('admin.users') }}{{ $q ? '?q='.$q : '' }}">All</a>
    <a class="filter-chip {{ $role === 'student' ? 'active' : '' }}" href="{{ route('admin.users') }}?role=student{{ $q ? '&q='.$q : '' }}">Students</a>
    <a class="filter-chip {{ $role === 'teacher' ? 'active' : '' }}" href="{{ route('admin.users') }}?role=teacher{{ $q ? '&q='.$q : '' }}">Teachers</a>
    <a class="filter-chip {{ $role === 'parent' ? 'active' : '' }}" href="{{ route('admin.users') }}?role=parent{{ $q ? '&q='.$q : '' }}">Parents</a>
  </div>

  {{-- Search row --}}
  <div style="display:flex;gap:12px;align-items:center;margin-bottom:18px">
    <input type="hidden" name="role" value="{{ $role }}">
    <input class="search-input" type="text" name="q" value="{{ $q }}" placeholder="Search name, email or phone…">
    <button class="btn btn-brand" type="submit" style="min-width:80px">Search</button>
    @if($q || $role)
      <a class="btn btn-ghost" href="{{ route('admin.users') }}">Clear</a>
    @endif
  </div>
</form>

{{-- Table --}}
@if($users->isEmpty())
  <div class="card" style="text-align:center;padding:40px;color:var(--text-3)">No users match.</div>
@else
  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th>User</th>
          <th>Role</th>
          <th>Class</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $u)
          @php
            $initial = strtoupper(mb_substr($u->name, 0, 1));
            $roleClass = match($u->role?->value) {
              'student' => 'pill-violet',
              'teacher' => 'pill-amber',
              'parent'  => 'pill-gray',
              default   => 'pill-gray',
            };
            $statusClass = $u->status === 'active' ? 'pill-green' : 'pill-amber';
            $statusDot   = $u->status === 'active' ? '● Active' : '● Inactive';
            // Derive avatar gradient by role
            $grad = match($u->role?->value) {
              'student' => 'background:linear-gradient(135deg,#C42060,#7A1F3D)',
              'teacher' => 'background:linear-gradient(135deg,#7C3AED,#A78BFA)',
              'parent'  => 'background:linear-gradient(135deg,#15803D,#34D399)',
              default   => 'background:linear-gradient(135deg,#C49560,#A87840)',
            };
          @endphp
          <tr>
            <td>
              <div class="u-cell">
                @if($u->avatar)<img class="av-img" src="{{ $u->avatar }}" alt="{{ $u->name }}">@else<div class="av-init u-ava" style="{{ $grad }}">{{ $initial }}</div>@endif
                <div>
                  <div style="font-weight:700">{{ $u->name }}</div>
                  <div style="font-size:11px;color:var(--text-3)">{{ $u->email ?? $u->phone ?? '#'.$u->id }}</div>
                </div>
              </div>
            </td>
            <td><span class="pill {{ $roleClass }}">{{ $u->role?->label() }}</span></td>
            <td style="color:var(--text-2)">{{ $u->grade ? 'Grade '.$u->grade : '—' }}</td>
            <td><span class="pill {{ $statusClass }}">{{ $statusDot }}</span></td>
            <td>
              <div style="display:flex;gap:8px;align-items:center">
                <a href="{{ route('admin.user.edit', $u) }}" style="color:var(--primary-dark);font-weight:700;font-size:13px">Edit</a>
                <form method="POST" action="{{ route('admin.user.toggle', $u) }}" style="display:inline;">
                  @csrf
                  <button type="submit" class="btn btn-sm {{ $u->status === 'active' ? 'btn-danger' : 'btn-primary' }}">
                    {{ $u->status === 'active' ? 'Deactivate' : 'Activate' }}
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  @if($users->hasPages())
    <div style="display:flex;justify-content:center;margin-top:18px;gap:8px">
      {{ $users->links() }}
    </div>
  @endif
@endif

@endsection

@push('head')
<style>
  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --brand-lift:#52202E; --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --success:#1A7A48; --success-light:#EDFAF4; --warning:#C47A20; --warning-light:#FFF8ED;
    --danger:#C42020; --danger-light:#FEF2F2;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
  }
  .tw-main main { background:var(--page-bg); max-width:none; }

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  .filter-bar { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px; }
  .filter-chip { padding:9px 16px; border-radius:999px; font-size:13px; font-weight:700; background:var(--card); border:1px solid var(--border-2); color:var(--text-2); text-decoration:none; transition:.15s; }
  .filter-chip.active { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; border-color:transparent; }
  .filter-chip:hover:not(.active) { border-color:var(--primary); color:var(--primary-dark); }

  .search-input { flex:1; padding:13px 14px; border-radius:11px; border:1px solid var(--border); background:var(--card); font-size:14px; font-family:inherit; color:var(--text); }
  .search-input:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }

  .tbl-wrap { background:var(--card); border:1px solid var(--border-2); border-radius:18px; overflow:hidden; box-shadow:var(--shadow-sm); }
  table { width:100%; border-collapse:collapse; }
  thead th { font-size:11px; letter-spacing:.6px; text-transform:uppercase; color:var(--text-3); font-weight:700; text-align:left; padding:15px 20px; background:var(--bg-2); border-bottom:1px solid var(--border-2); }
  tbody td { padding:15px 20px; font-size:13px; border-bottom:1px solid var(--border-2); }
  tbody tr:last-child td { border-bottom:none; }
  tbody tr:hover td { background:var(--bg-2); }
  .u-cell { display:flex; align-items:center; gap:12px; }
  .u-ava  { width:38px; height:38px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:800; color:#fff; font-size:13px; flex-shrink:0; }
  .av-img,.av-init{width:36px;height:36px;border-radius:50%;flex-shrink:0;object-fit:cover;display:inline-flex;align-items:center;justify-content:center;font-family:'Poppins',sans-serif;font-weight:800;color:#fff;font-size:14px;}

  .pill       { display:inline-flex; align-items:center; gap:5px; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-green  { background:var(--success-light); color:var(--success); }
  .pill-amber  { background:var(--warning-light); color:var(--warning); }
  .pill-violet { background:#EDE9FE; color:#6D28D9; }
  .pill-gray   { background:var(--bg-2); color:var(--text-2); }

  .btn        { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-brand  { background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); box-shadow:0 6px 16px rgba(42,14,19,.25); }
  .btn-ghost  { background:var(--bg-2); color:var(--text); }
  .btn-primary{ background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); }
  .btn-danger { background:linear-gradient(135deg,#FCA5A5,#EF4444); color:#7F1D1D; }
  .btn-sm     { padding:6px 12px; font-size:11px; min-height:32px; border-radius:8px; }

  .card { background:var(--card); border:1px solid var(--border-2); border-radius:18px; padding:20px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); }

  @media (max-width:760px) {
    .page-head { flex-direction:column; }
  }
</style>
@endpush
