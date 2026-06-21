@extends('layouts.student')
@section('title', __('AI Doubt Solver'))

@php $u = auth()->user(); $initial = strtoupper(mb_substr($u?->name ?? '?', 0, 1)); @endphp

@push('head')
<style>
  /* ── Header ── */
  .ai-head { display:flex; align-items:center; gap:18px; margin-bottom:22px; }
  .ai-head .bot { width:64px; height:64px; border-radius:18px; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:32px;
    background:linear-gradient(150deg,#3D1520,#1A0A0C); box-shadow:inset 0 1px 0 rgba(255,255,255,.12), 0 12px 28px rgba(42,14,19,.3), 0 0 0 1px rgba(196,149,96,.18);
    animation:pmFloat 5s ease-in-out infinite; }
  .ai-head .h1 { font-family:'Poppins',sans-serif; font-size:30px; font-weight:900; letter-spacing:-.02em; }
  .ai-head .sub { font-size:13.5px; color:var(--text-2); margin-top:3px; line-height:1.5; }

  .ai-shell { display:grid; grid-template-columns:340px 1fr; gap:18px; align-items:start; }
  @media (max-width:1100px){ .ai-shell { grid-template-columns:1fr; } }
  /* Fixed-height chat: only the message thread scrolls (desktop) */
  @media (min-width:1101px){
    .main { padding-bottom:24px !important; }
    .ai-shell { height:calc(100vh - 150px); min-height:480px; }
    .ai-shell > div:first-child { height:100%; overflow-y:auto; padding-right:2px; }
    .ai-shell > div:first-child::-webkit-scrollbar { width:6px; }
    .ai-shell > div:first-child::-webkit-scrollbar-thumb { background:var(--border); border-radius:3px; }
    .ai-main { height:100%; }
  }

  /* ── Left: start card + conversations ── */
  .ai-start { background:linear-gradient(165deg,#fff,var(--bg-2)); border:1px solid var(--border-2); border-radius:20px; padding:20px; box-shadow:var(--shadow-sm); margin-bottom:16px; }
  .ai-start-top { display:flex; align-items:center; gap:13px; margin-bottom:16px; }
  .ai-spark { width:48px; height:48px; border-radius:14px; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:22px;
    background:linear-gradient(135deg,var(--primary-light),#F5E0C0); color:var(--primary-dark); box-shadow:inset 0 1px 0 rgba(255,255,255,.6); }
  .ai-start-top .t { font-weight:800; font-size:15px; line-height:1.25; }
  .ai-start-top .s { font-size:12px; color:var(--text-3); margin-top:2px; }
  .ai-chips { display:grid; grid-template-columns:repeat(4,1fr); gap:9px; margin-bottom:16px; }
  .ai-chip  { display:flex; flex-direction:column; align-items:center; gap:6px; padding:13px 4px; border-radius:14px; background:#fff; border:1px solid var(--border-2);
    font-size:10.5px; font-weight:700; color:var(--text-2); cursor:pointer; transition:transform .15s var(--ease-out), border-color .15s, box-shadow .15s; }
  .ai-chip:hover { border-color:var(--primary); color:var(--primary-dark); transform:translateY(-2px); box-shadow:var(--shadow-sm); }
  .ai-chip .e { font-size:20px; }
  .ai-startbtn { width:100%; display:flex; align-items:center; justify-content:center; gap:8px; padding:14px; border:none; cursor:pointer; font-family:inherit;
    border-radius:14px; font-size:14px; font-weight:800; color:var(--primary);
    background:linear-gradient(135deg,var(--brand-lift),var(--brand)); box-shadow:0 10px 22px rgba(42,14,19,.28); transition:filter .15s, transform .12s; }
  .ai-startbtn:hover { filter:brightness(1.12); transform:translateY(-1px); }

  .conv-card { background:var(--card); border:1px solid var(--border-2); border-radius:20px; padding:16px; box-shadow:var(--shadow-sm); }
  .conv-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; padding:0 4px; }
  .conv-head h2 { font-size:15px; font-weight:800; }
  .conv-head a { font-size:12px; font-weight:700; color:var(--primary-dark); }
  .conv-item { display:flex; align-items:center; gap:12px; padding:12px; border-radius:14px; text-decoration:none; color:var(--text); transition:background .15s; position:relative; }
  .conv-item:hover { background:var(--bg-2); }
  .conv-item.active { background:var(--primary-light); box-shadow:inset 0 0 0 1px rgba(196,149,96,.25); }
  .conv-ico { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; box-shadow:inset 0 1px 0 rgba(255,255,255,.5); }
  .conv-title { font-size:13px; font-weight:700; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .conv-meta  { font-size:11px; color:var(--text-3); margin-top:2px; }
  .conv-dots { width:26px; height:26px; border-radius:8px; border:none; background:transparent; color:var(--text-3); cursor:pointer; font-size:16px; flex-shrink:0; }
  .conv-item:hover .conv-dots { background:rgba(0,0,0,.05); }
  .i-rose{background:linear-gradient(135deg,#FFE4E6,#FECDD3);color:#BE123C} .i-amber{background:linear-gradient(135deg,#FEF3C7,#FDE68A);color:#B45309}
  .i-violet{background:linear-gradient(135deg,#EDE9FE,#DDD6FE);color:#6D28D9} .i-green{background:linear-gradient(135deg,#DCFCE7,#BBF7D0);color:#15803D}
  .i-blue{background:linear-gradient(135deg,#DBEAFE,#BFDBFE);color:#1D4ED8}
  .token-bar { margin-top:14px; padding-top:14px; border-top:1px solid var(--border-2); }

  /* ── Main chat ── */
  .ai-main { background:var(--card); border:1px solid var(--border-2); border-radius:20px; box-shadow:var(--shadow-sm); display:flex; flex-direction:column; min-height:600px; overflow:hidden; }
  .ai-main-head { padding:18px 22px; border-bottom:1px solid var(--border-2); display:flex; align-items:center; gap:14px; }
  .ai-pill { display:inline-flex; align-items:center; gap:8px; flex-shrink:0; padding:9px 14px; border-radius:999px; font-size:12px; font-weight:800; letter-spacing:.4px;
    color:#fff; background:linear-gradient(135deg,#5A1320,#2A0E13); box-shadow:0 6px 14px rgba(42,14,19,.3); }
  .ai-pill .b { width:20px; height:20px; border-radius:50%; background:rgba(196,149,96,.3); display:flex; align-items:center; justify-content:center; font-size:12px; }
  .ai-mh-title { flex:1; min-width:0; }
  .ai-mh-title .tt { font-size:14px; font-weight:800; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
  .ai-mh-title .mm { font-size:12px; color:var(--text-3); margin-top:1px; }
  .ai-mh-dots { width:34px; height:34px; border-radius:10px; border:none; background:var(--bg-2); color:var(--text-2); cursor:pointer; font-size:17px; flex-shrink:0; }

  .ai-body { flex:1; display:flex; gap:18px; padding:22px; overflow:hidden; min-height:0; }
  .ai-thread { flex:1; display:flex; flex-direction:column; gap:18px; overflow-y:auto; padding-right:4px; }
  .ai-thread::-webkit-scrollbar { width:6px; } .ai-thread::-webkit-scrollbar-thumb { background:var(--border); border-radius:3px; }

  .ai-msg { display:flex; gap:13px; align-items:flex-start; animation:pmFadeUp .4s var(--ease-out) both; }
  .ai-msg.user { flex-direction:row-reverse; }
  .ai-av { width:40px; height:40px; border-radius:12px; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:17px; font-weight:800; box-shadow:inset 0 1px 0 rgba(255,255,255,.15); }
  .ai-msg.user .ai-av { background:linear-gradient(135deg,var(--primary),var(--primary-dark)); color:#fff; }
  .ai-msg.assistant .ai-av { background:linear-gradient(135deg,#3D1520,#1A0A0C); color:var(--primary); }
  .bubble { padding:15px 18px; border-radius:18px; font-size:14px; line-height:1.65; word-wrap:break-word; max-width:100%; }
  .bubble.me { background:linear-gradient(135deg,#FBDCE5,#F6C6D6); border-bottom-right-radius:5px; color:#5A1020; box-shadow:0 4px 12px rgba(196,32,80,.12); }
  .bubble.them { background:var(--bg); border:1px solid var(--border-2); border-bottom-left-radius:5px; color:var(--text); box-shadow:var(--shadow-sm); }
  .bubble .ts { font-size:10px; opacity:.55; margin-top:7px; text-align:right; }
  .bubble.them strong { color:var(--primary-dark); }
  .ai-react { display:flex; gap:8px; margin-top:8px; }
  .ai-react button { width:32px; height:32px; border-radius:9px; border:1px solid var(--border-2); background:#fff; cursor:pointer; font-size:14px; color:var(--text-3); transition:.15s; }
  .ai-react button:hover { border-color:var(--primary); color:var(--primary-dark); background:var(--primary-light); }

  /* suggested panel */
  .suggest { width:236px; flex-shrink:0; align-self:flex-start; background:linear-gradient(170deg,var(--bg-2),#fff); border:1px solid var(--border-2); border-radius:16px; padding:15px; }
  .suggest .sh { display:flex; align-items:center; gap:7px; font-size:12.5px; font-weight:800; color:var(--primary-dark); margin-bottom:12px; }
  .sug-item { display:flex; align-items:center; gap:10px; width:100%; text-align:left; padding:11px 12px; background:#fff; border:1px solid var(--border-2); border-radius:12px; margin-bottom:9px;
    font-size:12px; font-weight:600; color:var(--text); cursor:pointer; font-family:inherit; transition:transform .15s var(--ease-out), border-color .15s, box-shadow .15s; }
  .sug-item:hover { border-color:var(--primary); transform:translateX(3px); box-shadow:var(--shadow-sm); }
  .sug-item .si { width:30px; height:30px; border-radius:9px; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:15px; }
  .sug-item .st { flex:1; line-height:1.3; } .sug-item .sc { color:var(--text-3); }
  .sug-more { display:flex; align-items:center; justify-content:center; gap:6px; width:100%; padding:11px; border-radius:12px; border:1px dashed var(--border); background:transparent;
    font-size:12px; font-weight:800; color:var(--primary-dark); cursor:pointer; font-family:inherit; }
  .sug-more:hover { background:var(--primary-light); border-color:var(--primary); }
  @media (max-width:900px){ .suggest { display:none; } }

  /* composer */
  .composer { border-top:1px solid var(--border-2); padding:16px 20px; }
  .composer-row { display:flex; align-items:center; gap:12px; }
  .composer input { flex:1; padding:14px 18px; border-radius:14px; border:1px solid var(--border); background:var(--bg); font-size:14px; font-family:inherit; transition:.15s; }
  .composer input:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); background:#fff; }
  .send-btn { width:50px; height:50px; border-radius:14px; border:none; flex-shrink:0; cursor:pointer; font-size:19px; color:#fff;
    background:linear-gradient(135deg,#5A1320,#2A0E13); box-shadow:0 8px 20px rgba(42,14,19,.32); transition:filter .15s, transform .12s; }
  .send-btn:hover { filter:brightness(1.15); transform:translateY(-1px); }
  .composer-tools { display:flex; gap:14px; margin-top:11px; padding-left:4px; }
  .composer-tools button { background:none; border:none; cursor:pointer; font-size:17px; color:var(--text-3); padding:2px; transition:.15s; }
  .composer-tools button:hover { color:var(--primary-dark); transform:translateY(-1px); }

  .ai-empty { text-align:center; padding:54px 24px; flex:1; display:flex; flex-direction:column; justify-content:center; align-items:center; }
  .ai-empty .ic { font-size:54px; margin-bottom:14px; animation:pmFloat 4s ease-in-out infinite; }
</style>
@endpush

@section('content')
{{-- ── Header ── --}}
<div class="ai-head">
  <div class="bot">🤖</div>
  <div>
    <div class="h1">{{ __('AI Doubt Solver') }}</div>
    <div class="sub">
      {{ __('Ask anything — concepts, problems, revision tips.') }}<br>
      {{ __('Replies are AI-generated until ANTHROPIC_API_KEY is set.') }}
    </div>
  </div>
</div>

<div class="ai-shell">

  {{-- ── Left column ── --}}
  <div>
    <div class="ai-start">
      <div class="ai-start-top">
        <div class="ai-spark">✨</div>
        <div>
          <div class="t">{{ __('Start a New Learning Conversation') }}</div>
          <div class="s">{{ __('Ask anything about') }}</div>
        </div>
      </div>
      <div class="ai-chips">
        <div class="ai-chip"><span class="e">📖</span>{{ __('Subjects') }}</div>
        <div class="ai-chip"><span class="e">📝</span>{{ __('Assignments') }}</div>
        <div class="ai-chip"><span class="e">❓</span>{{ __('Quizzes') }}</div>
        <div class="ai-chip"><span class="e">▶️</span>{{ __('Lessons') }}</div>
      </div>
      <form method="POST" action="{{ route('student.ai.start') }}">
        @csrf
        <button type="submit" class="ai-startbtn">＋ {{ __('Start Chat') }}</button>
      </form>
    </div>

    <div class="conv-card">
      <div class="conv-head">
        <h2>{{ __('Recent Conversations') }}</h2>
        <a href="{{ route('student.ai') }}">{{ __('View all') }} ›</a>
      </div>

      @if(isset($sessions) && $sessions->isNotEmpty())
        @php $iconCycle = ['i-rose','i-amber','i-violet','i-green','i-blue']; @endphp
        @foreach($sessions->take(6) as $idx => $s)
          <a class="conv-item {{ isset($current) && $current && $current->id === $s->id ? 'active' : '' }}" href="{{ route('student.ai.show', $s) }}">
            <div class="conv-ico {{ $iconCycle[$idx % count($iconCycle)] }}">{{ ['📐','▶️','🧪','📋','❓'][$idx % 5] }}</div>
            <div style="flex:1;min-width:0;">
              <div class="conv-title">{{ $s->title ?: __('New conversation') }}</div>
              <div class="conv-meta">{{ $s->messages_count ?? 0 }} {{ __('messages') }} · {{ optional($s->last_message_at ?? $s->updated_at)->diffForHumans() }}</div>
            </div>
            <span class="conv-dots" aria-hidden="true">⋮</span>
          </a>
        @endforeach
      @else
        <p style="font-size:13px;color:var(--text-3);padding:8px 4px;">{{ __('No chats yet — start one above.') }}</p>
      @endif

      @isset($tokens)
        <div class="token-bar">
          <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:800;color:var(--text-3);letter-spacing:.3px;margin-bottom:6px;">
            <span>⚡ {{ __('AI TOKENS TODAY') }}</span>
            <span style="color:{{ $tokens['remaining'] > 0 ? 'var(--success)' : 'var(--danger)' }};">{{ number_format($tokens['remaining']) }} {{ __('left') }}</span>
          </div>
          <div class="progress-wrap"><div class="progress-fill" style="width:{{ $tokens['percent'] }};{{ $tokens['remaining'] <= 0 ? 'background:var(--danger);' : '' }}"></div></div>
          <div style="font-size:11px;color:var(--text-3);margin-top:6px;">{{ number_format($tokens['used']) }} / {{ number_format($tokens['limit']) }} {{ __('used · resets tomorrow') }}</div>
        </div>
      @endisset
    </div>
  </div>

  {{-- ── Main chat ── --}}
  <div class="ai-main">
    @if(! isset($current) || ! $current)
      <div class="ai-empty">
        <div class="ic">🤖</div>
        <div style="font-family:'Poppins',sans-serif;font-size:20px;font-weight:800;margin-bottom:8px;">{{ __('Start a conversation') }}</div>
        <p style="font-size:14px;color:var(--text-2);max-width:430px;margin-bottom:18px;">{{ __('Stuck on a problem? Curious about a concept? Pick a starter or type your question.') }}</p>
        <form method="POST" action="{{ route('student.ai.start') }}" style="width:100%;max-width:500px;">
          @csrf
          <div style="display:flex;flex-wrap:wrap;justify-content:center;margin-bottom:14px;gap:7px;">
            @foreach([__('Explain photosynthesis'), __('Solve 2x + 5 = 15'), __('What is a polynomial?'), __("Newton's third law?")] as $sug)
              <button type="submit" name="body" value="{{ $sug }}" style="padding:8px 14px;border-radius:999px;background:var(--bg-2);font-size:12px;color:var(--text-2);cursor:pointer;border:1px solid var(--border-2);font-family:inherit;font-weight:600;">{{ $sug }}</button>
            @endforeach
          </div>
          <div class="composer-row">
            <input name="body" type="text" required placeholder="{{ __('Type your doubt here…') }}"/>
            <button class="send-btn" type="submit" title="{{ __('Send') }}">➤</button>
          </div>
        </form>
      </div>

    @else
      <div class="ai-main-head">
        <span class="ai-pill"><span class="b">🧠</span> {{ __('Bodhira.ai') }}</span>
        <div class="ai-mh-title">
          <div class="tt">{{ $current->title ?: __('New conversation') }}</div>
          <div class="mm">{{ isset($messages) ? $messages->count() : 0 }} {{ __('messages') }}</div>
        </div>
        <button type="button" class="ai-mh-dots" aria-label="{{ __('Options') }}">⋯</button>
      </div>

      <div class="ai-body">
        <div class="ai-thread" id="ai-thread">
          @forelse(isset($messages) ? $messages : [] as $m)
            <div class="ai-msg {{ $m->role === 'user' ? 'user' : 'assistant' }}">
              <div class="ai-av">{{ $m->role === 'user' ? $initial : '🤖' }}</div>
              <div style="min-width:0;max-width:{{ $m->role === 'user' ? '72%' : '82%' }};">
                @if($m->role === 'user')
                  <div class="bubble me">{{ $m->content }}<div class="ts">{{ $m->created_at->format('H:i') }} ✓✓</div></div>
                @else
                  <div class="bubble them">{!! nl2br(preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', e($m->content))) !!}<div class="ts" style="text-align:left;">{{ $m->created_at->format('H:i') }}</div></div>
                  <div class="ai-react"><button type="button" title="{{ __('Helpful') }}">👍</button><button type="button" title="{{ __('Not helpful') }}">👎</button></div>
                @endif
              </div>
            </div>
          @empty
            <div style="text-align:center;padding:40px 20px;color:var(--text-3);"><div style="font-size:40px;margin-bottom:10px;">💬</div><p>{{ __('Send your first message to start.') }}</p></div>
          @endforelse
        </div>

      </div>

      {{-- Composer --}}
      @if(isset($tokens) && $tokens['remaining'] <= 0)
        <div style="padding:16px 20px;border-top:1px solid var(--border-2);text-align:center;color:var(--danger);font-weight:700;font-size:13px;">⚡ {{ __('Daily AI token limit reached — resets tomorrow.') }}</div>
      @else
        <div class="composer">
          <form method="POST" action="{{ route('student.ai.reply', $current) }}" class="composer-row">
            @csrf
            <input name="body" type="text" required placeholder="{{ __('Type your doubt here…') }}" maxlength="4000" autocomplete="off"/>
            <button class="send-btn" type="submit" title="{{ __('Send') }}">➤</button>
          </form>
          <div class="composer-tools">
            <button type="button" title="{{ __('Attach file') }}">📎</button>
            <button type="button" title="{{ __('Photo') }}">📷</button>
            <button type="button" title="{{ __('Voice') }}">🎤</button>
          </div>
        </div>
      @endif
    @endif
  </div>

</div>

@push('scripts')
<script>
  var thread = document.getElementById('ai-thread');
  if (thread) thread.scrollTop = thread.scrollHeight;
</script>
@endpush
@endsection
