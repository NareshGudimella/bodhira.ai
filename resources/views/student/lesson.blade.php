@extends('layouts.student')
@section('title', $lesson->title)

@push('head')
<style>
  /* ── Video / PDF player ── */
  .player-wrap { position: relative; background: #0b0b10; border-radius: 18px; overflow: hidden; aspect-ratio: 16/9; box-shadow: var(--shadow-lg); }
  .player-wrap video { width: 100%; height: 100%; display: block; object-fit: contain; background: #000; }
  .player-wrap video:fullscreen, .player-wrap video:-webkit-full-screen { width: 100vw; height: 100vh; object-fit: contain; }
  .play-overlay { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; pointer-events: none; }
  .play-btn { width: 74px; height: 74px; border-radius: 50%; background: rgba(255,255,255,.16); backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; font-size: 30px; color: #fff; box-shadow: 0 0 30px rgba(196,149,96,.4); }
  .player-meta { position: absolute; left: 0; right: 0; bottom: 0; padding: 14px 18px; }
  .progress-wrap-dark { width: 100%; height: 4px; background: rgba(255,255,255,.2); border-radius: 999px; overflow: hidden; }
  .progress-fill-white { height: 100%; border-radius: 999px; background: var(--primary); }
  .player-time { display: flex; justify-content: space-between; color: #fff; font-size: 11px; margin-top: 8px; opacity: .85; }
  .pdf-frame-modern { width: 100%; height: 75vh; min-height: 480px; border: 1px solid var(--border-2); border-radius: 18px; background: #1a1a1a; }
  /* Floating Ask AI */
  .ask-ai-fab { position: absolute; top: 14px; right: 14px; z-index: 5; display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: var(--brand); border: none; padding: 10px 16px; border-radius: 999px; font-size: 13px; font-weight: 800; cursor: pointer; box-shadow: 0 8px 24px rgba(0,0,0,.45), inset 0 1px 0 rgba(255,255,255,.18); transition: transform .15s; font-family: inherit; }
  .ask-ai-fab:hover { transform: translateY(-1px); }
  .ask-ai-fab .pulse { width: 8px; height: 8px; border-radius: 50%; background: var(--brand); display: inline-block; position: relative; }
  .ask-ai-fab .pulse::after { content: ""; position: absolute; inset: -4px; border-radius: 50%; border: 2px solid var(--brand); animation: ai-pulse 1.6s ease-out infinite; }
  @keyframes ai-pulse { 0% { opacity:1; transform:scale(.8);} 100% { opacity:0; transform:scale(1.8);} }
  /* Playlist sidebar */
  .playlist-item { display: flex; align-items: center; gap: 11px; padding: 10px 12px; border-radius: 13px; margin-bottom: 8px; border: 1px solid var(--border-2); background: var(--card); box-shadow: none; text-decoration: none; color: var(--text); transition: .15s; }
  .playlist-item:hover { border-color: var(--primary); }
  .playlist-item.now { border-color: var(--primary); background: var(--primary-light); }
  .playlist-item.done { background: var(--success-light); border-color: #BBF7D0; }
  .playlist-item.locked { opacity: .6; pointer-events: none; }
  .pl-ico { width: 40px; height: 40px; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
  .pl-t { font-size: 13px; font-weight: 700; }
  .pl-m { font-size: 11px; color: var(--text-3); margin-top: 2px; }
  /* Banner */
  .banner { display: flex; align-items: center; gap: 18px; padding: 20px 24px; border-radius: 18px; background: linear-gradient(135deg, #FFF8ED, var(--primary-light)); border: 1px solid var(--border); margin-top: 18px; }
  .banner .be { font-size: 40px; }
  .banner .bt { font-size: 16px; font-weight: 800; }
  .banner .bs { font-size: 13px; color: var(--text-2); margin-top: 3px; }
  .btn-primary { background: linear-gradient(135deg, #D8A86C, var(--primary)); color: var(--brand); box-shadow: 0 6px 16px rgba(196,149,96,.4); }
  /* Notes modal */
  .notes-modal-overlay { position: fixed; inset: 0; z-index: 100; display: none; align-items: center; justify-content: center; padding: 24px; background: rgba(26,10,12,.55); backdrop-filter: blur(3px); }
  .notes-modal-overlay.open { display: flex; }
  .notes-modal { background: var(--card); border-radius: 18px; width: 100%; max-width: 640px; max-height: 85vh; display: flex; flex-direction: column; box-shadow: var(--shadow-lg); overflow: hidden; }
  .notes-modal-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 18px 22px; border-bottom: 1px solid var(--border-2); }
  .notes-modal-head .ttl { font-size: 16px; font-weight: 800; }
  .notes-modal-close { border: none; background: var(--bg-2); width: 34px; height: 34px; border-radius: 10px; font-size: 15px; cursor: pointer; color: var(--text-2); }
  .notes-modal-body { padding: 22px; overflow-y: auto; font-size: 15px; line-height: 1.8; color: var(--text); }
  @media (max-width: 1100px) { .grid-2-3 { grid-template-columns: 1fr !important; } }

  /* ── Premium entrance + motion ── */
  .player-wrap, .pdf-frame-modern { animation: pmScaleIn .55s cubic-bezier(.22,1,.36,1) both; }
  .grid-2-3 > div > .card { animation: pmFadeUp .6s cubic-bezier(.22,1,.36,1) both; }
  .grid-2-3 > div:first-child > .card { animation-delay: .12s; }
  .grid-2-3 > div:last-child > .card { animation-delay: .2s; }
  .banner { animation: pmFadeUp .6s .26s cubic-bezier(.22,1,.36,1) both; }

  /* play overlay gently breathes; ask-AI already pulses */
  .play-btn { animation: pmFloat 3.6s ease-in-out infinite; }

  /* playlist rows cascade in + slide on hover */
  .playlist-item { animation: pmFadeUp .5s cubic-bezier(.22,1,.36,1) both; transition: transform .18s var(--ease-out), border-color .18s, box-shadow .18s; }
  .playlist-item:hover { transform: translateX(4px); }
  .playlist-item:nth-child(2){ animation-delay:.30s } .playlist-item:nth-child(3){ animation-delay:.36s }
  .playlist-item:nth-child(4){ animation-delay:.42s } .playlist-item:nth-child(5){ animation-delay:.48s }
  .playlist-item:nth-child(6){ animation-delay:.54s } .playlist-item:nth-child(7){ animation-delay:.60s }
  .playlist-item:nth-child(n+8){ animation-delay:.66s }

  /* "Now playing" — glowing pulse + animated equalizer chip */
  .playlist-item.now { position: relative; animation: pmFadeUp .5s cubic-bezier(.22,1,.36,1) both, nowGlow 2.2s ease-in-out 1s infinite; }
  @keyframes nowGlow { 0%,100%{ box-shadow: 0 0 0 1px var(--primary), 0 0 10px rgba(196,149,96,.18); } 50%{ box-shadow: 0 0 0 1px var(--primary), 0 0 22px rgba(196,149,96,.42); } }
  .playlist-item.now .pl-ico { position: relative; }
  .playlist-item.now .pl-ico .eq { position: absolute; inset: 0; display: flex; align-items: flex-end; justify-content: center; gap: 2px; padding: 11px 0; background: inherit; border-radius: 11px; }
  .playlist-item.now .pl-ico .eq i { width: 3px; background: var(--primary-dark); border-radius: 2px; animation: eqBar .85s ease-in-out infinite alternate; }
  .playlist-item.now .pl-ico .eq i:nth-child(1){ height: 40%; animation-delay: 0s; }
  .playlist-item.now .pl-ico .eq i:nth-child(2){ height: 80%; animation-delay: .15s; }
  .playlist-item.now .pl-ico .eq i:nth-child(3){ height: 55%; animation-delay: .3s; }
  .playlist-item.now .pl-ico .eq i:nth-child(4){ height: 70%; animation-delay: .45s; }
  @keyframes eqBar { from { transform: scaleY(.4); } to { transform: scaleY(1); } }

  /* mark-complete + ghost buttons get a soft lift */
  #mark-complete { transition: transform .15s var(--ease-out), filter .15s; }
  #mark-complete:not(:disabled):hover { transform: translateY(-1px); filter: brightness(1.05); }

  @media (prefers-reduced-motion: reduce) {
    .player-wrap,.pdf-frame-modern,.card,.banner,.playlist-item,.play-btn { animation: none !important; }
    .playlist-item.now .pl-ico::after { animation: none !important; }
  }
</style>
@endpush

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('student.subjects') }}">{{ __('Subjects') }}</a>
  <span class="sep">/</span>
  <a href="{{ route('student.subject', $lesson->chapter->subject) }}">{{ $lesson->chapter->subject->name }}</a>
  <span class="sep">/</span>
  <a href="{{ route('student.chapter', $lesson->chapter) }}">{{ $lesson->chapter->title }}</a>
  <span class="sep">/</span>
  <span>{{ $lesson->title }}</span>
</div>

<div class="grid grid-2-3" style="display:grid;grid-template-columns:1.6fr 1fr;gap:20px;margin-top:12px;">

  {{-- ── Left: player + lesson info ── --}}
  <div>

    {{-- Video player --}}
    @if($lesson->type === 'video' && $lesson->content_url)
      <div class="player-wrap">
        <form method="POST" action="{{ route('student.ai.start') }}" style="margin:0;">
          @csrf
          <input type="hidden" name="body" value="I'm watching '{{ $lesson->title }}' from {{ $lesson->chapter->subject->name }} → {{ $lesson->chapter->title }}. Can you explain the key concepts?"/>
          <button type="submit" class="ask-ai-fab">
            <span class="pulse"></span> 🤖 {{ __('Ask AI') }}
          </button>
        </form>
        <video id="lesson-video" controls playsinline controlsList="nodownload" preload="metadata" poster="{{ $lesson->thumbnail }}">
          <source src="{{ $lesson->content_url }}" type="video/mp4"/>
        </video>
      </div>

    {{-- PDF --}}
    @elseif($lesson->type === 'pdf' && $lesson->content_url)
      <div style="position:relative;">
        <form method="POST" action="{{ route('student.ai.start') }}" style="position:absolute;top:14px;right:14px;z-index:5;margin:0;">
          @csrf
          <input type="hidden" name="body" value="I'm reading '{{ $lesson->title }}'. Can you help me understand it?"/>
          <button type="submit" class="ask-ai-fab">
            <span class="pulse"></span> 🤖 {{ __('Ask AI') }}
          </button>
        </form>
        <iframe class="pdf-frame-modern" src="{{ $lesson->content_url }}" title="{{ $lesson->title }}"></iframe>
      </div>

    {{-- Text content --}}
    @elseif($lesson->content_body)
      <div class="card" style="position:relative;">
        <form method="POST" action="{{ route('student.ai.start') }}" style="position:absolute;top:14px;right:14px;z-index:5;margin:0;">
          @csrf
          <input type="hidden" name="body" value="I'm reading '{{ $lesson->title }}'. Can you explain it more clearly?"/>
          <button type="submit" class="ask-ai-fab">
            <span class="pulse"></span> 🤖 {{ __('Ask AI') }}
          </button>
        </form>
        <div style="font-size:15px;line-height:1.7;padding-right:140px;">{!! nl2br(e($lesson->content_body)) !!}</div>
      </div>
    @else
      <div class="card"><p style="color:var(--text-2);">{{ __('No content available for this lesson yet.') }}</p></div>
    @endif

    {{-- Lesson info card --}}
    <div class="card" style="margin-top:18px;">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:14px;flex-wrap:wrap;">
        <div>
          <div style="font-family:'Poppins',sans-serif;font-size:20px;font-weight:800;">{{ $lesson->title }}</div>
          <div class="sub" style="margin-top:4px;">{{ $lesson->chapter->title }} · {{ __('Lesson') }} {{ $lesson->sort_order }} {{ __('of') }} {{ $chapter_total }}</div>
        </div>
        <span class="pill pill-violet">{{ $progress['progress_percent'] }}% {{ __('watched') }}</span>
      </div>
      @if($lesson->content_body && $lesson->type === 'video')
        <p style="margin-top:14px;color:var(--text-2);line-height:1.6;font-size:14px;">{{ \Illuminate\Support\Str::limit(trim($lesson->content_body), 200) }}</p>
      @elseif($lesson->description)
        <p style="margin-top:14px;color:var(--text-2);line-height:1.6;font-size:14px;">{{ \Illuminate\Support\Str::limit(trim($lesson->description), 200) }}</p>
      @endif
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;">
        @if($lesson->content_body)
          <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('notes-modal').classList.add('open')">📄 {{ __('Notes') }}</button>
        @endif
        <form method="POST" action="{{ route('student.ai.start') }}" style="margin:0;">
          @csrf
          <input type="hidden" name="body" value="I have a doubt about '{{ $lesson->title }}'. Can you help?"/>
          <button type="submit" class="btn btn-ghost btn-sm">🤖 {{ __('Ask AI') }}</button>
        </form>
      </div>
      <div class="progress-wrap" style="margin-top:14px;">
        <div class="progress-fill {{ $progress['status'] === 'completed' ? '' : 'pf-violet' }}" id="progress-bar" style="width:{{ $progress['progress_percent'] }}%;{{ $progress['status'] === 'completed' ? 'background:var(--success);' : '' }}"></div>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;font-size:12px;color:var(--text-3);">
        <span id="progress-label">{{ $progress['progress_percent'] }}% {{ __('complete') }}</span>
        <button id="mark-complete" class="btn btn-primary btn-sm" {{ $progress['status'] === 'completed' ? 'disabled' : '' }}>
          {{ $progress['status'] === 'completed' ? '✅ '.__('Completed') : __('Mark Complete') }}
        </button>
      </div>
    </div>

    {{-- Chapter quiz unlock banner --}}
    @if($quiz)
      @php
        $lessonDone = $progress['status'] === 'completed';
        $score = $attempt && $attempt->total_marks > 0 ? (int) round($attempt->score / $attempt->total_marks * 100) : 0;
        $passed = $attempt && $attempt->score >= $quiz->pass_marks;
      @endphp
      <div class="banner">
        <span class="be">✏️</span>
        <div style="flex:1;">
          <div class="bt">{{ $attempt ? __('Chapter quiz completed') : __('Chapter quiz unlocked') }}</div>
          <div class="bs">
            @if($attempt)
              {{ __('You scored') }} {{ $attempt->score }}/{{ $attempt->total_marks }} ({{ $score }}%) · {{ $passed ? __('Passed') : __('Keep practising') }}
            @else
              {{ $lessonDone ? __('Finish watching to attempt the Chapter quiz and earn +10 XP.') : __('Complete this lesson to unlock the quiz.') }}
            @endif
          </div>
        </div>
        @if($attempt)
          <a class="btn btn-primary" href="{{ route('student.quiz.result', $attempt) }}">{{ __('View Result') }} →</a>
        @else
          <a id="take-quiz-btn" class="btn btn-primary" href="{{ route('student.quiz', $quiz) }}"
             style="{{ $lessonDone ? '' : 'pointer-events:none;opacity:.5;' }}" @unless($lessonDone) aria-disabled="true" @endunless>
            {{ $lessonDone ? '✏️ '.__('Take Quiz').' →' : '🔒 '.__('Take Quiz') }}
          </a>
        @endif
      </div>
    @endif

  </div>

  {{-- ── Right: chapter playlist ── --}}
  <div class="card">
    <div class="section-head" style="margin-bottom:12px;">
      <h2 style="font-size:15px;">{{ __('Chapter Playlist') }}</h2>
      <span class="see-all">{{ $siblings->count() }} {{ __('lessons') }}</span>
    </div>
    @foreach($siblings as $s)
      @php
        $isNow  = $s->id === $lesson->id;
        $isDone = in_array($s->id, $completed_ids ?? []);
        $isLocked = !$isNow && !$isDone && $s->sort_order > $lesson->sort_order;
        $dur = $s->duration_sec ? floor($s->duration_sec / 60).':'.str_pad($s->duration_sec % 60, 2, '0', STR_PAD_LEFT) : '--:--';
      @endphp
      <a class="playlist-item {{ $isNow ? 'now' : ($isDone ? 'done' : ($isLocked ? 'locked' : '')) }}"
         href="{{ $isLocked ? '#' : route('student.lesson', $s->id) }}">
        <div class="pl-ico {{ $isNow ? 'i-violet' : ($isDone ? 'i-green' : 'i-gold') }}">
          @if($isNow)<span class="eq"><i></i><i></i><i></i><i></i></span>@else{{ $isDone ? '✓' : ($isLocked ? '🔒' : '▶') }}@endif
        </div>
        <div style="flex:1;min-width:0;">
          <div class="pl-t">{{ $s->title }}</div>
          <div class="pl-m">{{ $isNow ? __('Now playing') : ($isDone ? __('Completed') : ($isLocked ? __('Locked') : '')) }} · {{ $dur }}</div>
        </div>
      </a>
    @endforeach
  </div>

</div>

{{-- Full notes modal --}}
@if($lesson->content_body)
  <div class="notes-modal-overlay" id="notes-modal" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="notes-modal">
      <div class="notes-modal-head">
        <div class="ttl">📝 {{ $lesson->title }} — {{ __('Notes') }}</div>
        <button type="button" class="notes-modal-close" onclick="document.getElementById('notes-modal').classList.remove('open')" aria-label="Close">✕</button>
      </div>
      <div class="notes-modal-body">{!! nl2br(e(trim($lesson->content_body))) !!}</div>
    </div>
  </div>
@endif

@push('scripts')
<script>
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') document.getElementById('notes-modal')?.classList.remove('open');
});

(function () {
  const token = document.querySelector('meta[name="csrf-token"]').content;
  const lessonId = {{ $lesson->id }};
  const video = document.getElementById('lesson-video');
  const mark  = document.getElementById('mark-complete');
  const label = document.getElementById('progress-label');
  const bar   = document.getElementById('progress-bar');

  function unlockQuiz() {
    const btn  = document.getElementById('take-quiz-btn');
    const hint = document.getElementById('quiz-cta-hint');
    if (btn) { btn.style.pointerEvents = ''; btn.style.opacity = ''; btn.removeAttribute('aria-disabled'); }
    if (hint) hint.textContent = @json(__('Lesson complete — take the quiz.'));
  }

  function send(payload) {
    return fetch('{{ url('/api/v1/student/lessons') }}/' + lessonId + '/progress', {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token },
      credentials: 'same-origin',
      body: JSON.stringify(payload),
    }).then(r => r.ok ? r.json() : Promise.reject(r));
  }

  if (video) {
    let lastTick = 0;
    video.addEventListener('timeupdate', () => {
      const now = Date.now();
      if (now - lastTick < 5000) return;
      lastTick = now;
      send({ watched_seconds: Math.floor(video.currentTime) }).then(res => {
        if (!res?.data) return;
        const pct = res.data.progress_percent;
        if (label) label.textContent = pct + '% {{ __("complete") }}';
        if (bar)   bar.style.width   = pct + '%';
        if (res.data.status === 'completed') {
          if (mark) { mark.disabled = true; mark.textContent = '✅ {{ __("Completed") }}'; }
          if (bar)  { bar.style.background = 'var(--success)'; }
          unlockQuiz();
        }
      }).catch(() => {});
    });
    video.addEventListener('error', () => {
      const wrap = video.parentElement;
      if (wrap.querySelector('.video-err')) return;
      const div = document.createElement('div');
      div.className = 'video-err';
      div.style.cssText = 'position:absolute;inset:0;display:grid;place-items:center;background:rgba(0,0,0,.88);color:#fff;text-align:center;padding:24px;';
      const src = video.querySelector('source')?.src || '';
      div.innerHTML = '<div><div style="font-size:48px;">⚠️</div><div style="margin-top:8px;font-weight:800;font-size:16px;">Video unavailable</div><div style="font-size:12px;opacity:.7;margin-top:6px;"><a style="color:#FBBF24;word-break:break-all;" href="' + src + '" target="_blank" rel="noopener">' + src + '</a></div></div>';
      wrap.appendChild(div);
    });
  }

  if (mark) {
    mark.addEventListener('click', () => {
      mark.disabled = true;
      const watched = video ? Math.floor(video.currentTime || video.duration || 0) : {{ $lesson->duration_sec }};
      send({ watched_seconds: watched, completed: true }).then(res => {
        if (!res?.data) return;
        if (label) label.textContent = '100% {{ __("complete") }}';
        if (bar)   { bar.style.width = '100%'; bar.style.background = 'var(--success)'; }
        mark.textContent = '✅ {{ __("Completed") }}';
        unlockQuiz();
      });
    });
  }
})();
</script>
@endpush
@endsection
