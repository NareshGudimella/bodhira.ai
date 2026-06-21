@extends('errors.layout')
@section('title', 'Too many requests')
@section('content')
<div class="err-emoji">🐢</div>
<div class="err-code">429</div>
<div class="err-title">You're moving too fast</div>
<div class="err-desc">We've temporarily limited requests from your device to keep things safe. Wait a minute and try again.</div>
<div class="err-actions">
  <a class="btn btn-primary" href="{{ url('/') }}">← Back to home</a>
</div>
@endsection
