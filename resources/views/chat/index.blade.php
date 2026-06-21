@extends($layout)
@section('title', __('Messages'))

@push('head')
<style>
  /* ── Premium hero ── */
  .cx-hero { position: relative; overflow: hidden; border-radius: 22px; padding: 22px 26px; margin-bottom: 20px;
    background: linear-gradient(135deg, #1A0A0C 0%, #2A0E13 52%, #3D1520 100%); color: #fff;
    box-shadow: 0 20px 50px rgba(42,14,19,.24), 0 6px 16px rgba(42,14,19,.12); display: flex; align-items: center; gap: 18px; }
  .cx-hero::before { content:""; position:absolute; inset:0; background: radial-gradient(75% 70% at 100% 0%, rgba(196,149,96,.4), transparent 55%); }
  .cx-hero::after { content:""; position:absolute; right:-30px; bottom:-50px; width:200px; height:200px; border-radius:50%; background: radial-gradient(circle, rgba(196,149,96,.18), transparent 70%); }
  .cx-hero > * { position: relative; z-index: 1; }
  .cx-hero .cx-mark { width: 56px; height: 56px; border-radius: 17px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 27px;
    background: linear-gradient(135deg, rgba(226,184,115,.28), rgba(196,149,96,.12)); border: 1px solid rgba(226,184,115,.35); box-shadow: inset 0 1px 0 rgba(255,255,255,.18); animation: cxFloat 4s ease-in-out infinite; }
  @keyframes cxFloat { 0%,100%{transform:translateY(0) rotate(0)} 50%{transform:translateY(-6px) rotate(-5deg)} }
  .cx-hero .cx-eyebrow { font-size: 11px; font-weight: 800; letter-spacing: 2px; color: #E2B873; }
  .cx-hero .cx-h1 { font-family: 'Poppins', sans-serif; font-size: 24px; font-weight: 800; letter-spacing: -.02em; margin-top: 2px; }
  .cx-hero .cx-sub { font-size: 13px; opacity: .82; margin-top: 4px; }
  .cx-hero .cx-pill { margin-left: auto; display: inline-flex; align-items: center; gap: 7px; font-size: 12px; font-weight: 700;
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); padding: 9px 15px; border-radius: 999px; backdrop-filter: blur(8px); }
  .cx-pill .pulse { width: 8px; height: 8px; border-radius: 50%; background: #34D399; box-shadow: 0 0 0 0 rgba(52,211,153,.6); animation: cxPulse 2s infinite; }
  @keyframes cxPulse { 0%{box-shadow:0 0 0 0 rgba(52,211,153,.5)} 70%{box-shadow:0 0 0 7px rgba(52,211,153,0)} 100%{box-shadow:0 0 0 0 rgba(52,211,153,0)} }

  /* ── Chat shell ── */
  .chat-shell {
    display: grid; grid-template-columns: 340px 1fr;
    height: 600px; min-height: 560px;
    background: color-mix(in srgb, var(--card) 80%, transparent);
    backdrop-filter: blur(18px) saturate(160%); -webkit-backdrop-filter: blur(18px) saturate(160%);
    border: 1px solid var(--border-2); border-radius: 22px; overflow: hidden;
    box-shadow: var(--shadow-md), inset 0 1px 0 rgba(255,255,255,.5);
  }

  /* ── Conversation list (left) ── */
  .chat-list { border-right: 1px solid var(--border-2); display: flex; flex-direction: column; min-width: 0; overflow-y: auto; padding: 16px 14px;
    background: linear-gradient(180deg, color-mix(in srgb, var(--card) 70%, transparent), color-mix(in srgb, var(--bg-2) 55%, transparent)); }
  .chat-list-top { font-size: 11px; font-weight: 800; letter-spacing: .6px; text-transform: uppercase; color: var(--text-3); padding: 2px 6px 10px; }
  .chat-search-wrap { position: relative; margin-bottom: 14px; }
  .chat-search-wrap .si { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); font-size: 13px; opacity: .5; pointer-events: none; }
  .chat-search { width: 100%; padding: 11px 14px 11px 34px; border-radius: 12px; border: 1px solid var(--border); background: var(--card);
    font-size: 13px; font-family: inherit; outline: none; transition: border-color .15s, box-shadow .15s; color: var(--text); }
  .chat-search:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(196,149,96,.13); }

  .chat-item { display: flex; align-items: center; gap: 12px; padding: 11px 12px; border-radius: 14px; margin-bottom: 4px;
    text-decoration: none; color: var(--text); transition: background .14s, transform .14s; position: relative; }
  .chat-item:hover { background: var(--bg-2); transform: translateX(2px); }
  .chat-item.active { background: var(--primary-light); box-shadow: inset 3px 0 0 var(--primary); }
  .chat-avatar { width: 46px; height: 46px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
    font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 17px; color: #fff; position: relative; box-shadow: 0 4px 10px rgba(42,14,19,.18); }
  .chat-avatar .on { position: absolute; bottom: 1px; right: 1px; width: 12px; height: 12px; border-radius: 50%; background: #34D399; border: 2.5px solid var(--card); }
  .ci-name { font-size: 14px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .ci-last { font-size: 12px; color: var(--text-3); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px; }
  .ci-last.unread { color: var(--text); font-weight: 600; }
  .ci-time { font-size: 10px; color: var(--text-3); flex-shrink: 0; }
  .chat-badge { min-width: 20px; height: 20px; padding: 0 6px; border-radius: 999px; background: #25D366;
    color: #fff; font-size: 11px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
  .chat-empty { padding: 50px 20px; text-align: center; color: var(--text-3); font-size: 13px; }
  .chat-empty .e { font-size: 40px; display: block; margin-bottom: 8px; opacity: .8; }

  /* ── Thread (right) ── */
  .chat-main { display: flex; flex-direction: column; overflow: hidden; min-width: 0; }
  .chat-head { display: flex; align-items: center; gap: 13px; padding: 11px 18px; border-bottom: 1px solid #d9d2c8; flex-shrink: 0; background: #F0F2F5; }
  .chat-head .h-name { font-weight: 700; font-size: 15px; color: #111B21; }
  .chat-head .h-status { font-size: 12px; color: #667781; font-weight: 500; display: flex; align-items: center; gap: 5px; }
  .chat-head .h-status .d { width: 7px; height: 7px; border-radius: 50%; background: #25D366; }
  .icon-btn { display: flex; align-items: center; justify-content: center; border-radius: 12px; background: var(--card); border: 1px solid var(--border-2);
    font-size: 15px; box-shadow: var(--shadow-sm); cursor: pointer; position: relative; text-decoration: none; color: var(--text-2); transition: .14s; }
  .icon-btn:hover { border-color: var(--primary); color: var(--primary-dark); transform: translateY(-1px); }

  .chat-body { flex: 1; padding: 16px 7%; overflow-y: auto; display: flex; flex-direction: column; gap: 2px; scroll-behavior: smooth;
    background-color: #EFEAE2;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='92' height='92' viewBox='0 0 92 92'%3E%3Cg fill='none' stroke='%23000000' stroke-opacity='0.035' stroke-width='1.4'%3E%3Ccircle cx='18' cy='18' r='7'/%3E%3Cpath d='M58 10 q9 9 0 18 q-9 -9 0 -18z'/%3E%3Cpath d='M40 56 l6 -11 l6 11 z'/%3E%3Crect x='66' y='62' width='12' height='12' rx='3'/%3E%3Cpath d='M9 60 h15 M11 67 h11'/%3E%3Cpath d='M70 30 q6 0 6 6'/%3E%3C/g%3E%3C/svg%3E");
    background-repeat: repeat; }
  .chat-day { align-self: center; font-size: 12px; color: #54656F; font-weight: 500; background: #fff;
    padding: 5px 13px; border-radius: 8px; margin: 12px 0 8px; box-shadow: 0 1px .5px rgba(11,20,26,.13); text-transform: uppercase; letter-spacing: .3px; }

  .brow { display: flex; margin-top: 12px; animation: bIn .26s ease both; }
  .brow.me { justify-content: flex-end; }
  .brow.cont { margin-top: 2px; }
  @keyframes bIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
  .bubble { max-width: 65%; width: fit-content; min-width: 0; padding: 6px 9px 6px 9px; border-radius: 7.5px; font-size: 14.2px; line-height: 1.32; word-wrap: break-word; white-space: pre-wrap; position: relative; box-shadow: 0 1px .5px rgba(11,20,26,.13); color: #111B21; display: flex; flex-direction: column; align-items: flex-start; }
  .bubble .b-text { white-space: pre-wrap; word-wrap: break-word; overflow-wrap: anywhere; max-width: 100%; }
  .bubble.them { background: #fff; border-top-left-radius: 0; }
  .bubble.me { background: #D9FDD3; border-top-right-radius: 0; }
  .bubble.them::before { content: ""; position: absolute; top: 0; left: -8px; width: 9px; height: 13px; background: #fff; clip-path: polygon(100% 0, 100% 100%, 0 0); }
  .bubble.me::before { content: ""; position: absolute; top: 0; right: -8px; width: 9px; height: 13px; background: #D9FDD3; clip-path: polygon(0 0, 100% 0, 0 100%); }
  /* grouped (same sender in a row) — no tail, fully rounded */
  .bubble.them.cont { border-top-left-radius: 7.5px; }
  .bubble.me.cont { border-top-right-radius: 7.5px; }
  .bubble.cont::before { display: none; }
  /* time + ticks float inline at the bottom-right, WhatsApp style */
  .bubble .ts { font-size: 11px; color: #667781; display: flex; align-items: center; gap: 2px; line-height: 1; align-self: flex-end; margin: 2px 0 0 16px; }
  .bubble .rr { color: #8696A0; display: inline-flex; align-items: center; margin-left: 1px; }
  .bubble .rr svg { width: 16px; height: 15px; display: block; }
  .bubble .rr.read { color: #53BDEB; }

  .chat-day-empty { margin: auto; text-align: center; color: var(--text-3); font-size: 14px; }
  .chat-day-empty .e { font-size: 46px; display: block; margin-bottom: 8px; }

  .chat-input { display: flex; align-items: center; gap: 9px; padding: 9px 16px; border-top: 1px solid #d9d2c8; flex-shrink: 0; background: #F0F2F5; }
  .chat-input .field { flex: 1; display: flex; align-items: center; gap: 8px; background: #fff; border: none; border-radius: 22px; padding: 3px 8px 3px 14px; box-shadow: 0 1px .5px rgba(11,20,26,.08); }
  .chat-input input[type=text] { flex: 1; border: none; background: transparent; padding: 11px 0; font-size: 14.5px; font-family: inherit; outline: none; color: #111B21; }
  .chat-input .attach { border: none; background: transparent; font-size: 18px; cursor: pointer; opacity: .55; padding: 4px; }
  .chat-input .attach:hover { opacity: 1; }
  .send-btn { width: 46px; height: 46px; border-radius: 50%; border: none; flex-shrink: 0; cursor: pointer;
    background: #00A884; color: #fff; font-size: 18px; box-shadow: 0 2px 6px rgba(0,168,132,.35); transition: transform .15s, filter .15s; display: flex; align-items: center; justify-content: center; }
  .send-btn:hover { transform: scale(1.05); filter: brightness(1.04); }
  .send-btn:active { transform: scale(.94); }

  .chat-placeholder { flex: 1; display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 12px; color: var(--text-3);
    background: linear-gradient(180deg, var(--bg), var(--bg-2)); }
  .chat-placeholder .pbig { width: 92px; height: 92px; border-radius: 26px; display: flex; align-items: center; justify-content: center; font-size: 44px;
    background: linear-gradient(135deg, var(--primary-light), var(--bg-2)); border: 1px solid var(--border-2); box-shadow: var(--shadow-sm); animation: cxFloat 4.5s ease-in-out infinite; }
  .chat-placeholder .pt { font-size: 15px; font-weight: 800; color: var(--text-2); }
  .chat-placeholder .ps { font-size: 13px; }
  .chat-back { display: none; color: var(--text); text-decoration: none; font-size: 24px; margin-right: 2px; line-height: 1; }

  /* ── WhatsApp dark theme ── */
  html[data-theme="dark"] .chat-head, html[data-theme="dark"] .chat-input { background: #202C33; border-color: #2A3942; }
  html[data-theme="dark"] .chat-head .h-name { color: #E9EDEF; }
  html[data-theme="dark"] .chat-input .field { background: #2A3942; box-shadow: none; }
  html[data-theme="dark"] .chat-input input[type=text] { color: #E9EDEF; }
  html[data-theme="dark"] .chat-body { background-color: #0B141A; }
  html[data-theme="dark"] .bubble { box-shadow: 0 1px .5px rgba(0,0,0,.25); color: #E9EDEF; }
  html[data-theme="dark"] .bubble.them { background: #202C33; }
  html[data-theme="dark"] .bubble.them::before { background: #202C33; }
  html[data-theme="dark"] .bubble.me { background: #005C4B; }
  html[data-theme="dark"] .bubble.me::before { background: #005C4B; }
  html[data-theme="dark"] .bubble .ts { color: #8696A0; }
  html[data-theme="dark"] .bubble .rr { color: #8696A0; }
  html[data-theme="dark"] .bubble .rr.read { color: #53BDEB; }
  html[data-theme="dark"] .chat-day { background: #182229; color: #8696A0; }

  @media (max-width: 860px) {
    .chat-shell { grid-template-columns: 1fr; height: calc(100vh - 130px); }
    .chat-shell.has-active .chat-list { display: none; }
    .chat-shell:not(.has-active) .chat-main { display: none; }
    .chat-back { display: inline-block; }
    .cx-hero .cx-pill { display: none; }
  }
</style>
@endpush

@section('content')
@php
  // Deterministic avatar gradient per partner (premium palette, no flat pink).
  $avaGrads = [
    ['#7C3AED','#4C1D95'], ['#1D4ED8','#0C2D6B'], ['#0F766E','#053B36'],
    ['#B45309','#6B3410'], ['#BE185D','#701A3A'], ['#15803D','#0A3D1E'],
  ];
  $gradFor = function ($name) use ($avaGrads) {
    $i = $name ? (ord(strtoupper($name[0])) % count($avaGrads)) : 0;
    return 'linear-gradient(135deg,'.$avaGrads[$i][0].','.$avaGrads[$i][1].')';
  };
  $unreadTotal = $conversations->sum('unread_count');
@endphp

{{-- ── Premium hero ── --}}
<div class="cx-hero">
  <div class="cx-mark">💬</div>
  <div>
    <div class="cx-eyebrow">{{ __('MESSAGES') }}</div>
    <div class="cx-h1">{{ __('Conversations') }}</div>
    <div class="cx-sub">
      {{ $conversations->count() }} {{ $conversations->count() === 1 ? __('conversation') : __('conversations') }}
      @if($unreadTotal) · <b style="color:#E2B873">{{ $unreadTotal }} {{ __('unread') }}</b> @endif
    </div>
  </div>
  <span class="cx-pill"><span class="pulse"></span> {{ __('Live') }}</span>
</div>

@if(session('status'))
  <div class="alert-success" style="margin-bottom:16px;">{{ session('status') }}</div>
@endif

<div class="chat-shell {{ $active ? 'has-active' : '' }}">

  {{-- LEFT: conversation list --}}
  <div class="chat-list">
    <div class="chat-list-top">{{ __('Inbox') }}</div>
    <div class="chat-search-wrap">
      <span class="si">🔍</span>
      <input class="chat-search" id="chat-search" placeholder="{{ __('Search chats…') }}" type="search" aria-label="{{ __('Search chats') }}"/>
    </div>

    @forelse($conversations as $c)
      @php
        $p = $c->partner;
        $initial = strtoupper(mb_substr($p?->name ?? '?', 0, 1));
        $isActive = $active && $active->id === $c->id;
      @endphp
      <a class="chat-item {{ $isActive ? 'active' : '' }}" href="{{ route('chat.show', $c) }}" data-name="{{ strtolower($p?->name ?? '') }}">
        <div class="chat-avatar" style="background:{{ $gradFor($p?->name ?? '?') }};">
          {{ $initial }}
          @if($c->unread_count)<span class="on"></span>@endif
        </div>
        <div style="flex:1;min-width:0;">
          <div style="display:flex;justify-content:space-between;align-items:baseline;gap:8px;">
            <span class="ci-name">{{ $p?->name ?? __('Unknown') }}</span>
            <span class="ci-time">{{ $c->preview?->created_at?->diffForHumans(null, true) ?? '' }}</span>
          </div>
          <div class="ci-last {{ $c->unread_count ? 'unread' : '' }}">
            {{ $c->preview ? \Illuminate\Support\Str::limit($c->preview->body, 36) : ($p?->role?->label() ?? '') }}
          </div>
        </div>
        @if($c->unread_count)
          <span class="chat-badge" title="{{ $c->unread_count }} {{ __('unread') }}">{{ $c->unread_count }}</span>
        @endif
      </a>
    @empty
      <div class="chat-empty"><span class="e">📭</span>{{ __('No chats yet.') }}</div>
    @endforelse
    <div class="chat-empty" id="chat-noresults" style="display:none;"><span class="e">🔍</span>{{ __('No chats match your search.') }}</div>
  </div>

  {{-- RIGHT: active thread --}}
  <div class="chat-main">
    @if($active)
      @php $p = $active->partner; @endphp

      {{-- Thread header --}}
      <div class="chat-head">
        <a class="chat-back" href="{{ route('chat.index') }}" aria-label="{{ __('Back') }}">‹</a>
        <div class="chat-avatar" style="width:42px;height:42px;font-size:16px;background:{{ $gradFor($p?->name ?? '?') }};">{{ strtoupper(mb_substr($p?->name ?? '?', 0, 1)) }}</div>
        <div style="flex:1;min-width:0;">
          <div class="h-name">{{ $p?->name ?? __('Unknown') }}</div>
          <div class="h-status"><span class="d"></span> {{ $p?->role?->label() }} · {{ __('online') }}</div>
        </div>
        <div style="margin-left:auto;display:flex;gap:8px;">
          <button class="icon-btn" style="width:38px;height:38px;" type="button" aria-label="{{ __('Search') }}">🔍</button>
          <button class="icon-btn" style="width:38px;height:38px;" type="button" aria-label="{{ __('Options') }}">⋯</button>
        </div>
      </div>

      {{-- Messages --}}
      <div class="chat-body" id="chat-msgs">
        @php $lastDay = null; $prevSender = null; @endphp
        @forelse($messages as $m)
          @php $day = $m->created_at->format('F d, Y'); $mine = $m->sender_id === auth()->id(); @endphp
          @if($day !== $lastDay)
            <div class="chat-day">{{ $m->created_at->isToday() ? __('Today') : ($m->created_at->isYesterday() ? __('Yesterday') : $day) }}</div>
            @php $lastDay = $day; $prevSender = null; @endphp
          @endif
          @php $cont = $m->sender_id === $prevSender; @endphp
          <div class="brow {{ $mine ? 'me' : 'them' }} {{ $cont ? 'cont' : '' }}">
            <div class="bubble {{ $mine ? 'me' : 'them' }} {{ $cont ? 'cont' : '' }}">
              <span class="b-text">{{ $m->body }}</span>
              <div class="ts">{{ $m->created_at->format('g:i A') }}@if($mine)<span class="rr {{ $m->read_at ? 'read' : '' }}"><svg viewBox="0 0 16 15" aria-hidden="true"><path fill="currentColor" d="M15.01 3.316l-.478-.372a.365.365 0 0 0-.51.063L8.666 9.879a.32.32 0 0 1-.484.033l-.358-.325a.319.319 0 0 0-.484.032l-.378.483a.418.418 0 0 0 .036.541l1.32 1.266c.143.14.361.125.484-.033l6.272-8.048a.366.366 0 0 0-.064-.512zm-4.1 0l-.478-.372a.365.365 0 0 0-.51.063L4.566 9.879a.32.32 0 0 1-.484.033L1.891 7.769a.366.366 0 0 0-.515.006l-.423.433a.364.364 0 0 0 .006.514l3.258 3.185c.143.14.361.125.484-.033l6.272-8.048a.365.365 0 0 0-.063-.51z"/></svg></span>@endif</div>
            </div>
          </div>
          @php $prevSender = $m->sender_id; @endphp
        @empty
          <div class="chat-day-empty"><span class="e">👋</span>{{ __('No messages yet — say hello!') }}</div>
        @endforelse
      </div>

      {{-- Compose --}}
      <form class="chat-input" method="POST" action="{{ route('chat.send', $active) }}" autocomplete="off">
        @csrf
        <div class="field">
          <button class="attach" type="button" aria-label="{{ __('Attach file') }}">📎</button>
          <input type="text" name="body" placeholder="{{ __('Type a message…') }}" required maxlength="5000" autofocus/>
          <button class="attach" type="button" aria-label="{{ __('Emoji') }}">😊</button>
        </div>
        <button class="send-btn" type="submit" aria-label="{{ __('Send') }}">➤</button>
      </form>

    @else
      <div class="chat-placeholder">
        <div class="pbig">💬</div>
        <div class="pt">{{ __('Your Messages') }}</div>
        <div class="ps">{{ __('Select a chat to start messaging.') }}</div>
      </div>
    @endif
  </div>

</div>
@endsection

@push('scripts')
<script>
  (function () {
    var box = document.getElementById('chat-msgs');
    if (box) box.scrollTop = box.scrollHeight;

    // Live client-side filter of the conversation list.
    var search = document.getElementById('chat-search');
    if (search) {
      search.addEventListener('input', function () {
        var q = this.value.trim().toLowerCase();
        var any = false;
        document.querySelectorAll('.chat-item').forEach(function (el) {
          var match = !q || (el.dataset.name || '').indexOf(q) !== -1;
          el.style.display = match ? '' : 'none';
          if (match) any = true;
        });
        var nr = document.getElementById('chat-noresults');
        if (nr) nr.style.display = any ? 'none' : '';
      });
    }

    // ── Dynamic send (AJAX) — append the bubble instantly, no page reload ──
    var form = document.querySelector('form.chat-input');
    if (!form || !box) return;

    var TICK = '<svg viewBox="0 0 16 15" aria-hidden="true"><path fill="currentColor" d="M15.01 3.316l-.478-.372a.365.365 0 0 0-.51.063L8.666 9.879a.32.32 0 0 1-.484.033l-.358-.325a.319.319 0 0 0-.484.032l-.378.483a.418.418 0 0 0 .036.541l1.32 1.266c.143.14.361.125.484-.033l6.272-8.048a.366.366 0 0 0-.064-.512zm-4.1 0l-.478-.372a.365.365 0 0 0-.51.063L4.566 9.879a.32.32 0 0 1-.484.033L1.891 7.769a.366.366 0 0 0-.515.006l-.423.433a.364.364 0 0 0 .006.514l3.258 3.185c.143.14.361.125.484-.033l6.272-8.048a.365.365 0 0 0-.063-.51z"/></svg>';

    function nowTime() {
      var d = new Date(), h = d.getHours(), m = d.getMinutes(), ap = h >= 12 ? 'PM' : 'AM';
      h = h % 12; if (h === 0) h = 12;
      return h + ':' + (m < 10 ? '0' + m : m) + ' ' + ap;
    }

    function appendMine(text, time) {
      // Grouping: if the last row is also mine, drop the tail.
      var rows = box.querySelectorAll('.brow');
      var last = rows[rows.length - 1];
      var cont = last && last.classList.contains('me');

      var row = document.createElement('div');
      row.className = 'brow me' + (cont ? ' cont' : '');
      var bub = document.createElement('div');
      bub.className = 'bubble me' + (cont ? ' cont' : '');
      bub.appendChild(document.createTextNode(text));   // safe text, no HTML injection
      var ts = document.createElement('div');
      ts.className = 'ts';
      ts.appendChild(document.createTextNode(time));
      var rr = document.createElement('span');
      rr.className = 'rr';
      rr.innerHTML = TICK;
      ts.appendChild(rr);
      bub.appendChild(ts);
      row.appendChild(bub);

      // Remove the "no messages yet" placeholder if present.
      var empty = box.querySelector('.chat-day-empty');
      if (empty) empty.remove();

      box.appendChild(row);
      box.scrollTop = box.scrollHeight;
      return bub;
    }

    var sending = false;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (sending) return;
      var input = form.querySelector('input[name=body]');
      var text = (input.value || '').trim();
      if (!text) return;

      var tokenEl = form.querySelector('input[name=_token]');
      var token = tokenEl ? tokenEl.value : '';
      var url = form.getAttribute('action');

      // Optimistic append + clear input immediately.
      appendMine(text, nowTime());
      input.value = '';
      input.focus();
      sending = true;

      fetch(url, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': token,
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ body: text })
      }).then(function (r) {
        if (!r.ok) throw new Error('send failed');
        return r.json();
      }).then(function () {
        sending = false;
      }).catch(function () {
        sending = false;
        if (window.pmToast) pmToast('Message failed to send. Check your connection.', 'error');
      });
    });
  })();
</script>
@endpush
