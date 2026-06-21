<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title', 'Student') · Bodhira.ai</title>
<link rel="icon" href="{{ asset_v('assets/img/favicon.png') }}"/>
<link rel="stylesheet" href="{{ asset('assets/app-web/styles.css') }}"/>
<script>try{var t=localStorage.getItem('bodhira-theme');if(t==='dark'||t==='light')document.documentElement.setAttribute('data-theme',t);if(localStorage.getItem('bodhira-cards')!=='plain')document.documentElement.setAttribute('data-cards','colorful');}catch(e){}</script>
@stack('head')
@include('partials.school-theme')
</head>
<body>
@php
    $u = auth()->user();
    $initial = strtoupper(mb_substr($u?->name ?? '?', 0, 1));
    $routeName = request()->route()?->getName() ?? '';
    $sxp     = $u ? $u->xpPoints() : 0;
    $sxLevel = intdiv($sxp, 70);
    $sxNext  = ($sxLevel + 1) * 70;
    $sxPct   = $sxNext > 0 ? min(100, round($sxp / $sxNext * 100)) : 0;
@endphp

<div class="app-shell">
  @include('partials.app-drawer-toggle')
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="mark">🧠</div>
      <div>
        <div class="title">Bodhira.ai</div>
        <div class="sub">LMS</div>
      </div>
    </div>

    <div class="nav-group">
      <div class="label">{{ __('LEARN') }}</div>
      <a class="nav-link {{ $routeName === 'student.home' ? 'active' : '' }}" href="{{ route('student.home') }}"><x-icon name="home" class="nav-ico"/> {{ __('Dashboard') }}</a>
      <a class="nav-link {{ str_starts_with($routeName, 'student.subject') || str_starts_with($routeName, 'student.chapter') || $routeName === 'student.lesson' ? 'active' : '' }}" href="{{ route('student.subjects') }}"><x-icon name="book" class="nav-ico"/> {{ __('Subjects') }}</a>
      <a class="nav-link {{ str_starts_with($routeName, 'student.quiz') ? 'active' : '' }}" href="{{ route('student.quizzes') }}"><x-icon name="pencil" class="nav-ico"/> {{ __('Quizzes') }}</a>
      <a class="nav-link {{ str_starts_with($routeName, 'student.assignment') ? 'active' : '' }}" href="{{ route('student.assignments') }}"><x-icon name="file" class="nav-ico"/> {{ __('Assignments') }}</a>
      <a class="nav-link {{ str_starts_with($routeName, 'student.ai') ? 'active' : '' }}" href="{{ route('student.ai') }}"><x-icon name="bot" class="nav-ico"/> {{ __('AI Doubt Solver') }}</a>
      <a class="nav-link {{ str_starts_with($routeName, 'student.live') ? 'active' : '' }}" href="{{ route('student.live') }}"><x-icon name="video" class="nav-ico"/> {{ __('Live Classes') }}</a>
      <a class="nav-link {{ $routeName === 'student.badges' ? 'active' : '' }}" href="{{ route('student.badges') }}"><x-icon name="medal" class="nav-ico"/> {{ __('My Badges') }}</a>
    </div>

    <div class="nav-group">
      <div class="label">{{ __('ACCOUNT') }}</div>
      <a class="nav-link {{ $routeName === 'student.profile' ? 'active' : '' }}" href="{{ route('student.profile') }}"><x-icon name="user" class="nav-ico"/> {{ __('Profile') }}</a>
      @unless($u?->school_id)
        <a class="nav-link {{ $routeName === 'student.plan' ? 'active' : '' }}" href="{{ route('student.plan') }}"><x-icon name="card" class="nav-ico"/> {{ __('My Plan') }}</a>
      @endunless
      <a class="nav-link {{ $routeName === 'student.settings' ? 'active' : '' }}" href="{{ route('student.settings') }}"><x-icon name="settings" class="nav-ico"/> {{ __('Settings') }}</a>
    </div>

    <div class="sidebar-promo">
      <span class="art">🚀</span>
      <div class="pt">{{ __('Keep your streak alive!') }}</div>
      <div class="ps">{{ __('Small steps today, big wins tomorrow.') }}</div>
    </div>

    <div class="sidebar-user su-rich">
      <div class="su-top">
        @if($u?->avatar)
          <img class="avatar" src="{{ $u->avatar }}" alt="{{ $u->name }}"/>
        @else
          <div class="avatar">{{ $initial }}</div>
        @endif
        <div class="su-id">
          <div class="name">{{ $u?->name }}</div>
          <div class="role">{{ $u?->role?->label() }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="logout" type="submit">{{ __('Logout') }}</button>
        </form>
      </div>

      <div class="su-xp-row">
        <span class="su-xp"><span class="su-star">⭐</span> {{ number_format($sxp) }} XP</span>
        <span class="su-frac">{{ number_format($sxp) }} / {{ number_format($sxNext) }} XP</span>
      </div>
      <div class="su-bar"><i style="width:{{ $sxPct }}%"></i></div>
      <span class="su-level">{{ __('Level') }} {{ $sxLevel }}</span>
    </div>
  </aside>

  <main class="main" style="position:relative;">
    <div class="notif-float">@include('partials.notifications-bell')</div>
    @if(session('status'))
      <div class="alert-success">{{ session('status') }}</div>
    @endif
    @yield('content')
  </main>
</div>
<script src="{{ asset('assets/app-web/enhance.js') }}" defer></script>
@stack('scripts')
</body>
</html>
