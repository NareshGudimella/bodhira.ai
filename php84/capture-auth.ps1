# Capture authenticated dashboard screenshots via Chrome DevTools Protocol.
param()
$ErrorActionPreference = 'Stop'
$chrome = "C:\Program Files\Google\Chrome\Application\chrome.exe"
$out    = "E:\project\_bodhiraai.com\storage\app\shots"
$port   = 9337
New-Item -ItemType Directory -Force -Path $out | Out-Null

$proc = Start-Process $chrome -PassThru -ArgumentList @(
  '--headless=new','--disable-gpu','--no-sandbox','--hide-scrollbars',
  "--remote-debugging-port=$port",
  "--user-data-dir=$env:TEMP\cdp_profile",
  '--window-size=1600,1040'
)
Start-Sleep -Seconds 2

function Get-WsUrl {
  for ($i=0; $i -lt 20; $i++) {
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
    $rcv = New-Object byte[] 1048576
    $sb = New-Object Text.StringBuilder
    do {
      $res = $ws.ReceiveAsync([ArraySegment[byte]]::new($rcv), [Threading.CancellationToken]::None)
      $res.Wait()
      [void]$sb.Append([Text.Encoding]::UTF8.GetString($rcv, 0, $res.Result.Count))
    } while (-not $res.Result.EndOfMessage)
    $obj = $sb.ToString() | ConvertFrom-Json
    if ($obj.id -eq $myid) { return $obj.result }
  }
}

function Nav($url) { Send-Cmd 'Page.navigate' @{ url=$url } | Out-Null; Start-Sleep -Seconds 3 }
function Eval($expr) { return (Send-Cmd 'Runtime.evaluate' @{ expression=$expr; returnByValue=$true }).result.value }
function Shot($file) {
  $r = Send-Cmd 'Page.captureScreenshot' @{ format='png' }
  [IO.File]::WriteAllBytes((Join-Path $out $file), [Convert]::FromBase64String($r.data))
  "saved $file"
}

Send-Cmd 'Page.enable' @{} | Out-Null
Send-Cmd 'Runtime.enable' @{} | Out-Null

function Login($email) {
  Nav 'http://localhost:8000/login'
  $js = @"
(function(){
  var f=document.querySelector('form[action*=login]')||document.querySelector('form');
  f.querySelector('[name=identifier]').value='$email';
  f.querySelector('[name=password]').value='password';
  f.submit(); return 'ok';
})()
"@
  Eval $js | Out-Null
  Start-Sleep -Seconds 4
}

$targets = @(
  @{email='student@bodhira.test'; path='/student';       file='student-dashboard.png'},
  @{email='parent@bodhira.test';  path='/parent';        file='parent-dashboard.png'},
  @{email='admin@bodhira.test';   path='/admin';         file='admin-dashboard.png'}
)
foreach ($t in $targets) {
  Login $t.email
  Nav ("http://localhost:8000" + $t.path)
  Start-Sleep -Seconds 2
  Shot $t.file
  # logout to switch roles cleanly
  Nav 'http://localhost:8000/login'
  Eval "(function(){var f=document.querySelector('form[action*=logout]'); if(f){f.submit();} return 1;})()" | Out-Null
  Start-Sleep -Seconds 1
}

$ws.CloseAsync('NormalClosure','done',[Threading.CancellationToken]::None).Wait()
$proc | Stop-Process -Force
"DONE"
