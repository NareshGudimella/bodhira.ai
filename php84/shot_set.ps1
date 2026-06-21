$ErrorActionPreference='SilentlyContinue'
$chrome="C:\Program Files\Google\Chrome\Application\chrome.exe"
$out="E:\project\_bodhiraai.com\storage\app\shots"; $port=9359
$prof="$env:TEMP\cdp_e_$([guid]::NewGuid().ToString('N').Substring(0,6))"
$proc=Start-Process $chrome -PassThru -ArgumentList @('--headless=new','--disable-gpu','--no-sandbox','--hide-scrollbars',"--remote-debugging-port=$port","--user-data-dir=$prof",'--window-size=1500,1080')
Start-Sleep 2
function WsUrl{for($i=0;$i -lt 25;$i++){try{$j=Invoke-RestMethod "http://127.0.0.1:$port/json";$t=$j|?{$_.type -eq 'page'}|select -First 1;if($t){return $t.webSocketDebuggerUrl}}catch{};Start-Sleep -m 400}}
$ws=New-Object System.Net.WebSockets.ClientWebSocket;$ws.ConnectAsync([Uri](WsUrl),[Threading.CancellationToken]::None).Wait()
$script:id=0
function Cmd($m,$p){$script:id++;$msg=@{id=$script:id;method=$m;params=$p}|ConvertTo-Json -Depth 12 -Compress;$b=[Text.Encoding]::UTF8.GetBytes($msg);$ws.SendAsync([ArraySegment[byte]]::new($b),'Text',$true,[Threading.CancellationToken]::None).Wait();$mi=$script:id;while($true){$r=New-Object byte[] 2097152;$sb=New-Object Text.StringBuilder;do{$x=$ws.ReceiveAsync([ArraySegment[byte]]::new($r),[Threading.CancellationToken]::None);$x.Wait();[void]$sb.Append([Text.Encoding]::UTF8.GetString($r,0,$x.Result.Count))}while(-not $x.Result.EndOfMessage);$o=$sb.ToString()|ConvertFrom-Json;if($o.id -eq $mi){return $o.result}}}
function Nav($u){Cmd 'Page.navigate' @{url=$u}|Out-Null;Start-Sleep 3}
function Ev($e){return (Cmd 'Runtime.evaluate' @{expression=$e;returnByValue=$true;awaitPromise=$true}).result.value}
function Shot($f){$r=Cmd 'Page.captureScreenshot' @{format='png'};[IO.File]::WriteAllBytes((Join-Path $out $f),[Convert]::FromBase64String($r.data));"saved $f"}
Cmd 'Page.enable' @{}|Out-Null;Cmd 'Runtime.enable' @{}|Out-Null
function Login($email){
  Nav 'http://localhost:8000/login'
  Ev "(function(){var f=document.querySelector('form[action*=login]')||document.querySelector('form');f.querySelector('[name=identifier]').value='$email';f.querySelector('[name=password]').value='password';f.submit();return 1;})()"|Out-Null
  Start-Sleep 4
}
function Logout(){ Nav 'http://localhost:8000/login'; Ev "(function(){var f=document.querySelector('form[action*=logout]');if(f){f.submit();}return 1;})()"|Out-Null; Start-Sleep 1 }

Login 'teacher@bodhira.test'
Nav 'http://localhost:8000/teacher'; Start-Sleep 2; Shot 'v2-teacher.png'
Nav 'http://localhost:8000/account/settings'; Start-Sleep 2
"teacher set url = " + (Ev "location.pathname"); Shot 'v2-set-teacher.png'; Logout

Login 'parent@bodhira.test'
Nav 'http://localhost:8000/account/settings'; Start-Sleep 2
"parent set url = " + (Ev "location.pathname"); Shot 'v2-set-parent.png'; Logout

Login 'admin@bodhira.test'
Nav 'http://localhost:8000/account/settings'; Start-Sleep 2
"admin set url = " + (Ev "location.pathname"); Shot 'v2-set-admin.png'; Logout

Login 'super@bodhira.test'
Nav 'http://localhost:8000/account/settings'; Start-Sleep 2
"super set url = " + (Ev "location.pathname"); Shot 'v2-set-super.png'

$proc|Stop-Process -Force;"DONE"
