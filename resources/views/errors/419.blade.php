@extends('errors.layout')
@section('title', 'Page expired')
@section('content')
<div class="err-emoji">⏱️</div>
<div class="err-code">419</div>
<div class="err-title">Your session expired</div>
<div class="err-desc">For security, your session timed out before you could submit the form. Please refresh the page and try again.</div>
<div class="err-actions">
  <a class="btn btn-primary" href="javascript:history.back()">Refresh page</a>
  <a class="btn btn-ghost" href="{{ route('login') }}">Sign in again</a>
</div>
@endsection
