@extends('errors.layout')
@section('title', 'Page not found')
@section('content')
<div class="err-emoji">🧭</div>
<div class="err-code">404</div>
<div class="err-title">We couldn't find that page</div>
<div class="err-desc">The link you followed may be broken, or the page may have been moved.</div>
<div class="err-actions">
  <a class="btn btn-primary" href="{{ url('/') }}">← Back to home</a>
  @auth
    <a class="btn btn-ghost" href="{{ url()->previous() }}">Go back</a>
  @endauth
</div>
@endsection
