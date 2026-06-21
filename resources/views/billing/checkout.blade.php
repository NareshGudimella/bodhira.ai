@extends('layouts.admin')
@section('title', 'Complete Payment')

@section('content')
<div class="max-w-xl mx-auto space-y-5">
  <div class="rounded-xl bg-white border border-slate-200 p-6">
    <h1 class="font-display text-xl font-extrabold text-slate-900">Complete your payment</h1>
    <p class="text-sm text-slate-500 mt-1">Gateway: <b class="capitalize text-slate-700">{{ $payload['gateway'] }}</b></p>

    <div class="mt-5 grid grid-cols-2 gap-3 text-sm">
      <div>
        <div class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">Amount</div>
        <div class="font-display text-2xl font-extrabold">₹{{ number_format(($payload['amount_paise'] ?? 0) / 100, 2) }}</div>
      </div>
      <div>
        <div class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">Payment ID</div>
        <div class="font-mono text-sm">{{ $payload['payment_id'] ?? '—' }}</div>
      </div>
      <div class="col-span-2">
        <div class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">{{ $payload['gateway'] === 'razorpay' ? 'Order' : 'Session' }} ID</div>
        <div class="font-mono text-sm break-all">{{ $payload['order_id'] ?? $payload['session_id'] ?? '—' }}</div>
      </div>
    </div>

    @if($payload['demo'] ?? false)
      <div class="mt-5 p-4 rounded-lg bg-amber-50 border border-amber-200 text-sm text-amber-800">
        <b>Demo mode.</b> No real charge will happen — gateway credentials are not configured.
        Set <code class="font-mono text-xs">{{ $payload['gateway'] === 'razorpay' ? 'RAZORPAY_KEY_ID + RAZORPAY_KEY_SECRET' : 'STRIPE_SECRET' }}</code> in <code>.env</code> to enable live checkout.
      </div>
    @elseif($payload['gateway'] === 'stripe' && ! empty($payload['checkout_url']))
      <a href="{{ $payload['checkout_url'] }}" class="mt-5 block w-full text-center px-4 py-3 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-bold transition">Pay with Stripe →</a>
    @elseif($payload['gateway'] === 'razorpay')
      <button id="razorpay-launch" class="mt-5 w-full px-4 py-3 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-bold transition">Pay with Razorpay →</button>
    @endif

    <a href="{{ route('admin.billing') }}" class="mt-3 block text-center text-sm text-slate-500 hover:text-slate-700">← Cancel</a>
  </div>
</div>

@push('scripts')
@if(($payload['gateway'] ?? null) === 'razorpay' && empty($payload['demo']) && ! empty($payload['key_id']))
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
  document.getElementById('razorpay-launch')?.addEventListener('click', function () {
    const rzp = new Razorpay({
      key: @json($payload['key_id']),
      amount: @json($payload['amount_paise']),
      currency: @json($payload['currency'] ?? 'INR'),
      order_id: @json($payload['order_id']),
      name: 'Bodhira.ai',
      description: 'Subscription payment',
      handler: function () { window.location.href = @json(route('billing.success').'?payment_id='.$payload['payment_id']); },
      modal: { ondismiss: function () { window.location.href = @json(route('billing.cancel')); } },
    });
    rzp.open();
  });
</script>
@endif
@endpush
@endsection
