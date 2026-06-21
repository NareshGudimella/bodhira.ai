$ErrorActionPreference='SilentlyContinue'
$chrome="C:\Program Files\Google\Chrome\Application\chrome.exe"
$out="E:\project\_bodhiraai.com\storage\app\shots"; $port=9361
$prof="$env:TEMP\cdp_c_$([guid]::NewGuid().ToString('N').Substring(0,6))"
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

Login 'teacher@bodhira.test'
Nav 'http://localhost:8000/chat'; Start-Sleep 2
"chat list url = " + (Ev "location.pathname"); Shot 'chat-list.png'
$href = Ev "(function(){var a=document.querySelector('.chat-item');return a?a.getAttribute('href'):'';})()"
"first chat = " + $href
if($href){ Nav ('http://localhost:8000'+$href.Replace('http://localhost:8000','')); Start-Sleep 2; "thread url = " + (Ev "location.pathname"); Shot 'chat-thread.png' }
$proc|Stop-Process -Force;"DONE"
