<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>Admin Login · {{ cms_setting('general.site_name', 'Bodhira.ai') }} Studio</title>
<link rel="icon" href="{{ cms_setting('general.favicon', asset_v('assets/img/favicon.png')) }}"/>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
<style>
  body{ font-family:'Inter',sans-serif; }
  .disp{ font-family:'Plus Jakarta Sans','Inter',sans-serif; }
  .aurora{ background:
      radial-gradient(40% 60% at 20% 20%, rgba(99,102,241,.55), transparent 60%),
      radial-gradient(40% 50% at 80% 30%, rgba(139,92,246,.5), transparent 60%),
      radial-gradient(50% 60% at 60% 90%, rgba(56,189,248,.35), transparent 60%),
      linear-gradient(160deg,#0B1120,#0E1424 60%,#121A2E); }
  .glass{ background:rgba(255,255,255,.06); backdrop-filter:blur(8px); border:1px solid rgba(255,255,255,.12); }
  .inp{ width:100%;padding:.72rem .9rem .72rem 2.5rem;border:1px solid #E1E5EF;border-radius:12px;background:#fff;font-size:.92rem;transition:.15s;color:#0F172A; }
  .inp:focus{ outline:none;border-color:#818CF8;box-shadow:0 0 0 3px rgba(99,102,241,.18); }
  .float{ animation:fl 7s ease-in-out infinite } @keyframes fl{ 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
</style>
</head>
<body class="h-full bg-slate-100">
<div class="min-h-full grid lg:grid-cols-2">

  <!-- Brand panel -->
  <div class="aurora relative hidden lg:flex flex-col justify-between p-12 text-white overflow-hidden">
    <div class="relative z-10 flex items-center gap-3">
      <span class="grid place-items-center w-11 h-11 rounded-2xl disp font-extrabold text-lg" style="background:linear-gradient(135deg,#6366F1,#8B5CF6);box-shadow:0 10px 24px -8px rgba(99,102,241,.8)">B</span>
      <div>
        <div class="disp font-bold text-lg leading-none">{{ cms_setting('general.site_name','Bodhira.ai') }}</div>
        <div class="text-[11px] uppercase tracking-[.22em] text-indigo-200/80 mt-1">Web Studio</div>
      </div>
    </div>

    <div class="relative z-10 max-w-md">
      <div class="float inline-grid place-items-center w-16 h-16 rounded-2xl glass text-2xl text-indigo-200 mb-6"><i class="fa-solid fa-shield-halved"></i></div>
      <h1 class="disp text-3xl font-extrabold leading-tight">Manage your website,<br>beautifully.</h1>
      <p class="text-slate-300/80 mt-3 text-[15px] leading-relaxed">Pages, blog, media, images, menus and SEO — all from one premium control room. Sign in to your admin studio.</p>
      <div class="flex gap-6 mt-8 text-sm text-slate-300/70">
        <div><div class="disp text-xl font-bold text-white">Fast</div>edits go live instantly</div>
        <div><div class="disp text-xl font-bold text-white">Safe</div>role-based access</div>
        <div><div class="disp text-xl font-bold text-white">Simple</div>no code needed</div>
      </div>
    </div>

    <div class="relative z-10 text-xs text-slate-400/70">© {{ date('Y') }} {{ cms_setting('general.site_name','Bodhira.ai') }}. Admin access only.</div>
  </div>

  <!-- Form panel -->
  <div class="flex items-center justify-center p-6 sm:p-12 bg-white">
    <div class="w-full max-w-sm">
      <div class="lg:hidden flex items-center gap-3 mb-8">
        <span class="grid place-items-center w-10 h-10 rounded-xl text-white disp font-extrabold" style="background:linear-gradient(135deg,#6366F1,#8B5CF6)">B</span>
        <span class="disp font-bold text-lg text-slate-900">{{ cms_setting('general.site_name','Bodhira.ai') }} Studio</span>
      </div>

      <h2 class="disp text-2xl font-extrabold text-slate-900">Admin sign in</h2>
      <p class="text-sm text-slate-500 mt-1 mb-7">Enter your admin credentials to continue.</p>

      @if($errors->any())
        <div class="mb-5 flex items-start gap-2.5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
          <i class="fa-solid fa-circle-exclamation mt-0.5"></i><span>{{ $errors->first() }}</span>
        </div>
      @endif

      <form method="POST" action="{{ route('cms.login.attempt') }}" class="space-y-4">
        @csrf
        <div>
          <label class="block text-[13px] font-semibold text-slate-600 mb-1.5">Email or username</label>
          <div class="relative">
            <i class="fa-solid fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input type="text" name="identifier" value="{{ old('identifier') }}" required autofocus class="inp" placeholder="webadmin@bodhira.com">
          </div>
        </div>
        <div>
          <label class="block text-[13px] font-semibold text-slate-600 mb-1.5">Password</label>
          <div class="relative" x-data="{ show:false }">
            <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input :type="show ? 'text' : 'password'" name="password" required class="inp pr-10" placeholder="••••••••">
            <button type="button" @click="show=!show" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"><i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i></button>
          </div>
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600 select-none cursor-pointer">
          <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded accent-indigo-600"> Keep me signed in
        </label>
        <button class="w-full inline-flex items-center justify-center gap-2 rounded-xl px-4 py-3 font-semibold text-white transition hover:brightness-110"
                style="background:linear-gradient(135deg,#6366F1,#7C3AED);box-shadow:0 12px 26px -10px rgba(99,102,241,.7)">
          <i class="fa-solid fa-right-to-bracket"></i> Sign in to Studio
        </button>
      </form>

      <p class="text-xs text-slate-400 mt-8 text-center">
        Looking for the student / school portal? <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Go to main sign in</a>
      </p>
    </div>
  </div>
</div>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
