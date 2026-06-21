@extends('layouts.super')
@section('title', 'Platform Billing')

@section('content')
<div class="space-y-6">

  <div>
    <h1 class="font-display text-2xl font-extrabold text-slate-100">Platform Billing</h1>
    <p class="text-sm text-slate-400 mt-1">All payments across all schools, including manual grants.</p>
  </div>

  <div class="rounded-xl bg-slate-800/60 border border-slate-700 overflow-hidden">
    <div class="grid grid-cols-7 gap-3 px-4 py-3 bg-slate-900/60 border-b border-slate-700 text-[10px] font-bold tracking-wider text-slate-500 uppercase">
      <div>Date</div><div>School</div><div>Plan</div><div>Amount</div><div>Gateway</div><div>Status</div><div>Period</div>
    </div>
    @forelse($payments as $p)
      @php $tone = ['paid' => 'bg-emerald-500/20 text-emerald-300', 'pending' => 'bg-amber-500/20 text-amber-300', 'failed' => 'bg-red-500/20 text-red-300', 'refunded' => 'bg-slate-600 text-slate-300'][$p->status] ?? 'bg-slate-700 text-slate-300'; @endphp
      <div class="grid grid-cols-7 gap-3 px-4 py-3 border-b border-slate-700 text-sm items-center">
        <div class="text-slate-400">{{ $p->created_at->format('M j, Y') }}</div>
        <div class="font-semibold text-slate-200">{{ $p->school?->name ?? '—' }}</div>
        <div class="capitalize text-slate-300">{{ $p->plan }}</div>
        <div class="font-mono text-slate-200">₹{{ number_format($p->amount, 2) }}</div>
        <div class="capitalize text-slate-400">{{ $p->gateway }}</div>
        <div><span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $tone }}">{{ $p->status }}</span></div>
        <div class="text-xs text-slate-400">
          @if($p->period_start && $p->period_end)
            {{ $p->period_start->format('M j') }} – {{ $p->period_end->format('M j, Y') }}
          @else — @endif
        </div>
      </div>
    @empty
      <div class="px-4 py-8 text-sm text-slate-400 text-center">No payments yet.</div>
    @endforelse
  </div>

  @if($payments->hasPages())
    <div class="flex justify-center">{{ $payments->links() }}</div>
  @endif

  <div class="rounded-xl bg-slate-800/60 border border-slate-700 p-5">
    <div class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">Manual Grant</div>
    <p class="text-xs text-slate-400 mt-1">Useful for offline wire transfers or comp plans. Open a school's page from <a href="{{ route('super.schools') }}" class="text-red-400 hover:underline">Schools</a> to grant a plan manually.</p>
  </div>
</div>
@endsection
