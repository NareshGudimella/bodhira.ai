@extends('layouts.student')
@section('title', $assignment->title)

@push('head')
<style>
  .stripe-hero {
    background: linear-gradient(135deg,#2A0E13,#52202E);
    color: #fff;
    border-radius: 20px;
    padding: 26px 30px;
    display: flex;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 22px;
    position: relative;
    overflow: hidden;
  }
  .stripe-hero::before {
    content: "";
    position: absolute;
    right: -20px; top: -20px;
    width: 220px; height: 220px;
    background: radial-gradient(circle,rgba(196,149,96,.22),transparent 65%);
  }
  .stripe-hero > * { position: relative; z-index: 1; }
  .sh-icon {
    width: 56px; height: 56px; border-radius: 15px;
    display: flex; align-items: center; justify-content: center;
    font-size: 26px; flex-shrink: 0;
    background: rgba(196,149,96,.22); border: 1px solid rgba(196,149,96,.3);
  }
  .sh-title { font-family: 'Poppins',sans-serif; font-size: 22px; font-weight: 800; margin-bottom: 6px; }
  .sh-meta  { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; font-size: 13px; opacity: .8; }
  .info-grid {
    display: grid; grid-template-columns: repeat(auto-fill,minmax(180px,1fr));
    gap: 14px; margin-bottom: 22px;
  }
  .info-cell {
    background: var(--card); border: 1px solid var(--border-2);
    border-radius: 14px; padding: 16px;
    box-shadow: var(--shadow-sm);
  }
  .info-cell .ic-label { font-size: 10px; font-weight: 800; letter-spacing: .8px; color: var(--text-3); margin-bottom: 6px; }
  .info-cell .ic-value { font-size: 15px; font-weight: 800; }

  .status-badge {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 14px; border-radius: 999px;
    font-size: 12px; font-weight: 800;
  }

  .submission-card { background: var(--card); border: 1px solid var(--border-2); border-radius: 18px; padding: 26px; box-shadow: var(--shadow-sm); }
  .input-group { margin-bottom: 18px; }
  .input-group label { display: block; font-size: 11px; font-weight: 800; color: var(--text-3); letter-spacing: .6px; margin-bottom: 7px; text-transform: uppercase; }
  .input-group textarea,
  .input-group input[type="file"] {
    width: 100%; padding: 13px 14px; border-radius: 11px;
    border: 1px solid var(--border); background: var(--card);
    font-size: 14px; font-family: inherit; color: var(--text);
  }
  .input-group textarea { resize: vertical; }
  .input-group textarea:focus,
  .input-group input:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(196,149,96,.15); }
  .graded-banner {
    background: var(--success-light); border: 1px solid #BBF7D0;
    border-radius: 14px; padding: 18px 22px; margin-bottom: 18px;
    display: flex; align-items: center; gap: 14px;
  }
  .graded-score { font-family: 'Poppins',sans-serif; font-size: 32px; font-weight: 900; color: var(--success); }
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px; border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; font-family: inherit; transition: .15s; }
  .btn-primary { background: linear-gradient(135deg,#D8A86C,var(--primary)); color: var(--brand); box-shadow: 0 6px 16px rgba(196,149,96,.4); }
  .btn-outline { background: #fff; color: var(--brand); border: 1.5px solid var(--primary); }
  .btn-ghost   { background: var(--bg-2); color: var(--text); }
  .alert-success { background: var(--success-light); color: var(--success); border: 1px solid #BBF7D0; border-radius: 12px; padding: 14px 18px; font-weight: 700; margin-bottom: 18px; }
</style>
@endpush

@section('content')
<div class="breadcrumbs">
  <a href="{{ route('student.assignments') }}">{{ __('Assignments') }}</a>
  <span class="sep">/</span>
  <span>{{ $assignment->title }}</span>
</div>

{{-- ── Hero header ── --}}
@php
  $isPast   = $assignment->due_date && $assignment->due_date->isPast();
  $status   = $submission?->status ?? ($isPast ? 'overdue' : 'pending');
  $pillCls  = match($status) {
    'graded'    => 'background:var(--success-light);color:var(--success)',
    'submitted' => 'background:var(--success-light);color:var(--success)',
    'pending'   => 'background:var(--warning-light);color:var(--warning)',
    'overdue'   => 'background:var(--danger-light);color:var(--danger)',
    default     => 'background:var(--bg-2);color:var(--text-2)',
  };
  $pillLabel = match($status) {
    'graded'    => '✅ '.__('Graded'),
    'submitted' => '✅ '.__('Submitted'),
    'pending'   => '⏱ '.__('Pending'),
    'overdue'   => '⚠️ '.__('Overdue'),
    default     => ucfirst($status),
  };
@endphp

<div class="stripe-hero">
  <div class="sh-icon">📝</div>
  <div style="flex:1;">
    <div class="sh-title">{{ $assignment->title }}</div>
    <div class="sh-meta">
      @if($assignment->subject)
        <span>📚 {{ $assignment->subject->name }}</span>
      @endif
      @if($assignment->due_date)
        <span>📅 {{ __('Due') }} {{ $assignment->due_date->format('M j, Y · g:i A') }}</span>
      @endif
      <span>⭐ {{ $assignment->max_marks }} {{ __('marks') }}</span>
      <span class="status-badge" style="{{ $pillCls }}">{{ $pillLabel }}</span>
    </div>
  </div>
</div>

@if(session('status'))
  <div class="alert-success">✅ {{ session('status') }}</div>
@endif

{{-- ── Info cells ── --}}
<div class="info-grid">
  <div class="info-cell">
    <div class="ic-label">{{ __('SUBJECT') }}</div>
    <div class="ic-value">{{ $assignment->subject?->name ?? '—' }}</div>
  </div>
  <div class="info-cell">
    <div class="ic-label">{{ __('DUE DATE') }}</div>
    <div class="ic-value">{{ $assignment->due_date?->format('M j, Y') ?? '—' }}</div>
  </div>
  <div class="info-cell">
    <div class="ic-label">{{ __('MAX MARKS') }}</div>
    <div class="ic-value">{{ $assignment->max_marks }}</div>
  </div>
  <div class="info-cell">
    <div class="ic-label">{{ __('STATUS') }}</div>
    <div class="ic-value">{{ $pillLabel }}</div>
  </div>
</div>

{{-- ── Description ── --}}
@if($assignment->description)
  <div class="card" style="margin-bottom:18px;">
    <div style="font-size:11px;font-weight:800;color:var(--text-3);letter-spacing:.6px;margin-bottom:10px;">📋 {{ __('INSTRUCTIONS') }}</div>
    <p style="font-size:14px;line-height:1.7;color:var(--text-2);white-space:pre-wrap;">{{ $assignment->description }}</p>
  </div>
@endif

{{-- ── Teacher attachment ── --}}
@if($assignment->attachment_url)
  <div style="margin-bottom:18px;">
    <a class="btn btn-outline" target="_blank" rel="noopener" href="{{ $assignment->attachment_url }}">
      📎 {{ __('Download teacher\'s attachment') }} ↗
    </a>
  </div>
@endif

{{-- ── Submission area ── --}}
<div class="submission-card">
  <div class="section-head" style="margin-bottom:18px;">
    <h2>{{ $submission ? __('Your Submission') : __('Submit Your Work') }}</h2>
  </div>

  {{-- Graded result --}}
  @if($submission && $submission->status === 'graded')
    <div class="graded-banner">
      <div>
        <div style="font-size:11px;font-weight:800;color:var(--success);letter-spacing:.6px;">{{ __('GRADE') }}</div>
        <div class="graded-score">{{ $submission->score }}/{{ $assignment->max_marks }}</div>
      </div>
      @if($submission->feedback)
        <div style="flex:1;">
          <div style="font-size:11px;font-weight:800;color:var(--text-3);letter-spacing:.5px;margin-bottom:6px;">{{ __('TEACHER FEEDBACK') }}</div>
          <p style="font-size:14px;line-height:1.5;color:var(--text);">{{ $submission->feedback }}</p>
        </div>
      @endif
    </div>
  @endif

  {{-- Previous submission meta --}}
  @if($submission)
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:18px;">
      <div>
        <div style="font-size:11px;font-weight:800;color:var(--text-3);letter-spacing:.5px;">{{ __('SUBMITTED') }}</div>
        <div style="margin-top:4px;font-size:14px;">{{ $submission->submitted_at?->format('M j, Y · g:i A') ?? '—' }}</div>
      </div>
      <div>
        <div style="font-size:11px;font-weight:800;color:var(--text-3);letter-spacing:.5px;">{{ __('STATUS') }}</div>
        <div style="margin-top:4px;font-size:14px;font-weight:700;text-transform:capitalize;">{{ $submission->status }}</div>
      </div>
    </div>
    @if($submission->note)
      <div style="margin-bottom:18px;">
        <div style="font-size:11px;font-weight:800;color:var(--text-3);letter-spacing:.5px;margin-bottom:6px;">{{ __('YOUR NOTE') }}</div>
        <p style="font-size:14px;line-height:1.5;color:var(--text-2);">{{ $submission->note }}</p>
      </div>
    @endif
    @if($submission->file_url)
      <div style="margin-bottom:18px;">
        <a class="btn btn-ghost" target="_blank" rel="noopener" href="{{ $submission->file_url }}">
          📎 {{ __('View your attachment') }} ↗
        </a>
      </div>
    @endif
  @endif

  {{-- Submit / re-submit form (not shown once graded) --}}
  @if(! $submission || $submission->status !== 'graded')
    <form method="POST" action="{{ route('student.assignment.submit', $assignment) }}" enctype="multipart/form-data">
      @csrf
      <div class="input-group">
        <label>{{ __('NOTE') }}</label>
        <textarea name="note" rows="5"
                  placeholder="{{ __('What did you do? Any questions or blockers?') }}"
                  maxlength="2000">{{ old('note', $submission?->note) }}</textarea>
      </div>
      <div class="input-group">
        <label>{{ $submission ? __('REPLACE FILE') : __('ATTACH FILE') }} ({{ __('optional') }})</label>
        <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.zip"/>
        <small style="color:var(--text-3);font-size:11px;display:block;margin-top:6px;">{{ __('Max 50 MB') }}</small>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('student.assignments') }}" class="btn btn-ghost">← {{ __('Back') }}</a>
        <button class="btn btn-primary" type="submit">
          {{ $submission ? __('Update Submission') : __('Submit Assignment') }}
        </button>
        <a href="{{ route('student.ai') }}" class="btn btn-ghost">🤖 {{ __('Ask AI for help') }}</a>
      </div>
    </form>
  @else
    <div style="margin-top:8px;">
      <a href="{{ route('student.assignments') }}" class="btn btn-outline">← {{ __('Back to Assignments') }}</a>
    </div>
  @endif
</div>
@endsection
