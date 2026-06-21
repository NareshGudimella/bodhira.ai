<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title', 'Super Admin') · Bodhira.ai</title>
<link rel="icon" href="{{ asset_v('assets/img/favicon.png') }}"/>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          brand: { 50: '#FDF4E8', 500: '#C49560', 600: '#A87840', 700: '#2A0E13', 800: '#1A0A0C' },
          accent: { 500: '#EF4444', 600: '#DC2626' },
        },
        fontFamily: { display: ['Poppins', 'sans-serif'], sans: ['Inter', 'sans-serif'] },
      },
    },
  };
</script>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@600;700;800;900&display=swap"/>
{{-- Brand component styles (for inner views not yet re-skinned) --}}
<link rel="stylesheet" href="{{ asset('assets/app-web/styles.css') }}"/>
<script>try{var t=localStorage.getItem('bodhira-theme');if(t==='dark'||t==='light')document.documentElement.setAttribute('data-theme',t);if(localStorage.getItem('bodhira-cards')!=='plain')document.documentElement.setAttribute('data-cards','colorful');}catch(e){}</script>
<style>
  body { font-family: 'Inter', sans-serif; background: #0B1120; color: #E2E8F0; }
  .tw-main { background:
      radial-gradient(90% 60% at 100% 0%, rgba(239,68,68,.10), transparent 55%),
      radial-gradient(80% 50% at 0% 0%, rgba(124,58,237,.08), transparent 50%),
      #0B1120; min-height: 100vh; color: #E2E8F0; }
  .pm-aside-dark { background: linear-gradient(180deg, #0B1120 0%, #0F172A 60%, #131C30 100%) !important; position: sticky; top: 0; height: 100vh; align-self: flex-start; box-shadow: inset -1px 0 0 rgba(255,255,255,.05), 8px 0 28px rgba(0,0,0,.35); }
  .pm-aside-dark::after { content:""; position:absolute; inset:0; pointer-events:none; z-index:0; mix-blend-mode:screen;
    background:
      linear-gradient(180deg, rgba(255,255,255,.07) 0%, rgba(255,255,255,.02) 8%, transparent 20%),
      radial-gradient(95% 24% at 50% 0%, rgba(239,68,68,.14), transparent 64%),
      linear-gradient(115deg, rgba(255,255,255,.04), transparent 38%); }
  .pm-aside-dark > * { position: relative; z-index: 1; }
  .pm-aside-dark .sidebar-promo { background: linear-gradient(160deg, rgba(239,68,68,.16), rgba(11,17,32,.5)); border-color: rgba(239,68,68,.22); }
  .pm-aside-dark .sidebar-promo::before { background: radial-gradient(circle, rgba(239,68,68,.4), transparent 70%); }
  .pm-topbar-dark { background: rgba(15,23,42,.7) !important; backdrop-filter: blur(14px) saturate(160%); }
  .pm-navlink { position: relative; transition: background .18s, color .18s, transform .15s; }
  .pm-navlink:hover { transform: translateX(2px); }
  .pm-navlink.is-active::before { content:""; position:absolute; left:-12px; top:8px; bottom:8px; width:3px; border-radius:0 4px 4px 0; background:#EF4444; box-shadow:0 0 12px #EF4444; }
  .tw-main .alert-success { background: rgba(16,185,129,.12); color: #6EE7B7; border: 1px solid rgba(110,231,183,.3); padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
  .tw-main .alert-error { background: rgba(239,68,68,.12); color: #FCA5A5; border: 1px solid rgba(252,165,165,.3); padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
  /* Tone existing brand-styled inner views for dark surface */
  .tw-main .card, .tw-main .lesson-row, .tw-main .subject-card {
    background: #1E293B !important; color: #E2E8F0 !important;
    border-color: #334155 !important;
  }
  .tw-main .stat-cell.light, .tw-main .stat-cell.light .label, .tw-main .stat-cell.light .value { color: #E2E8F0 !important; }
  .tw-main .stat-cell.light { background: #1E293B !important; border-color: #334155 !important; }
  .tw-main .breadcrumbs, .tw-main .breadcrumbs a { color: #94A3B8 !important; }
  .tw-main .page-head .title { color: #F1F5F9 !important; }
  .tw-main .page-head .sub { color: #94A3B8 !important; }
  .tw-main .section-head h2 { color: #F1F5F9 !important; }
  .tw-main .pill { background: #334155 !important; color: #CBD5E1 !important; }
  .tw-main input, .tw-main select, .tw-main textarea { background: #1E293B !important; color: #E2E8F0 !important; border-color: #334155 !important; }
  .tw-bell .notif-panel { right: 0; background: #1E293B; color: #E2E8F0; border-color: #334155; }
  .tw-bell .notif-panel a { color: #E2E8F0 !important; }
</style>
@stack('head')
</head>
<body class="antialiased">
@php
    $u = auth()->user();
    $initial = strtoupper(mb_substr($u?->name ?? '?', 0, 1));
    $routeName = request()->route()?->getName() ?? '';
@endphp

<style>
  @media (max-width:1023px){
    #appAside { position:fixed; top:0; left:0; height:100vh; z-index:50; transform:translateX(-100%); transition:transform .25s ease; }
    body.nav-open #appAside { transform:translateX(0); box-shadow:0 0 50px rgba(0,0,0,.6); }
    #appBackdrop { position:fixed; inset:0; background:rgba(0,0,0,.55); z-index:40; opacity:0; visibility:hidden; transition:opacity .2s; }
    body.nav-open #appBackdrop { opacity:1; visibility:visible; }
  }
  @media (min-width:1024px){ #appBackdrop { display:none; } }
</style>
<div class="flex min-h-screen">
  <div id="appBackdrop" onclick="document.body.classList.remove('nav-open')"></div>

  <aside id="appAside" class="pm-aside-dark w-64 text-slate-100 flex flex-col flex-shrink-0 border-r border-slate-800/80">
    <div class="px-5 py-5 border-b border-slate-800 flex items-center gap-3">
      <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-red-400 to-red-600 grid place-items-center font-black text-slate-900">⚡</div>
      <div>
        <div class="font-display font-extrabold leading-none">Bodhira.ai</div>
        <div class="text-[10px] tracking-[2px] text-red-400 mt-1">PLATFORM</div>
      </div>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto text-sm">
      @php
        $items = [
          ['group' => 'Overview', 'links' => [
            ['route' => 'super.home',    'icon' => 'home',     'label' => 'Dashboard',    'active' => $routeName === 'super.home'],
            ['route' => 'super.revenue', 'icon' => 'trending', 'label' => 'Revenue',      'active' => $routeName === 'super.revenue'],
            ['route' => 'super.ai',      'icon' => 'bot',      'label' => 'AI Usage',     'active' => $routeName === 'super.ai'],
            ['route' => 'super.health',  'icon' => 'activity', 'label' => 'System Health','active' => $routeName === 'super.health'],
          ]],
          ['group' => 'Manage', 'links' => [
            ['route' => 'super.schools', 'icon' => 'building', 'label' => 'Schools',   'active' => str_starts_with($routeName, 'super.school')],
            ['route' => 'super.syllabi', 'icon' => 'layers',   'label' => 'Syllabi',   'active' => str_starts_with($routeName, 'super.syllabus') || $routeName === 'super.syllabi'],
            ['route' => 'super.users',   'icon' => 'users',    'label' => 'All Users', 'active' => $routeName === 'super.users'],
            ['route' => 'super.enquiries','icon' => 'mail',    'label' => 'Student Enquiries', 'active' => str_starts_with($routeName, 'super.enquir')],
            ['route' => 'super.plans',   'icon' => 'tag',      'label' => 'Plans',     'active' => str_starts_with($routeName, 'super.plan')],
            ['route' => 'super.billing', 'icon' => 'card',     'label' => 'Billing',   'active' => str_starts_with($routeName, 'super.billing')],
          ]],
          ['group' => 'Content', 'links' => [
            ['route' => 'content.library',     'icon' => 'library', 'label' => 'Content Library', 'active' => str_starts_with($routeName, 'content.') && $routeName !== 'content.quiz.builder'],
            ['route' => 'content.quiz.builder','icon' => 'tool',    'label' => 'Quiz Builder',    'active' => $routeName === 'content.quiz.builder'],
          ]],
          ['group' => 'Account', 'links' => [
            ['route' => 'account.settings', 'icon' => 'settings', 'label' => 'Settings', 'active' => $routeName === 'account.settings'],
          ]],
        ];
      @endphp
      @foreach($items as $section)
        <div class="px-2 pt-3 pb-1.5 text-[10px] font-bold tracking-widest text-slate-500 uppercase">{{ $section['group'] }}</div>
        @foreach($section['links'] as $link)
          <a href="{{ route($link['route']) }}" class="pm-navlink {{ $link['active'] ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2 rounded-lg font-medium {{ $link['active'] ? 'bg-red-500/10 text-red-400 ring-1 ring-red-500/20' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
            <x-icon :name="$link['icon']" class="nav-ico"/>
            <span>{{ $link['label'] }}</span>
          </a>
        @endforeach
      @endforeach
    </nav>

    <div class="px-3 relative" style="z-index:1;">
      <div class="sidebar-promo">
        <span class="art">📈</span>
        <div class="pt">Run the platform with clarity.</div>
        <div class="ps">Revenue, schools & health at a glance.</div>
      </div>
    </div>

    <div class="px-3 py-3 border-t border-slate-800 relative" style="z-index:1;">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-400 to-red-600 grid place-items-center text-slate-900 font-black text-sm">{{ $initial }}</div>
        <div class="flex-1 min-w-0">
          <div class="text-sm font-semibold truncate">{{ $u?->name }}</div>
          <div class="text-[11px] text-slate-400 truncate">{{ $u?->role?->label() }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="text-[11px] font-bold text-red-300 hover:text-red-100 px-2 py-1.5 rounded bg-red-500/15 hover:bg-red-500/25" type="submit">Logout</button>
        </form>
      </div>
    </div>
  </aside>

  <div class="flex-1 flex flex-col tw-main">

    <header class="pm-topbar-dark h-14 border-b border-slate-800 px-6 flex items-center justify-between sticky top-0 z-20">
      <div class="flex items-center gap-3 text-sm text-slate-400">
        <button type="button" onclick="document.body.classList.toggle('nav-open')" class="lg:hidden text-slate-200 text-2xl leading-none -ml-1" aria-label="Open menu">☰</button>
        <span class="font-semibold text-slate-200">@yield('title', 'Super Admin')</span>
      </div>
      <div class="flex items-center gap-3 tw-bell">
        @include('partials.notifications-bell')
      </div>
    </header>

    <main class="flex-1 p-6 max-w-7xl w-full">
      @if(session('status'))
        <div class="alert-success">{{ session('status') }}</div>
      @endif
      @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
      @endif
      @yield('content')
    </main>
  </div>
</div>

<script src="{{ asset('assets/app-web/enhance.js') }}" defer></script>
@stack('scripts')
</body>
</html>
