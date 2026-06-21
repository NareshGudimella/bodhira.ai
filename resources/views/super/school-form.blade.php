@extends('layouts.super')
@section('title', $school ? 'Edit '.$school->name : 'New School')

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
  }

  /* Breadcrumb */
  .breadcrumb { display:flex; align-items:center; gap:6px; font-size:13px; color:var(--text-3); margin-bottom:16px; }
  .breadcrumb a { color:var(--primary-dark); font-weight:600; text-decoration:none; }
  .breadcrumb a:hover { text-decoration:underline; }
  .breadcrumb .sep { opacity:.5; }

  /* Page head */
  .page-head { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:22px; gap:16px; flex-wrap:wrap; }
  .page-head .title { font-family:'Poppins'; font-size:27px; font-weight:800; letter-spacing:-.02em; }
  .page-head .sub   { font-size:13px; color:var(--text-2); margin-top:5px; }

  /* Form card */
  .form-card { background:var(--card); border:1px solid var(--border-2); border-radius:20px; padding:28px 32px; box-shadow:var(--shadow-sm); max-width:860px; }

  /* Section divider within the form */
  .form-section { margin-top:26px; padding-top:22px; border-top:1px solid var(--border-2); }
  .form-section-title { font-size:11px; font-weight:700; letter-spacing:.6px; color:var(--text-3); margin-bottom:16px; }

  /* Input groups */
  .input-group { display:flex; flex-direction:column; gap:6px; margin-bottom:0; }
  .input-group label { font-size:11px; font-weight:700; letter-spacing:.5px; color:var(--text-3); }
  .input-group input,
  .input-group select,
  .input-group textarea { padding:11px 14px; border-radius:11px; border:1px solid var(--border); background:#fff; font-size:13px; font-family:inherit; color:var(--text); }
  .input-group input:focus,
  .input-group select:focus,
  .input-group textarea:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(196,149,96,.15); }
  .input-group input[readonly] { background:var(--bg-2); color:var(--text-3); cursor:not-allowed; }
  .input-group small { font-size:11px; color:var(--text-3); }
  .input-group .err { font-size:11px; color:var(--danger); font-weight:600; }

  /* Grid layouts inside the form */
  .fg-2-1 { display:grid; grid-template-columns:2fr 1fr; gap:14px; }
  .fg-1-1 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
  .fg-3   { display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; }

  /* Syllabus checkbox grid */
  .syllabus-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:8px; margin-top:6px; }
  .syl-check { display:flex; align-items:center; gap:8px; padding:10px 12px; border:1px solid var(--border-2); border-radius:10px; cursor:pointer; background:var(--card); transition:.12s; }
  .syl-check.checked { background:var(--primary-light); border-color:var(--primary); }
  .syl-check input[type="checkbox"] { width:auto; accent-color:var(--primary-dark); }
  .syl-check span { font-size:13px; }
  .syl-check span b { color:var(--text); }

  /* Logo preview strip */
  .logo-preview { display:flex; align-items:center; gap:18px; padding:14px 18px; background:var(--bg-2); border-radius:14px; margin-top:10px; }
  .logo-preview img { width:64px; height:64px; object-fit:contain; background:#fff; border-radius:8px; border:1px solid var(--border-2); }
  .palette-chips { display:flex; gap:6px; margin-top:8px; flex-wrap:wrap; }
  .palette-chip  { display:flex; align-items:center; gap:6px; background:#fff; padding:4px 10px; border-radius:999px; border:1px solid var(--border-2); font-size:11px; font-family:monospace; }
  .palette-swatch { width:14px; height:14px; border-radius:50%; border:1px solid rgba(0,0,0,.1); }

  /* Buttons */
  .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 18px; border-radius:11px; font-size:13px; font-weight:700; cursor:pointer; border:none; min-height:42px; font-family:inherit; transition:.15s; text-decoration:none; }
  .btn-ghost   { background:var(--bg-2); color:var(--text); }
  .btn-ghost:hover { background:var(--border); }
  .btn-primary { background:linear-gradient(135deg,#D8A86C,var(--primary)); color:var(--brand); }
  .btn-primary:hover { filter:brightness(1.08); }

  @media (max-width:760px) {
    .fg-2-1 { grid-template-columns:1fr; }
    .fg-1-1 { grid-template-columns:1fr; }
    .fg-3   { grid-template-columns:1fr; }
    .form-card { padding:20px 18px; }
  }
</style>
@endpush

@section('content')

{{-- Breadcrumb --}}
<div class="breadcrumb">
  <a href="{{ route('super.schools') }}">Schools</a>
  <span class="sep">/</span>
  @if($school)
    <a href="{{ route('super.school', $school) }}">{{ $school->name }}</a>
    <span class="sep">/</span>
    <span>Edit</span>
  @else
    <span>Create</span>
  @endif
</div>

{{-- Page head --}}
<div class="page-head">
  <div>
    <div class="title">{{ $school ? 'Edit School' : 'Create School' }}</div>
    <div class="sub">{{ $school ? 'Update school details and billing plan.' : 'Onboard a new school onto the platform.' }}</div>
  </div>
</div>

<div class="form-card">
  <form method="POST"
        action="{{ $school ? route('super.school.update', $school) : route('super.school.store') }}"
        enctype="multipart/form-data">
    @csrf
    @if($school) @method('PATCH') @endif

    {{-- ── Basic Info ── --}}
    <div class="form-section-title">BASIC INFORMATION</div>

    <div class="fg-2-1" style="margin-bottom:14px">
      <div class="input-group">
        <label>SCHOOL NAME <span style="color:var(--danger)">*</span></label>
        <input type="text" name="name" value="{{ old('name', $school?->name) }}" required maxlength="160" placeholder="e.g. Sunrise Public School"/>
        @error('name')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>{{ $school ? 'CODE (READ-ONLY)' : 'CODE (OPTIONAL)' }}</label>
        <input type="text" name="code" value="{{ old('code', $school?->code) }}" maxlength="20"
               {{ $school ? 'readonly' : '' }} placeholder="Auto-generated if blank"/>
        @error('code')<div class="err">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="fg-1-1" style="margin-bottom:14px">
      <div class="input-group">
        <label>EMAIL</label>
        <input type="email" name="email" value="{{ old('email', $school?->email) }}" maxlength="160" placeholder="school@example.com"/>
        @error('email')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>PHONE</label>
        <input type="text" name="phone" value="{{ old('phone', $school?->phone) }}" maxlength="20" placeholder="+91 98765 43210"/>
        @error('phone')<div class="err">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="fg-3" style="margin-bottom:0">
      <div class="input-group">
        <label>CITY</label>
        <input type="text" name="city" value="{{ old('city', $school?->city) }}" maxlength="80"/>
        @error('city')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>STATE</label>
        <input type="text" name="state" value="{{ old('state', $school?->state) }}" maxlength="80"/>
        @error('state')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>COUNTRY</label>
        <input type="text" name="country" value="{{ old('country', $school?->country ?? 'India') }}" maxlength="80"/>
        @error('country')<div class="err">{{ $message }}</div>@enderror
      </div>
    </div>

    {{-- ── Billing ── --}}
    <div class="form-section">
      <div class="form-section-title">BILLING &amp; PLAN</div>
      <div class="fg-1-1">
        <div class="input-group">
          <label>PLAN</label>
          <select name="plan">
            @foreach(\App\Services\SuperAdminService::PLAN_PRICING as $planKey => $price)
              <option value="{{ $planKey }}" {{ old('plan', $school?->plan ?? 'free') === $planKey ? 'selected' : '' }}>
                {{ ucfirst($planKey) }} &mdash; {{ $price === 0 ? 'Free' : '₹'.number_format($price).'/mo' }}
              </option>
            @endforeach
          </select>
          @error('plan')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="input-group">
          <label>PLAN EXPIRES</label>
          <input type="date" name="plan_expires_at" value="{{ old('plan_expires_at', $school?->plan_expires_at?->toDateString()) }}"/>
          @error('plan_expires_at')<div class="err">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>

    {{-- ── Seat Caps + AI ── --}}
    <div class="form-section">
      <div class="form-section-title">SEAT CAPS &amp; AI ALLOWANCE</div>
      <div class="fg-3">
        <div class="input-group">
          <label>MAX TEACHERS</label>
          <input type="number" name="max_teachers" min="0" value="{{ old('max_teachers', $school?->max_teachers ?? 10) }}"/>
          <small>School admin can add up to this many teachers.</small>
          @error('max_teachers')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="input-group">
          <label>MAX STUDENTS</label>
          <input type="number" name="max_students" min="0" value="{{ old('max_students', $school?->max_students ?? 500) }}"/>
          <small>School admin can add up to this many students.</small>
          @error('max_students')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="input-group">
          <label>AI TOKENS / STUDENT / DAY</label>
          <input type="number" name="ai_daily_token_limit" min="0" value="{{ old('ai_daily_token_limit', $school?->ai_daily_token_limit ?? config('app.ai_daily_token_limit', 5000)) }}"/>
          <small>Daily AI token allowance per student.</small>
          @error('ai_daily_token_limit')<div class="err">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>

    {{-- ── Board / Syllabus ── --}}
    <div class="form-section">
      <div class="form-section-title">BOARD / SYLLABUS <span style="font-size:11px;color:var(--text-3);font-weight:500;letter-spacing:0">(content visible to this school's students)</span></div>
      @if($syllabi->isEmpty())
        <p style="font-size:13px;color:var(--text-3)">No syllabi defined yet. Create syllabi first, then assign them here.</p>
      @else
        <div class="syllabus-grid">
          @foreach($syllabi as $syl)
            @php $checked = in_array($syl->id, old('syllabi', $selectedSyllabi ?? []) ?: []); @endphp
            <label class="syl-check {{ $checked ? 'checked' : '' }}">
              <input type="checkbox" name="syllabi[]" value="{{ $syl->id }}" {{ $checked ? 'checked' : '' }}
                     onchange="this.closest('.syl-check').classList.toggle('checked', this.checked)"/>
              <span><b>{{ $syl->board }}</b> &middot; Grade {{ $syl->grade }}{{ $syl->name ? ' &middot; '.$syl->name : '' }}</span>
            </label>
          @endforeach
        </div>
      @endif
    </div>

    {{-- ── Logo ── --}}
    <div class="form-section">
      <div class="form-section-title">SCHOOL LOGO <span style="font-size:11px;color:var(--text-3);font-weight:500;letter-spacing:0">(PNG / JPG / WebP, max 5 MB)</span></div>
      <div class="input-group">
        <input type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/gif"/>
        <small>When uploaded, dominant colours are extracted and applied as the school's brand theme for all users in that school.</small>
      </div>

      @if($school?->logo)
        <div class="logo-preview">
          <img src="{{ $school->logo }}" alt="Current logo"/>
          <div style="flex:1">
            <div style="font-size:11px;font-weight:700;color:var(--text-3);letter-spacing:.5px">CURRENT LOGO &amp; EXTRACTED PALETTE</div>
            @php $theme = $school->settings['theme'] ?? []; @endphp
            @if(! empty($theme))
              <div class="palette-chips">
                @foreach(['primary','primary_dark','primary_light','brand','accent'] as $key)
                  @if(! empty($theme[$key]))
                    <div class="palette-chip" title="{{ $key }}: {{ $theme[$key] }}">
                      <span class="palette-swatch" style="background:{{ $theme[$key] }}"></span>
                      {{ $theme[$key] }}
                    </div>
                  @endif
                @endforeach
              </div>
            @else
              <div style="font-size:12px;color:var(--text-3);margin-top:6px">No palette extracted yet — re-upload the logo to generate one.</div>
            @endif
          </div>
        </div>
      @endif
    </div>

    {{-- ── Actions ── --}}
    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:28px;padding-top:20px;border-top:1px solid var(--border-2)">
      <a href="{{ route('super.schools') }}" class="btn btn-ghost">Cancel</a>
      <button class="btn btn-primary" type="submit">{{ $school ? 'Save Changes' : 'Create School' }}</button>
    </div>

  </form>
</div>
@endsection
