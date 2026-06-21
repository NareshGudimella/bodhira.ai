<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title', 'Teacher') · Bodhira.ai</title>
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
@endphp

<div class="app-shell">
  @include('partials.app-drawer-toggle')
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="mark">👨‍🏫</div>
      <div>
        <div class="title">Bodhira.ai</div>
        <div class="sub">TEACHER</div>
      </div>
    </div>

    <div class="nav-group">
      <div class="label">TEACH</div>
      <a class="nav-link {{ $routeName === 'teacher.home' ? 'active' : '' }}" href="{{ route('teacher.home') }}"><x-icon name="home" class="nav-ico"/> Dashboard</a>
      <a class="nav-link {{ str_starts_with($routeName, 'teacher.class') || str_starts_with($routeName, 'teacher.attendance') ? 'active' : '' }}" href="{{ route('teacher.classes') }}"><x-icon name="building" class="nav-ico"/> My Classes</a>
      <a class="nav-link {{ str_starts_with($routeName, 'teacher.assignment') || str_starts_with($routeName, 'teacher.grade') ? 'active' : '' }}" href="{{ route('teacher.assignments') }}"><x-icon name="file" class="nav-ico"/> Assignments</a>
      <a class="nav-link {{ str_starts_with($routeName, 'teacher.quiz') ? 'active' : '' }}" href="{{ route('teacher.quizzes') }}"><x-icon name="pencil" class="nav-ico"/> Quizzes</a>
      <a class="nav-link {{ str_starts_with($routeName, 'teacher.live') ? 'active' : '' }}" href="{{ route('teacher.live') }}"><x-icon name="video" class="nav-ico"/> Live Classes</a>
      <a class="nav-link {{ str_starts_with($routeName, 'chat.') ? 'active' : '' }}" href="{{ route('chat.index') }}"><x-icon name="chat" class="nav-ico"/> Parent Chats</a>
      <a class="nav-link {{ $routeName === 'account.settings' ? 'active' : '' }}" href="{{ route('account.settings') }}"><x-icon name="settings" class="nav-ico"/> {{ __('Settings') }}</a>
    </div>

    <div class="sidebar-promo">
      <span class="art">✨</span>
      <div class="pt">{{ __('Inspire. Guide. Grow.') }}</div>
      <div class="ps">{{ __('Every lesson shapes a future.') }}</div>
    </div>

    <div class="sidebar-user">
      <div class="avatar">{{ $initial }}</div>
      <div>
        <div class="name">{{ $u?->name }}</div>
        <div class="role">{{ $u?->role?->label() }}</div>
      </div>
      <form method="POST" action="{{ route('logout') }}" style="margin-left:auto;">
        @csrf
        <button class="logout" type="submit">Logout</button>
      </form>
    </div>
  </aside>

  <main class="main" style="position:relative;">
    <div class="notif-float">@include('partials.notifications-bell')</div>
    @if(session('status'))
      <div class="alert-success">{{ session('status') }}</div>
    @endif
    @if($errors->any())
      <div class="alert-error">{{ $errors->first() }}</div>
    @endif
    @yield('content')
  </main>
</div>
<script src="{{ asset('assets/app-web/enhance.js') }}" defer></script>
@stack('scripts')
</body>
</html>
