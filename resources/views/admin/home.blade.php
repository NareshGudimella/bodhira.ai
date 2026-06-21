@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
@php
  $greet = now()->hour < 12 ? 'GOOD MORNING' : (now()->hour < 17 ? 'GOOD AFTERNOON' : 'GOOD EVENING');
  $adminName = $admin['name'] ?? 'Admin';
  $adminInitial = strtoupper(mb_substr($adminName, 0, 1));
  $schoolName   = $admin['school'] ?? 'Your School';
@endphp

{{-- Hero card --}}
<div class="hero-card">
  <div class="greet">DASHBOARD</div>
  <div class="name">Welcome back! 👋</div>
  <div class="tagline">Here's what's happening in your school today.</div>
  <div class="flex gap mt">
    <span class="stat-cell" style="display:inline-block">📅 Today · {{ now()->format('M j, Y') }}</span>
    <span class="stat-cell" style="display:inline-block">🕐 School Time · {{ now()->format('g:i A') }}</span>
  </div>
  <div class="hero-illu">🏫</div>
</div>

{{-- School Overview --}}
<div class="section-head"><h2>School Overview</h2></div>
<div class="metric-grid" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr))">
  <a class="metric-card" href="{{ route('admin.users') }}?role=student">
    <div class="mc-icon i-violet">👥</div>
    <div class="mc-value">{{ $stats['students'] }}</div>
    <div class="mc-label">Students</div>
    <span class="see-all" style="font-size:11px">View all →</span>
  </a>
  <a class="metric-card" href="{{ route('admin.users') }}?role=teacher">
    <div class="mc-icon i-green">🧑‍🏫</div>
    <div class="mc-value">{{ $stats['teachers'] }}</div>
    <div class="mc-label">Teachers</div>
    <span class="see-all" style="font-size:11px">View all →</span>
  </a>
  <a class="metric-card" href="{{ route('admin.users') }}?role=parent">
    <div class="mc-icon i-amber">👨‍👩‍👧</div>
    <div class="mc-value">{{ $stats['parents'] }}</div>
    <div class="mc-label">Parents</div>
    <span class="see-all" style="font-size:11px">View all →</span>
  </a>
  <a class="metric-card" href="{{ route('admin.classes') }}">
    <div class="mc-icon i-rose">🏫</div>
    <div class="mc-value">{{ $stats['classes'] }}</div>
    <div class="mc-label">Classes</div>
    <span class="see-all" style="font-size:11px">View all →</span>
  </a>
  <a class="metric-card" href="{{ route('admin.subjects') }}">
    <div class="mc-icon i-blue">📚</div>
    <div class="mc-value">{{ $stats['subjects'] }}</div>
    <div class="mc-label">Subjects</div>
    <span class="see-all" style="font-size:11px">View all →</span>
  </a>
</div>

{{-- Quick Actions --}}
<div class="section">
  <div class="section-head"><h2>Quick Actions</h2></div>
  <div class="qa-grid">
    <a class="qa-card" href="{{ route('admin.user.create') }}">
      <div class="qa-ico i-violet">🧑‍💼</div>
      <div class="qa-t">Add User</div>
      <div class="qa-s">Add student, teacher or parent →</div>
    </a>
    <a class="qa-card" href="{{ route('admin.class.create') }}">
      <div class="qa-ico i-green">🏫</div>
      <div class="qa-t">Add Class</div>
      <div class="qa-s">Create a new class or section →</div>
    </a>
    <a class="qa-card" href="{{ route('admin.subjects') }}">
      <div class="qa-ico i-blue">📚</div>
      <div class="qa-t">Manage Subjects</div>
      <div class="qa-s">Create and manage subjects →</div>
    </a>
    <a class="qa-card" href="{{ route('admin.analytics') }}">
      <div class="qa-ico i-amber">📊</div>
      <div class="qa-t">View Analytics</div>
      <div class="qa-s">Track performance and trends →</div>
    </a>
  </div>
</div>

{{-- Banner --}}
<div class="banner">
  <span class="be">📈</span>
  <div style="flex:1">
    <div class="bt">Insights at a glance</div>
    <div class="bs">Track school performance and make data-driven decisions.</div>
  </div>
  <div class="flex gap" style="gap:24px">
    {{-- TODO: no real avg_score or trend from AdminService::dashboard(); using analytics totals is unavailable here --}}
    <div style="text-align:center">
      <div style="font-family:'Poppins';font-weight:900;font-size:22px;color:var(--primary-dark)">—</div>
      <div style="font-size:11px;color:var(--text-3)">Avg Score</div>
    </div>
    <div style="text-align:center">
      <div style="font-family:'Poppins';font-weight:900;font-size:22px;color:var(--warning)">{{ $stats['active_assignments'] }}</div>
      <div style="font-size:11px;color:var(--text-3)">Pending</div>
    </div>
    <div style="text-align:center">
      {{-- TODO: no trend % available from dashboard() service --}}
      <div style="font-family:'Poppins';font-weight:900;font-size:22px;color:var(--success)">—</div>
      <div style="font-size:11px;color:var(--text-3)">Trend</div>
    </div>
  </div>
  <a class="btn btn-outline" href="{{ route('admin.analytics') }}">View Analytics →</a>
</div>

{{-- Recent Signups & Quiz Activity --}}
<div class="grid grid-2 section">
  <div>
    <div class="section-head">
      <h2>Recent Signups</h2>
      <a class="see-all" href="{{ route('admin.users') }}">All users →</a>
    </div>
    <div class="tbl-wrap">
      <table>
        <thead><tr><th>User</th><th>Role</th><th>Joined</th><th></th></tr></thead>
        <tbody>
          @forelse($recent_signups as $u)
            @php
              $initial = strtoupper(mb_substr($u['name'], 0, 1));
              $roleClass = match($u['role'] ?? '') {
                'student' => 'pill-violet',
                'teacher' => 'pill-amber',
                'parent'  => 'pill-gray',
                default   => 'pill-gray',
              };
            @endphp
            <tr>
              <td>
                <div class="u-cell">
                  <div class="u-ava" style="background:linear-gradient(135deg,#C49560,#A87840)">{{ $initial }}</div>
                  <div>
                    <div style="font-weight:700">{{ $u['name'] }}</div>
                  </div>
                </div>
              </td>
              <td><span class="pill {{ $roleClass }}">{{ $u['role_label'] }}</span></td>
              <td style="font-size:12px;color:var(--text-3)">{{ $u['created_at'] }}</td>
              <td><a href="{{ route('admin.user.edit', $u['id']) }}" style="color:var(--primary-dark);font-weight:700">Edit</a></td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;color:var(--text-3);padding:24px">No users yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div>
    <div class="section-head">
      <h2>Recent Quiz Activity</h2>
    </div>
    <div class="tbl-wrap">
      <table>
        <thead><tr><th>Student</th><th>Quiz</th><th>Score</th></tr></thead>
        <tbody>
          @forelse($recent_attempts as $a)
            @php $pct = (int) $a['percent']; $tone = $pct >= 60 ? 'var(--success)' : 'var(--danger)'; @endphp
            <tr>
              <td style="font-weight:700">{{ $a['student'] }}</td>
              <td style="font-size:12px;color:var(--text-2)">{{ $a['quiz'] }}</td>
              <td><span style="font-family:'Poppins';font-weight:800;color:{{ $tone }}">{{ $pct }}%</span></td>
            </tr>
          @empty
            <tr><td colspan="3" style="text-align:center;color:var(--text-3);padding:24px">No quiz attempts yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('head')
<style>
  /* Reset Tailwind shell so web-screens styles take over inside main */
  .tw-main main { background: var(--page-bg); max-width: none; }

  .hero-card { background: linear-gradient(135deg,#1A0A0C 0%,#2A0E13 50%,#3D1520 100%); color:#fff; border-radius:22px; padding:30px; position:relative; overflow:hidden; box-shadow:0 24px 60px rgba(42,14,19,.24),0 6px 16px rgba(42,14,19,.12); margin-bottom:22px; }
  .hero-card::before { content:""; position:absolute; inset:0; background:radial-gradient(80% 70% at 100% 0%,rgba(196,149,96,.4),transparent 55%); }
  .hero-card::after { content:""; position:absolute; right:-40px; bottom:-60px; width:240px; height:240px; border-radius:50%; background:radial-gradient(circle,rgba(196,149,96,.18),transparent 70%); }
  .hero-card > * { position:relative; z-index:1; }
  .hero-card .greet { font-size:13px; opacity:.7; letter-spacing:1px; font-weight:600; }
  .hero-card .name  { font-family:'Poppins'; font-size:30px; font-weight:800; margin-top:4px; }
  .hero-card .tagline { opacity:.8; margin-top:8px; max-width:480px; line-height:1.5; }
  .hero-illu { position:absolute; right:30px; top:50%; transform:translateY(-50%); font-size:88px; opacity:.85; filter:drop-shadow(0 10px 24px rgba(0,0,0,.35)); z-index:1; animation:admHeroFloat 5s ease-in-out infinite; }
  @keyframes admHeroFloat { 0%,100%{transform:translateY(-50%)} 50%{transform:translateY(-62%) rotate(-4deg)} }
  .stat-cell { background:rgba(255,255,255,.07); border:1px solid rgba(255,255,255,.1); border-radius:14px; padding:10px 14px; backdrop-filter:blur(8px); font-size:13px; }

  .metric-grid { display:grid; gap:14px; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); }
  .metric-card { position:relative; display:flex; flex-direction:column; gap:8px; padding:18px; border-radius:18px; background:color-mix(in srgb,var(--card) 80%,transparent); backdrop-filter:blur(16px) saturate(150%); -webkit-backdrop-filter:blur(16px) saturate(150%); border:1px solid var(--border-2); box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); transition:transform .22s cubic-bezier(.34,1.56,.64,1),box-shadow .22s,border-color .22s; overflow:hidden; text-decoration:none; color:var(--text); }
  .metric-card::before { content:""; position:absolute; inset:0 0 auto 0; height:3px; background:linear-gradient(90deg,#E2B873,transparent); opacity:.55; }
  .metric-card:hover { transform:translateY(-4px); border-color:var(--primary); box-shadow:0 12px 28px rgba(42,14,19,.14),0 3px 8px rgba(42,14,19,.06); }
  .mc-icon { width:48px; height:48px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:23px; flex-shrink:0; box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 4px 12px rgba(42,14,19,.08); }
  .mc-value { font-family:'Poppins'; font-size:30px; font-weight:900; letter-spacing:-.02em; }
  .mc-label { font-size:12px; font-weight:600; color:var(--text-3); letter-spacing:.3px; }
  .see-all { font-size:12px; font-weight:700; color:var(--primary-dark); }
  .i-violet { background:linear-gradient(135deg,#EDE9FE,#DDD6FE); color:#6D28D9; }
  .i-green  { background:linear-gradient(135deg,#DCFCE7,#BBF7D0); color:#15803D; }
  .i-amber  { background:linear-gradient(135deg,#FEF3C7,#FDE68A); color:#B45309; }
  .i-blue   { background:linear-gradient(135deg,#DBEAFE,#BFDBFE); color:#1D4ED8; }
  .i-rose   { background:linear-gradient(135deg,#FFE4E6,#FECDD3); color:#BE123C; }

  .section { margin-top:26px; }
  .section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; gap:14px; }
  .section-head h2 { font-size:18px; font-weight:800; letter-spacing:-.01em; }

  .qa-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; }
  .qa-card { display:flex; flex-direction:column; gap:8px; padding:18px; border-radius:16px; background:color-mix(in srgb,var(--card) 80%,transparent); backdrop-filter:blur(16px) saturate(150%); -webkit-backdrop-filter:blur(16px) saturate(150%); border:1px solid var(--border-2); box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.55); text-decoration:none; color:var(--text); transition:transform .22s cubic-bezier(.34,1.56,.64,1),box-shadow .22s,border-color .22s; }
  .qa-card:hover { transform:translateY(-4px); border-color:var(--primary); box-shadow:var(--shadow-md); }
  .qa-card:hover .qa-ico { transform:scale(1.12) rotate(-5deg); }
  .qa-ico { transition:transform .25s cubic-bezier(.34,1.56,.64,1); }
  .qa-ico { width:46px; height:46px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:22px; box-shadow:inset 0 1px 0 rgba(255,255,255,.5); }
  .qa-t { font-size:14px; font-weight:800; }
  .qa-s { font-size:12px; color:var(--text-2); }

  .banner { display:flex; align-items:center; gap:18px; padding:20px 24px; border-radius:18px; background:linear-gradient(135deg,#FFF8ED,var(--primary-light)); border:1px solid var(--border); margin-top:24px; flex-wrap:wrap; }
  .banner .be { font-size:40px; }
  .banner .bt { font-size:16px; font-weight:800; }
  .banner .bs { font-size:13px; color:var(--text-2); margin-top:3px; }

  .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; min-height:42px; font-family:inherit; transition:.15s; }
  .btn-outline { background:#fff; color:var(--brand); border:1.5px solid var(--primary); text-decoration:none; }
  .btn-outline:hover { background:var(--primary-light); }

  .grid { display:grid; gap:16px; }
  .grid-2 { grid-template-columns:1fr 1fr; gap:20px; }

  .tbl-wrap { background:var(--card); border:1px solid var(--border-2); border-radius:18px; overflow:hidden; box-shadow:var(--shadow-sm); }
  table { width:100%; border-collapse:collapse; }
  thead th { font-size:11px; letter-spacing:.6px; text-transform:uppercase; color:var(--text-3); font-weight:700; text-align:left; padding:15px 20px; background:var(--bg-2); border-bottom:1px solid var(--border-2); }
  tbody td { padding:15px 20px; font-size:13px; border-bottom:1px solid var(--border-2); }
  tbody tr:last-child td { border-bottom:none; }
  .u-cell { display:flex; align-items:center; gap:12px; }
  .u-ava { width:38px; height:38px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:800; color:#fff; font-size:13px; flex-shrink:0; }
  .pill { display:inline-flex; align-items:center; gap:5px; padding:4px 11px; border-radius:999px; font-size:11px; font-weight:700; }
  .pill-violet { background:#EDE9FE; color:#6D28D9; }
  .pill-amber  { background:var(--warning-light); color:var(--warning); }
  .pill-gray   { background:var(--bg-2); color:var(--text-2); }

  .flex { display:flex; }
  .gap  { gap:12px; }
  .mt   { margin-top:16px; }

  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --bg:var(--bg,#FEFAF6); --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --success:#1A7A48; --warning:#C47A20; --warning-light:#FFF8ED; --danger:#C42020;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
    --shadow-md:0 6px 18px rgba(42,14,19,.10),0 2px 5px rgba(42,14,19,.05);
  }

  @media (max-width:1100px) {
    .qa-grid { grid-template-columns:repeat(2,1fr); }
    .grid-2  { grid-template-columns:1fr; }
  }
  @media (max-width:760px) {
    .qa-grid { grid-template-columns:1fr; }
    .metric-grid { grid-template-columns:repeat(2,1fr); }
  }
</style>
@endpush
