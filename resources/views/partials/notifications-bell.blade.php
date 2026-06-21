@php
    $unreadCount = auth()->check() ? auth()->user()->unreadNotifications()->count() : 0;
    $recentUnread = auth()->check()
        ? auth()->user()->unreadNotifications()->latest()->limit(5)->get()
        : collect();
@endphp

<div class="notif-bell" x-data="{ open: false }" style="position:relative;">
  <button onclick="this.parentElement.classList.toggle('open')" style="background:none;border:none;cursor:pointer;font-size:20px;padding:6px 10px;color:inherit;position:relative;">
    🔔
    @if($unreadCount > 0)
      <span class="notif-badge">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
    @endif
  </button>

  <div class="notif-panel">
    <div style="padding:14px 18px;border-bottom:1px solid var(--border-2);display:flex;justify-content:space-between;align-items:center;">
      <b style="font-size:13px;">Notifications</b>
      @if($unreadCount > 0)
        <form method="POST" action="{{ route('notifications.read.all') }}">
          @csrf
          <button type="submit" style="background:none;border:none;color:var(--primary-dark);font-size:12px;font-weight:700;cursor:pointer;">Mark all read</button>
        </form>
      @endif
    </div>
    <div style="max-height:360px;overflow-y:auto;">
      @forelse($recentUnread as $n)
        <a href="{{ route('notifications.read', $n->id) }}" style="display:flex;gap:12px;padding:12px 18px;border-bottom:1px solid var(--border-2);color:var(--text);background:var(--primary-light);">
          <div style="font-size:18px;">{{ $n->data['icon'] ?? '🔔' }}</div>
          <div style="flex:1;min-width:0;">
            <div style="font-size:13px;font-weight:700;">{{ $n->data['title'] ?? 'Notification' }}</div>
            <div style="font-size:12px;color:var(--text-2);">{{ $n->data['body'] ?? '' }}</div>
            <div style="font-size:11px;color:var(--text-3);margin-top:2px;">{{ $n->created_at->diffForHumans() }}</div>
          </div>
        </a>
      @empty
        <div style="padding:24px 18px;text-align:center;color:var(--text-3);font-size:13px;">No new notifications.</div>
      @endforelse
    </div>
    <div style="padding:10px 18px;border-top:1px solid var(--border-2);text-align:center;">
      <a href="{{ route('notifications') }}" style="font-size:12px;font-weight:700;color:var(--primary-dark);">See all →</a>
    </div>
  </div>
</div>
