@extends('layouts.super')
@section('title', 'All Users')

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
  }

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  /* Filter bar chips */
  .filter-bar { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px; }
  .filter-chip { padding:9px 16px; border-radius:999px; font-size:13px; font-weight:700; background:var(--card); border:1px solid var(--border-2); color:var(--text-2); text-decoration:none; transition:.15s; }
  .filter-chip.active { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; border-color:transparent; }
  .filter-chip:hover:not(.active) { border-color:var(--primary); color:var(--primary-dark); }

  /* Search row */
  .search-row { display:flex; gap:12px; align-items:center; margin-bottom:18px; flex-wrap:wrap; }
  .search-input { flex:1; min-width:200px; padding:13px 14px; border-radius:11px; border:1px solid var(--border); background:#fff; font-size:14px; font-family:inherit; color:var(--text); }
  .search-input:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }
  .search-select { padding:12px 14px; border-radius:11px; border:1px solid var(--border); background:#fff; font-size:13px; font-family:inherit; color:var(--text); }
  .search-select:focus { outline:none; border-color:var(--primary); }

  /* Buttons */
  .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; min-height:42px; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-brand  { background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); box-shadow:0 6px 16px rgba(42,14,19,.25); }
  .btn-ghost  { background:var(--bg-2); color:var(--text); }
  .btn-ghost:hover { background:var(--border); }
  .btn-sm     { padding:6px 12px; font-size:11px; min-height:32px; border-radius:8px; }

  /* Table */
  .tbl-wrap { background:var(--card); border:1px solid var(--border-2); border-radius:18px; overflow:hidden; box-shadow:var(--shadow-sm); }
  table { width:100%; border-collapse:collapse; }
  thead th { font-size:11px; letter-spacing:.6px; text-transform:uppercase; color:var(--text-3); font-weight:700; text-align:left; padding:15px 20px; background:var(--bg-2); border-bottom:1px solid var(--border-2); }
  tbody td { padding:14px 20px; font-size:13px; border-bottom:1px solid var(--border-2); }
  tbody tr:last-child td { border-bottom:none; }
  tbody tr:hover td { background:var(--bg-2); }

  .u-cell { display:flex; align-items:center; gap:12px; }
  .u-ava  { width:38px; height:38px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:800; color:#fff; font-size:13px; flex-shrink:0; }
  .av-img { width:38px; height:38px; border-radius:50%; flex-shrink:0; object-fit:cover; }

  /* Pills */
  .pill { display:inline-flex; align-items:center; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-violet { background:#EDE9FE; color:#6D28D9; }
  .pill-amber  { background:var(--warning-light); color:var(--warning); }
  .pill-green  { background:var(--success-light); color:var(--success); }
  .pill-gray   { background:var(--bg-2); color:var(--text-2); }
  .pill-blue   { background:#DBEAFE; color:#1D4ED8; }
  .pill-rose   { background:#FFE4E6; color:#BE123C; }

  /* Empty */
  .empty { text-align:center; padding:48px 24px; color:var(--text-3); font-size:14px; }

  /* Pager */
  .pager { display:flex; justify-content:center; margin-top:20px; gap:8px; }

  @media (max-width:760px) {
    .page-head { flex-direction:column; }
    .search-row { flex-direction:column; }
    .search-input { min-width:100%; }
  }
</style>
@endpush

@section('content')
@php
  $roleClasses = [
    'student'     => 'pill-violet',
    'teacher'     => 'pill-amber',
    'parent'      => 'pill-gray',
    'admin'       => 'pill-blue',
    'super_admin' => 'pill-rose',
  ];
  $roleGrads = [
    'student'     => 'linear-gradient(135deg,#C42060,#7A1F3D)',
    'teacher'     => 'linear-gradient(135deg,#7C3AED,#A78BFA)',
    'parent'      => 'linear-gradient(135deg,#15803D,#34D399)',
    'admin'       => 'linear-gradient(135deg,#1D4ED8,#60A5FA)',
    'super_admin' => 'linear-gradient(135deg,#C42020,#F87171)',
  ];
@endphp

<div class="page-head">
  <div>
    <div class="title">👥 Platform Users</div>
    <div class="sub">{{ $users->total() }} total across all schools</div>
  </div>
</div>

<form method="GET" action="{{ route('super.users') }}" id="filter-form">

  {{-- Role chips --}}
  <div class="filter-bar">
    <a class="filter-chip {{ !$role ? 'active' : '' }}" href="{{ route('super.users') }}{{ $q ? '?q='.$q : '' }}">All Roles</a>
    <a class="filter-chip {{ $role === 'student'     ? 'active' : '' }}" href="{{ route('super.users') }}?role=student{{ $q ? '&q='.$q : '' }}">Students</a>
    <a class="filter-chip {{ $role === 'teacher'     ? 'active' : '' }}" href="{{ route('super.users') }}?role=teacher{{ $q ? '&q='.$q : '' }}">Teachers</a>
    <a class="filter-chip {{ $role === 'parent'      ? 'active' : '' }}" href="{{ route('super.users') }}?role=parent{{ $q ? '&q='.$q : '' }}">Parents</a>
    <a class="filter-chip {{ $role === 'admin'       ? 'active' : '' }}" href="{{ route('super.users') }}?role=admin{{ $q ? '&q='.$q : '' }}">School Admins</a>
    <a class="filter-chip {{ $role === 'super_admin' ? 'active' : '' }}" href="{{ route('super.users') }}?role=super_admin{{ $q ? '&q='.$q : '' }}">Super Admins</a>
  </div>

  {{-- Search + school filter row --}}
  <div class="search-row">
    <input type="hidden" name="role" value="{{ $role }}">
    <input class="search-input" type="text" name="q" value="{{ $q }}" placeholder="Search name, email, or phone…">
    <select class="search-select" name="school_id" onchange="this.form.submit()">
      <option value="">All schools</option>
      @foreach($schools as $s)
        <option value="{{ $s->id }}" {{ $schoolId === $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
      @endforeach
    </select>
    <button class="btn btn-brand" type="submit" style="min-width:90px">Search</button>
    @if($q || $role || $schoolId)
      <a class="btn btn-ghost" href="{{ route('super.users') }}">Clear</a>
    @endif
  </div>
</form>

@if($users->isEmpty())
  <div class="tbl-wrap">
    <div class="empty">👥 No users match your filters.</div>
  </div>
@else
  <div class="tbl-wrap">
    <table>
      <thead>
        <tr>
          <th>User</th>
          <th>School</th>
          <th>Contact</th>
          <th>Role</th>
          <th>Status</th>
          <th>Joined</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $u)
          @php
            $initial     = strtoupper(mb_substr($u->name, 0, 1));
            $roleVal     = $u->role?->value ?? '';
            $roleClass   = $roleClasses[$roleVal]   ?? 'pill-gray';
            $grad        = $roleGrads[$roleVal]      ?? 'linear-gradient(135deg,#C49560,#A87840)';
            $statusClass = $u->status === 'active' ? 'pill-green' : 'pill-amber';
            $statusDot   = $u->status === 'active' ? '● Active' : '● Inactive';
          @endphp
          <tr>
            <td>
              <div class="u-cell">
                @if($u->avatar)
                  <img class="av-img" src="{{ $u->avatar }}" alt="{{ $u->name }}">
                @else
                  <div class="u-ava" style="background:{{ $grad }}">{{ $initial }}</div>
                @endif
                <div>
                  <div style="font-weight:700">{{ $u->name }}</div>
                  <div style="font-size:11px;color:var(--text-3)">#{{ $u->id }}</div>
                </div>
              </div>
            </td>
            <td style="color:var(--text-2)">{{ $u->school?->name ?? '—' }}</td>
            <td style="font-size:12px;color:var(--text-2)">
              @if($u->email)<div>{{ $u->email }}</div>@endif
              @if($u->phone)<div>{{ $u->phone }}</div>@endif
              @if(!$u->email && !$u->phone)—@endif
            </td>
            <td><span class="pill {{ $roleClass }}">{{ $u->role?->label() }}</span></td>
            <td><span class="pill {{ $statusClass }}">{{ $statusDot }}</span></td>
            <td style="font-size:12px;color:var(--text-3)">{{ $u->created_at->diffForHumans() }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  @if($users->hasPages())
    <div class="pager">{{ $users->links() }}</div>
  @endif
@endif
@endsection
