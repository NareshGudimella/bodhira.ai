@extends('layouts.student')
@section('title', __('Assignments'))

@push('head')
<style>
  .row-card { display: flex; align-items: center; gap: 15px; padding: 16px 18px; background: var(--card); border: 1px solid var(--border-2); border-radius: 16px; box-shadow: var(--shadow-sm); margin-bottom: 14px; position: relative; overflow: hidden; }
  .row-card .stripe { position: absolute; left: 0; top: 0; bottom: 0; width: 4px; }
  .row-icon { width: 54px; height: 54px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 25px; flex-shrink: 0; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .row-body { flex: 1; min-width: 0; }
  .row-body .t  { font-size: 15px; font-weight: 800; }
  .row-body .m  { font-size: 12px; color: var(--text-2); margin-top: 4px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
  .row-body .d  { font-size: 13px; color: var(--text-2); margin-top: 7px; }
  .i-rose  { background: linear-gradient(135deg,#FFE4E6,#FECDD3); color: #BE123C; }
  .i-amber { background: linear-gradient(135deg,#FEF3C7,#FDE68A); color: #B45309; }
  .i-green { background: linear-gradient(135deg,#DCFCE7,#BBF7D0); color: #15803D; }
  .i-blue  { background: linear-gradient(135deg,#DBEAFE,#BFDBFE); color: #1D4ED8; }
  .pill-green  { background: var(--success-light); color: var(--success); }
  .pill-amber  { background: var(--warning-light); color: var(--warning); }
  .pill-rose   { background: var(--danger-light); color: var(--danger); }
  .pill-violet { background: #EDE9FE; color: #6D28D9; }
  .pill-blue   { background: #EFF6FF; color: #1E3A8A; }
  .seg { display: inline-flex; background: var(--bg-2); border-radius: 12px; padding: 5px; }
  .seg button { border: none; background: transparent; padding: 9px 18px; border-radius: 9px; font-size: 13px; font-weight: 700; color: var(--text-2); font-family: inherit; cursor: pointer; }
  .seg button.active { background: #fff; color: var(--text); box-shadow: var(--shadow-sm); }
  .banner { display: flex; align-items: center; gap: 18px; padding: 20px 24px; border-radius: 18px; background: linear-gradient(135deg,#FFF8ED,var(--primary-light)); border: 1px solid var(--border); margin-top: 24px; }
  .banner .be { font-size: 40px; }
  .banner .bt { font-size: 16px; font-weight: 800; }
  .banner .bs { font-size: 13px; color: var(--text-2); margin-top: 3px; }
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px; border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; font-family: inherit; transition: .15s; }
  .btn-primary { background: linear-gradient(135deg,#D8A86C,var(--primary)); color: var(--brand); box-shadow: 0 6px 16px rgba(196,149,96,.4); }
  .btn-brand   { background: linear-gradient(135deg,var(--brand-lift),var(--brand)); color: var(--primary); box-shadow: 0 6px 16px rgba(42,14,19,.25); }
  .btn-outline { background: #fff; color: var(--brand); border: 1.5px solid var(--primary); }
  .btn-sm { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }
  .empty { text-align: center; padding: 50px 20px; background: linear-gradient(160deg,#fff,var(--bg-2)); border: 1px dashed var(--border); border-radius: 18px; }
  .empty .e { font-size: 54px; margin-bottom: 12px; }
  .empty .t { font-size: 16px; font-weight: 800; }
  .empty .s { font-size: 13px; color: var(--text-2); margin-top: 6px; }
</style>
@endpush

@section('content')
@php
  $cntSubmitted = 0; $cntPending = 0; $cntOverdue = 0;
  foreach ($assignments as $a) {
    $sub = $subs[$a->id] ?? null;
    $isPast = $a->due_date && $a->due_date->isPast();
    $st = $sub?->status ?? ($isPast ? 'overdue' : 'pending');
    if (in_array($st, ['graded','submitted'])) $cntSubmitted++;
    elseif ($st === 'overdue') $cntOverdue++;
    else $cntPending++;
  }
@endphp

<div class="sx-hero">
  <div class="hl">
    <div class="hicon">📄</div>
    <div>
      <div class="eyebrow">{{ __('Stay on track') }}</div>
      <div class="h1">{{ __('Assignments') }}</div>
      <div class="hchips">
        <span class="hchip">📋 {{ $assignments->count() }} {{ __('total') }}</span>
        <span class="hchip">✅ {{ $cntSubmitted }} {{ __('submitted') }}</span>
        <span class="hchip">⏱ {{ $cntPending }} {{ __('pending') }}</span>
      </div>
    </div>
  </div>
  <div class="art"><span class="a1">📝</span><span class="a2">📄</span><span class="a3">✏️</span></div>
</div>

<div class="sx-stats">
  <div class="sx-stat"><div class="ic" style="background:#DBEAFE;color:#1D4ED8;">📋</div><div><div class="v">{{ $assignments->count() }}</div><div class="l">{{ __('Total') }}</div></div></div>
  <div class="sx-stat"><div class="ic" style="background:#DCFCE7;color:#15803D;">✅</div><div><div class="v">{{ $cntSubmitted }}</div><div class="l">{{ __('Submitted') }}</div></div></div>
  <div class="sx-stat"><div class="ic" style="background:#FEF3C7;color:#B45309;">⏱</div><div><div class="v">{{ $cntPending }}</div><div class="l">{{ __('Pending') }}</div></div></div>
  <div class="sx-stat"><div class="ic" style="background:#FFE4E6;color:#BE123C;">⚠️</div><div><div class="v">{{ $cntOverdue }}</div><div class="l">{{ __('Overdue') }}</div></div></div>
</div>

<div class="sx-sec">
  <h2>{{ __('All Assignments') }}</h2>
  <div class="sx-seg" id="seg-tabs">
    <button class="active" data-filter="all">{{ __('All') }}</button>
    <button data-filter="submitted">{{ __('Submitted') }}</button>
    <button data-filter="pending">{{ __('Pending') }}</button>
    <button data-filter="overdue">{{ __('Overdue') }}</button>
  </div>
</div>

@if($assignments->isEmpty())
  <div class="empty">
    <div class="e">📄</div>
    <div class="t">{{ __('No assignments yet') }}</div>
    <div class="s">{{ __('Your teacher hasn\'t posted any assignments yet.') }}</div>
  </div>
@else
  <div id="assignment-list" class="sx-grid4">
    @foreach($assignments as $a)
      @php
        $sub    = $subs[$a->id] ?? null;
        $isPast = $a->due_date && $a->due_date->isPast();
        $status = $sub?->status ?? ($isPast ? 'overdue' : 'pending');

        $cv = match($status) {
          'graded','submitted' => ['#DCFCE7','#15803D','#4ADE80','✅ '.__('Submitted')],
          'pending'            => ['#FEF3C7','#B45309','#FBBF24','⏱ '.__('Pending')],
          'overdue'            => ['#FFE4E6','#BE123C','#FB7185','⚠️ '.__('Overdue')],
          default              => ['#DBEAFE','#1D4ED8','#60A5FA',ucfirst($status)],
        };

        $daysMsg = '';
        if ($a->due_date) {
          $diff = (int) now()->startOfDay()->diffInDays($a->due_date->copy()->startOfDay(), false);
          if ($diff === 0)      $daysMsg = __('Due today');
          elseif ($diff > 0)    $daysMsg = $diff.' '.($diff === 1 ? __('day left') : __('days left'));
          elseif ($diff === -1) $daysMsg = __('Due yesterday');
          else                  $daysMsg = abs($diff).' '.__('days overdue');
        }
      @endphp
      <a href="{{ route('student.assignment', $a) }}" class="ccard asg-card" data-status="{{ in_array($status, ['graded','submitted']) ? 'submitted' : $status }}"
         style="--c-soft:{{ $cv[0] }};--c-mid:{{ $cv[1] }};--c-grad:linear-gradient(135deg,{{ $cv[2] }},{{ $cv[1] }});--c-glow:{{ $cv[1] }}30;">
        <span class="accent"></span>
        <div class="ctop">
          <div class="ctile">📝</div>
          <span class="cbadge" style="background:{{ $cv[0] }};color:{{ $cv[1] }};">{{ $cv[3] }}</span>
        </div>
        @if($a->subject)<div class="ceyebrow">{{ $a->subject->name }}</div>@endif
        <div class="ctitle">{{ $a->title }}</div>
        <div class="cmeta">
          @if($a->due_date)<span>📅 {{ $a->due_date->format('M j') }}</span>@endif
          <span>⭐ {{ $a->max_marks }} {{ __('marks') }}</span>
        </div>
        @if($sub && $sub->submitted_at)
          <div class="cmeta" style="color:var(--success);font-weight:700;">✅ {{ __('Submitted') }} {{ $sub->submitted_at->format('M j') }}</div>
        @elseif($daysMsg)
          <div class="cmeta" style="color:{{ $isPast ? 'var(--danger)' : 'var(--warning)' }};font-weight:700;">{{ $isPast ? '⚠️' : '⏱' }} {{ $daysMsg }}</div>
        @endif
        <div class="cgo">{{ $sub ? __('View') : __('Start') }} →</div>
      </a>
    @endforeach
  </div>

  <div class="banner">
    <span class="be">🧮</span>
    <div style="flex:1;">
      <div class="bt">{{ __('Need help with your assignments?') }}</div>
      <div class="bs">{{ __('Use AI Doubt Solver to get step-by-step help instantly.') }}</div>
    </div>
    <a href="{{ route('student.ai') }}" class="btn btn-brand">🤖 {{ __('Ask AI Doubt Solver') }} →</a>
  </div>
@endif

@push('scripts')
<script>
document.querySelectorAll('#seg-tabs button').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('#seg-tabs button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const filter = btn.dataset.filter;
    document.querySelectorAll('#assignment-list .asg-card').forEach(card => {
      card.style.display = (filter === 'all' || card.dataset.status === filter) ? '' : 'none';
    });
  });
});
</script>
@endpush
@endsection
