$ErrorActionPreference='SilentlyContinue'
$chrome="C:\Program Files\Google\Chrome\Application\chrome.exe"
$out="E:\project\_bodhiraai.com\storage\app\shots"; $port=9371
$prof="$env:TEMP\cdp_va_$([guid]::NewGuid().ToString('N').Substring(0,6))"
$proc=Start-Process $chrome -PassThru -ArgumentList @('--headless=new','--disable-gpu','--no-sandbox','--hide-scrollbars',"--remote-debugging-port=$port","--user-data-dir=$prof",'--window-size=1500,1080')
Start-Sleep 2
function WsUrl{for($i=0;$i -lt 25;$i++){try{$j=Invoke-RestMethod "http://127.0.0.1:$port/json";$t=$j|?{$_.type -eq 'page'}|select -First 1;if($t){return $t.webSocketDebuggerUrl}}catch{};Start-Sleep -m 400}}
$ws=New-Object System.Net.WebSockets.ClientWebSocket;$ws.ConnectAsync([Uri](WsUrl),[Threading.CancellationToken]::None).Wait()
$script:id=0
function Cmd($m,$p){$script:id++;$msg=@{id=$script:id;method=$m;params=$p}|ConvertTo-Json -Depth 12 -Compress;$b=[Text.Encoding]::UTF8.GetBytes($msg);$ws.SendAsync([ArraySegment[byte]]::new($b),'Text',$true,[Threading.CancellationToken]::None).Wait();$mi=$script:id;while($true){$r=New-Object byte[] 2097152;$sb=New-Object Text.StringBuilder;do{$x=$ws.ReceiveAsync([ArraySegment[byte]]::new($r),[Threading.CancellationToken]::None);$x.Wait();[void]$sb.Append([Text.Encoding]::UTF8.GetString($r,0,$x.Result.Count))}while(-not $x.Result.EndOfMessage);$o=$sb.ToString()|ConvertFrom-Json;if($o.id -eq $mi){return $o.result}}}
function Nav($u){Cmd 'Page.navigate' @{url=$u}|Out-Null;Start-Sleep 2}
function Ev($e){return (Cmd 'Runtime.evaluate' @{expression=$e;returnByValue=$true;awaitPromise=$true}).result.value}
function Shot($f){$r=Cmd 'Page.captureScreenshot' @{format='png'};[IO.File]::WriteAllBytes((Join-Path $out $f),[Convert]::FromBase64String($r.data));}
Cmd 'Page.enable' @{}|Out-Null;Cmd 'Runtime.enable' @{}|Out-Null
function Login($email){ Nav 'http://localhost:8000/login'; Ev "(function(){var f=document.querySelector('form[action*=login]')||document.querySelector('form');f.querySelector('[name=identifier]').value='$email';f.querySelector('[name=password]').value='password';f.submit();return 1;})()"|Out-Null; Start-Sleep 4 }
function Logout(){ Nav 'http://localhost:8000/login'; Ev "(function(){var f=document.querySelector('form[action*=logout]');if(f)f.submit();return 1;})()"|Out-Null; Start-Sleep 1 }
$errSig = "(function(){var t=(document.body.innerText||'').slice(0,4000);var bad=/Whoops|Exception|Stack trace|SQLSTATE|ParseError|syntax error|Undefined variable|Undefined array key|view \[|InvalidArgument|Too few arguments|Call to/i.test(t);return (bad?'ERR':'ok')+' cards='+document.querySelectorAll('.ccard').length+' av='+document.querySelectorAll('.av-img,.av-init,.av-xl').length;})()"
function Check($label,$url,$shot){ Nav $url; $r=Ev $errSig; "{0,-34} {1}" -f $label, $r; if($shot){ Shot $shot } }
function FirstHref($sel){ return Ev "(function(){var a=document.querySelector('$sel');return a?a.getAttribute('href'):'';})()" }

"=== TEACHER ==="
Login 'teacher@bodhira.test'
Check 'teacher/assignments' 'http://localhost:8000/teacher/assignments' 'v-teacher-assignments.png'
Check 'teacher/live' 'http://localhost:8000/teacher/live' $null
Nav 'http://localhost:8000/teacher/classes'; $clh=FirstHref('.ccard, a[href*="/teacher/classes/"]')
if($clh){ Check 'teacher/class' $clh 'v-teacher-class.png'; $sth=FirstHref('a[href*="/teacher/students/"]'); if($sth){ Check 'teacher/student' $sth 'v-teacher-student.png' } }
Logout

"=== PARENT ==="
Login 'parent@bodhira.test'
$ch=FirstHref('a[href*="/parent/child"]')
if($ch){ Check 'parent/child' $ch 'v-parent-child.png'
  $ph=FirstHref('a[href*="performance"]'); if($ph){ Check 'parent/performance' $ph $null }
  $ah=FirstHref('a[href*="assignment"]'); if($ah){ Check 'parent/assignments' $ah 'v-parent-assignments.png' } }
Logout

"=== ADMIN ==="
Login 'admin@bodhira.test'
Check 'admin/users' 'http://localhost:8000/admin/users' 'v-admin-users.png'
Check 'admin/syllabi' 'http://localhost:8000/admin/syllabi' $null
Nav 'http://localhost:8000/admin/classes'; $ach=FirstHref('a[href*="/admin/classes/"]'); if($ach){ Check 'admin/class' $ach 'v-admin-class.png' }
Logout

"=== SUPER ==="
Login 'super@bodhira.test'
Check 'super/users' 'http://localhost:8000/super/users' 'v-super-users.png'
Check 'super/schools' 'http://localhost:8000/super/schools' 'v-super-schools.png'
Check 'super/enquiries' 'http://localhost:8000/super/enquiries' 'v-super-enquiries.png'
Check 'super/plans' 'http://localhost:8000/super/plans' 'v-super-plans.png'
$sch=FirstHref('.ccard, a[href*="/super/schools/"]'); if($sch){ Check 'super/school' $sch 'v-super-school.png' }
$proc|Stop-Process -Force;"DONE"
