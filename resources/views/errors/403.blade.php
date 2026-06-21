@extends('errors.layout')
@section('title', 'Forbidden')
@section('content')
<div class="err-emoji">🔒</div>
<div class="err-code">403</div>
<div class="err-title">You don't have permission to view this page</div>
<div class="err-desc">{{ $exception?->getMessage() ?: 'Your account role does not allow access to this resource. If you believe this is a mistake, contact your administrator.' }}</div>
<div class="err-actions">
  <a class="btn btn-primary" href="{{ url('/') }}">← Back to home</a>
  @auth
    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
      @csrf
      <button class="btn btn-ghost" type="submit">Sign out</button>
    </form>
  @endauth
</div>
@endsection
