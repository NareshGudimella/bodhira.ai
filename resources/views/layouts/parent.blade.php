<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title', 'Parent') · Bodhira.ai</title>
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
    $currentChildId = request()->route('student')?->id ?? null;
    $children = isset($u) ? $u->children()->get(['users.id','name']) : collect();
@endphp

<div class="app-shell">
  @include('partials.app-drawer-toggle')
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="mark">👨‍👩‍👧</div>
      <div>
        <div class="title">Bodhira.ai</div>
        <div class="sub">PARENT</div>
      </div>
    </div>

    <div class="nav-group">
      <div class="label">OVERVIEW</div>
      <a class="nav-link {{ $routeName === 'parent.home' ? 'active' : '' }}" href="{{ route('parent.home') }}"><x-icon name="home" class="nav-ico"/> Dashboard</a>
      <a class="nav-link {{ str_starts_with($routeName, 'chat.') ? 'active' : '' }}" href="{{ route('chat.index') }}"><x-icon name="chat" class="nav-ico"/> My Chats</a>
      <a class="nav-link {{ $routeName === 'account.settings' ? 'active' : '' }}" href="{{ route('account.settings') }}"><x-icon name="settings" class="nav-ico"/> {{ __('Settings') }}</a>
    </div>

    @if($children->count())
      <div class="nav-group">
        <div class="label">CHILDREN</div>
        @foreach($children as $child)
          <a class="nav-link {{ $currentChildId === $child->id ? 'active' : '' }}" href="{{ route('parent.child', $child->id) }}">
            <span class="ico" style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:var(--brand);width:24px;height:24px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;">{{ strtoupper(mb_substr($child->name, 0, 1)) }}</span>
            {{ $child->name }}
          </a>
        @endforeach
      </div>
    @endif

    <div class="sidebar-promo">
      <span class="art">🌱</span>
      <div class="pt">{{ __('Stay involved. Celebrate progress.') }}</div>
      <div class="ps">{{ __('Your support powers their growth.') }}</div>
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
