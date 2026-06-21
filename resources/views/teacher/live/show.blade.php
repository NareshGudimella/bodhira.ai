@extends('layouts.teacher')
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
  <a class="btn btn-secondary" href="{{ route('teacher.live') }}">← All classes</a>
</div>

@if(session('status'))
  <div class="card" style="border-color:var(--success);background:rgba(34,197,94,.08);margin-bottom:16px;">
    <div style="color:var(--success);">✓ {{ session('status') }}</div>
  </div>
@endif

<div class="grid" style="grid-template-columns:2fr 1fr;gap:16px;">
  <div>
    <div class="card">
      <div style="font-weight:600;margin-bottom:8px;">Meeting link</div>
      @if($live->meeting_url)
        <div style="display:flex;gap:8px;align-items:center;">
          <input id="meet-url" type="text" readonly value="{{ $live->meeting_url }}" style="flex:1;">
          <button class="btn btn-secondary" type="button" onclick="copyMeet()">Copy</button>
        </div>
        <div style="margin-top:12px;display:flex;gap:8px;">
          @if(in_array($live->live_status, ['scheduled', 'live']))
            <a class="btn btn-primary" href="{{ $live->meeting_url }}" target="_blank" rel="noopener">
              {{ $live->live_status === 'live' ? '▶ Start / Join now' : 'Open meeting room' }}
            </a>
          @endif
          @if($live->live_status !== 'cancelled' && $live->live_status !== 'ended')
            <form method="POST" action="{{ route('teacher.live.cancel', $live) }}" onsubmit="return confirm('Cancel this live class? Students will see it as cancelled.');">
              @csrf
              <button class="btn btn-secondary" type="submit" style="color:var(--danger);">Cancel class</button>
            </form>
          @endif
        </div>
      @else
        <p style="color:var(--text-2);">No meeting URL configured.</p>
      @endif
    </div>

    @if($live->description)
      <div class="card" style="margin-top:14px;">
        <div style="font-weight:600;margin-bottom:6px;">Description</div>
        <p style="color:var(--text-2);white-space:pre-wrap;">{{ $live->description }}</p>
      </div>
    @endif

    <div class="card" style="margin-top:14px;">
      <div style="font-weight:600;margin-bottom:8px;">Attendees ({{ $live->attendees->count() }})</div>
      @if($live->attendees->isEmpty())
        <p style="color:var(--text-2);">No one has joined yet.</p>
      @else
        <ul style="list-style:none;padding:0;margin:0;">
          @foreach($live->attendees as $a)
            <li style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border);">
              <span>{{ $a->user?->name ?? '—' }}</span>
              <span style="color:var(--text-2);font-size:13px;">joined {{ $a->joined_at?->diffForHumans() }}</span>
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>

  <div>
    <div class="card">
      <div style="font-weight:600;margin-bottom:8px;">Details</div>
      <dl style="margin:0;font-size:14px;">
        <dt style="color:var(--text-2);">Host</dt><dd style="margin:0 0 8px;">{{ $live->host?->name }}</dd>
        <dt style="color:var(--text-2);">Provider</dt><dd style="margin:0 0 8px;">{{ ucfirst($live->provider) }}</dd>
        @if($live->klass)
          <dt style="color:var(--text-2);">Class</dt><dd style="margin:0 0 8px;">{{ $live->klass->label ?? ('Grade '.$live->klass->grade) }}</dd>
        @elseif($live->syllabus)
          <dt style="color:var(--text-2);">Syllabus</dt><dd style="margin:0 0 8px;">{{ $live->syllabus->board }} · Grade {{ $live->syllabus->grade }}</dd>
        @else
          <dt style="color:var(--text-2);">Audience</dt><dd style="margin:0 0 8px;">School-wide</dd>
        @endif
        @if($live->subject)
          <dt style="color:var(--text-2);">Subject</dt><dd style="margin:0;">{{ $live->subject->name }}</dd>
        @endif
      </dl>
    </div>
  </div>
</div>

<script>
function copyMeet() {
  const f = document.getElementById('meet-url');
  f.select(); f.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(f.value).then(() => alert('Meeting URL copied'));
}
</script>
@endsection
