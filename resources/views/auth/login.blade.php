<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Sign in · Bodhira.ai</title>
<link rel="icon" href="{{ asset_v('assets/img/favicon.png') }}"/>
<link rel="stylesheet" href="{{ asset('assets/app-web/styles.css') }}"/>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,800;1,600&family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@600;700;800;900&display=swap');

.lx-wrap{display:grid;grid-template-columns:1.05fr 1fr;height:100vh;overflow:hidden}
@media(max-width:980px){.lx-wrap{grid-template-columns:1fr}.lx-left{display:none!important}}

/* ── Left cinematic panel ── */
.lx-left{
  position:relative;overflow:hidden;color:#F5E6CE;padding:42px 48px;display:flex;flex-direction:column;
  background:
    linear-gradient(180deg, rgba(7,4,9,.55) 0%, rgba(7,4,9,.1) 22%, transparent 44%, transparent 76%, rgba(7,4,9,.45) 100%),
    url('{{ asset_v('assets/img/auth/hero-journey.webp') }}') center/contain no-repeat #09060B;
  background-color:#09060B;
}
.lx-left::before{content:"";position:absolute;left:50%;bottom:-40px;transform:translateX(-50%);width:540px;height:420px;
  background:radial-gradient(circle at 50% 100%,rgba(255,170,80,.55),rgba(214,120,40,.22) 35%,transparent 62%);filter:blur(6px);pointer-events:none}
.lx-left::after{content:"";position:absolute;inset:0;background:
  radial-gradient(2px 2px at 20% 30%,rgba(255,220,170,.7),transparent),
  radial-gradient(2px 2px at 70% 18%,rgba(255,220,170,.6),transparent),
  radial-gradient(1.5px 1.5px at 82% 40%,rgba(255,220,170,.5),transparent),
  radial-gradient(1.5px 1.5px at 35% 12%,rgba(255,220,170,.55),transparent),
  radial-gradient(1.5px 1.5px at 60% 50%,rgba(255,220,170,.4),transparent);pointer-events:none}
.lx-left>*{position:relative;z-index:2}

.lx-logo{display:inline-flex;align-items:center;margin-bottom:30px;text-decoration:none}
.lx-logo img{height:46px;width:auto;max-width:230px;display:block;object-fit:contain;filter:drop-shadow(0 2px 12px rgba(0,0,0,.4))}
.lx-logo .m{width:48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;
  background:linear-gradient(135deg,#E2A857,#B8722E);box-shadow:inset 0 1px 0 rgba(255,255,255,.4),0 0 26px rgba(226,168,87,.4)}
.lx-logo .t{font-family:'Poppins';font-weight:800;font-size:22px;color:#fff;line-height:1}
.lx-logo .s{font-size:10px;letter-spacing:2.5px;color:rgba(226,168,87,.85);margin-top:4px}

.lx-head{font-family:'Playfair Display',serif;font-weight:800;font-size:46px;line-height:1.08;letter-spacing:-.01em;color:#FBF1E2}
.lx-head .gold{color:#E2A857;font-style:italic}
.lx-sub{margin-top:18px;max-width:340px;font-size:15px;line-height:1.65;color:rgba(245,230,206,.82)}
.lx-head{max-width:64%}
.lx-spacer{flex:1;min-height:240px}
.lx-embers{position:absolute;left:50%;bottom:8%;transform:translateX(-50%);width:52%;height:52%;pointer-events:none;z-index:2}
.lx-embers i{position:absolute;bottom:0;width:4px;height:4px;border-radius:50%;background:#FFE0AE;
  box-shadow:0 0 10px 1px rgba(255,176,80,.95);opacity:0;animation:lxEmber 5s linear infinite}
@keyframes lxEmber{0%{opacity:0;transform:translateY(0) scale(.45)}10%{opacity:1}82%{opacity:.85}100%{opacity:0;transform:translateY(-300px) scale(1.05)}}

/* scene */
.lx-scene{flex:1;position:relative;min-height:240px;margin:18px 0}
.lx-book{position:absolute;left:50%;bottom:6px;transform:translateX(-50%);font-size:74px;filter:drop-shadow(0 0 30px rgba(255,170,80,.65));z-index:3}
.lx-beam{position:absolute;left:50%;bottom:54px;transform:translateX(-50%);width:120px;height:170px;
  background:linear-gradient(to top,rgba(255,190,110,.5),transparent);clip-path:polygon(38% 100%,62% 100%,100% 0,0 0);filter:blur(3px);z-index:2}
.lx-node{position:absolute;display:flex;align-items:center;gap:10px;z-index:4}
.lx-node .ic{width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;
  background:rgba(40,16,18,.7);border:1.5px solid rgba(226,168,87,.55);box-shadow:0 0 18px rgba(226,168,87,.4);backdrop-filter:blur(4px)}
.lx-node .tx .n{font-size:13px;font-weight:800;color:#FBF1E2}
.lx-node .tx .c{font-size:11px;color:rgba(226,168,87,.85)}
.lx-n1{left:8%;bottom:18%}
.lx-n2{left:26%;bottom:42%}
.lx-n3{left:50%;top:30%}
.lx-n4{right:8%;top:6%}
.lx-path{position:absolute;inset:0;width:100%;height:100%;z-index:1;pointer-events:none}

.lx-quote{font-family:'Playfair Display',serif;font-style:italic;font-size:18px;line-height:1.5;color:#E2A857;max-width:240px;margin-bottom:22px;position:relative;padding-left:18px}
.lx-quote::before{content:"\201C";position:absolute;left:-6px;top:-14px;font-size:46px;color:rgba(226,168,87,.5)}
.lx-pills{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}
.lx-pill{background:rgba(40,16,18,.55);border:1px solid rgba(226,168,87,.22);border-radius:13px;padding:12px 12px}
.lx-pill .pt{display:flex;align-items:center;gap:7px;font-size:12px;font-weight:700;color:#FBF1E2}
.lx-pill .pv{font-size:11px;color:#7BD88F;font-weight:700;margin-top:5px}
.lx-trust{text-align:center;margin-top:22px;font-size:12px;color:rgba(245,230,206,.6);font-weight:600}

/* ── Right form panel ── */
.lx-right{background:#FBF6EF;padding:40px 56px;display:flex;flex-direction:column;justify-content:safe center;position:relative;height:100vh;overflow-y:auto}
.lx-right-inner{max-width:430px;width:100%;margin:0 auto}
.lx-lang{position:absolute;top:24px;right:32px;display:flex;align-items:center;gap:7px;font-size:13px;font-weight:700;color:var(--text-2);
  background:#fff;border:1px solid var(--border-2);padding:9px 14px;border-radius:999px;box-shadow:var(--shadow-sm)}
.lx-title{font-family:'Poppins';font-size:30px;font-weight:800;letter-spacing:-.02em;line-height:1.15}
.lx-title .b{color:#9A1B2F}
.lx-tagline{color:var(--text-2);font-size:14px;margin:8px 0 24px}

.lx-tabs{display:flex;gap:6px;background:#fff;border:1px solid var(--border-2);border-radius:14px;padding:6px;margin-bottom:24px;box-shadow:var(--shadow-sm)}
.lx-tab{flex:1;display:flex;align-items:center;justify-content:center;gap:8px;padding:11px;border-radius:10px;font-size:13px;font-weight:700;color:var(--text-2);cursor:pointer;border:none;background:transparent;font-family:inherit;transition:.15s}
.lx-tab.active{color:#fff;background:linear-gradient(135deg,#7A1320,#4A0C16);box-shadow:0 6px 16px rgba(42,14,19,.3)}

.lx-field{margin-bottom:16px}
.lx-field label{display:block;font-size:11px;font-weight:800;letter-spacing:.6px;color:var(--text-3);margin-bottom:7px}
.lx-input{display:flex;align-items:center;gap:10px;background:#fff;border:1px solid var(--border);border-radius:12px;padding:0 14px;transition:.15s}
.lx-input:focus-within{border-color:#9A1B2F;box-shadow:0 0 0 4px rgba(154,27,47,.12)}
.lx-input .ic{font-size:15px;color:var(--text-3)}
.lx-input input{flex:1;border:none;outline:none;background:transparent;padding:14px 0;font-size:14px;font-family:inherit;color:var(--text)}
.lx-input .eye{background:none;border:none;cursor:pointer;font-size:15px;color:var(--text-3)}
.lx-meta{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
.lx-check{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text-2);cursor:pointer}
.lx-check input{width:16px;height:16px;accent-color:#9A1B2F}
.lx-forgot{font-size:13px;font-weight:700;color:#9A1B2F}
.lx-submit{width:100%;border:none;cursor:pointer;font-family:inherit;padding:15px;border-radius:13px;font-size:15px;font-weight:800;color:#fff;
  background:linear-gradient(135deg,#9A1B2F,#5A0E18);box-shadow:0 10px 24px rgba(122,19,32,.32);transition:.15s}
.lx-submit:hover{filter:brightness(1.07)}
.lx-or{display:flex;align-items:center;gap:14px;margin:20px 0;color:var(--text-3);font-size:12px;font-weight:700}
.lx-or::before,.lx-or::after{content:"";flex:1;height:1px;background:var(--border-2)}
.lx-school{display:flex;align-items:center;gap:13px;background:#fff;border:1px solid var(--border-2);border-radius:14px;padding:14px 16px;cursor:pointer;transition:.15s}
.lx-school:hover{border-color:var(--primary)}
.lx-school .sic{width:42px;height:42px;border-radius:11px;background:linear-gradient(135deg,#F3E3CA,#E8D0A8);display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0}
.lx-school .st{font-size:14px;font-weight:800}
.lx-school .ss{font-size:12px;color:var(--text-3)}
.lx-school .ch{margin-left:auto;color:var(--text-3);font-size:18px}
.lx-new{display:flex;align-items:center;gap:13px;background:linear-gradient(135deg,#FBEFE0,#F8E6F0);border:1px solid var(--border-2);border-radius:14px;padding:14px 16px;margin-top:16px}
.lx-new .nic{font-size:22px}
.lx-new .nt{font-size:12px;color:var(--text-2)}
.lx-new a{display:block;font-size:13px;font-weight:800;color:#9A1B2F;margin-top:2px}
.lx-legal{margin-top:20px;text-align:center;font-size:11px;color:var(--text-3);line-height:1.6}
.lx-legal a{color:#9A1B2F;font-weight:700}
.lx-err{background:var(--danger-light);color:var(--danger);border:1px solid #FECACA;padding:11px 14px;border-radius:11px;font-size:13px;font-weight:600;margin-bottom:16px}
.lx-demo{margin-top:18px;font-size:11px;color:var(--text-3);text-align:center;line-height:1.7}
.lx-demo b{color:var(--text-2)}

/* ── Animated splash ── */
.lx-logo .m{animation:lxGlow 3s ease-in-out infinite}
.lx-left::after{animation:lxTwinkle 3.6s ease-in-out infinite}
.lx-head{animation:lxFadeUp .7s var(--ease-out,ease) both}
.lx-sub{animation:lxFadeUp .7s .12s var(--ease-out,ease) both}
.lx-book{animation:lxFloat 4s ease-in-out infinite}
.lx-beam{animation:lxBeam 3.4s ease-in-out infinite}
.lx-path path{animation:lxFlow 5s linear infinite}
.lx-node{animation:lxNodeIn .6s var(--ease-out,ease) both}
.lx-node .ic{animation:lxNodeFloat 3.4s ease-in-out infinite}
.lx-n1{animation-delay:.2s}.lx-n1 .ic{animation-delay:.1s}
.lx-n2{animation-delay:.35s}.lx-n2 .ic{animation-delay:.5s}
.lx-n3{animation-delay:.5s}.lx-n3 .ic{animation-delay:.9s}
.lx-n4{animation-delay:.65s}.lx-n4 .ic{animation-delay:1.3s}
.lx-quote{animation:lxFadeUp .7s .35s var(--ease-out,ease) both}
.lx-pill{animation:lxFadeUp .6s var(--ease-out,ease) both}
.lx-pill:nth-child(1){animation-delay:.4s}.lx-pill:nth-child(2){animation-delay:.5s}
.lx-pill:nth-child(3){animation-delay:.6s}.lx-pill:nth-child(4){animation-delay:.7s}
@keyframes lxGlow{0%,100%{box-shadow:inset 0 1px 0 rgba(255,255,255,.4),0 0 26px rgba(226,168,87,.4)}50%{box-shadow:inset 0 1px 0 rgba(255,255,255,.4),0 0 46px rgba(226,168,87,.78)}}
@keyframes lxTwinkle{0%,100%{opacity:.4}50%{opacity:1}}
@keyframes lxFloat{0%,100%{transform:translateX(-50%) translateY(0)}50%{transform:translateX(-50%) translateY(-13px)}}
@keyframes lxBeam{0%,100%{opacity:.45}50%{opacity:.9}}
@keyframes lxFlow{to{stroke-dashoffset:-200}}
@keyframes lxNodeIn{from{opacity:0;transform:translateY(12px) scale(.92)}to{opacity:1;transform:none}}
@keyframes lxNodeFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
@keyframes lxFadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@media(prefers-reduced-motion:reduce){.lx-book,.lx-beam,.lx-path path,.lx-node,.lx-node .ic,.lx-quote,.lx-pill,.lx-left::after,.lx-logo .m,.lx-head,.lx-sub{animation:none!important}}

/* ── School Access panel ── */
.lx-input select{flex:1;border:none;outline:none;background:transparent;padding:14px 0;font-size:14px;font-family:inherit;color:var(--text);-webkit-appearance:none;appearance:none;cursor:pointer}
.lx-back{background:none;border:none;cursor:pointer;font-family:inherit;font-size:13px;font-weight:800;color:#9A1B2F;margin-bottom:16px;padding:0;display:inline-flex;align-items:center;gap:6px}
.lx-back:hover{text-decoration:underline}
.lx-school-intro{font-size:13px;color:var(--text-2);margin:-6px 0 18px;line-height:1.6;background:linear-gradient(135deg,#FBEFE0,#FDF4E8);border:1px solid var(--border-2);border-radius:12px;padding:12px 14px}
button.lx-school{width:100%;text-align:left;font-family:inherit}
#lx-panel-school{animation:lxFadeUp .3s var(--ease-out,ease) both}
</style>
</head>
<body>
<div class="lx-wrap">

  {{-- ── LEFT: cinematic brand panel ── --}}
  <section class="lx-left">
    <a href="{{ url('/') }}" class="lx-logo">
      <img src="{{ asset_v('assets/img/logo/bodhira-logo-light.png') }}"
           alt="{{ cms_setting('general.site_name', 'Bodhira.ai') }}">
    </a>

    <h1 class="lx-head">See Beyond Marks.<br/>Discover <span class="gold">Potential.</span></h1>
    <p class="lx-sub">Bodhira.ai helps schools, parents, and educators understand every learner through AI-powered insights, personalized pathways, and meaningful growth.</p>

    <div class="lx-spacer"></div>

    {{-- rising embers layered over the hero image --}}
    <div class="lx-embers" aria-hidden="true">
      <i style="left:30%;animation-delay:0s"></i>
      <i style="left:42%;animation-delay:-1.1s"></i>
      <i style="left:50%;animation-delay:-2.3s"></i>
      <i style="left:58%;animation-delay:-3.4s"></i>
      <i style="left:38%;animation-delay:-4.2s"></i>
      <i style="left:66%;animation-delay:-1.7s"></i>
      <i style="left:46%;animation-delay:-2.9s"></i>
      <i style="left:54%;animation-delay:-0.6s"></i>
    </div>

    <div class="lx-quote">Every child deserves to be understood before being evaluated.</div>

    <div class="lx-trust">🛡 Trusted by schools. Loved by learners.</div>
  </section>

  {{-- ── RIGHT: form ── --}}
  <section class="lx-right">
    <div class="lx-lang">🌐 English ▾</div>
    <div class="lx-right-inner">
      <div class="lx-title">Continue Growing<br/>with <span class="b">Bodhira.ai</span></div>
      <div class="lx-tagline">Your learning journey continues here.</div>

      <div class="lx-tabs" role="tablist">
        <button type="button" class="lx-tab active" onclick="lxTab(this)">👤 Student</button>
        <button type="button" class="lx-tab" onclick="lxTab(this)">👨‍👩‍👧 Parent</button>
        <button type="button" class="lx-tab" onclick="lxTab(this)">🎓 Teacher</button>
      </div>

      @if($errors->any())
        <div class="lx-err">{{ $errors->first() }}</div>
      @endif

      {{-- ── MAIN sign-in panel ── --}}
      <div id="lx-panel-main">
        <form method="POST" action="{{ route('login') }}">
          @csrf
          <div class="lx-field">
            <label for="identifier">Email / Phone / Username</label>
            <div class="lx-input">
              <span class="ic">👤</span>
              <input id="identifier" type="text" name="identifier" value="{{ old('school') === null ? old('identifier') : '' }}" autocomplete="username" required autofocus placeholder="you@example.com, +91…, or bdh001-…"/>
            </div>
          </div>
          <div class="lx-field">
            <label for="password">Password</label>
            <div class="lx-input">
              <span class="ic">🔒</span>
              <input id="password" type="password" name="password" autocomplete="current-password" required placeholder="Enter your password"/>
              <button type="button" class="eye" onclick="lxEye('password', this)" aria-label="Show password">👁</button>
            </div>
          </div>
          <div class="lx-meta">
            <label class="lx-check"><input type="checkbox" name="remember" value="1"/> Remember me</label>
            <a class="lx-forgot" href="{{ route('password.request') }}">Forgot password?</a>
          </div>
          <button class="lx-submit" type="submit">Continue →</button>
        </form>

        <div class="lx-or">or</div>

        <button type="button" class="lx-school" onclick="lxShowSchool()">
          <div class="sic">🏫</div>
          <div><div class="st">School Access</div><div class="ss">Login with your school &amp; student code</div></div>
          <div class="ch">›</div>
        </button>

        <div class="lx-new">
          <div class="nic">🌱</div>
          <div><div class="nt">New to Bodhira.ai?</div><a href="{{ route('register.student') }}">See how AI reveals every learner's potential →</a></div>
        </div>

        <div class="lx-demo">
          <b>Demo</b> (password: <b>password</b>) — student@bodhira.test · teacher@bodhira.test · parent@bodhira.test · admin@bodhira.test
        </div>
      </div>

      {{-- ── SCHOOL ACCESS panel ── --}}
      <div id="lx-panel-school" style="display:none;">
        <button type="button" class="lx-back" onclick="lxShowMain()">← Back to sign in</button>
        <div class="lx-school-intro">🏫 Select your school and enter the <b>student code</b> issued by your school to sign in.</div>
        <form method="POST" action="{{ route('login') }}">
          @csrf
          <input type="hidden" name="remember" value="1"/>
          <div class="lx-field">
            <label for="school">School</label>
            <div class="lx-input">
              <span class="ic">🏫</span>
              <select id="school" name="school" required>
                <option value="">Select your school</option>
                @foreach($schools as $sc)
                  <option value="{{ $sc->code }}" @selected(old('school')===$sc->code)>{{ $sc->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="lx-field">
            <label for="student_code">Student Code</label>
            <div class="lx-input">
              <span class="ic">🆔</span>
              <input id="student_code" type="text" name="identifier" value="{{ old('school') !== null ? old('identifier') : '' }}" autocomplete="username" placeholder="e.g. bdh001-9-rahul-01" required/>
            </div>
          </div>
          <div class="lx-field">
            <label for="password2">Password</label>
            <div class="lx-input">
              <span class="ic">🔒</span>
              <input id="password2" type="password" name="password" autocomplete="current-password" required placeholder="Enter your password"/>
              <button type="button" class="eye" onclick="lxEye('password2', this)" aria-label="Show password">👁</button>
            </div>
          </div>
          <button class="lx-submit" type="submit">🏫 Enter School →</button>
        </form>
      </div>

      <div class="lx-legal">
        By continuing, you agree to our
        <a href="{{ route('legal.terms') }}">Terms</a>,
        <a href="{{ route('legal.privacy') }}">Privacy Policy</a>, and
        <a href="{{ route('legal.refund') }}">Refund Policy</a>.
      </div>
    </div>
  </section>

</div>
@include('partials.cookie-banner')
<script>
  function lxTab(el){ document.querySelectorAll('.lx-tab').forEach(t=>t.classList.remove('active')); el.classList.add('active'); }
  function lxEye(id, btn){ var i=document.getElementById(id); if(i.type==='password'){i.type='text';btn.textContent='🙈';}else{i.type='password';btn.textContent='👁';} }
  function lxShowSchool(){ document.getElementById('lx-panel-main').style.display='none'; document.getElementById('lx-panel-school').style.display='block'; }
  function lxShowMain(){ document.getElementById('lx-panel-school').style.display='none'; document.getElementById('lx-panel-main').style.display='block'; }
  @if(old('school') !== null) lxShowSchool(); @endif
</script>
<script src="{{ asset('assets/app-web/enhance.js') }}" defer></script>
</body>
</html>
