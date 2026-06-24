<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title', 'Content') · {{ cms_setting('general.site_name', 'Bodhira.ai') }} Studio</title>
<link rel="icon" href="{{ cms_setting('general.favicon', asset_v('assets/img/favicon.png')) }}"/>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: { extend: {
      colors: {
        // Modern admin palette — independent of the public-site brand colors.
        brand: { 50:'#EEF2FF',100:'#E0E7FF',200:'#C7D2FE',500:'#6366F1',600:'#4F46E5',700:'#4338CA',800:'#3730A3' },
        accent: { 500:'#F43F5E',600:'#E11D48' },
        ink: { 700:'#334155',800:'#1E293B',900:'#0F172A' },
      },
      fontFamily: { display:['Plus Jakarta Sans','Inter','sans-serif'], sans:['Inter','sans-serif'] },
    }},
  };
</script>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
<style>
  :root{ --r:16px; --bg:#F5F6FB; --line:#EAECF4; --ink:#0F172A; --muted:#64748B;
         --ind:#6366F1; --ind2:#8B5CF6; --ind-d:#4F46E5; }
  *{ scrollbar-width:thin; scrollbar-color:#CBD5E1 transparent; }
  ::-webkit-scrollbar{ width:9px;height:9px } ::-webkit-scrollbar-thumb{ background:#CBD5E1;border-radius:9px;border:2px solid transparent;background-clip:content-box }
  body{ font-family:'Inter',sans-serif; color:var(--ink);
        background:radial-gradient(60% 50% at 100% 0%, rgba(99,102,241,.08), transparent 60%),
                   radial-gradient(50% 40% at 0% 0%, rgba(139,92,246,.07), transparent 55%), var(--bg); }
  .font-display{ font-family:'Plus Jakarta Sans','Inter',sans-serif; }

  /* Cards */
  .cms-card{ background:#fff; border:1px solid var(--line); border-radius:var(--r);
             box-shadow:0 1px 2px rgba(16,24,40,.04), 0 8px 24px -16px rgba(16,24,40,.18); }

  /* Sidebar — deep slate glass with indigo aura */
  .cms-aside{ background:linear-gradient(185deg,#0B1120 0%,#0E1424 55%,#121A2E 100%); }
  .cms-aside::after{ content:"";position:absolute;inset:0;pointer-events:none;mix-blend-mode:screen;
    background:radial-gradient(90% 22% at 50% -4%, rgba(99,102,241,.45), transparent 60%),
              radial-gradient(60% 16% at 100% 8%, rgba(139,92,246,.30), transparent 60%),
              linear-gradient(160deg, rgba(255,255,255,.05), transparent 40%); }
  .nav-link{ display:flex;align-items:center;gap:.7rem;padding:.6rem .85rem;border-radius:12px;color:#9AA6BF;font-size:.875rem;font-weight:500;transition:.18s;position:relative; }
  .nav-link:hover{ background:rgba(255,255,255,.06);color:#fff; }
  .nav-link.active{ background:linear-gradient(90deg, rgba(99,102,241,.28), rgba(99,102,241,.04));color:#fff; }
  .nav-link.active::before{ content:"";position:absolute;left:-12px;top:7px;bottom:7px;width:3px;border-radius:0 4px 4px 0;background:linear-gradient(#818CF8,#6366F1);box-shadow:0 0 14px #6366F1; }
  .nav-link.active i{ color:#A5B4FC; }
  .nav-group{ font-size:.66rem;letter-spacing:.14em;text-transform:uppercase;color:#586079;font-weight:700;padding:.7rem .85rem .3rem; }

  /* Buttons */
  .btn{ display:inline-flex;align-items:center;gap:.5rem;padding:.55rem .95rem;border-radius:12px;font-weight:600;font-size:.875rem;transition:.18s;cursor:pointer;white-space:nowrap; }
  .btn-primary{ background:linear-gradient(135deg,#6366F1,#7C3AED);color:#fff;box-shadow:0 10px 22px -10px rgba(99,102,241,.75); }
  .btn-primary:hover{ filter:brightness(1.06);transform:translateY(-1px); }
  .btn-ghost{ background:#fff;border:1px solid #E3E6EF;color:#475069; }
  .btn-ghost:hover{ background:#F7F8FC;border-color:#D6DAE6; }
  .btn-danger{ background:#fff;border:1px solid #FECDD3;color:#E11D48; }
  .btn-danger:hover{ background:#FFF1F3; }

  /* Inputs */
  .inp{ width:100%;padding:.6rem .8rem;border:1px solid #E1E5EF;border-radius:12px;background:#fff;font-size:.9rem;transition:.15s;color:#0F172A; }
  .inp:focus{ outline:none;border-color:#818CF8;box-shadow:0 0 0 3px rgba(99,102,241,.16); }
  label.lbl{ display:block;font-size:.78rem;font-weight:600;color:#475069;margin-bottom:.3rem; }

  /* Pills */
  .pill{ display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .6rem;border-radius:999px;font-size:.72rem;font-weight:600; }
  .pill-on{ background:#ECFDF5;color:#059669; } .pill-off{ background:#F1F5F9;color:#64748B; }
  .pill-draft{ background:#FFF7ED;color:#C2410C; } .pill-pub{ background:#ECFDF5;color:#059669; }

  /* Tables */
  table.cms-tbl{ width:100%;border-collapse:separate;border-spacing:0; }
  .cms-tbl th{ text-align:left;font-size:.7rem;letter-spacing:.06em;text-transform:uppercase;color:#8C95AC;padding:.7rem .9rem;border-bottom:1px solid var(--line); }
  .cms-tbl td{ padding:.85rem .9rem;border-bottom:1px solid #F1F3F9;font-size:.9rem;vertical-align:middle; }
  .cms-tbl tr:hover td{ background:#FAFBFE; }

  .reveal{ opacity:0;transform:translateY(10px);animation:rise .5s cubic-bezier(.2,.7,.2,1) forwards; } @keyframes rise{to{opacity:1;transform:none;}}
  [x-cloak]{ display:none!important; }
</style>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full">
@php
  // Web admins + super admins get the full studio; content managers get images only.
  $isFull = in_array(auth()->user()?->role, [\App\Enums\Role::SuperAdmin, \App\Enums\Role::WebAdmin], true);
  $nav = $isFull ? [
    'Overview' => [
      ['cms.dashboard', 'fa-gauge-high', 'Dashboard'],
    ],
    'Content' => [
      ['cms.pages.index', 'fa-file-lines', 'Pages'],
      ['cms.services.index', 'fa-layer-group', 'Services'],
      ['cms.features.index', 'fa-star', 'Features'],
      ['cms.testimonials.index', 'fa-quote-left', 'Testimonials'],
      ['cms.faqs.index', 'fa-circle-question', 'FAQs'],
      ['cms.team.index', 'fa-user-tie', 'Team'],
    ],
    'Blog' => [
      ['cms.posts.index', 'fa-pen-nib', 'Posts'],
      ['cms.posts.index', 'fa-trophy', 'Success Stories', ['category' => 'success-stories']],
      ['cms.categories.index', 'fa-folder-tree', 'Categories'],
    ],
    'Site' => [
      ['cms.images.index', 'fa-images', 'Site Images'],
      ['cms.menus.index', 'fa-bars', 'Menus'],
      ['cms.social.index', 'fa-share-nodes', 'Social Links'],
      ['cms.media.index', 'fa-photo-film', 'Media'],
    ],
    'Leads' => [
      ['cms.demos.index', 'fa-calendar-check', 'Demo Requests'],
      ['cms.contacts.index', 'fa-inbox', 'Contact Messages'],
      ['cms.subscribers.index', 'fa-envelope-open-text', 'Newsletter'],
    ],
    'Configure' => [
      ['cms.settings.index', 'fa-sliders', 'Global Settings'],
    ],
  ] : [
    'Images' => [
      ['cms.images.index', 'fa-images', 'Site Images'],
    ],
  ];
  $is = fn($name) => request()->routeIs($name) || request()->routeIs(str_replace('.index','.*',$name));
@endphp

<div class="min-h-full flex" x-data="{ open:false }">
  <!-- Sidebar -->
  <aside class="cms-aside relative w-64 shrink-0 hidden lg:flex flex-col sticky top-0 h-screen">
    <div class="relative z-10 flex items-center gap-2.5 px-5 h-16 border-b border-white/10">
      <span class="grid place-items-center w-9 h-9 rounded-xl text-white font-display font-extrabold" style="background:linear-gradient(135deg,#6366F1,#8B5CF6);box-shadow:0 8px 18px -8px rgba(99,102,241,.8)">B</span>
      <div class="leading-tight">
        <div class="text-white font-display font-bold text-[15px]">{{ cms_setting('general.site_name','Bodhira.ai') }}</div>
        <div class="text-[10px] uppercase tracking-[.18em] text-indigo-300/80">Web Studio</div>
      </div>
    </div>
    <nav class="relative z-10 flex-1 overflow-y-auto px-3 py-3 space-y-0.5">
      @foreach($nav as $group => $links)
        <div class="nav-group">{{ $group }}</div>
        @foreach($links as $link)
          @php [$route, $icon, $label] = $link; $query = $link[3] ?? []; @endphp
          <a href="{{ route($route, $query) }}" class="nav-link {{ ($query ? request()->fullUrlIs(route($route, $query)) : ($is($route) && ! request()->query('category'))) ? 'active' : '' }}">
            <i class="fa-solid {{ $icon }} w-4 text-center opacity-90"></i><span>{{ $label }}</span>
          </a>
        @endforeach
      @endforeach
    </nav>
    <div class="relative z-10 p-3 border-t border-white/10">
      <a href="{{ url('/') }}" target="_blank" class="nav-link"><i class="fa-solid fa-arrow-up-right-from-square w-4 text-center"></i><span>View site</span></a>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="nav-link w-full text-left"><i class="fa-solid fa-right-from-bracket w-4 text-center"></i><span>Sign out</span></button>
      </form>
    </div>
  </aside>

  <!-- Main -->
  <div class="flex-1 min-w-0 flex flex-col">
    <header class="sticky top-0 z-20 h-16 flex items-center gap-3 px-4 lg:px-8 bg-white/70 backdrop-blur-xl border-b border-[#EAECF4]">
      <button @click="open=!open" class="lg:hidden btn btn-ghost !px-3"><i class="fa-solid fa-bars"></i></button>
      <div class="min-w-0">
        <h1 class="font-display font-bold text-lg text-ink-900 truncate">@yield('heading', View::yieldContent('title'))</h1>
        @hasSection('sub')<p class="text-xs text-slate-500 truncate">@yield('sub')</p>@endif
      </div>
      <div class="ml-auto flex items-center gap-2.5">
        @yield('actions')
        <span class="hidden sm:inline-flex items-center gap-2 pl-1 pr-3 py-1 rounded-full bg-white border border-[#EAECF4] text-sm text-slate-600">
          <span class="grid place-items-center w-7 h-7 rounded-full text-white text-xs font-bold" style="background:linear-gradient(135deg,#6366F1,#8B5CF6)">{{ strtoupper(substr(auth()->user()?->name ?? 'A',0,1)) }}</span>
          {{ auth()->user()?->name }}
        </span>
      </div>
    </header>

    <main class="flex-1 p-4 lg:p-8 max-w-[1280px] w-full mx-auto">
      @if(session('status'))
        <div class="reveal cms-card mb-5 px-4 py-3 flex items-center gap-3 border-l-4 !border-l-emerald-500">
          <i class="fa-solid fa-circle-check text-emerald-500"></i><span class="text-sm text-emerald-800">{{ session('status') }}</span>
        </div>
      @endif
      @if($errors->any())
        <div class="reveal cms-card mb-5 px-4 py-3 border-l-4 !border-l-accent-500">
          <div class="flex items-center gap-2 text-sm font-semibold text-accent-600 mb-1"><i class="fa-solid fa-triangle-exclamation"></i> Please fix the following</div>
          <ul class="list-disc list-inside text-sm text-slate-600 space-y-0.5">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <!-- Mobile drawer -->
  <div x-show="open" x-cloak @click="open=false" class="fixed inset-0 z-40 bg-black/40 lg:hidden"></div>
  <aside x-show="open" x-cloak class="cms-aside fixed z-50 inset-y-0 left-0 w-64 p-3 overflow-y-auto lg:hidden">
    <nav class="relative z-10 space-y-0.5">
      @foreach($nav as $group => $links)
        <div class="nav-group">{{ $group }}</div>
        @foreach($links as [$route, $icon, $label])
          <a href="{{ route($route) }}" class="nav-link {{ $is($route) ? 'active' : '' }}"><i class="fa-solid {{ $icon }} w-4 text-center"></i><span>{{ $label }}</span></a>
        @endforeach
      @endforeach
    </nav>
  </aside>
</div>
@stack('scripts')
</body>
</html>
