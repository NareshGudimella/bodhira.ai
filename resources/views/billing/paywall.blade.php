<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Choose a plan · Bodhira.ai</title>
<link rel="icon" href="{{ asset_v('assets/img/favicon.png') }}"/>
<link rel="stylesheet" href="{{ asset('assets/app-web/styles.css') }}"/>
<style>
  body { background: linear-gradient(135deg, #1A0A0C, #2A0E13 50%, #3D1520); min-height: 100vh; padding: 32px 24px; color: #fff; }
  .wall { max-width: 980px; margin: 0 auto; }
  .pricing-card {
    background: var(--card); color: var(--text);
    border-radius: 22px; padding: 32px;
    display: flex; flex-direction: column; gap: 14px;
    border: 1px solid var(--border-2);
    transition: transform .2s, box-shadow .2s;
  }
  .pricing-card.featured {
    border: 2px solid var(--primary);
    box-shadow: 0 30px 60px rgba(196,149,96,.35);
    transform: translateY(-4px);
  }
  .pricing-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
  .price-row { display: flex; align-items: baseline; gap: 6px; margin: 8px 0; }
  .price-row .amt { font-family: 'Poppins', sans-serif; font-size: 44px; font-weight: 900; letter-spacing: -.03em; }
  .price-row .per { font-size: 13px; color: var(--text-3); font-weight: 600; }
  .feature { display: flex; align-items: center; gap: 10px; font-size: 14px; color: var(--text-2); }
  .feature::before { content: "✓"; color: var(--success); font-weight: 800; }
  .cycle-tabs { display: inline-flex; background: rgba(255,255,255,.08); padding: 4px; border-radius: 999px; margin-bottom: 24px; }
  .cycle-tabs label { padding: 8px 18px; border-radius: 999px; cursor: pointer; font-weight: 700; font-size: 13px; }
  .cycle-tabs input { display: none; }
  .cycle-tabs input:checked + span { background: var(--primary); color: var(--brand); }
  .ribbon { display: inline-block; background: var(--primary); color: var(--brand); padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 800; letter-spacing: 1px; }
</style>
</head>
<body>
<div class="wall">

  <div style="text-align:center;margin-bottom:36px;">
    @if($sub && $sub->status === 'trialing' && ! $sub->isInTrial())
      <div style="background:rgba(255,255,255,.08);display:inline-block;padding:8px 18px;border-radius:999px;font-size:12px;font-weight:700;letter-spacing:1px;margin-bottom:14px;color:#FCA5A5;">⏰ TRIAL ENDED</div>
    @elseif($sub && $sub->isInTrial())
      <div style="background:rgba(196,149,96,.18);display:inline-block;padding:8px 18px;border-radius:999px;font-size:12px;font-weight:700;letter-spacing:1px;margin-bottom:14px;color:var(--primary);">{{ $sub->daysRemaining() }} TRIAL DAYS LEFT</div>
    @endif
    <h1 style="font-family:Poppins,sans-serif;font-size:40px;font-weight:900;letter-spacing:-.03em;">Pick a plan to keep learning</h1>
    <p style="opacity:.7;margin-top:8px;max-width:540px;margin-left:auto;margin-right:auto;">Cancel any time. Annual saves you 2 months.</p>
  </div>

  <div class="cycle-tabs" style="display:flex;margin:0 auto 28px;justify-content:center;">
    <label><input type="radio" name="_cycle" value="monthly" checked onchange="toggleCycle('monthly')"/><span>Monthly</span></label>
    <label><input type="radio" name="_cycle" value="yearly" onchange="toggleCycle('yearly')"/><span>Yearly · save 16%</span></label>
  </div>

  <div class="grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;">
    @foreach($plans as $key => $plan)
      @php $featured = $key === 'individual_premium'; @endphp
      <div class="pricing-card {{ $featured ? 'featured' : '' }}">
        @if($featured) <span class="ribbon">MOST POPULAR</span> @endif
        <div style="font-size:13px;font-weight:700;letter-spacing:1px;color:var(--text-3);">{{ strtoupper($plan['tagline']) }}</div>
        <div style="font-family:Poppins,sans-serif;font-size:20px;font-weight:800;">{{ $plan['name'] }}</div>
        <div class="price-row">
          <span class="amt">₹<span class="price-amt" data-monthly="{{ $plan['monthly'] }}" data-yearly="{{ $plan['yearly'] }}">{{ $plan['monthly'] }}</span></span>
          <span class="per">/ <span class="per-label">month</span></span>
        </div>
        <div style="margin-top:8px;display:flex;flex-direction:column;gap:8px;">
          @foreach($plan['features'] as $feat)
            <div class="feature">{{ $feat }}</div>
          @endforeach
        </div>
        <form method="POST" action="{{ route('paywall.checkout') }}" style="margin-top:auto;">
          @csrf
          <input type="hidden" name="plan" value="{{ $key }}"/>
          <input type="hidden" name="cycle" class="cycle-input" value="monthly"/>
          <button class="btn {{ $featured ? 'btn-primary' : 'btn-outline' }} btn-block" type="submit">Choose {{ $plan['name'] }} →</button>
        </form>
      </div>
    @endforeach
  </div>

  <div style="text-align:center;margin-top:36px;font-size:13px;opacity:.55;">
    Want to switch back to school account? <a href="{{ route('login') }}" style="color:var(--primary);font-weight:700;">Sign in</a>
    @auth
      &nbsp;·&nbsp;
      <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button style="background:none;border:none;color:var(--primary);font-weight:700;font-family:inherit;font-size:13px;cursor:pointer;text-decoration:underline;" type="submit">Sign out</button>
      </form>
    @endauth
  </div>
</div>

<script>
  function toggleCycle(cycle) {
    document.querySelectorAll('.price-amt').forEach(el => {
      el.textContent = el.dataset[cycle];
    });
    document.querySelectorAll('.per-label').forEach(el => {
      el.textContent = cycle === 'yearly' ? 'year' : 'month';
    });
    document.querySelectorAll('.cycle-input').forEach(el => {
      el.value = cycle;
    });
  }
</script>
</body>
</html>
