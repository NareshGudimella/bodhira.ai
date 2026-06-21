@extends('layouts.student')
@section('title', __('Settings'))

@php $u = auth()->user(); @endphp

@push('head')
<style>
  .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .grid-3 { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; }
  @media (max-width: 1100px) { .grid-2, .grid-3 { grid-template-columns: 1fr; } }

  .avatar-lg { width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 26px; color: #fff; flex-shrink: 0; box-shadow: 0 0 0 4px rgba(196,149,96,.2); object-fit: cover; }
  .avatar-xl { width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 38px; color: #fff; flex-shrink: 0; object-fit: cover; box-shadow: 0 0 0 5px rgba(196,149,96,.22), 0 12px 26px rgba(42,14,19,.18); }
  .po-row { display: flex; align-items: center; gap: 20px; margin-top: 4px; }
  .po-info { flex: 1; min-width: 0; }
  .po-edit { margin-left: auto; flex-shrink: 0; }
  @media (max-width: 520px) { .po-row { flex-wrap: wrap; } .po-edit { margin-left: 0; width: 100%; } }

  .lang-tabs { display: flex; gap: 8px; background: var(--bg-2); padding: 6px; border-radius: 14px; margin-top: 14px; }
  .lang-tab  { flex: 1; text-align: center; padding: 14px; border-radius: 11px; font-weight: 700; font-size: 14px; cursor: pointer; transition: .15s; border: none; background: transparent; font-family: inherit; color: var(--text-2); text-decoration: none; }
  .lang-tab.active { background: linear-gradient(135deg,var(--brand-lift),var(--brand)); color: var(--primary); box-shadow: 0 4px 12px rgba(42,14,19,.2); }
  .lang-tab small { display: block; font-size: 11px; opacity: .7; margin-top: 2px; }

  .theme-opts { display: flex; gap: 10px; margin-top: 14px; }
  .theme-opt  { flex: 1; text-align: center; padding: 18px 10px; border-radius: 14px; border: 2px solid var(--border-2); font-size: 12px; font-weight: 700; cursor: pointer; transition: .15s; background: var(--card); color: var(--text); }
  .theme-opt:hover { border-color: var(--primary); transform: translateY(-2px); }
  .theme-opt.active { border-color: var(--primary); background: var(--primary-light); box-shadow: 0 4px 12px rgba(196,149,96,.18); }
  .theme-opt .te { font-size: 24px; display: block; margin-bottom: 6px; }

  .set-row { display: flex; align-items: center; justify-content: space-between; padding: 13px 0; border-bottom: 1px solid var(--border-2); }
  .set-row:last-child { border-bottom: none; }
  .sr-t { font-size: 14px; font-weight: 700; }
  .sr-s { font-size: 12px; color: var(--text-3); margin-top: 2px; }
  .toggle { width: 44px; height: 26px; border-radius: 999px; background: var(--border); position: relative; flex-shrink: 0; cursor: pointer; transition: background .2s; }
  .toggle.on { background: linear-gradient(135deg,#D8A86C,var(--primary)); }
  .toggle .knob { position: absolute; top: 3px; left: 3px; width: 20px; height: 20px; border-radius: 50%; background: #fff; transition: left .2s; box-shadow: 0 2px 4px rgba(0,0,0,.2); }
  .toggle.on .knob { left: 21px; }

  .qa-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; }
  @media (max-width: 1100px) { .qa-grid { grid-template-columns: repeat(2,1fr); } }
  @media (max-width: 640px)  { .qa-grid { grid-template-columns: 1fr; } }
  .qa-card { display: flex; flex-direction: column; gap: 8px; padding: 18px; border-radius: 16px; background: var(--card); border: 1px solid var(--border-2); box-shadow: var(--shadow-sm); transition: .18s; text-decoration: none; color: var(--text); cursor: pointer; text-align: left; font-family: inherit; }
  .qa-card:hover { transform: translateY(-2px); border-color: var(--primary); box-shadow: var(--shadow-md); }
  .qa-ico { width: 46px; height: 46px; border-radius: 13px; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: inset 0 1px 0 rgba(255,255,255,.5); }
  .qa-t { font-size: 14px; font-weight: 800; }
  .qa-s { font-size: 12px; color: var(--text-2); }
  .i-rose   { background: linear-gradient(135deg,#FFE4E6,#FECDD3); color: #BE123C; }
  .i-blue   { background: linear-gradient(135deg,#DBEAFE,#BFDBFE); color: #1D4ED8; }
  .i-green  { background: linear-gradient(135deg,#DCFCE7,#BBF7D0); color: #15803D; }
  .i-amber  { background: linear-gradient(135deg,#FEF3C7,#FDE68A); color: #B45309; }
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px; border-radius: 11px; font-size: 13px; font-weight: 700; cursor: pointer; border: none; font-family: inherit; transition: .15s; }
  .btn-ghost { background: var(--bg-2); color: var(--text); }
  .btn-primary { background: linear-gradient(135deg,#D8A86C,var(--primary)); color: var(--brand); box-shadow: 0 6px 16px rgba(196,149,96,.35); }
  .btn-sm { padding: 8px 14px; font-size: 12px; min-height: 36px; border-radius: 9px; }
  .mt { margin-top: 16px; }

  /* Modal */
  .pm-modal-ov { position: fixed; inset: 0; z-index: 2000; display: none; align-items: center; justify-content: center; padding: 20px; background: rgba(20,8,10,.55); backdrop-filter: blur(4px); }
  .pm-modal-ov.open { display: flex; animation: pmFadeIn .2s ease; }
  .pm-modal { background: var(--card); border: 1px solid var(--border-2); border-radius: 20px; width: 100%; max-width: 470px; box-shadow: var(--shadow-lg); overflow: hidden; animation: pmScaleIn .25s var(--ease-out); }
  .pm-modal-head { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px; border-bottom: 1px solid var(--border-2); }
  .pm-modal-head h3 { font-size: 17px; font-weight: 800; }
  .pm-modal-x { border: none; background: var(--bg-2); width: 32px; height: 32px; border-radius: 10px; cursor: pointer; font-size: 15px; color: var(--text-2); }
  .pm-modal-body { padding: 22px; }
  .pm-field { margin-bottom: 14px; }
  .pm-field label { display: block; font-size: 11px; font-weight: 800; letter-spacing: .5px; color: var(--text-3); text-transform: uppercase; margin-bottom: 6px; }
  .pm-field input, .pm-field select { width: 100%; padding: 12px 14px; border-radius: 11px; border: 1px solid var(--border); background: var(--card); font-size: 14px; font-family: inherit; color: var(--text); }
  .pm-field input:focus, .pm-field select:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(196,149,96,.15); }
  .pm-modal-foot { display: flex; gap: 10px; justify-content: flex-end; margin-top: 6px; }
  .pm-err { background: var(--danger-light); color: var(--danger); border: 1px solid #FECACA; padding: 10px 13px; border-radius: 10px; font-size: 12.5px; font-weight: 600; margin-bottom: 14px; }
</style>
@endpush

@section('content')
<div class="page-head" style="align-items:center;">
  <div style="display:flex;align-items:center;gap:18px;">
    <div class="set-gear"><span class="g1">⚙️</span><span class="g2">✨</span></div>
    <div>
      <div class="title">{{ __('Settings & Preferences') }}</div>
      <div class="sub">{{ __('Manage your account and personalize your learning experience.') }}</div>
    </div>
  </div>
</div>
<style>
  .set-gear { position:relative; width:58px; height:58px; flex-shrink:0; display:flex; align-items:center; justify-content:center; border-radius:17px;
    background:linear-gradient(135deg,#3D1520,#1A0A0C); box-shadow:inset 0 1px 0 rgba(255,255,255,.12), 0 10px 24px rgba(42,14,19,.3); }
  .set-gear .g1 { font-size:28px; display:inline-block; animation:gearSpin 6s linear infinite; }
  @keyframes gearSpin { to { transform:rotate(360deg); } }
  .set-gear .g2 { position:absolute; top:5px; right:6px; font-size:14px; animation:gearSpark 2.4s ease-in-out infinite; }
  @keyframes gearSpark { 0%,100%{ opacity:.3; transform:scale(.7); } 50%{ opacity:1; transform:scale(1.1); } }
</style>

{{-- ── Row 1: Profile overview + Language ── --}}
<div class="grid-2">
  <div class="card card-pad-lg">
    <div class="section-head"><h2>👤 {{ __('Profile Overview') }}</h2></div>
    <div class="po-row">
      @if($u?->avatar)
        <img class="avatar-xl" src="{{ $u->avatar }}" alt="{{ $u->name }}"/>
      @else
        <div class="avatar-xl" style="background:linear-gradient(135deg,#7A1F3D,#C42060);">{{ strtoupper(mb_substr($u?->name ?? '?', 0, 1)) }}</div>
      @endif
      <div class="po-info">
        <div style="font-size:20px;font-weight:800;">{{ $u?->name }}</div>
        <div style="font-size:13px;color:var(--text-2);margin-top:2px;">
          @if($u?->grade) {{ __('Grade') }} {{ $u->grade }} @endif
          @if($u?->section) · {{ __('Section') }} {{ $u->section }} @endif
        </div>
        <div style="font-size:13px;color:var(--text-3);margin-top:2px;">🏫 {{ $u?->school?->name ?? __('Bodhira.ai') }}</div>
      </div>
      <button type="button" class="btn btn-primary btn-sm po-edit" onclick="pmOpenModal('edit-profile-modal')">✏️ {{ __('Edit Profile') }}</button>
    </div>
  </div>

  <div class="card card-pad-lg">
    <div class="section-head"><h2>🌐 {{ __('Language') }}</h2></div>
    <div class="sub" style="margin-bottom:0;">{{ __('Choose your preferred language. The app will switch instantly.') }}</div>
    <div class="lang-tabs">
      @foreach($locales as $code => $label)
        <a href="{{ route('locale.switch', $code) }}" class="lang-tab {{ $current === $code ? 'active' : '' }}">
          {{ $label }}<small>{{ strtoupper($code) }}</small>
        </a>
      @endforeach
    </div>
  </div>
</div>

{{-- ── Row 2: Appearance + Notifications + Learning prefs ── --}}
<div class="grid-3" style="margin-top:20px;">
  <div class="card card-pad-lg">
    <div class="section-head"><h2>🎨 {{ __('Appearance') }}</h2></div>
    <div class="sub" style="margin-bottom:0;">{{ __('Switches instantly and remembers your choice.') }}</div>
    <div class="theme-opts">
      <div class="theme-opt active" data-theme-opt="classic" onclick="pmSetTheme('classic')"><span class="te">☀️</span>{{ __('Bodhira.ai Classic') }}</div>
      <div class="theme-opt" data-theme-opt="dark" onclick="pmSetTheme('dark')"><span class="te">🌙</span>{{ __('Dark Mode') }}</div>
      <div class="theme-opt" data-theme-opt="light" onclick="pmSetTheme('light')"><span class="te">🌗</span>{{ __('Light Mode') }}</div>
    </div>

    <div style="font-size:11px;font-weight:800;letter-spacing:.6px;color:var(--text-3);text-transform:uppercase;margin:18px 0 0;">{{ __('Card Style') }}</div>
    <div class="theme-opts">
      <div class="theme-opt active" data-cards-opt="plain" onclick="pmSetCards('plain')"><span class="te">🟤</span>{{ __('Plain') }}<br><small style="font-weight:600;color:var(--text-3);">{{ __('One gold tone') }}</small></div>
      <div class="theme-opt" data-cards-opt="colorful" onclick="pmSetCards('colorful')"><span class="te">🌈</span>{{ __('Colorful') }}<br><small style="font-weight:600;color:var(--text-3);">{{ __('Color per subject') }}</small></div>
    </div>
  </div>

  <div class="card card-pad-lg">
    <div class="section-head"><h2>🔔 {{ __('Notifications') }}</h2></div>
    @php
      $notifRows = [
        ['assignments', 'Assignments',    __('New assignment alerts')],
        ['quizzes',     'Quizzes & Tests', __('Upcoming quiz reminders')],
        ['live',        'Live Classes',   __('Class reminders')],
        ['achievements','Achievements',   __('Celebrate milestones')],
      ];
    @endphp
    @foreach($notifRows as $row)
      <div class="set-row">
        <div><div class="sr-t">{{ $row[1] }}</div><div class="sr-s">{{ $row[2] }}</div></div>
        <div class="toggle on" data-pref="notif.{{ $row[0] }}" onclick="pmToggle(this)"><span class="knob"></span></div>
      </div>
    @endforeach
  </div>

  <div class="card card-pad-lg">
    <div class="section-head"><h2>🎓 {{ __('Learning Preferences') }}</h2></div>
    @php
      $learnRows = [
        ['xp',      'Show XP Rewards',       __('See XP for every activity')],
        ['reminder','Daily Reminder',        __('Gentle nudges')],
        ['summary', 'Weekly Summary',        __('Progress recap')],
        ['smart',   'Smart Recommendations', __('AI suggestions')],
      ];
    @endphp
    @foreach($learnRows as $row)
      <div class="set-row">
        <div><div class="sr-t">{{ $row[1] }}</div><div class="sr-s">{{ $row[2] }}</div></div>
        <div class="toggle on" data-pref="learn.{{ $row[0] }}" onclick="pmToggle(this)"><span class="knob"></span></div>
      </div>
    @endforeach
  </div>
</div>

{{-- ── Account & Security ── --}}
<div class="card card-pad-lg" style="margin-top:20px;">
  <div class="section-head"><h2>🛡 {{ __('Account & Security') }}</h2></div>
  <div class="qa-grid">
    <button type="button" class="qa-card" onclick="pmOpenModal('change-password-modal')">
      <div class="qa-ico i-rose">🔒</div>
      <div class="qa-t">{{ __('Change Password') }}</div>
      <div class="qa-s">{{ __('Update your password') }}</div>
    </button>
    <button type="button" class="qa-card" onclick="pmToggleSession()">
      <div class="qa-ico i-blue">📱</div>
      <div class="qa-t">{{ __('Connected Devices') }}</div>
      <div class="qa-s">{{ __('This device · active now') }}</div>
    </button>
    <button type="button" class="qa-card" onclick="pmOpenModal('edit-profile-modal')">
      <div class="qa-ico i-green">👁</div>
      <div class="qa-t">{{ __('Privacy Settings') }}</div>
      <div class="qa-s">{{ __('Manage your details') }}</div>
    </button>
    <button type="button" class="qa-card" onclick="document.getElementById('logout-form-settings').submit();">
      <div class="qa-ico i-amber">⎋</div>
      <div class="qa-t">{{ __('Logout') }}</div>
      <div class="qa-s">{{ __('Sign out of this session') }}</div>
    </button>
  </div>
  <form id="logout-form-settings" method="POST" action="{{ route('logout') }}" style="display:none;">@csrf</form>
</div>

{{-- ── Edit Profile modal ── --}}
<div class="pm-modal-ov" id="edit-profile-modal" onclick="if(event.target===this)pmCloseModal('edit-profile-modal')">
  <div class="pm-modal">
    <div class="pm-modal-head"><h3>✏️ {{ __('Edit Profile') }}</h3><button type="button" class="pm-modal-x" onclick="pmCloseModal('edit-profile-modal')">✕</button></div>
    <div class="pm-modal-body">
      @if($errors->hasAny(['name','phone','dob','gender','avatar']))
        <div class="pm-err">{{ $errors->first('name') ?: ($errors->first('phone') ?: ($errors->first('dob') ?: ($errors->first('gender') ?: $errors->first('avatar')))) }}</div>
      @endif
      <form method="POST" action="{{ route('student.profile.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="pm-field"><label>{{ __('Full Name') }}</label><input type="text" name="name" value="{{ old('name', $u?->name) }}" required/></div>
        <div class="pm-field"><label>{{ __('Phone') }}</label><input type="text" name="phone" value="{{ old('phone', $u?->phone) }}" placeholder="+91…"/></div>
        <div class="grid-2" style="gap:14px;">
          <div class="pm-field"><label>{{ __('Date of Birth') }}</label><input type="date" name="dob" value="{{ old('dob', optional($u?->dob)->format('Y-m-d')) }}"/></div>
          <div class="pm-field"><label>{{ __('Gender') }}</label>
            <select name="gender">
              <option value="">{{ __('Prefer not to say') }}</option>
              @foreach(['male'=>__('Male'),'female'=>__('Female'),'other'=>__('Other')] as $g=>$gl)
                <option value="{{ $g }}" @selected(old('gender',$u?->gender)===$g)>{{ $gl }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="pm-field"><label>{{ __('Profile Photo') }}</label><input type="file" name="avatar" accept="image/*"/></div>
        <div class="pm-modal-foot">
          <button type="button" class="btn btn-ghost" onclick="pmCloseModal('edit-profile-modal')">{{ __('Cancel') }}</button>
          <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- ── Change Password modal ── --}}
<div class="pm-modal-ov" id="change-password-modal" onclick="if(event.target===this)pmCloseModal('change-password-modal')">
  <div class="pm-modal">
    <div class="pm-modal-head"><h3>🔒 {{ __('Change Password') }}</h3><button type="button" class="pm-modal-x" onclick="pmCloseModal('change-password-modal')">✕</button></div>
    <div class="pm-modal-body">
      @if($errors->hasAny(['current_password','password']))
        <div class="pm-err">{{ $errors->first('current_password') ?: $errors->first('password') }}</div>
      @endif
      <form method="POST" action="{{ route('student.password.update') }}">
        @csrf
        <div class="pm-field"><label>{{ __('Current Password') }}</label><input type="password" name="current_password" autocomplete="current-password" required/></div>
        <div class="pm-field"><label>{{ __('New Password') }}</label><input type="password" name="password" autocomplete="new-password" required minlength="8"/></div>
        <div class="pm-field"><label>{{ __('Confirm New Password') }}</label><input type="password" name="password_confirmation" autocomplete="new-password" required minlength="8"/></div>
        <div class="pm-modal-foot">
          <button type="button" class="btn btn-ghost" onclick="pmCloseModal('change-password-modal')">{{ __('Cancel') }}</button>
          <button type="submit" class="btn btn-primary">{{ __('Update Password') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function pmOpenModal(id){ var m=document.getElementById(id); if(m) m.classList.add('open'); }
  function pmCloseModal(id){ var m=document.getElementById(id); if(m) m.classList.remove('open'); }
  function pmToggle(el){
    el.classList.toggle('on');
    try{ localStorage.setItem('pref:'+el.dataset.pref, el.classList.contains('on')?'1':'0'); }catch(e){}
    if(window.pmToast) pmToast('Preference saved');
  }
  function pmToggleSession(){ if(window.pmToast) pmToast('You are signed in on this device only.'); }

  document.addEventListener('DOMContentLoaded', function(){
    // restore toggle states
    document.querySelectorAll('.toggle[data-pref]').forEach(function(t){
      var v; try{ v=localStorage.getItem('pref:'+t.dataset.pref); }catch(e){}
      if(v==='0') t.classList.remove('on'); else if(v==='1') t.classList.add('on');
    });
    // mark active theme tab
    var cur = document.documentElement.getAttribute('data-theme') || 'classic';
    document.querySelectorAll('[data-theme-opt]').forEach(function(el){
      el.classList.toggle('active', el.getAttribute('data-theme-opt')===cur);
    });
    // mark active card style
    var curCards = document.documentElement.getAttribute('data-cards')==='colorful' ? 'colorful' : 'plain';
    document.querySelectorAll('[data-cards-opt]').forEach(function(el){
      el.classList.toggle('active', el.getAttribute('data-cards-opt')===curCards);
    });
    // re-open modal if its form had validation errors
    @if($errors->hasAny(['current_password','password'])) pmOpenModal('change-password-modal'); @endif
    @if($errors->hasAny(['name','phone','dob','gender','avatar'])) pmOpenModal('edit-profile-modal'); @endif
    // Esc closes any open modal
    document.addEventListener('keydown', function(e){ if(e.key==='Escape'){ document.querySelectorAll('.pm-modal-ov.open').forEach(function(m){ m.classList.remove('open'); }); } });
  });
</script>
@endpush
