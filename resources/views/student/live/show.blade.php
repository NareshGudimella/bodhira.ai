@extends('layouts.student')
@section('title', $live->title)

@section('content')
@php
  $badge = match($live->live_status) {
    'live'      => ['🔴 LIVE NOW', 'var(--danger)'],
    'scheduled' => ['⏰ Upcoming', 'var(--brand)'],
    'ended'     => ['✓ Ended', 'var(--text-2)'],
    'cancelled' => ['✕ Cancelled', 'var(--text-2)'],
    default     => ['', 'var(--text-2)'],
  };
@endphp

<div class="page-head">
  <div>
    <div class="title">{{ $live->title }}</div>
    <div class="sub">
      <span style="color:{{ $badge[1] }};font-weight:600;">{{ $badge[0] }}</span>
      · {{ $live->scheduled_at->format('M j, Y · g:i A') }}
      · {{ $live->duration_min }} min
    </div>
  </div>
  <a class="btn btn-secondary" href="{{ route('student.live') }}">← All live classes</a>
</div>

<div class="card" style="max-width:720px;">
  <dl style="margin:0 0 14px;font-size:14px;">
    <dt style="color:var(--text-2);">Teacher</dt><dd style="margin:0 0 8px;">{{ $live->host?->name }}</dd>
    @if($live->subject)
      <dt style="color:var(--text-2);">Subject</dt><dd style="margin:0 0 8px;">{{ $live->subject->name }}</dd>
    @endif
    <dt style="color:var(--text-2);">Starts</dt>
    <dd style="margin:0 0 8px;">{{ $live->scheduled_at->format('l, M j, Y · g:i A') }} ({{ $live->scheduled_at->diffForHumans() }})</dd>
    <dt style="color:var(--text-2);">Duration</dt><dd style="margin:0;">{{ $live->duration_min }} minutes</dd>
  </dl>

  @if($live->description)
    <div style="margin:14px 0;padding:12px;background:var(--bg-soft);border-radius:8px;">
      <p style="margin:0;color:var(--text-2);white-space:pre-wrap;">{{ $live->description }}</p>
    </div>
  @endif

  @if($live->live_status === 'live')
    <a class="btn btn-primary" href="{{ route('student.live.join', $live) }}" target="_blank" rel="noopener" style="display:inline-block;">▶ Join now</a>
  @elseif($live->live_status === 'scheduled')
    <button class="btn btn-secondary" disabled>Opens at {{ $live->scheduled_at->format('g:i A') }}</button>
  @elseif($live->live_status === 'ended')
    <div style="color:var(--text-2);">This class has ended.</div>
  @else
    <div style="color:var(--danger);">This class was cancelled.</div>
  @endif
</div>
@endsection
