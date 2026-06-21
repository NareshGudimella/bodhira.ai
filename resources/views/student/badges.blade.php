@extends('layouts.student')
@section('title', __('My Badges'))

@php $pct = $total > 0 ? (int) round($earnedCount / $total * 100) : 0; @endphp

@push('head')
<style>
  .bg-filter { display:inline-flex; background:var(--bg-2); border-radius:13px; padding:5px; gap:3px; }
  .bg-filter button { border:none; background:transparent; padding:9px 18px; border-radius:9px; font-size:13px; font-weight:700;
    color:var(--text-2); font-family:inherit; cursor:pointer; transition:.18s; }
  .bg-filter button.active { background:#fff; color:var(--text); box-shadow:var(--shadow-sm); }

  .bg-grid { display:flex; flex-wrap:wrap; gap:16px; justify-content:center; }
  .bg-card { flex:1 1 165px; max-width:225px; position:relative; display:flex; flex-direction:column; align-items:center; text-align:center; padding:24px 16px; border-radius:20px;
    border:1px solid var(--border-2); background:var(--card); box-shadow:var(--shadow-sm), inset 0 1px 0 rgba(255,255,255,.5);
    transition:transform .26s cubic-bezier(.22,1,.36,1), box-shadow .26s, border-color .26s; overflow:hidden;
    animation:pmPop .5s var(--ease-spring) both; }
  .bg-grid > .bg-card:nth-child(2){animation-delay:.04s} .bg-grid > .bg-card:nth-child(3){animation-delay:.08s}
  .bg-grid > .bg-card:nth-child(4){animation-delay:.12s} .bg-grid > .bg-card:nth-child(5){animation-delay:.16s}
  .bg-grid > .bg-card:nth-child(6){animation-delay:.20s} .bg-grid > .bg-card:nth-child(n+7){animation-delay:.24s}
  .bg-card.is-earned { background:linear-gradient(180deg, color-mix(in srgb,var(--t1) 16%, var(--card)), var(--card)); }
  .bg-card.is-earned:hover, .bg-card.is-earned:focus { transform:translateY(-6px) rotate(-1deg); box-shadow:0 20px 40px rgba(42,14,19,.18), 0 0 36px var(--glow); border-color:var(--t2); outline:none; }
  .bg-card.is-locked { opacity:.72; }
  .bg-card.is-locked:hover { opacity:.92; transform:translateY(-3px); box-shadow:var(--shadow-md); }

  .bg-medal { position:relative; overflow:hidden; width:84px; height:84px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:40px; margin-bottom:14px; }
  .is-earned .bg-medal {
    background:radial-gradient(60% 55% at 35% 28%, #fff, var(--t1) 26%, var(--t2) 62%, var(--t3) 100%);
    box-shadow: inset 0 3px 8px rgba(255,255,255,.6), inset 0 -7px 16px rgba(0,0,0,.28), 0 10px 24px rgba(0,0,0,.18),
      0 0 0 4px color-mix(in srgb,var(--t2) 80%, #000 4%), 0 0 0 6px color-mix(in srgb,var(--t3) 60%, #000);
    animation:bgFloat 4.2s ease-in-out infinite; }
  .bg-card:nth-child(odd) .bg-medal { animation-delay:.5s; }
  @keyframes bgFloat { 0%,100%{ transform:translateY(0); } 50%{ transform:translateY(-6px); } }
  .is-earned .bg-medal::after { content:""; position:absolute; top:-30%; left:-60%; width:45%; height:160%; pointer-events:none; z-index:2;
    background:linear-gradient(100deg,transparent,rgba(255,255,255,.75),transparent); transform:rotate(18deg); animation:bgMedalShine 3.8s ease-in-out infinite; }
  @keyframes bgMedalShine { 0%{ left:-60%; } 45%,100%{ left:155%; } }
  .is-earned .bg-medal span { position:relative; z-index:1; filter:drop-shadow(0 3px 5px rgba(0,0,0,.35)); transition:transform .25s cubic-bezier(.34,1.56,.64,1); }
  .is-earned:hover .bg-medal span { transform:scale(1.16) rotate(7deg); }
  .is-locked .bg-medal { background:radial-gradient(60% 55% at 35% 28%, #e9e2d6, #cfc6b6 60%, #b6ad9c 100%); box-shadow: inset 0 3px 8px rgba(255,255,255,.5), inset 0 -7px 16px rgba(0,0,0,.18), 0 6px 16px rgba(0,0,0,.12); }
  .is-locked .bg-medal span { filter:grayscale(1) opacity(.55); }
  .bg-lock { position:absolute; right:-4px; bottom:-4px; width:30px; height:30px; border-radius:50%; background:var(--card); border:1px solid var(--border-2);
    display:flex; align-items:center; justify-content:center; font-size:14px; box-shadow:var(--shadow-sm); }

  .bg-title { font-size:14.5px; font-weight:800; }
  .bg-tier { font-size:11px; font-weight:800; letter-spacing:.4px; text-transform:uppercase; margin-top:3px; }
  .is-earned .bg-tier { color:var(--t3); }
  .is-locked .bg-tier { color:var(--text-3); }
  .bg-desc { font-size:12px; color:var(--text-2); margin-top:7px; line-height:1.45; }
  .bg-date { font-size:11px; margin-top:9px; font-weight:700; }
  .is-earned .bg-date { color:var(--success); }
  .is-locked .bg-date { color:var(--text-3); }
  .bg-shine { position:absolute; top:-60%; left:-30%; width:50%; height:200%; background:linear-gradient(100deg, transparent, rgba(255,255,255,.5), transparent); transform:rotate(18deg); pointer-events:none; }
  .is-earned:hover .bg-shine { animation:bgShine .9s ease; }
  @keyframes bgShine { 0%{ left:-40%; } 100%{ left:130%; } }
</style>
@endpush

@section('content')
<div class="sx-hero">
  <div class="hl">
    <div class="hicon">🏅</div>
    <div>
      <div class="eyebrow">{{ __('Your Achievements') }}</div>
      <div class="h1">{{ __('My Badges') }}</div>
      <div class="hchips">
        <span class="hchip">🏆 {{ $earnedCount }}/{{ $total }} {{ __('earned') }}</span>
        <span class="hchip">⭐ {{ number_format($totalXp) }} {{ __('badge XP') }}</span>
        <span class="hchip">📈 {{ $pct }}% {{ __('complete') }}</span>
      </div>
      <div class="hbar"><i style="width:{{ $pct }}%"></i></div>
    </div>
  </div>
  <div class="art"><span class="a1">🥉</span><span class="a2">🏆</span><span class="a3">🥇</span></div>
</div>

<div class="sx-stats">
  <div class="sx-stat"><div class="ic" style="background:#FBF1E2;color:#A87840;">🏅</div><div><div class="v">{{ $earnedCount }}</div><div class="l">{{ __('Earned') }}</div></div></div>
  <div class="sx-stat"><div class="ic" style="background:#EEF2F6;color:#64748B;">🔒</div><div><div class="v">{{ $total - $earnedCount }}</div><div class="l">{{ __('Locked') }}</div></div></div>
  <div class="sx-stat"><div class="ic" style="background:#FEF3C7;color:#B45309;">⭐</div><div><div class="v">{{ number_format($totalXp) }}</div><div class="l">{{ __('Badge XP') }}</div></div></div>
  <div class="sx-stat"><div class="ic" style="background:#DCFCE7;color:#15803D;">📈</div><div><div class="v">{{ $pct }}%</div><div class="l">{{ __('Collection') }}</div></div></div>
</div>

<div class="sx-sec">
  <h2>{{ __('Badge Collection') }}</h2>
  <div class="bg-filter" id="bg-filter">
    <button class="active" data-filter="all">{{ __('All') }}</button>
    <button data-filter="earned">{{ __('Earned') }}</button>
    <button data-filter="locked">{{ __('Locked') }}</button>
  </div>
</div>

<div class="bg-grid" id="bg-grid">
  @foreach($badges as $b)
    @php [$s1,$s2,$s3] = $b['tierMeta']['stops']; @endphp
    <div class="bg-card {{ $b['earned'] ? 'is-earned' : 'is-locked' }}" data-state="{{ $b['earned'] ? 'earned' : 'locked' }}"
         style="--t1:{{ $s1 }};--t2:{{ $s2 }};--t3:{{ $s3 }};--glow:{{ $b['tierMeta']['glow'] }};" tabindex="0"
         title="{{ $b['earned'] ? $b['desc'] : __('Locked — keep learning to unlock!') }}">
      <span class="bg-shine"></span>
      <div class="bg-medal">
        <span>{{ $b['icon'] }}</span>
        @unless($b['earned'])<span class="bg-lock">🔒</span>@endunless
      </div>
      <div class="bg-title">{{ $b['title'] }}</div>
      <div class="bg-tier">{{ $b['tierMeta']['label'] }} · +{{ $b['xp'] }} XP</div>
      <div class="bg-desc">{{ $b['desc'] }}</div>
      <div class="bg-date">{{ $b['earned'] ? '✓ '.__('Earned').' '.$b['earned_at']?->diffForHumans() : __('Locked') }}</div>
    </div>
  @endforeach
</div>

@if($earnedCount === 0)
  <div class="sx-empty" style="margin-top:18px;">
    <div class="e">🏆</div>
    <div class="t">{{ __('No badges yet — your trophy case awaits!') }}</div>
    <div class="s">{{ __('Pass quizzes and complete lessons to start collecting badges.') }}</div>
  </div>
@endif
@endsection

@push('scripts')
<script>
document.querySelectorAll('#bg-filter button').forEach(function (btn) {
  btn.addEventListener('click', function () {
    document.querySelectorAll('#bg-filter button').forEach(function (b) { b.classList.remove('active'); });
    btn.classList.add('active');
    var f = btn.dataset.filter;
    document.querySelectorAll('#bg-grid .bg-card').forEach(function (c) {
      c.style.display = (f === 'all' || c.dataset.state === f) ? '' : 'none';
    });
  });
});
</script>
@endpush
