@extends('errors.layout')
@section('title', 'Server error')
@section('content')
<div class="err-emoji">🛠️</div>
<div class="err-code">500</div>
<div class="err-title">Something went wrong on our side</div>
<div class="err-desc">An unexpected error occurred. We've been notified and are looking into it. Please try again in a moment.</div>
<div class="err-actions">
  <a class="btn btn-primary" href="{{ url('/') }}">← Back to home</a>
  <a class="btn btn-ghost" href="javascript:history.back()">Go back</a>
</div>
@if(request()->header('X-Request-Id'))
  <div class="err-ref">Reference · {{ request()->header('X-Request-Id') }}</div>
@endif
@endsection
