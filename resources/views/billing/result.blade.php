@extends('layouts.admin')
@section('title', $status === 'success' ? 'Payment Successful' : 'Cancelled')

@section('content')
<div class="max-w-lg mx-auto rounded-xl bg-white border border-slate-200 p-8 text-center">
  <div class="text-6xl mb-4">{{ $status === 'success' ? '✅' : '⏸️' }}</div>
  <h1 class="font-display text-2xl font-extrabold {{ $status === 'success' ? 'text-emerald-700' : 'text-slate-700' }}">
    {{ $status === 'success' ? 'Payment Successful' : 'Checkout Cancelled' }}
  </h1>
  <p class="text-sm text-slate-500 mt-2">{{ $message }}</p>
  <a href="{{ route('admin.billing') }}" class="inline-block mt-6 px-4 py-2 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm transition">Back to Billing</a>
</div>
@endsection
