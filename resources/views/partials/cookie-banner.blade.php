<div id="cookie-banner" style="display:none;position:fixed;left:24px;right:24px;bottom:24px;max-width:520px;margin:0 auto;background:var(--card);border:1px solid var(--border);border-radius:16px;padding:18px 20px;box-shadow:var(--shadow-lg);z-index:9999;">
  <div style="display:flex;gap:14px;align-items:flex-start;">
    <div style="font-size:24px;flex-shrink:0;">🍪</div>
    <div style="flex:1;">
      <div style="font-size:14px;font-weight:700;color:var(--text);margin-bottom:4px;">Cookies for sign-in only</div>
      <div style="font-size:12px;color:var(--text-2);line-height:1.5;">
        Bodhira.ai uses session cookies to keep you signed in and protect against CSRF. No tracking or third-party cookies.
        See our <a href="{{ route('legal.privacy') }}" style="color:var(--primary-dark);font-weight:600;">Privacy Policy</a>.
      </div>
    </div>
    <button id="cookie-ok" style="background:var(--primary);color:var(--brand);border:none;border-radius:10px;padding:8px 14px;font-size:12px;font-weight:700;cursor:pointer;">Got it</button>
  </div>
</div>
<script>
  (function () {
    if (! localStorage.getItem('bodhira_cookie_ack')) {
      var b = document.getElementById('cookie-banner');
      if (b) b.style.display = 'block';
    }
    var btn = document.getElementById('cookie-ok');
    if (btn) btn.addEventListener('click', function () {
      localStorage.setItem('bodhira_cookie_ack', '1');
      var b = document.getElementById('cookie-banner');
      if (b) b.style.display = 'none';
    });
  })();
</script>
