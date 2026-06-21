@php
    $u = auth()->user();
    $layout = match($u?->role?->value) {
        'student' => 'layouts.student',
        'teacher' => 'layouts.teacher',
        'parent' => 'layouts.parent',
        'admin' => 'layouts.admin',
        'super_admin' => 'layouts.super',
        default => 'layouts.student',
    };
@endphp
@extends($layout)
@section('title', 'Notifications')

@section('content')
<div class="page-head">
  <div>
    <div class="title">Notifications</div>
    <div class="sub">{{ $notifications->total() }} total · {{ $u->unreadNotifications()->count() }} unread</div>
  </div>
  @if($u->unreadNotifications()->count() > 0)
    <form method="POST" action="{{ route('notifications.read.all') }}">
      @csrf
      <button class="btn btn-ghost" type="submit">✓ Mark all read</button>
    </form>
  @endif
</div>

@if($notifications->isEmpty())
  <div class="card"><p style="color:var(--text-2);">No notifications yet.</p></div>
@else
  <div class="grid grid-list">
    @foreach($notifications as $n)
      @php $isUnread = ! $n->read_at; @endphp
      <a href="{{ route('notifications.read', $n->id) }}" class="card" style="display:flex;gap:14px;align-items:center;text-decoration:none;{{ $isUnread ? 'background:var(--primary-light);border-color:rgba(196,149,96,.25);' : '' }}">
        <div style="font-size:28px;">{{ $n->data['icon'] ?? '🔔' }}</div>
        <div style="flex:1;min-width:0;">
          <div style="font-size:14px;font-weight:800;">{{ $n->data['title'] ?? 'Notification' }}</div>
          <div style="font-size:13px;color:var(--text-2);margin-top:2px;">{{ $n->data['body'] ?? '' }}</div>
          <div style="font-size:11px;color:var(--text-3);margin-top:6px;">{{ $n->created_at->diffForHumans() }}</div>
        </div>
        @if($isUnread)
          <span class="pill" style="background:var(--primary);color:var(--brand);">NEW</span>
        @endif
      </a>
    @endforeach
  </div>

  @if($notifications->hasPages())
    <div style="display:flex;justify-content:center;margin-top:18px;">{{ $notifications->links() }}</div>
  @endif
@endif
@endsection
