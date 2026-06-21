<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Forgot password · Bodhira.ai</title>
<link rel="icon" href="{{ asset_v('assets/img/favicon.png') }}"/>
<link rel="stylesheet" href="{{ asset('assets/app-web/styles.css') }}"/>
</head>
<body>
<div class="auth-shell">
  <section class="auth-side">
    <div>
      <div class="badge">🧠 AI-POWERED EDTECH</div>
      <div class="head">
        <h1>Forgot password?</h1>
        <p>Enter your email and we'll send you a link to set a new one.</p>
      </div>
    </div>
  </section>

  <section class="auth-form">
    <div class="head">
      <h2>Reset your password</h2>
      <p>We'll email you a secure link.</p>
    </div>

    @if(session('status'))
      <div class="alert-success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
      <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <div class="input-group">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" required autofocus value="{{ old('email') }}"/>
      </div>
      <button class="btn btn-primary btn-block" type="submit">Send reset link →</button>
      <div style="margin-top:14px;text-align:center;">
        <a href="{{ route('login') }}" style="font-size:13px;color:var(--text-2);text-decoration:underline;">← Back to sign in</a>
      </div>
    </form>
  </section>
</div>
</body>
</html>
