@php
  /** @var array $bc */
  $h    = $bc['headline'];
  $tm   = $h['tierMeta'];
  $stops = $tm['stops'];           // [light, mid, deep]
  $others = collect($bc['badges'])->reject(fn ($b) => $b['key'] === $h['key'])->values();
@endphp

<div id="badge-celebration" class="bc-overlay"
     data-xp="{{ $bc['xp'] }}"
     data-from="{{ $bc['progress']['from'] }}"
     data-to="{{ $bc['progress']['to'] }}"
     data-glow="{{ $tm['glow'] }}"
     style="--t1:{{ $stops[0] }};--t2:{{ $stops[1] }};--t3:{{ $stops[2] }};--glow:{{ $tm['glow'] }};">
  <canvas class="bc-confetti"></canvas>

  <div class="bc-stage" role="dialog" aria-label="Achievement unlocked">
    <div class="bc-eyebrow">✦ {{ __('Quiz Completed') }} ✦</div>

    <div class="bc-medal" id="bc-medal" title="{{ __('Click to view details') }}">
      <span class="bc-rays"></span>
      <span class="bc-ring"></span>
      <span class="bc-ring bc-ring2"></span>
      <span class="bc-disc">
        <span class="bc-icon">{{ $h['icon'] }}</span>
        <span class="bc-shine"></span>
      </span>
      <span class="bc-spark s1"></span><span class="bc-spark s2"></span>
      <span class="bc-spark s3"></span><span class="bc-spark s4"></span>
    </div>

    <div class="bc-tier">{{ strtoupper($tm['label']) }} {{ __('Badge') }}</div>
    <h1 class="bc-title">{{ $h['title'] }}</h1>
    <p class="bc-desc">{{ $h['desc'] }}</p>

    <div class="bc-stats">
      <div class="bc-xp">
        <span class="bc-xp-plus">+</span><span class="bc-xp-num" data-to="{{ $bc['xp'] }}">0</span>
        <span class="bc-xp-lbl">XP</span>
      </div>
      <div class="bc-score">🎯 {{ $bc['score_percent'] }}%</div>
    </div>

    <div class="bc-progress">
      <div class="bc-progress-head">
        <span>{{ __('Level') }} {{ $bc['progress']['level'] }}</span>
        <span class="bc-progress-pct">{{ $bc['progress']['to'] }}%</span>
      </div>
      <div class="bc-progress-track"><i class="bc-progress-fill"></i></div>
    </div>

    @if($others->isNotEmpty())
      <div class="bc-more">
        <span>{{ __('Also unlocked') }}</span>
        @foreach($others as $b)
          <span class="bc-more-chip" title="{{ $b['title'] }}">{{ $b['icon'] }} {{ $b['title'] }}</span>
        @endforeach
      </div>
    @endif

    <a class="bc-cta" href="{{ $bc['next_url'] ?? route('student.subjects') }}">{{ __('Continue Learning') }} →</a>
    <button type="button" class="bc-skip" id="bc-skip">{{ __('Stay on this page') }}</button>
  </div>
</div>

@push('head')
<style>
  .bc-overlay{
    position:fixed; inset:0; z-index:9000; display:flex; align-items:center; justify-content:center; padding:24px;
    background:
      radial-gradient(60% 50% at 50% 38%, color-mix(in srgb, var(--glow) 32%, transparent), transparent 70%),
      radial-gradient(120% 120% at 50% 50%, rgba(20,8,12,.86), rgba(8,4,7,.96));
    backdrop-filter:blur(16px) saturate(140%); -webkit-backdrop-filter:blur(16px) saturate(140%);
    opacity:0; animation:bcFade .45s ease forwards; overflow:hidden;
  }
  .bc-overlay.bc-closing{ animation:bcFadeOut .4s ease forwards; }
  @keyframes bcFade{ to{ opacity:1; } }
  @keyframes bcFadeOut{ to{ opacity:0; visibility:hidden; } }
  .bc-confetti{ position:absolute; inset:0; width:100%; height:100%; pointer-events:none; }

  .bc-stage{ position:relative; z-index:2; text-align:center; max-width:520px; width:100%; color:#fff; }
  .bc-eyebrow{
    font-size:13px; font-weight:800; letter-spacing:3px; color:var(--t2);
    text-transform:uppercase; opacity:0; transform:translateY(10px);
    animation:bcUp .6s .15s cubic-bezier(.22,1,.36,1) forwards;
    text-shadow:0 0 18px var(--glow);
  }

  /* ── Medal ── */
  .bc-medal{
    position:relative; width:210px; height:210px; margin:22px auto 6px;
    transform:scale(0) rotate(-30deg); transform-style:preserve-3d;
    animation:bcMedalIn 1s .2s cubic-bezier(.34,1.56,.64,1) forwards;
    cursor:pointer; will-change:transform;
  }
  @keyframes bcMedalIn{ to{ transform:scale(1) rotate(0); } }
  .bc-medal::after{ /* continuous float once revealed */
    content:""; position:absolute; inset:0;
  }
  .bc-medal.bc-float{ animation:bcFloat 4s 1.2s ease-in-out infinite; }
  @keyframes bcFloat{ 0%,100%{ transform:translateY(0) rotate(0); } 50%{ transform:translateY(-12px) rotate(1.5deg); } }

  .bc-rays{
    position:absolute; inset:-30%; border-radius:50%;
    background:conic-gradient(from 0deg, transparent 0 8deg, color-mix(in srgb,var(--t2) 70%, transparent) 9deg 11deg, transparent 12deg 30deg);
    -webkit-mask:radial-gradient(circle, #000 38%, transparent 62%); mask:radial-gradient(circle, #000 38%, transparent 62%);
    filter:blur(.5px); opacity:.0; animation:bcRays 14s linear infinite, bcRaysIn .8s .5s ease forwards;
  }
  @keyframes bcRays{ to{ transform:rotate(360deg); } }
  @keyframes bcRaysIn{ to{ opacity:.75; } }
  .bc-ring{
    position:absolute; inset:6%; border-radius:50%;
    box-shadow:0 0 0 2px color-mix(in srgb,var(--t1) 60%, transparent), 0 0 50px 6px var(--glow);
    animation:bcPulse 2.4s ease-in-out infinite;
  }
  .bc-ring2{ inset:-4%; box-shadow:0 0 0 1px color-mix(in srgb,var(--t2) 40%, transparent), 0 0 80px 10px var(--glow); animation-delay:.4s; opacity:.7; }
  @keyframes bcPulse{ 0%,100%{ transform:scale(1); opacity:.9; } 50%{ transform:scale(1.06); opacity:.55; } }

  .bc-disc{
    position:absolute; inset:14%; border-radius:50%; display:flex; align-items:center; justify-content:center; overflow:hidden;
    background:
      radial-gradient(60% 55% at 35% 28%, #fff 0%, var(--t1) 22%, var(--t2) 58%, var(--t3) 100%);
    box-shadow:
      inset 0 4px 10px rgba(255,255,255,.6), inset 0 -10px 22px rgba(0,0,0,.35),
      0 16px 40px rgba(0,0,0,.5), 0 0 0 6px color-mix(in srgb,var(--t2) 85%, #000 4%), 0 0 0 9px color-mix(in srgb,var(--t3) 70%, #000);
  }
  .bc-icon{ font-size:74px; line-height:1; filter:drop-shadow(0 6px 10px rgba(0,0,0,.4)); transform:translateZ(30px); }
  .bc-shine{
    position:absolute; top:-60%; left:-30%; width:60%; height:220%;
    background:linear-gradient(100deg, transparent, rgba(255,255,255,.65), transparent);
    transform:rotate(20deg); animation:bcShine 3.4s 1.3s ease-in-out infinite;
  }
  @keyframes bcShine{ 0%{ left:-40%; } 35%,100%{ left:130%; } }

  .bc-spark{ position:absolute; width:10px; height:10px; border-radius:50%; background:#fff; box-shadow:0 0 14px 3px var(--glow); opacity:0; }
  .bc-spark.s1{ top:6%; left:18%; animation:bcSpark 2.6s .9s ease-in-out infinite; }
  .bc-spark.s2{ top:20%; right:8%; animation:bcSpark 2.2s 1.3s ease-in-out infinite; }
  .bc-spark.s3{ bottom:14%; left:6%; animation:bcSpark 2.8s 1.6s ease-in-out infinite; }
  .bc-spark.s4{ bottom:8%; right:20%; animation:bcSpark 2.4s 2s ease-in-out infinite; }
  @keyframes bcSpark{ 0%,100%{ opacity:0; transform:scale(.4); } 50%{ opacity:1; transform:scale(1.1); } }

  .bc-tier{ font-size:12px; font-weight:800; letter-spacing:2px; color:var(--t2); margin-top:8px; opacity:0; animation:bcUp .6s .9s cubic-bezier(.22,1,.36,1) forwards; }
  .bc-title{ font-family:'Poppins',sans-serif; font-size:38px; font-weight:900; letter-spacing:-.02em; margin:4px 0 0; opacity:0; transform:translateY(14px) scale(.96); animation:bcTitleIn .7s 1s cubic-bezier(.22,1,.36,1) forwards; text-shadow:0 4px 24px rgba(0,0,0,.4); }
  @keyframes bcTitleIn{ to{ opacity:1; transform:none; } }
  .bc-desc{ font-size:14.5px; color:rgba(255,255,255,.78); margin:8px auto 0; max-width:380px; line-height:1.5; opacity:0; animation:bcUp .6s 1.15s cubic-bezier(.22,1,.36,1) forwards; }

  .bc-stats{ display:flex; align-items:center; justify-content:center; gap:14px; margin-top:18px; opacity:0; transform:translateY(12px); animation:bcUp .6s 1.3s cubic-bezier(.22,1,.36,1) forwards; }
  .bc-xp{ display:inline-flex; align-items:baseline; gap:3px; font-family:'Poppins',sans-serif; font-weight:900;
    background:linear-gradient(135deg,var(--t1),var(--t2)); color:#231405; padding:9px 18px; border-radius:999px;
    box-shadow:0 8px 22px var(--glow), inset 0 1px 0 rgba(255,255,255,.5); }
  .bc-xp-plus{ font-size:18px; } .bc-xp-num{ font-size:26px; letter-spacing:-.02em; } .bc-xp-lbl{ font-size:13px; margin-left:3px; }
  .bc-score{ font-size:14px; font-weight:800; color:#fff; background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.16); padding:10px 16px; border-radius:999px; }

  .bc-progress{ margin:18px auto 0; max-width:340px; opacity:0; transform:translateY(12px); animation:bcUp .6s 1.45s cubic-bezier(.22,1,.36,1) forwards; }
  .bc-progress-head{ display:flex; justify-content:space-between; font-size:12px; font-weight:700; color:rgba(255,255,255,.7); margin-bottom:7px; }
  .bc-progress-pct{ color:var(--t2); }
  .bc-progress-track{ height:10px; border-radius:999px; background:rgba(255,255,255,.12); overflow:hidden; box-shadow:inset 0 1px 3px rgba(0,0,0,.4); }
  .bc-progress-fill{ display:block; height:100%; width:0; border-radius:999px; background:linear-gradient(90deg,var(--t1),var(--t2)); box-shadow:0 0 14px var(--glow); transition:width 1.1s 1.6s cubic-bezier(.22,1,.36,1); }

  .bc-more{ display:flex; flex-wrap:wrap; align-items:center; justify-content:center; gap:8px; margin-top:18px; font-size:12px; color:rgba(255,255,255,.6); opacity:0; animation:bcUp .6s 1.6s ease forwards; }
  .bc-more span:first-child{ font-weight:800; letter-spacing:.5px; }
  .bc-more-chip{ background:rgba(255,255,255,.1); border:1px solid rgba(255,255,255,.16); color:#fff; padding:5px 11px; border-radius:999px; font-weight:700; }

  .bc-cta{ display:inline-flex; align-items:center; gap:8px; margin-top:24px; padding:15px 30px; border-radius:14px; font-size:15px; font-weight:800;
    color:#231405; background:linear-gradient(135deg,var(--t1),var(--t2)); text-decoration:none;
    box-shadow:0 12px 30px var(--glow), inset 0 1px 0 rgba(255,255,255,.5); opacity:0; transform:translateY(14px) scale(.96);
    animation:bcCtaIn .6s 1.75s cubic-bezier(.34,1.56,.64,1) forwards; transition:transform .15s, filter .15s; }
  @keyframes bcCtaIn{ to{ opacity:1; transform:none; } }
  .bc-cta:hover{ transform:translateY(-2px) scale(1.02); filter:brightness(1.05); }
  .bc-skip{ display:block; margin:14px auto 0; background:none; border:none; color:rgba(255,255,255,.55); font-size:13px; font-weight:600; cursor:pointer; font-family:inherit; opacity:0; animation:bcUp .6s 1.9s ease forwards; }
  .bc-skip:hover{ color:#fff; }

  /* expanded (click) detail state */
  .bc-medal.bc-expanded{ transform:scale(1.12); }
  .bc-medal.bc-expanded .bc-disc{ box-shadow:inset 0 4px 10px rgba(255,255,255,.6), inset 0 -10px 22px rgba(0,0,0,.35), 0 24px 60px rgba(0,0,0,.6), 0 0 0 6px color-mix(in srgb,var(--t2) 85%, #000 4%), 0 0 0 9px color-mix(in srgb,var(--t3) 70%, #000), 0 0 90px 18px var(--glow); }

  @keyframes bcUp{ to{ opacity:1; transform:none; } }

  @media (max-width:560px){
    .bc-medal{ width:160px; height:160px; } .bc-icon{ font-size:56px; }
    .bc-title{ font-size:28px; } .bc-stage{ max-width:92vw; }
  }
  @media (prefers-reduced-motion: reduce){
    .bc-overlay,.bc-medal,.bc-rays,.bc-ring,.bc-shine,.bc-spark,.bc-title,.bc-eyebrow,.bc-desc,.bc-stats,.bc-progress,.bc-more,.bc-cta,.bc-skip,.bc-tier{ animation-duration:.01ms !important; opacity:1 !important; transform:none !important; }
    .bc-progress-fill{ transition:none !important; }
  }
</style>
@endpush

@push('scripts')
<script src="{{ asset('assets/app-web/badge.js') }}" defer></script>
@endpush
