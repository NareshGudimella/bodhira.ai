@extends('layouts.student')
@section('title', 'Payment successful')

@section('content')
<div class="card card-pad-lg" style="max-width:680px;margin:32px auto;text-align:center;">
  <div style="font-size:80px;line-height:1;">✅</div>
  <h1 style="font-family:Poppins,sans-serif;font-size:30px;font-weight:900;letter-spacing:-.02em;margin-top:14px;color:var(--success);">Payment successful</h1>
  <p style="color:var(--text-2);margin-top:8px;font-size:15px;">
    Your <b>{{ $invoice->plan_name }}</b> subscription is now active.
  </p>

  <div style="background:var(--bg-2);padding:18px 22px;border-radius:14px;margin-top:24px;text-align:left;">
    <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--text-2);padding:4px 0;">
      <span>Invoice number</span><span style="font-family:monospace;font-weight:700;color:var(--text);">{{ $invoice->number }}</span>
    </div>
    <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--text-2);padding:4px 0;">
      <span>Amount</span><span style="font-family:monospace;font-weight:700;color:var(--text);">₹{{ number_format($invoice->total, 2) }}</span>
    </div>
    <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--text-2);padding:4px 0;">
      <span>Email</span><span style="color:var(--text);">{{ $invoice->billing_email }}</span>
    </div>
    <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--text-2);padding:4px 0;">
      <span>Status</span>
      <span>
        @if($invoice->email_sent_at)
          ✓ Invoice emailed
        @else
          Saved to your account
        @endif
      </span>
    </div>
  </div>

  <div style="display:flex;gap:10px;justify-content:center;margin-top:24px;flex-wrap:wrap;">
    <a class="btn btn-primary" href="{{ route('student.home') }}">Go to dashboard →</a>
    @if($invoice->pdf_path)
      <a class="btn btn-outline" href="{{ route('invoice.download', $invoice) }}">⬇ Download invoice</a>
    @endif
  </div>

  <div style="font-size:11px;color:var(--text-3);margin-top:24px;">
    Trouble with your invoice? Reach out at <b>hello@bodhira.com</b>.
  </div>
</div>
@endsection
