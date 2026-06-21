<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title', 'Admin') · Bodhira.ai</title>
<link rel="icon" href="{{ asset_v('assets/img/favicon.png') }}"/>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          brand: { 50: '#FDF4E8', 100: '#FAEAD0', 200: '#F0E0C8', 500: '#C49560', 600: '#A87840', 700: '#2A0E13', 800: '#1A0A0C' },
          surface: '#F8FAFC',
        },
        fontFamily: { display: ['Poppins', 'sans-serif'], sans: ['Inter', 'sans-serif'] },
      },
    },
  };
</script>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@600;700;800;900&display=swap"/>
{{-- Brand component styles (for inner views that haven't been re-skinned yet) --}}
<link rel="stylesheet" href="{{ asset('assets/app-web/styles.css') }}"/>
<script>try{var t=localStorage.getItem('bodhira-theme');if(t==='dark'||t==='light')document.documentElement.setAttribute('data-theme',t);if(localStorage.getItem('bodhira-cards')!=='plain')document.documentElement.setAttribute('data-cards','colorful');}catch(e){}</script>
<style>
  body { font-family: 'Inter', sans-serif; background: #F4ECE0; }
  /* Reset some brand styles inside the new Tailwind shell */
  .tw-main { background:
      radial-gradient(120% 80% at 0% 0%, #FBF3E7 0%, transparent 55%),
      radial-gradient(100% 70% at 100% 0%, #FDF4E8 0%, transparent 50%),
      #F4ECE0; min-height: 100vh; }
  /* Premium maroon sidebar shell */
  .pm-aside {
    background: linear-gradient(180deg, #1A0A0C 0%, #2A0E13 50%, #3D1520 100%) !important;
    border-right: 1px solid rgba(196,149,96,.16);
    position: sticky; top: 0; height: 100vh; align-self: flex-start;
    box-shadow: inset -1px 0 0 rgba(255,255,255,.06), 8px 0 28px rgba(0,0,0,.28);
  }
  /* glossy glass finish */
  .pm-aside::after {
    content:""; position:absolute; inset:0; pointer-events:none; z-index:0; mix-blend-mode:screen;
    background:
      linear-gradient(180deg, rgba(255,255,255,.08) 0%, rgba(255,255,255,.02) 8%, transparent 20%),
      radial-gradient(95% 24% at 50% 0%, rgba(226,184,115,.16), transparent 64%),
      linear-gradient(115deg, rgba(255,255,255,.05), transparent 38%);
  }
  .pm-aside > * { position: relative; z-index: 1; }
  .pm-topbar {
    background: rgba(255,255,255,.72) !important;
    backdrop-filter: blur(14px) saturate(160%);
    border-bottom: 1px solid var(--border-2) !important;
  }
  .pm-navlink { position: relative; transition: background .18s, color .18s, transform .15s; }
  .pm-navlink:hover { transform: translateX(2px); }
  .pm-navlink.is-active::before {
    content:""; position:absolute; left:-12px; top:8px; bottom:8px; width:3px;
    border-radius:0 4px 4px 0; background: var(--primary); box-shadow: 0 0 12px var(--primary);
  }
  .tw-main .alert-success { background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
  .tw-main .alert-error { background: #FEF2F2; color: #991B1B; border: 1px solid #FECACA; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
  /* Bell positioning override */
  .tw-bell { position: relative; }
  .tw-bell .notif-panel { right: 0; }
</style>
@stack('head')
@include('partials.school-theme')
</head>
<body class="text-slate-900 antialiased">
@php
    $u = auth()->user();
    $initial = strtoupper(mb_substr($u?->name ?? '?', 0, 1));
    $routeName = request()->route()?->getName() ?? '';
@endphp

<style>
  @media (max-width:1023px){
    #appAside { position:fixed; top:0; left:0; height:100vh; z-index:50; transform:translateX(-100%); transition:transform .25s ease; }
    body.nav-open #appAside { transform:translateX(0); box-shadow:0 0 50px rgba(0,0,0,.4); }
    #appBackdrop { position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:40; opacity:0; visibility:hidden; transition:opacity .2s; }
    body.nav-open #appBackdrop { opacity:1; visibility:visible; }
  }
  @media (min-width:1024px){ #appBackdrop { display:none; } }
</style>
<div class="flex min-h-screen">
  <div id="appBackdrop" onclick="document.body.classList.remove('nav-open')"></div>

  <aside id="appAside" class="pm-aside w-64 text-slate-100 flex flex-col flex-shrink-0">
    <div class="px-5 py-5 border-b border-white/5 flex items-center gap-3 relative z-10">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-brand-600 grid place-items-center text-brand-800 font-black shadow-[inset_0_1px_0_rgba(255,255,255,.25),0_0_18px_rgba(196,149,96,.3)]">🏫</div>
      <div>
        <div class="font-display font-extrabold leading-none text-white">Bodhira.ai</div>
        <div class="text-[10px] tracking-[2px] text-brand-500 mt-1">ADMIN</div>
      </div>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto text-sm relative z-10">
      @php
        $items = [
          ['group' => 'Overview', 'links' => [
            ['route' => 'admin.home',      'icon' => 'home',     'label' => 'Dashboard',  'active' => $routeName === 'admin.home'],
            ['route' => 'admin.analytics', 'icon' => 'chart',    'label' => 'Analytics',  'active' => $routeName === 'admin.analytics'],
          ]],
          ['group' => 'Manage', 'links' => [
            ['route' => 'admin.users',    'icon' => 'users',     'label' => 'Users',    'active' => str_starts_with($routeName, 'admin.user')],
            ['route' => 'admin.classes',  'icon' => 'building',  'label' => 'Classes',  'active' => str_starts_with($routeName, 'admin.class')],
            ['route' => 'admin.subjects', 'icon' => 'book',      'label' => 'Subjects', 'active' => str_starts_with($routeName, 'admin.subject')],
            ['route' => 'admin.syllabi',  'icon' => 'layers',    'label' => 'Syllabus', 'active' => str_starts_with($routeName, 'admin.syllab')],
            ['route' => 'admin.billing',  'icon' => 'card',      'label' => 'Billing',  'active' => str_starts_with($routeName, 'admin.billing')],
          ]],
          ['group' => 'Account', 'links' => [
            ['route' => 'account.settings', 'icon' => 'settings', 'label' => 'Settings', 'active' => $routeName === 'account.settings'],
          ]],
        ];
      @endphp
      @foreach($items as $section)
        <div class="px-2 pt-3 pb-1.5 text-[10px] font-bold tracking-widest text-brand-500/60 uppercase">{{ $section['group'] }}</div>
        @foreach($section['links'] as $link)
          <a href="{{ route($link['route']) }}" class="pm-navlink {{ $link['active'] ? 'is-active' : '' }} flex items-center gap-3 px-3 py-2 rounded-lg font-medium {{ $link['active'] ? 'bg-brand-500/15 text-brand-500 ring-1 ring-brand-500/20' : 'text-[#F5E0C0]/80 hover:bg-brand-500/10 hover:text-brand-500' }}">
            <x-icon :name="$link['icon']" class="nav-ico"/>
            <span>{{ $link['label'] }}</span>
          </a>
        @endforeach
      @endforeach
    </nav>

    <div class="px-3 relative z-10">
      <div class="sidebar-promo">
        <span class="art">🏆</span>
        <div class="pt">Great schools start with great data.</div>
        <div class="ps">Track performance, act with insight.</div>
      </div>
    </div>

    <div class="px-3 py-3 border-t border-white/5 relative z-10">
      <div class="flex items-center gap-3 rounded-2xl p-2.5 bg-brand-500/5 ring-1 ring-brand-500/15">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-brand-500 to-brand-600 grid place-items-center text-brand-800 font-black text-sm ring-2 ring-brand-500/20">{{ $initial }}</div>
        <div class="flex-1 min-w-0">
          <div class="text-sm font-semibold truncate text-white">{{ $u?->name }}</div>
          <div class="text-[11px] text-[#F5E0C0]/55 truncate">{{ $u?->school?->name ?? $u?->role?->label() }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="text-[11px] font-bold text-red-300 hover:text-red-100 px-2 py-1.5 rounded bg-red-500/15 hover:bg-red-500/25" type="submit">Logout</button>
        </form>
      </div>
    </div>
  </aside>

  <div class="flex-1 flex flex-col tw-main">

    <header class="pm-topbar h-14 px-6 flex items-center justify-between sticky top-0 z-20">
      <div class="flex items-center gap-3 text-sm text-slate-500">
        <button type="button" onclick="document.body.classList.toggle('nav-open')" class="lg:hidden text-slate-700 text-2xl leading-none -ml-1" aria-label="Open menu">☰</button>
        <span class="font-semibold text-slate-700">@yield('title', 'Admin')</span>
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
