<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>@yield('title') · Bodhira.ai</title>
<link rel="icon" href="{{ asset_v('assets/img/favicon.png') }}"/>
<link rel="stylesheet" href="{{ asset('assets/app-web/styles.css') }}"/>
<style>
  body { background: linear-gradient(135deg, #1A0A0C, #2A0E13 50%, #3D1520); min-height: 100vh; display: grid; place-items: center; padding: 32px 24px; }
  .err-card {
    max-width: 540px; width: 100%; background: var(--card);
    border: 1px solid var(--border); border-radius: 22px;
    padding: 48px 36px; text-align: center;
    box-shadow: 0 30px 60px rgba(0,0,0,.4);
  }
  .err-code { font-family: 'Poppins', sans-serif; font-size: 96px; font-weight: 900; line-height: 1; color: var(--primary); letter-spacing: -0.04em; margin-bottom: 8px; }
  .err-emoji { font-size: 56px; margin-bottom: 8px; }
  .err-title { font-family: 'Poppins', sans-serif; font-size: 24px; font-weight: 800; color: var(--text); margin-bottom: 12px; }
  .err-desc { font-size: 15px; color: var(--text-2); line-height: 1.6; margin-bottom: 28px; }
  .err-actions { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }
  .err-ref { margin-top: 24px; font-size: 11px; color: var(--text-3); font-family: monospace; letter-spacing: 0.5px; }
</style>
</head>
<body>
<div class="err-card">
  @yield('content')
</div>
</body>
</html>
