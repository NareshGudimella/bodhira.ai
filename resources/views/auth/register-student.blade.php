<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Sign up · Bodhira.ai</title>
<link rel="icon" href="{{ asset_v('assets/img/favicon.png') }}"/>
<link rel="stylesheet" href="{{ asset('assets/app-web/styles.css') }}"/>
</head>
<body>
<div class="auth-shell">

  <section class="auth-side">
    <div>
      <div class="badge">🧠 AI-POWERED EDTECH</div>
      <div class="head">
        @if($plan)
          <h1>You're picking the <span style="color:var(--primary);">{{ $plan->name }}</span> plan.</h1>
          <p>{{ $plan->tagline ?: "Pick your board and grade and you're set in 30 seconds." }}</p>
        @else
          <h1>Try Bodhira.ai free for 7 days.</h1>
          <p>Pick your board and grade, get instant access to the full syllabus. No card needed for the trial.</p>
        @endif
      </div>
    </div>

    @if($plan)
      <div class="demo">
        <div class="label">{{ strtoupper($plan->name) }} · {{ $cycle === 'yearly' ? 'YEARLY' : 'MONTHLY' }}</div>
        <div class="row">
          <span>Price</span>
          <span>
            ₹{{ number_format($cycle === 'yearly' ? $plan->yearly_price : $plan->monthly_price) }} / {{ $cycle === 'yearly' ? 'year' : 'month' }}
          </span>
        </div>
        @if($plan->trial_days > 0)
          <div class="row"><span>Free trial</span><span>{{ $plan->trial_days }} days</span></div>
        @endif
        @foreach((array) ($plan->features ?? []) as $feat)
          <div class="row"><span>✓ {{ $feat }}</span><span></span></div>
        @endforeach
        <div class="row" style="margin-top:10px;">
          <span style="opacity:.6;font-size:11px;">Change plan?</span>
          <a href="{{ route('pricing') }}" style="font-size:11px;color:var(--primary);text-decoration:underline;">Compare all →</a>
        </div>
      </div>
    @else
      <div class="demo">
        <div class="label">WHAT YOU GET</div>
        <div class="row"><span>📚 Full chapter library</span><span>per syllabus</span></div>
        <div class="row"><span>✏️ Quizzes & progress</span><span>tracked</span></div>
        <div class="row"><span>🤖 AI doubt solver</span><span>(Premium)</span></div>
        <div class="row"><span>💳 No card needed</span><span>for trial</span></div>
      </div>
    @endif
  </section>

  <section class="auth-form">
    <div class="head">
      <h2>Create your student account</h2>
      <p>Already have one? <a href="{{ route('login') }}" style="color:var(--primary-dark);font-weight:700;">Sign in →</a></p>
    </div>

    @if($errors->any())
      <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register.student.store') }}">
      @csrf
      @if($plan)
        <input type="hidden" name="plan_key" value="{{ $plan->key }}"/>
        <input type="hidden" name="cycle" value="{{ $cycle }}"/>
      @endif

      <div class="input-group">
        <label for="name">Full name</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="120" autofocus/>
      </div>

      <div class="input-group">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="160"/>
      </div>

      <div class="input-group">
        <label for="phone">Phone (optional)</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" maxlength="20" placeholder="+91…"/>
      </div>

      <div class="input-group">
        <label for="syllabus_id">Board &amp; grade</label>
        <select id="syllabus_id" name="syllabus_id" required>
          <option value="">— Select your board &amp; grade —</option>
          @foreach($syllabi as $board => $items)
            <optgroup label="{{ $items->first()->board === 'CBSE' ? 'CBSE' : ($items->first()->board === 'ICSE' ? 'ICSE' : (str_starts_with($items->first()->board, 'STATE_') ? 'State Board · '.substr($items->first()->board, 6) : $items->first()->board)) }}">
              @foreach($items as $s)
                <option value="{{ $s->id }}" {{ old('syllabus_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
              @endforeach
            </optgroup>
          @endforeach
        </select>
      </div>

      <div class="input-group">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required minlength="6" autocomplete="new-password"/>
      </div>

      <div class="input-group">
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"/>
      </div>

      <label class="checkbox-row" style="margin-bottom: 20px;">
        <input type="checkbox" name="accept" value="1" required/>
        I agree to the Terms of Service and Privacy Policy.
      </label>

      <button class="btn btn-primary btn-block" type="submit">
        @if($plan && ($plan->monthly_price > 0 || $plan->yearly_price > 0))
          Create account · Continue to payment →
        @else
          Start 7-day free trial →
        @endif
      </button>
    </form>
  </section>

</div>
</body>
</html>
