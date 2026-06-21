$ErrorActionPreference='SilentlyContinue'
$chrome="C:\Program Files\Google\Chrome\Application\chrome.exe"
$out="E:\project\_bodhiraai.com\storage\app\shots"; $port=9365
$prof="$env:TEMP\cdp_z_$([guid]::NewGuid().ToString('N').Substring(0,6))"
$proc=Start-Process $chrome -PassThru -ArgumentList @('--headless=new','--disable-gpu','--no-sandbox','--hide-scrollbars',"--remote-debugging-port=$port","--user-data-dir=$prof",'--window-size=1500,1080')
Start-Sleep 2
function WsUrl{for($i=0;$i -lt 25;$i++){try{$j=Invoke-RestMethod "http://127.0.0.1:$port/json";$t=$j|?{$_.type -eq 'page'}|select -First 1;if($t){return $t.webSocketDebuggerUrl}}catch{};Start-Sleep -m 400}}
$ws=New-Object System.Net.WebSockets.ClientWebSocket;$ws.ConnectAsync([Uri](WsUrl),[Threading.CancellationToken]::None).Wait()
$script:id=0
function Cmd($m,$p){$script:id++;$msg=@{id=$script:id;method=$m;params=$p}|ConvertTo-Json -Depth 12 -Compress;$b=[Text.Encoding]::UTF8.GetBytes($msg);$ws.SendAsync([ArraySegment[byte]]::new($b),'Text',$true,[Threading.CancellationToken]::None).Wait();$mi=$script:id;while($true){$r=New-Object byte[] 2097152;$sb=New-Object Text.StringBuilder;do{$x=$ws.ReceiveAsync([ArraySegment[byte]]::new($r),[Threading.CancellationToken]::None);$x.Wait();[void]$sb.Append([Text.Encoding]::UTF8.GetString($r,0,$x.Result.Count))}while(-not $x.Result.EndOfMessage);$o=$sb.ToString()|ConvertFrom-Json;if($o.id -eq $mi){return $o.result}}}
function Nav($u){Cmd 'Page.navigate' @{url=$u}|Out-Null;Start-Sleep 3}
function Ev($e){return (Cmd 'Runtime.evaluate' @{expression=$e;returnByValue=$true;awaitPromise=$true}).result.value}
Cmd 'Page.enable' @{}|Out-Null;Cmd 'Runtime.enable' @{}|Out-Null
Nav 'http://localhost:8000/login'
Ev "(function(){var f=document.querySelector('form[action*=login]')||document.querySelector('form');f.querySelector('[name=identifier]').value='teacher@bodhira.test';f.querySelector('[name=password]').value='password';f.submit();return 1;})()"|Out-Null
Start-Sleep 4
Nav 'http://localhost:8000/chat/2'; Start-Sleep 2
$rect = Ev "(function(){var b=document.querySelectorAll('.bubble.me');var el=b[b.length-1];var r=el.getBoundingClientRect();return Math.round(r.left)+','+Math.round(r.top)+','+Math.round(r.width)+','+Math.round(r.height);})()"
"rect = " + $rect
$parts = $rect -split ','
$x=[double]$parts[0]-10; $y=[double]$parts[1]-10; $w=[double]$parts[2]+20; $h=[double]$parts[3]+20
$r=Cmd 'Page.captureScreenshot' @{format='png';clip=@{x=$x;y=$y;width=$w;height=$h;scale=4}}
[IO.File]::WriteAllBytes((Join-Path $out 'chat-tick-zoom.png'),[Convert]::FromBase64String($r.data));"saved zoom"
$proc|Stop-Process -Force;"DONE"
