@extends('layouts.super')
@section('title', $plan ? 'Edit '.$plan->name : 'New Plan')

@push('head')
<style>
  .tw-main main { background: var(--page-bg); max-width: none; }

  :root {
    --primary:#C49560; --primary-dark:#A87840; --primary-light:#FDF4E8;
    --brand:#2A0E13; --brand-lift:#52202E; --bg-2:#F7F0E6; --card:#FFFFFF; --page-bg:#F4ECE0;
    --text:#1A0A0C; --text-2:#6B4A38; --text-3:#A8896A;
    --border:#E8D4B8; --border-2:#F3E9D8;
    --success:#1A7A48; --success-light:#EDFAF4;
    --warning:#C47A20; --warning-light:#FFF8ED;
    --danger:#C42020; --danger-light:#FEF2F2;
    --shadow-sm:0 1px 2px rgba(42,14,19,.05),0 0 0 1px rgba(42,14,19,.04);
    --shadow-md:0 6px 18px rgba(42,14,19,.10),0 2px 5px rgba(42,14,19,.05);
  }

  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  /* Breadcrumb */
  .breadcrumb { display:flex; align-items:center; gap:8px; font-size:13px; color:var(--text-3); margin-bottom:18px; flex-wrap:wrap; }
  .breadcrumb a { color:var(--primary-dark); font-weight:700; text-decoration:none; }
  .breadcrumb a:hover { text-decoration:underline; }
  .breadcrumb .sep { color:var(--border); }

  /* Card */
  .form-card { background:var(--card); border:1px solid var(--border-2); border-radius:20px; padding:28px; box-shadow:var(--shadow-sm),inset 0 1px 0 rgba(255,255,255,.6); max-width:780px; }

  /* Input group */
  .input-group { margin-bottom:18px; }
  .input-group label { display:block; font-size:11px; font-weight:700; color:var(--text-3); letter-spacing:.6px; margin-bottom:6px; text-transform:uppercase; }
  .input-group input,
  .input-group select,
  .input-group textarea {
    width:100%; padding:13px 14px; border-radius:11px; border:1px solid var(--border);
    background:#fff; font-size:14px; font-family:inherit; color:var(--text); resize:vertical;
    box-sizing:border-box;
  }
  .input-group input:focus,
  .input-group select:focus,
  .input-group textarea:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }
  .input-group .hint { font-size:11px; color:var(--text-3); margin-top:5px; }
  .input-group .error { font-size:11px; color:var(--danger); margin-top:5px; font-weight:600; }

  /* Grid helpers */
  .g2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
  .g3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; }

  /* Buttons */
  .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; min-height:42px; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-brand   { background:linear-gradient(135deg,var(--brand-lift),var(--brand)); color:var(--primary); box-shadow:0 6px 16px rgba(42,14,19,.25); }
  .btn-brand:hover { filter:brightness(1.1); }
  .btn-primary { background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); box-shadow:0 6px 16px rgba(196,149,96,.4); }
  .btn-ghost   { background:var(--bg-2); color:var(--text); }
  .btn-ghost:hover { background:var(--border); }

  /* Section divider */
  .form-section { font-size:11px; font-weight:700; letter-spacing:.6px; color:var(--text-3); text-transform:uppercase; padding-bottom:10px; border-bottom:1px solid var(--border-2); margin-bottom:16px; margin-top:24px; }
  .form-section:first-of-type { margin-top:0; }

  @media (max-width:640px) {
    .g2, .g3 { grid-template-columns:1fr; }
    .form-card { padding:20px; }
  }
</style>
@endpush

@section('content')

<div class="breadcrumb">
  <a href="{{ route('super.plans') }}">Plans</a>
  <span class="sep">/</span>
  <span>{{ $plan ? 'Edit '.$plan->name : 'Create' }}</span>
</div>

<div class="page-head">
  <div>
    <div class="title">{{ $plan ? '✏️ Edit Plan' : '💳 New Plan' }}</div>
    <div class="sub">Pricing here drives the public /pricing page and the in-app paywall.</div>
  </div>
</div>

<div class="form-card">
  <form method="POST" action="{{ $plan ? route('super.plan.update', $plan) : route('super.plan.store') }}">
    @csrf
    @if($plan) @method('PATCH') @endif

    <div class="form-section">Identity</div>

    <div class="g2">
      <div class="input-group">
        <label>Name</label>
        <input type="text" name="name" required maxlength="100"
               value="{{ old('name', $plan?->name) }}" placeholder="Individual Basic"/>
        @error('name') <div class="error">{{ $message }}</div> @enderror
      </div>
      <div class="input-group">
        <label>Audience</label>
        <select name="audience" required>
          @php $aud = old('audience', $plan?->audience ?? 'individual'); @endphp
          <option value="individual" {{ $aud === 'individual' ? 'selected' : '' }}>Individual (B2C)</option>
          <option value="school"     {{ $aud === 'school' ? 'selected' : '' }}>School (B2B)</option>
        </select>
        @error('audience') <div class="error">{{ $message }}</div> @enderror
      </div>
    </div>

    <div class="input-group">
      <label>Key</label>
      <input type="text" name="key" maxlength="50" pattern="[a-z0-9_]+"
             value="{{ old('key', $plan?->key) }}" placeholder="individual_basic"/>
      <div class="hint">Machine identifier — lowercase letters, digits, underscores. Auto-generated from the name if left blank.</div>
      @error('key') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="input-group">
      <label>Tagline</label>
      <input type="text" name="tagline" maxlength="200"
             value="{{ old('tagline', $plan?->tagline) }}" placeholder="Full syllabus access"/>
      @error('tagline') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="input-group">
      <label>Description</label>
      <textarea name="description" rows="2" placeholder="Optional longer description…">{{ old('description', $plan?->description) }}</textarea>
      @error('description') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="input-group">
      <label>Features</label>
      <textarea name="features" rows="5" placeholder="One feature per line&#10;e.g. Unlimited quizzes&#10;AI tutor access">{{ old('features', is_array($plan?->features) ? implode("\n", $plan->features) : '') }}</textarea>
      <div class="hint">One feature per line — shown as bullet points on the pricing page.</div>
      @error('features') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-section">Pricing</div>

    <div class="g3">
      <div class="input-group">
        <label>Monthly Price (₹)</label>
        <input type="number" name="monthly_price" required min="0" max="9999999"
               value="{{ old('monthly_price', $plan?->monthly_price ?? 0) }}"/>
        @error('monthly_price') <div class="error">{{ $message }}</div> @enderror
      </div>
      <div class="input-group">
        <label>Yearly Price (₹)</label>
        <input type="number" name="yearly_price" required min="0" max="99999999"
               value="{{ old('yearly_price', $plan?->yearly_price ?? 0) }}"/>
        @error('yearly_price') <div class="error">{{ $message }}</div> @enderror
      </div>
      <div class="input-group">
        <label>Trial Days</label>
        <input type="number" name="trial_days" min="0" max="90"
               value="{{ old('trial_days', $plan?->trial_days ?? 0) }}"/>
        @error('trial_days') <div class="error">{{ $message }}</div> @enderror
      </div>
    </div>

    <div class="form-section">Display &amp; Visibility</div>

    <div class="g3">
      <div class="input-group">
        <label>Sort Order</label>
        <input type="number" name="sort_order" min="0" max="9999"
               value="{{ old('sort_order', $plan?->sort_order ?? 0) }}"/>
        <div class="hint">Lower number = shown first.</div>
        @error('sort_order') <div class="error">{{ $message }}</div> @enderror
      </div>
      <div class="input-group">
        <label>Featured?</label>
        <select name="is_featured">
          <option value="0" {{ ! old('is_featured', $plan?->is_featured ?? false) ? 'selected' : '' }}>No</option>
          <option value="1" {{ old('is_featured', $plan?->is_featured ?? false) ? 'selected' : '' }}>Yes — show ★ ribbon</option>
        </select>
        @error('is_featured') <div class="error">{{ $message }}</div> @enderror
      </div>
      <div class="input-group">
        <label>Status</label>
        <select name="is_active">
          <option value="1" {{ old('is_active', $plan?->is_active ?? true) ? 'selected' : '' }}>Active (visible)</option>
          <option value="0" {{ ! old('is_active', $plan?->is_active ?? true) ? 'selected' : '' }}>Hidden</option>
        </select>
        @error('is_active') <div class="error">{{ $message }}</div> @enderror
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
      <a class="btn btn-ghost" href="{{ route('super.plans') }}">Cancel</a>
      <button class="btn btn-primary" type="submit">{{ $plan ? 'Save Changes' : 'Create Plan' }}</button>
    </div>

  </form>
</div>

@endsection
