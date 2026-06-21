<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Set new password · Bodhira.ai</title>
<link rel="icon" href="{{ asset_v('assets/img/favicon.png') }}"/>
<link rel="stylesheet" href="{{ asset('assets/app-web/styles.css') }}"/>
</head>
<body>
<div class="auth-shell">
  <section class="auth-side">
    <div>
      <div class="badge">🧠 AI-POWERED EDTECH</div>
      <div class="head">
        <h1>Almost there.</h1>
        <p>Pick a strong password. Minimum 8 characters.</p>
      </div>
    </div>
  </section>

  <section class="auth-form">
    <div class="head">
      <h2>Set a new password</h2>
      <p>You're signed out everywhere else after this.</p>
    </div>

    @if($errors->any())
      <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}"/>
      <div class="input-group">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" required value="{{ old('email', $email) }}"/>
      </div>
      <div class="input-group">
        <label for="password">New password</label>
        <input id="password" type="password" name="password" autocomplete="new-password" required minlength="8"/>
      </div>
      <div class="input-group">
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required/>
      </div>
      <button class="btn btn-primary btn-block" type="submit">Set new password →</button>
    </form>
  </section>
</div>
</body>
</html>
