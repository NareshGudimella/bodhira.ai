# Capture a broad set of authenticated inner screens via Chrome DevTools Protocol.
$ErrorActionPreference = 'SilentlyContinue'
$chrome = "C:\Program Files\Google\Chrome\Application\chrome.exe"
$out    = "E:\project\_bodhiraai.com\storage\app\shots"
$port   = 9341
New-Item -ItemType Directory -Force -Path $out | Out-Null

$proc = Start-Process $chrome -PassThru -ArgumentList @(
  '--headless=new','--disable-gpu','--no-sandbox','--hide-scrollbars',
  "--remote-debugging-port=$port","--user-data-dir=$env:TEMP\cdp_set",
  '--window-size=1600,1040'
)
Start-Sleep -Seconds 2

function Get-WsUrl {
  for ($i=0; $i -lt 25; $i++) {
    try { $j = Invoke-RestMethod "http://127.0.0.1:$port/json"; $t = $j | Where-Object { $_.type -eq 'page' } | Select-Object -First 1; if ($t) { return $t.webSocketDebuggerUrl } } catch {}
    Start-Sleep -Milliseconds 400
  }
  throw "no CDP target"
}
$ws = New-Object System.Net.WebSockets.ClientWebSocket
$ws.ConnectAsync([Uri](Get-WsUrl), [Threading.CancellationToken]::None).Wait()
$script:id = 0
function Send-Cmd($method, $params) {
  $script:id++
  $msg = @{ id=$script:id; method=$method; params=$params } | ConvertTo-Json -Depth 12 -Compress
  $buf = [Text.Encoding]::UTF8.GetBytes($msg)
  $ws.SendAsync([ArraySegment[byte]]::new($buf), 'Text', $true, [Threading.CancellationToken]::None).Wait()
  $myid = $script:id
  while ($true) {
    $rcv = New-Object byte[] 2097152; $sb = New-Object Text.StringBuilder
    do {
      $res = $ws.ReceiveAsync([ArraySegment[byte]]::new($rcv), [Threading.CancellationToken]::None); $res.Wait()
      [void]$sb.Append([Text.Encoding]::UTF8.GetString($rcv, 0, $res.Result.Count))
    } while (-not $res.Result.EndOfMessage)
    $obj = $sb.ToString() | ConvertFrom-Json
    if ($obj.id -eq $myid) { return $obj.result }
  }
}
function Nav($url) { Send-Cmd 'Page.navigate' @{ url=$url } | Out-Null; Start-Sleep -Seconds 3 }
function Eval($e) { return (Send-Cmd 'Runtime.evaluate' @{ expression=$e; returnByValue=$true }).result.value }
function Shot($file) {
  $r = Send-Cmd 'Page.captureScreenshot' @{ format='png' }
  [IO.File]::WriteAllBytes((Join-Path $out $file), [Convert]::FromBase64String($r.data)); "saved $file"
}
Send-Cmd 'Page.enable' @{} | Out-Null
Send-Cmd 'Runtime.enable' @{} | Out-Null

function Login($email) {
  Nav 'http://localhost:8000/login'
  Eval "(function(){var f=document.querySelector('form[action*=login]')||document.querySelector('form');f.querySelector('[name=identifier]').value='$email';f.querySelector('[name=password]').value='password';f.submit();return 1;})()" | Out-Null
  Start-Sleep -Seconds 4
}
function Logout() {
  Nav 'http://localhost:8000/login'
  Eval "(function(){var f=document.querySelector('form[action*=logout]'); if(f){f.submit();} return 1;})()" | Out-Null
  Start-Sleep -Seconds 1
}

$plan = @(
  @{ email='student@bodhira.test'; shots=@(
      @{p='/student/subjects';    f='student-subjects.png'},
      @{p='/student/quizzes';     f='student-quizzes.png'},
      @{p='/student/assignments'; f='student-assignments.png'},
      @{p='/student/ai';          f='student-ai.png'},
      @{p='/student/live';        f='student-live.png'},
      @{p='/student/settings';    f='student-settings.png'},
      @{p='/student/profile';     f='student-profile.png'}
  )},
  @{ email='admin@bodhira.test'; shots=@(
      @{p='/admin/analytics'; f='admin-analytics.png'},
      @{p='/admin/users';     f='admin-users.png'},
      @{p='/admin/subjects';  f='admin-subjects.png'},
      @{p='/admin/classes';   f='admin-classes.png'}
  )}
)
foreach ($role in $plan) {
  Login $role.email
  foreach ($s in $role.shots) { Nav ("http://localhost:8000" + $s.p); Start-Sleep -Seconds 2; Shot $s.f }
  Logout
}
$proc | Stop-Process -Force
"DONE"
