<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>Complete payment · Bodhira.ai</title>
<link rel="icon" href="{{ asset_v('assets/img/favicon.png') }}"/>
<link rel="stylesheet" href="{{ asset('assets/app-web/styles.css') }}"/>
<style>
  body { background: linear-gradient(135deg,#1A0A0C,#2A0E13 50%,#3D1520); min-height:100vh; padding:32px 24px; color:#fff; }
  .wrap { max-width: 560px; margin: 0 auto; }
  .summary { background: var(--card); color: var(--text); border-radius: 22px; padding: 32px; box-shadow: 0 30px 60px rgba(0,0,0,.35); }
  .row-line { display:flex; justify-content:space-between; padding:8px 0; font-size:14px; color: var(--text-2); }
  .row-line.total { border-top:1px dashed var(--border-2); margin-top:8px; padding-top:14px; font-size:18px; font-weight:800; color: var(--text); }
  .demo-banner { background:#FFFBEB; color:#92400E; border:1px solid #FDE68A; border-radius:12px; padding:12px 16px; font-size:12px; margin-bottom:18px; line-height:1.5; }
</style>
</head>
<body>
<div class="wrap">

  <div style="text-align:center;margin-bottom:24px;">
    <a href="{{ route('pricing') }}" style="font-size:13px;color:var(--primary);opacity:.7;font-weight:700;">← Change plan</a>
    <h1 style="font-family:Poppins,sans-serif;font-size:32px;font-weight:900;letter-spacing:-.02em;margin-top:8px;">Complete your payment</h1>
    <p style="opacity:.7;margin-top:4px;">One last step.</p>
  </div>

  <div class="summary">

    @if($demo_mode)
      <div class="demo-banner">
        <b>Demo mode.</b> No real charge will happen — Razorpay keys are not configured.
        Set <code style="font-family:monospace;">RAZORPAY_KEY_ID + RAZORPAY_KEY_SECRET</code> in <code>.env</code> to enable live checkout.
      </div>
    @endif

    <div style="font-size:11px;font-weight:800;letter-spacing:1px;color:var(--text-3);">ORDER SUMMARY</div>
    <div style="margin-top:10px;">
      <div style="font-family:Poppins,sans-serif;font-size:22px;font-weight:800;">{{ $plan->name }}</div>
      <div style="font-size:13px;color:var(--text-2);">{{ $plan->tagline }} · {{ ucfirst($cycle) }} billing</div>
    </div>

    <div style="margin-top:18px;">
      <div class="row-line"><span>{{ $plan->name }} ({{ $cycle }})</span><span>₹{{ number_format($amount_paise / 100, 2) }}</span></div>
      <div class="row-line"><span>GST ({{ number_format($tax_rate_pct, 0) }}%)</span><span>₹{{ number_format($tax_paise / 100, 2) }}</span></div>
      <div class="row-line total"><span>Total due today</span><span>₹{{ number_format($total_paise / 100, 2) }}</span></div>
    </div>

    <form method="POST" action="{{ route('checkout.complete', $subscription) }}" style="margin-top:22px;" id="checkout-form">
      @csrf
      <input type="hidden" name="cycle" value="{{ $cycle }}"/>
      <input type="hidden" name="razorpay_payment_id" id="rp_payment_id"/>
      <input type="hidden" name="razorpay_order_id" id="rp_order_id"/>
      <input type="hidden" name="razorpay_signature" id="rp_signature"/>
      <input type="hidden" name="demo" value="{{ $demo_mode ? 1 : 0 }}"/>

      @if($demo_mode)
        <button class="btn btn-primary btn-block" type="submit">Simulate payment → Generate invoice →</button>
      @else
        <button class="btn btn-primary btn-block" type="button" id="rp-launch">Pay ₹{{ number_format($total_paise / 100, 2) }} with Razorpay →</button>
      @endif
    </form>

    <div style="margin-top:18px;text-align:center;font-size:11px;color:var(--text-3);line-height:1.5;">
      Your invoice will be emailed to <b>{{ auth()->user()?->email }}</b> the moment payment clears.<br/>
      Cancel anytime from your account settings.
    </div>
  </div>
</div>

@if(! $demo_mode)
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
  document.getElementById('rp-launch')?.addEventListener('click', function () {
    const rzp = new Razorpay({
      key: @json(env('RAZORPAY_KEY_ID')),
      amount: @json($total_paise),
      currency: 'INR',
      name: 'Bodhira.ai',
      description: @json($plan->name . ' · ' . $cycle),
      handler: function (resp) {
        document.getElementById('rp_payment_id').value = resp.razorpay_payment_id;
        document.getElementById('rp_order_id').value = resp.razorpay_order_id || '';
        document.getElementById('rp_signature').value = resp.razorpay_signature || '';
        document.getElementById('checkout-form').submit();
      },
      prefill: { name: @json(auth()->user()?->name), email: @json(auth()->user()?->email) },
    });
    rzp.open();
  });
</script>
@endif
</body>
</html>
