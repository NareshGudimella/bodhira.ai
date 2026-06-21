<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"/>
<title>Invoice {{ $invoice->number }}</title>
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 11pt; color: #1A0A0C; margin: 24px 36px; }
  .header { display: table; width: 100%; margin-bottom: 28px; }
  .header .left, .header .right { display: table-cell; vertical-align: top; }
  .right { text-align: right; }
  .brand { font-family: 'Poppins', sans-serif; font-size: 24pt; font-weight: 900; color: #2A0E13; letter-spacing: -0.02em; }
  .brand .gold { color: #C49560; }
  .tag { font-size: 9pt; color: #6B4A38; letter-spacing: 2px; text-transform: uppercase; margin-top: 4px; }
  h1 { font-family: 'Poppins', sans-serif; font-size: 22pt; margin: 0; font-weight: 800; }
  .num { font-family: monospace; font-size: 11pt; color: #6B4A38; margin-top: 6px; }
  .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 9pt; font-weight: 700; background: #ECFDF5; color: #1A7A48; }
  .pill.pending { background: #FFF8ED; color: #C47A20; }
  .pill.cancelled { background: #FEF2F2; color: #C42020; }
  .boxes { display: table; width: 100%; margin-bottom: 28px; }
  .box { display: table-cell; width: 50%; vertical-align: top; padding: 12px 18px; background: #FAEAD0; border-radius: 8px; }
  .box.right { margin-left: 12px; }
  .box .label { font-size: 8pt; font-weight: 700; color: #6B4A38; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 6px; }
  .box .v { font-size: 11pt; line-height: 1.5; }
  table.items { width: 100%; border-collapse: collapse; margin-top: 12px; }
  table.items th { background: #2A0E13; color: #FDF4E8; padding: 10px 12px; text-align: left; font-size: 9pt; letter-spacing: 1px; }
  table.items th.right { text-align: right; }
  table.items td { padding: 14px 12px; border-bottom: 1px solid #E8D4B8; font-size: 11pt; }
  table.items td.right { text-align: right; font-family: monospace; }
  .totals { width: 240px; margin-left: auto; margin-top: 14px; }
  .totals .row { display: table; width: 100%; padding: 6px 0; font-size: 11pt; }
  .totals .row .label { display: table-cell; text-align: left; color: #6B4A38; }
  .totals .row .val   { display: table-cell; text-align: right; font-family: monospace; }
  .totals .row.total { border-top: 2px solid #2A0E13; padding-top: 10px; font-weight: 800; font-size: 13pt; color: #2A0E13; }
  .footer { margin-top: 36px; padding-top: 18px; border-top: 1px dashed #E8D4B8; font-size: 9pt; color: #6B4A38; text-align: center; line-height: 1.6; }
</style>
</head>
<body>

<div class="header">
  <div class="left">
    <div class="brand">Bodhira.ai <span class="gold">LMS</span></div>
    <div class="tag">AI-powered EdTech</div>
    <div style="font-size: 9pt; color: #6B4A38; margin-top: 12px; line-height: 1.5;">
      Bodhira.ai Education Pvt. Ltd.<br/>
      Hyderabad, Telangana, India<br/>
      hello@bodhira.com
    </div>
  </div>
  <div class="right">
    <h1>INVOICE</h1>
    <div class="num">{{ $invoice->number }}</div>
    <div style="margin-top: 8px;">
      @if($invoice->status === 'paid')
        <span class="pill">✓ Paid · {{ $invoice->paid_at?->format('M j, Y') }}</span>
      @elseif($invoice->status === 'pending')
        <span class="pill pending">Pending</span>
      @else
        <span class="pill cancelled">{{ ucfirst($invoice->status) }}</span>
      @endif
    </div>
    <div style="margin-top: 10px; font-size: 9pt; color: #6B4A38;">
      Issued · {{ $invoice->issued_at->format('M j, Y') }}
    </div>
  </div>
</div>

<div class="boxes">
  <div class="box">
    <div class="label">Billed To</div>
    <div class="v">
      <b>{{ $invoice->billing_name ?: $invoice->user?->name }}</b><br/>
      {{ $invoice->billing_email ?: $invoice->user?->email }}<br/>
      @if($invoice->billing_address) {{ $invoice->billing_address }}<br/> @endif
      @if($invoice->billing_gstin) GSTIN: {{ $invoice->billing_gstin }}<br/> @endif
    </div>
  </div>
  <div style="display:table-cell;width:18px;"></div>
  <div class="box">
    <div class="label">Subscription</div>
    <div class="v">
      <b>{{ $invoice->plan_name }}</b><br/>
      Billing cycle: {{ ucfirst($invoice->cycle) }}<br/>
      Currency: {{ $invoice->currency }}
    </div>
  </div>
</div>

<table class="items">
  <thead>
    <tr>
      <th>Description</th>
      <th class="right" style="width: 120px;">Amount</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>
        <b>{{ $invoice->plan_name }}</b> — {{ ucfirst($invoice->cycle) }} subscription
      </td>
      <td class="right">₹{{ number_format($invoice->amount, 2) }}</td>
    </tr>
  </tbody>
</table>

<div class="totals">
  <div class="row"><span class="label">Subtotal</span><span class="val">₹{{ number_format($invoice->amount, 2) }}</span></div>
  <div class="row"><span class="label">GST ({{ number_format($invoice->tax_rate_percent, 0) }}%)</span><span class="val">₹{{ number_format($invoice->tax, 2) }}</span></div>
  <div class="row total"><span class="label">Total</span><span class="val">₹{{ number_format($invoice->total, 2) }}</span></div>
</div>

<div class="footer">
  Thank you for choosing Bodhira.ai. This is a system-generated invoice.<br/>
  Reply to <b>hello@bodhira.com</b> for any billing question.
</div>

</body>
</html>
