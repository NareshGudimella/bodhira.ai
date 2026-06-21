@extends('errors.layout')
@section('title', 'Maintenance')
@section('content')
<div class="err-emoji">🛠️</div>
<div class="err-code">503</div>
<div class="err-title">We're back in a few minutes</div>
<div class="err-desc">Bodhira.ai is undergoing scheduled maintenance. Thank you for your patience.</div>
<div class="err-actions">
  <a class="btn btn-primary" href="javascript:location.reload()">Try again</a>
</div>
@endsection
