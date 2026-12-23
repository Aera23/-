<?php
if(session_status()!==PHP_SESSION_ACTIVE){session_name('tempted');
$time=strval(time());
session_id($time.'x'.crc32($time));
session_start();}
#CSRF
$path=parse_url($_SERVER['HTTP_REFERER']??'',PHP_URL_PATH);
if($_SERVER['REQUEST_METHOD']=='POST'&&(parse_url(str_replace(':'.$_SERVER['SERVER_PORT'],'',$_SERVER['HTTP_REFERER']??''),PHP_URL_HOST)!=str_replace(':'.$_SERVER['SERVER_PORT'],'',$_SERVER['HTTP_HOST'])||($path!='/28.php'&&$path!='/g3.php'))){exit('<mark>CSRF prevention</mark>');}
$m='<mark>Can\'t write</mark>';
function pint($p,$l=0){print($p);file_put_contents('fail28.old',time().','.$l.'|',8);}
function rehost($a){$a=str_replace('.http://','.',$a);
$a=str_replace('https://192.168.43.169','auto23',str_replace('https://192.168.0.157','auto23',str_replace('https://aera23.net','auto23',str_replace('https://cockatoo-unified-implicitly.ngrok-free.app','auto23',str_replace('http://forwhoallvglhpsx6dhycfb4fu4a2lqkvxtwlivruw765qxofyns7wqd.onion','auto23',$a)))));
return str_replace('s://forwh','://forwh',str_replace('auto23','https://'.htmlspecialchars($_SERVER['HTTP_HOST']??''),$a));}#1d12h20m

if(!isset($config)){$config=explode("|",file_get_contents("config.txt"));}
$phrase=$config[2]??'Chat';
$_POST['crc']=100+(($_COOKIE['crc']??0)%900);
$sec=max((int)($_COOKIE['refresh']??'4'),4);
$v='<meta name="viewport" content="width=device-width, initial-scale=1">';
include_once('g3.php');$hpu='unlock.txt';
$gf=crc32("9u9dyi").".dat";
if(isset($_GET['9u9dyi'])&&crc32($_GET['9u9dyi'])==12345678){setcookie("9u9dyi",$_GET['9u9dyi'],time()+432000,'/','',false,true);echo'<mark>Mod cookie set</mark> <form action="28.php" style="display:inline"><input type="submit" name="a" value="Settings"></form>';}
#CMD:
if(isset($_GET['d'])&&isset($_COOKIE['9u9dyi'])){
switch($_GET['d']){
case 8:
if(is_dir('/home/peplive')){$li='';$start=number_format(microtime(true),10,'.','');$names=glob("{,.}*.visit",GLOB_BRACE);array_multisort(array_map('filemtime',$names),SORT_NUMERIC,SORT_DESC,$names);$i=0;
foreach($names as $log){if($i<($config[9]??12)){
$sc=explode('|',file_get_contents($log));file_put_contents($li.$log.'.cache',count($sc).'|'.$sc[count($sc)-1]);$i++;touch($li.$log.'.cache',filemtime($log),time());}}}
$end=number_format(microtime(true),10,'.','');$z=($end-$start)*1000;echo$z.'<br>';exit("<mark>Thanks</mark>");break;
case 6:file_put_contents('beep.txt',$_COOKIE['name']) or pint($m,__LINE__);break;
case 5:@unlink('beep.txt');break;#2d7h13m
case 4:file_put_contents('a28.php',str_replace('%^^','%^%',file_get_contents('a28.php'))) or pint($m,__LINE__);break;
case 3:file_put_contents('a28.php',str_replace('%^%','%^^',file_get_contents('a28.php'))) or pint($m,__LINE__);break;
case 2:file_put_contents('g3.php',str_replace('%^%','%^^',file_get_contents('g3.php'))) or pint($m,__LINE__);break;
case 1:file_put_contents('g3.php',str_replace('%^^','%^%',file_get_contents('g3.php'))) or pint($m,__LINE__);break;
}
$cmd=['?','substring captcha (harder)','only-spaced captcha','limit API','full API','no backend beep','enable /t beep','?','recache nicknames'];
print($v.'<mark>Command sent: '.($cmd[(int)$_GET['d']]??'[invalid]').'</mark>');}

$ok='2';function qq(){return 'background:#000';return'background:radial-gradient(#00'.(strpos($_SERVER['HTTP_USER_AGENT'],'bile')?'4,#040,#400)':'2,#000,#200)');}
#CAPTCHA
function mr($gt){exit('<meta http-equiv="refresh" content="0 g3.php?next=28.ph'.$gt.'"><mark>CAPTCHA redirect</mark>');}
if(isset($_COOKIE['crc'])&&$_COOKIE['o']<time()&&crc32(base64_encode("9u9dyi".$_COOKIE['o']))==$_COOKIE['crc']){$ok=1;}
elseif(isset($_GET['apikey'])&&file_exists("/tmp/api")&&$_GET['apikey']=="nrzknf.txt"){$ok=1;}
 elseif(file_exists($gf)&&((filemtime($gf)+20)>time())&&$_COOKIE['tempted']==file_get_contents($gf)){$ok=1;}
elseif($ok==2){if($_GET['a']=="a"){mr('p?a=a');}elseif($_GET['b']=='d'){$_SESSION['d']=$_POST['comment'];mr('p?b=d');}elseif($_GET['b']=="b"){mr('p?b=b');}else{mr('p');}}
#make above $ok>3, and set b=b, can recache names
#$_GET['b']='b';
function db($file){if(file_exists($file)){return file($file);}return[''];}

if(!isset($_POST['a'])){
if(isset($_POST['audio'])){setcookie("audio",$_POST['audio'],time()+35060);}
if(isset($_GET['a'])&&$_GET['a']=="a"){file_put_contents("crc.txt",$_POST['crc'].date(" jS H:i:s")."\n",8) or pint($m,__LINE__);}
if(file_exists($hpu)){
if(isset($_COOKIE['name'])&&($_COOKIE['name']==file_get_contents($hpu)||npr($_COOKIE['name'])==file_get_contents($hpu))){file_put_contents("crc.txt",$_COOKIE['name'].date(".H:i:s.|"),8);hex();exit('<meta http-equiv="refresh" content="4">');}
if(file_get_contents($hpu)=='"'&&!isset($_COOKIE['9u9dyi'])&&strpos(file_get_contents("whitelist.txt"),$_POST['crc'])===false){file_put_contents("crc.txt",$_COOKIE['name'].date(".H:i:s.|"),8);hex();exit('<meta http-equiv="refresh" content="4">');}}
if(isset($_POST['name'])){setcookie("name",$_POST['name'],time()+76400);}
if(empty($_POST['name'])&&!empty($_POST['comment'])){$_POST['name']=' ';}
if(isset($_SESSION['diff'])&&$_SESSION['diff']!=$_COOKIE['name']){$_SESSION['safe']=npr($_COOKIE['name']);$_SESSION['diff']=$_COOKIE['name'];$_SESSION['names']=($_SESSION['names']??'').$_COOKIE['name'].'򙦙';
if(substr_count($_SESSION['names'],'򙦙')>16){$_SESSION['diff']="";pint('<mark>$</mark>',__LINE__);}
}
if(isset($_COOKIE['name'])||isset($_POST['name'])){$safe=$_SESSION['safe']??npr($_COOKIE['name']??$_POST['name']??'');$_SESSION['diff']=$_COOKIE['name'];}
if(empty($_SESSION['safe'])){$_SESSION['safe']=$safe;}
if(in_array($safe,['Mia','rack','Maple','Zesty','50Cent','Anonymo'])){$_COOKIE['9u9dyi']='t';}


#HOTPATCHES!
if(isset($_GET['b'])&&$_GET['b']=='d'){
if($safe=='BinaryNyx'||$safe=='priya'||$safe=='dove'){echo'<p style="display:inline">Operator message: hi, if u wish, contact me at <a href="mailto:aera23@protonmail.com" style="color:#0f0">aera23@protonmail.com</a> or aera23_ on discord/reddit</p>';}
if($safe=='Se7en'){echo'<p style="display:inline">Operator message: hi, I think arriving when it is evening (and I wash, eat, etc) is why our visiting times often misalign.</p>';}}

if(file_exists("hb.old")&&$_POST['crc']!=intval(file_get_contents("hb.old"))){$ignore=str_replace($safe,'_S_',str_replace($_POST['crc'],'_C_',file_get_contents("hb.old")));}
if($_SESSION['safe']=="dove"){$_POST['col']="#ff88ff";$_COOKIE['col']="#ff88ff";}


if(isset($_POST['ign'])){setcookie("ign",$_POST['ign'],time()+76400);}
if(isset($_POST['refresh'])){setcookie("refresh",$_POST['refresh'],time()+76400);}
if(isset($_POST['col'])){setcookie('col',$_POST['col'],time()+76400);}

#Persist a bit
if(!isset($_POST['show'])&&isset($_POST['t'])){setcookie('n',1,time());$_COOKIE['n']=1;}
elseif(isset($_POST['show'])){setcookie('n',99,time()+76400);$_COOKIE['n']=99;}
if(!isset($_POST['f'])&&isset($_POST['t'])){setcookie('f','',time());}
elseif(isset($_POST['f'])){setcookie('f',$_POST['f'],time()+76400);}
if(!isset($_POST['e'])&&isset($_POST['t'])){setcookie('e','',time());}
elseif(isset($_POST['e'])){setcookie('e',$_POST['e'],time()+76400);}}

if(!isset($_GET['b'])&&!isset($_GET['a'])){
if(file_exists('z28.php')){echo' <form action="z28.php" method="get" style="display:inline"><input type="submit" name="e" value="Notification Only"></form> ';}
if(file_exists('testy.php')){echo'<form action="testy.php" method="get" target="_blank" style="display:inline"><input type="submit" value="Community DB"></form> ';}}

echo hex();

function s_t($t){$w='wheee!!wheeee!wheeeee';
$from=['7654321098','"',"'",'isAFK','o--0-oo-0--oo0---oo00--oo00-oo','(|)__(|)(|)_(|)(|)(|)(|~~~~|)'.$w,'8==>__(|)8==>_(|)8==>(|)8=~~~~~|)'.$w,'8==>__<==88==>_<==88==><==88=~~~~~=8'.$w];$to=['3','&quot;','&#039;','/afk',':whirl:',':lovedock:',':docking:',':spacedock:'];
return preg_replace("/<(.*) style='(.*)'>(.*)<\/(.*)>/i","$3",str_replace($from,$to,strip_tags($t,'<i><br><q><strong>')));}

function premium($qq){$col='';
if($qq>10){$col='background:#223';}
if($qq>100){$col='background:#420';}
if($qq>1000){$col='background:#044';}
if($qq>10000){$col='background:#404';}
if($qq>100000){$col='background:#444';}
return (($qq>1000000)?'background:#000':$col);}

#if(npr($_COOKIE['name'])=="n"){$_COOKIE['ignore']="i";}
if(!empty($_POST['comment'])){
if(file_exists("".$_POST['crc'])){$d=($_SERVER['REQUEST_TIME_FLOAT']-file_get_contents("".$_POST['crc']));}
else{$check=floatval(str_replace("|314159","",$_REQUEST['t']));
$d=(microtime(true)-$check);}
$len=strlen(htmlspecialchars($_POST['comment']));
if($d!=0){$cps=$len/$d;}else{$cps=-1;}
$x=fopen("9u9dyi","a");fwrite($x, $cps.'|'.$_COOKIE['crc']."|".date("m-jS H:i:s|").htmlspecialchars($_POST['name'])."|".htmlspecialchars($_POST['comment'])."\n") or pint($m,__LINE__);fclose($x);

if(file_exists('x')){file_put_contents('x',(int)file_get_contents('x')+1) or pint($m,__LINE__);}}

#Upgraded :3
if(isset($_GET['f'])&&str_ends_with($_GET['f'],".visit")){
$map=[0=>0];
$f=$_GET['f'];$fi=fopen($f,"r") or print('err');$r=0;$seek=0;
#Map offsets
while(!feof($fi)){$text=fread($fi,32768);$seek+=32768;$r+=substr_count($text,'|');$map[$seek]=$r;}
#Find offset below goal, and waypoints
$goal=min($r,($_GET['i']??1));foreach($map as $k=>$vl){if($vl<$goal){$goto=$k;$offset=$goal-$vl;}elseif($vl<($goal+6000)){$stop=$k;}else{break;}}fseek($fi,0);$init=explode('|',fread($fi,80))[1];
#Read the colours (faster and more memory efficient than explode() on a raw file)
fseek($fi,$goto);$file=explode('|',fread($fi,$stop-$goto));$count=min(count($file),$offset+5000);fclose($fi);

#Output
echo '<html>'.$v.'<style>html{margin:2vw;color-scheme:dark;}html,input{color:#fff;background:#000}input{padding:0.4em;border-radius:8px;border:2px solid #080}.x{color:#888}form{display:inline}a{color:#0f0}input:hover{background:#040}a:hover{color:#0af}</style>';
echo'<br>Record created at: '.$init.'<br>Entries: <a href="28.php?f='.htmlspecialchars($_GET['f']).'&i='.(max($r-5000,1)).'">'.number_format($r-1).'</a><br>Estimated time: '.diff(round($r*4.14)).' (4.14s/rq)<br>Estimated time: '.diff(round($r*5.5)).' (5.5s/rq)<br>Estimated time: '.diff(round($r*6)).' (6s/rq)<br>';$form='<form action="" method="get"><input type="hidden" name="f" value="'.htmlspecialchars($_GET['f']).'"><input name="i" value="'.min(max($_GET['i']-5000,1),$r).'" size="6"><input type="submit" value="Previous"></form>||<form action="" method="get"><input type="hidden" name="f" value="'.htmlspecialchars($_GET['f']).'"><input name="i" value="'.min(max($r-1,1),($_GET['i']??0)+5000).'" size="6"><input type="submit" value="Next"></form>';echo$form.'<br><br>';
for($i=$offset;$i<$count;$i++){echo '|'.$file[$i];}exit('<br><br>'.$form.'</html>');}

#https://web.archive.org/web/20190417110240/https://exakat.readthedocs.io/en/latest/Rules.html#avoid-concat-in-loop
if(isset($_GET['b'])&&$_GET['b']=="d"){$t='';$file=db("1id8sjl.txt");$count=count($file);for($i=$count-1;$i>=max(0,$count-(1+($config[6]??8)*2));$i--){$tt[]=$file[$i];}$t=implode('',$tt);unset($tt);$limit=substr_count($t,$_POST['crc']."-")-substr_count($t,'^!<')-substr_count($t,'\\'); if($limit>($config[6]??7)&&(isset($_POST['comment']))){file_put_contents("9u9dyi","|m".time(),FILE_APPEND);

 preg_match("/\/pm ([0-9]{3}) ?/i",strtolower($_POST['comment']),$matches);
 if(isset($matches[1])){$_POST['comment']='/pm '.$matches[1].' ';}
 elseif(str_contains($_POST['comment'],'/m ')){$_POST['comment']='/m ';}
 else{unset($_POST['comment']);}

pint("<mark>Spam?</mark>",__LINE__);}}

#Filtering spam
if(!empty($_POST['comment'])){$token=crc32($_REQUEST['t']);
#Variables defined above
 if($d==0){$d=10;}
  $length=strlen(htmlspecialchars($_POST['comment'],ENT_NOQUOTES));$t='';
  if((($length/$d)>($config[0]??10)&&strpos($_POST['rpl'],"-")===false)||strlen($_POST['name'])>($config[1]??300)){
   echo'<span style="color:#505">'.($length/$d).' '.$length;
  file_put_contents('9u9dyi','|s'.time(),FILE_APPEND);

  preg_match('/\/pm ([0-9]{3}) ?/i',strtolower($_POST['comment']),$matches);
  if(isset($matches[1])){$_POST['comment']='/pm '.$matches[1].' ';}
  elseif(str_contains($_POST['comment'],'/m ')){$_POST['comment']='/m ';}
  else{unset($_POST['comment']);}

  pint("</span><mark>Spam?</mark>",__LINE__);
}}

if(isset($_GET['b'])&&$_GET['b']=="c"&&isset($_COOKIE['9u9dyi'])){
$e=$_POST['del'];file_put_contents("whokicked.txt",htmlspecialchars($_COOKIE['name'])) or pint($m,__LINE__);
if(isset($e)){@unlink(''.$e.'.cache');}
$e=explode(".v",$e)[0];
file_put_contents($hpu,$e) or pint('<mark>Write Empty/Fail!</mark>',__LINE__);
file_put_contents("9u9dyi",'k|'.$_COOKIE['crc'].'|'.date("m-jS H:i:s|").$_COOKIE['name'].'|'."$e\n",FILE_APPEND);
#Ideally, there will be a loop to clean all messages from that user, mark the lines as [redacted ###] and store it so it can be restored or read if needed. I won't implement it though
exit("<meta http-equiv='refresh' content='1 28.php?b=b'><h3><mark>Kicked $e</mark></h3>");}

if((isset($_GET['a'])&&$_GET['a']=='Settings'&&isset($_COOKIE['9u9dyi']))||!isset($config[0])){
$phrase=$config[2]??'Chat Settings';
if(isset($_POST['a'])){$postl=$_POST['l'];$_POST=str_replace('|','',$_POST);$_POST['l']=$postl;unset($postl);

#keepsame (hopefully simultaneous config change is less buggy)
function ks($old,$curr,$new){
if(empty($curr)){return $new;}
$curr=htmlspecialchars_decode($curr);
if($old==$curr&&$old!=$new){echo 'Updated '.htmlspecialchars($old).' to '.htmlspecialchars($new).'<br>';return $new;}
elseif($old!=$curr&&$old==$new){echo 'Someone updated '.htmlspecialchars($old).' to '.$curr.'<br>';return $curr;}
elseif($old==$curr&&$old==$new){return $old;}
elseif($old!=$curr&&$old!=$new){echo 'Note: '.htmlspecialchars($curr).' was overwritten with '.htmlspecialchars($new).'!<br>';return $new;}
return 'LogicError';}

file_put_contents("config.txt",htmlspecialchars(htmlspecialchars_decode(ks($_POST['oa'],$config[0],$_POST['a'])."|".ks($_POST['ob'],$config[1],$_POST['b'])."|".ks($_POST['oc'],$config[2],$_POST['c'])."|".ks($_POST['od'],$config[3],$_POST['d'])."|".ks($_POST['of'],$config[4],$_POST['f'])."|".ks($_POST['og'],$config[5],$_POST['g'])."|".ks($_POST['oh'],$config[6],$_POST['h'])."|".strrev(base64_encode(ks($_POST['oi'],base64_decode(strrev($config[7])),$_POST['i'])))."|".ks($_POST['oj'],$config[8],$_POST['j'])."|".ks($_POST['ok'],$config[9],$_POST['k'])."|".ks('../filter',$config[10],'../filter')))) or pint($m,__LINE__);$config=explode("|",file_get_contents("config.txt"));}
if(isset($_POST['e'])&&$_POST['e']!=file_get_contents("canary.txt")){(file_put_contents("canary.txt",$_POST['e']) and print('<br>Saved canary')) or pint($m,__LINE__);}
if(isset($_POST['l'])&&$_POST['l']!=file_get_contents("../filter")){(file_put_contents("../filter",$_POST['l']) and print('<br>Saved filter')) or pint($m,__LINE__);}
echo'<!DOCTYPE html><html>'.$v.'<style>button:hover,a:hover{color:#0af}button,input{background:#000;color:#fff;border-radius:8px;padding:0.4em;margin:0.2em;border:2px solid #050}button:hover,input:hover{border:2px solid #080}
.ct{text-align:center}html{margin:3em;font-family:sans-serif}*{background:#000;color:#0af}b,h2{color:#0cf}form{display:inline}textarea{padding:0.3em;border-radius:10px;word-break:break-all}table,td,tr{border:2px solid #030;padding:0.4em;border-collapse:collapse}.on{color:#0f0}.on::before{content:"✔ "}.off::before{content:"✖ "}</style>'.$v.'<h2>'.colx($config[2]).' Config <a href="28.php"><button style="display:inline">BACK</button></a></h2>
<a href="28.php?'."9u9dyi".'=t">Pls BOOKMARK admin link!</a><br><br><form action="" method="post" id="f">
<table>
<tr><td><b>Name of chat:</b><input name="oc" type="hidden" value="'.$config[2].'"></td><td><input name="c" value="'.$config[2].'" size="22"></td></tr>
<tr><td><b>Characters per second:</b><input name="oa" type="hidden" value="'.($config[0]??8).'"></td><td><input name="a" value="'.($config[0]??8).'" size="3"></td></tr>
<tr><td><b>Message max length:</b><input name="ob" type="hidden" value="'.($config[1]??300).'"></td><td><input name="b" value="'.($config[1]??300).'" size="3"></td></tr>
<tr><td><b>Max Messages in a row:</b><input name="oh" type="hidden" value="'.($config[6]??7).'"></td><td><input name="h" value="'.($config[6]??7).'" size="3"></td></tr>
<tr><td><b>Messages to show:</b><input name="of" type="hidden" value="'.($config[4]??30).'"></td><td><input name="f" value="'.($config[4]??30).'" size="3"></td></tr>
<tr><td><b style="background:#700">Two function system:</b><input name="og" type="hidden" value="'.($config[5]??3).'"></td><td><input name="g" value="'.($config[5]??3).'" size="2"><b>(see table below)</b></td></tr>
<tr><td><b>Invite code (30 on public chat):</b><input name="oi" type="hidden" value="'.base64_decode(strrev($config[7]??'=AzM')).'"></td><td><input name="i" value="'.base64_decode(strrev($config[7]??'=AzM')).'" size="8"></td></tr>
<tr><td><b>Online list (s):</b><input type="hidden" name="oj" value="'.($config[8]??'30').'"></td><td><input name="j" value="'.($config[8]??'30').'" size="3"></td></tr>
<tr><td><b>Last Online (max users):</b><input name="ok" type="hidden" value="'.($config[9]??'12').'"></td><td><input name="k" value="'.($config[9]??'12').'" size="3"></td></tr>
<tr><td><b>Chat Filter</b></td><td><textarea form="f" name="l" rows="2" cols="25">'.htmlspecialchars(htmlspecialchars_decode(@file_get_contents('../filter')??'poop|turd|shithole')).'</textarea></td></tr>
</table><br>
<button>Save</button><br><br>
<table><tr><td style="background:#700">Two function system</td><td style="color:#f80">Enable Kickfilter</b></td><td style="color:#0f0">Disable Kickfilter</td></tr>
<tr><td style="color:#fff">Anyone can edit replacements</td><td class="ct" style="color:#f88">1 (/ea & kickfilter)</td><td class="ct" style="color:#8f8">3 (/ea)</td></tr>
<tr><td style="color:#ff0">Only admin can use /ea /fa /fr</td><td class="ct" style="color:#f0f">2 (kickfilter)</td><td class="ct" style="color:#0af">4 (none)</td></tr></table>
<h2>Commands</h2>';
$cap=str_contains(file_get_contents('g3.php'),'%^^');
$api=str_contains(file_get_contents('a28.php'),'%^%');
$beep=file_exists('beep.txt');
echo'<p><a href="?d=1&a=Settings" class="'.(!$cap?'on':'off').'">Substring CAPTCHA (harder)</a></p>
<p><a href="?d=2&a=Settings" class="'.($cap?'on':'off').'">Spaced CAPTCHA (easier)</a></p>
<p><a href="?d=3&a=Settings" class="'.(!$api?'on':'off').'">Limit a28.php API</a></p>
<p><a href="?d=4&a=Settings" class="'.($api?'on':'off').'">Full a28.php API</a></p>
<p><a href="?d=5&a=Settings" class="'.(!$beep?'on':'off').'">Disable Backend beep</a></p>
<p><a href="?d=6&a=Settings" class="'.($beep?'on':'off').'">Enable /t beep</a></p>
<p><a href="?d=8&a=Settings class="off" style="color:#ff0">Recache nicknames</a><br><br>
The server side beep uses system() and ffmpeg (also use a short sound)</p>
<input name="od" type="hidden" value="'.$config[3].'">
 <br>Canary:<br><input name="d" value="'.$config[3].'" size="'.(strlen($config[3])??35).'" placeholder="Link"><br>
 <textarea name="e" class="v" form="f" cols="80" rows="40" placeholder="canary.txt">'.htmlspecialchars(file_get_contents("canary.txt")).'</textarea>
<br><b>If @Aera23 has an update, use <a href="https://aera23.net/download.php?f=28.php&a=100" target="_blank">link 1</a> and <a href="https://aera23.net/download.php?f=g3.php&a=100" target="_blank">link 2</a>. Replace the old code with it.</b></form></html>';exit;}

if(isset($_POST['del'])){$a=2;
$file=db("1id8sjl.txt");$count=count($file);
 if($_COOKIE['crc']%1000==0){$e=(100+crc32("9u9dyi")%900);}
 else{$e=100+($_COOKIE['crc']%900);}
if($_POST['del']=="n"){
unset($file[$count-2]);unset($file[$count-1]);
file_put_contents("1id8sjl.txt",implode('',$file)) or pint($m,__LINE__);}
elseif(isset($e)&&strpos($file[$_POST['del']],$e.'-')!==false){$a=1;}
elseif(isset($_COOKIE['9u9dyi'])){$a=1;}
if($a==1&&$_POST['del']<=$count&&($count-$_POST['del'])<((5+$config[4])*2)&&(int)$_POST['del']>=0){
$d=(int)$_POST['del'];
unset($file[$d]);unset($file[$d+1]);
#avoid-concat-in-loop (or duplicate array!)
file_put_contents('1id8sjl.txt',implode('',$file),LOCK_EX) or pint($m,__LINE__);}}

#Refresh List
if(isset($_GET['b'])&&$_GET['b']=='b'){
if(is_dir('/home/peplive')){$names=glob('*.visit.cache');$tt='a';}
if(empty($names)||count($names)<2){$names=glob('{,.}*.visit',GLOB_BRACE);$tt='';}
$arr=[];
#https://stackoverflow.com/posts/3298787/revisions
array_multisort(array_map('filemtime',$names),SORT_NUMERIC,SORT_DESC,$names);$ee=0;$i=0;
foreach($names as $name){
if($i<=($config[9]??12)){
$l=filemtime($name);
if(($l+($config[8]??30))>time()){$ee+=1;}
#Cache only
if($tt=='a'){
$z=explode('|',file_get_contents($name));
$qq=(int)$z[0];
$time=$z[1];}
elseif('/home/peplive'!=''&&file_exists(''.$name.'.cache')){#Cached
$z=explode('|',file_get_contents(''.$name.'.cache'));$name=''.$name.'.cache';
$qq=(int)$z[0];
$time=$z[1];}
else{$p=file_get_contents($name);#Uncached
$z=explode('|',$p);
$qq=array_key_last($z);
$time=$z[$qq];}
$i++;
preg_match('/color:#.{6}/m',file_get_contents($name),$matches);$co=$matches[0]??'';
$name=str_replace('.cache','',str_replace('.visit','',str_replace('','',$name)));
if($name=='Zesty'){$qq-=99999;}
if(!empty($_COOKIE['9u9dyi'])){$p='<tr><td><form action="28.php?b=c" method="post" style="display:inline"><button name="del" value="'.$name.'.visit" class="t">'.(($name!='0000')?(($name==$safe)?'👤':'❌'):'⚠️').'</button></button></form></td><td style="text-align:center;'.$co.'">';}else{$p='<tr><td style="text-align:center;'.$co.'">';}
$arr[]=$p.$name.'</td><td style="text-align:center">'.str_replace("3 ", "31 ",str_replace(date("jS"),"",str_replace(date("m-"),"",$time.'<span class="x"></td><td style="text-align:right;'.premium($qq).'"><a href="28.php?f='.$name.'.visit&i='.max($qq-600,0).'" target="_blank">'.number_format((($name=='Anonymo')?($qq+50000):$qq)))))."</a></td>
</tr>";}else{break;}}unset($tt);
$tt=[''];$z=0;foreach($arr as $str){if($z<($config[9]??12)){$tt[]=$str;}$z++;}
echo"<!DOCTYPE html><html><meta http-equiv='refresh' content='$sec 28.php?b=b&o=$ee'>";
if(isset($_GET['o'])&&$_GET['o']!=$ee&&isset($_COOKIE['9u9dyi'])&&$_GET['b']=='b'){gt();echo'<mark style="display:inline">*</mark>';}
echo"<style>tr{background:#031}tr:nth-child(n+".($ee+1)."){background:#400}center{font-family:sans-serif}a{color:#8f8}button{background:#f88;border-radius:8px;border:2px solid #f00}table{border-spacing:0}td{border:1px solid #afa;color:#fff;border-radius:6px;background:inherit;line-height:1.1;font-size:16px;max-width:10em;padding:0.2em}tr:nth-child(2n) td{border:1px solid #060}tr:nth-child(2n+".((($ee&1)==0?2:1)+$ee).") td{border:1px solid #000000 !important}tr:nth-child(2n+".((($ee&1)==0?1:2)+$ee).") td{border:1px solid #f16464 !important}.x{color:#888}.t:hover{border:2px solid #80f;background:#f80}a:hover{color:#0af}button{font-size:10px}</style><center><span style='font-size:17px;background:#000;color:#afa'>";
$ee='Last online: '.$ee;if(isset($_COOKIE['9u9dyi'])){$ee='[Mod] '.$ee;}
exit($ee.' (last '.($config[8]??30).'s)</span><br><table>'.implode('',$tt).'</table></center></html>');}

$em=max(min(floatval(htmlspecialchars($_REQUEST['e']??'1')),1.5),0.7);
if(isset($_GET['b'])&&$_GET['b']=='d'){
if(function_exists('filter')&&isset($_POST['name'])&&isset($_POST['comment'])){filter($_POST['name'].'|'.$_POST['comment'],2);}
if(file_exists("3.html")){
$file=db("3.html");foreach($file as $filter){$f=explode("|",str_replace("\n","",$filter));$find[]=$f[0];$change[]=substr($f[1],0,-1);}}
}

#Show Colour choice
if(empty($_GET['a'])){if(empty($_COOKIE['col'])&&empty($_POST['col'])){$cb=(mt_rand()%10);
$cf=["ff33f",'77ff7','ff334',"11ffe","eeaa0","00dfd","ff880","ffff0","00ff0","0088f"];$cfi='#'.$cf[$cb].$cb;}
else{$i=0;
if(isset($_POST['col'])){$cfi=$_POST['col'];}
else{$cfi=$_COOKIE['col'];}}

if(isset($_GET['b'])&&$_GET['b']=='d'){

#Prevents mistaken resubmits
if(isset($_SESSION['safe'])&&isset($_POST['comment'])){
 if(isset($_SESSION['lmsg'])&&$_SESSION['lmsg']==$_POST['comment']){

  preg_match("/\/pm ([0-9]{3}) ?/i",strtolower($_POST['comment']),$matches);
  if(isset($matches[1])){$_POST['comment']='/pm '.$matches[1].' ';}
  elseif(str_contains($_POST['comment'],'/m ')){$_POST['comment']='/m ';}
  else{unset($_POST['comment']);}
  
  echo '<mark>Spam or accidental?</mark>';}
 elseif(isset($_POST['comment'])){$_SESSION['lmsg']=$_POST['comment'];}}

$z=2;
#Saving messages
if(isset($_POST['name'])&&!empty($_POST['comment'])&&($_COOKIE['u']??'0')!=($_REQUEST['q']??0)&&$_POST['comment']!='/m '){$z=5;
$comment=trim($_POST['comment']);
#Prevent multiple submissions within 2s of last one
if(!file_exists("".$_POST['crc'])){file_put_contents("".$_POST['crc'],$_SERVER['REQUEST_TIME_FLOAT']) or pint($m,__LINE__);}
elseif(($_SERVER['REQUEST_TIME_FLOAT']-1)>file_get_contents("".$_POST['crc'])){file_put_contents("".$_POST['crc'],$_SERVER['REQUEST_TIME_FLOAT']) or pint($m,__LINE__);}
else{file_put_contents("".$_POST['crc'],$_SERVER['REQUEST_TIME_FLOAT']);pint("<a href='28.php?b=d'><mark>Error F</mark></a>",__LINE__);unset($_POST['comment']);}

if(empty($_COOKIE['9u9dyi'])){$_POST['comment']=str_replace('/m ','',$_POST['comment']);}

#Prepare messages
$me=strpos($_POST['comment'],'/me ');
if($me!==0&&$me!==2&&$me!==3&&$me!==8){$txt=process($_POST['name'],$find,$change,$config)." - ".process($comment,$find,$change,$config);}
else{$txt=process($_POST['name'],$find,$change,$config).str_replace('/me ',' ',process($comment,$find,$change,$config));}
if(strpos($_POST['comment'],'/aiprompt')===0){
if($_POST['comment']=='/aiprompt'){echo '<mark>'.htmlspecialchars(file_get_contents('aiprompt.txt')).'</mark>';$z=4;}else{
$_POST['comment'] = str_replace('/aiprompt ','',$_POST['comment']);file_put_contents('aiprompt.txt',substr($_POST['comment'],0,250)) or pint($m,__LINE__);echo '<mark>Prompt Set</mark>';}}
elseif(strpos($_POST['comment'],'/ai ')===0){$_POST['comment'] = str_replace('/ai ','',$_POST['comment']);file_put_contents('Documents/ai.txt',$_POST['comment']) or pint($m,__LINE__);file_put_contents('Documents/aicol.txt',$cfi.'|'.$safe) or pint($m,__LINE__);echo'<mark>.</mark>';/*include('aixxs.php');$nl=str_replace($out,process($out,$find,$change,$config),$nl);*/}
elseif(strpos($_POST['comment'],'/bot ')===0){$_POST['comment'] = str_replace('/bot ','',$_POST['comment']);file_put_contents('Documents/bi.txt',$_POST['comment']) or pint($m,__LINE__);file_put_contents('Documents/bcol.txt',$cfi.'|'.$safe) or pint($m,__LINE__);echo'<mark>.</mark>';/*include('aixxs.php');$nl=str_replace($out,process($out,$find,$change,$config),$nl);*/}
#Nick protect
elseif(strpos($_POST['comment'],'/np ')===0){
if(!strpos($_POST['comment'],$_POST['nick'])){
$p=htmlspecialchars(str_replace('/np ','',strtr(nl2br($_POST['comment']),'|','')));$z=4;
$nm=htmlspecialchars(strtr(nl2br($_COOKIE['name']),'|',''));

if($p==$nm||$p=="alkaline"||$nm=="alkaline"){echo"<mark>Nickname and codename cannot be the same, nor can either be alkaline</mark>";}
$npf=file_get_contents('1id8sjl.txt.old');

if(strlen($_POST['comment'])>3&&$safe==$nm&&$p!=$nm){$cf=fopen("1id8sjl.txt.old","a") or pint($m,__LINE__);$e=htmlspecialchars(str_replace("/np ","",$nm."|alkaline \n".$p.'|'.$nm." \n"));flock($cf,LOCK_EX);fwrite($cf, $e) or pint($m,__LINE__);fclose($cf);$z=4;
echo"<mark>Protection added for ".$nm.", use $p instead</mark>";$_POST['name']=$p;$_COOKIE['name']=$p;setcookie("name",htmlspecialchars_decode($p),time()+35000);}
#New, editing nickprotect!
elseif(strlen($_POST['comment'])>3&&npr($_COOKIE['name'])!="alkaline"&&strpos($npf,'|'.npr($_COOKIE['name']))!==false){
file_put_contents('1id8sjl.txt.old',str_replace($_COOKIE['name'].'|'.npr($_COOKIE['name']),$p.'|'.npr($_COOKIE['name'],LOCK_EX),$npf)) or pint($m,__LINE__);
echo"<mark>Protection edited for ".npr($p).", use $p instead</mark>";$_POST['name']=$p;$_COOKIE['name']=$p;
setcookie('name',htmlspecialchars_decode($p),time()+35000);
}}}
#Topic
if(str_starts_with($_POST['comment'],'/bm ')&&(($config[5]&1)==1||!empty($_COOKIE['9u9dyi']))){
$bm=str_replace('/bm ','',process($_POST['comment'],$find,$change,$config));
$cf=fopen('load.txt', 'w') or pint($m,__LINE__);flock($cf,LOCK_EX);fwrite($cf, $bm) or pint($m,__LINE__);fclose($cf);$z=3;}
if(isset($_COOKIE['9u9dyi'])&&str_starts_with($_POST['comment'],'/')){
#Whitelist
if(str_starts_with($_POST['comment'],'/w ')){
$bm=str_replace('/w ','',$_POST['comment']);
$cf=fopen('whitelist.txt', 'w') or pint($m,__LINE__);flock($cf,LOCK_EX);fwrite($cf, $bm) or pint($m,__LINE__);fclose($cf);
if($bm=='off'){echo'<mark>Whitelist mode off</mark>';unlink('whitelist.txt');}
elseif($bm=='known'){echo'<mark>Denying unknown usernames</mark>';}
else{echo'<mark>Whitelist (crc allow) for: '.htmlspecialchars($bm).'</mark>';}$z=3;}
#Blacklist
elseif(str_starts_with($_POST['comment'],'/hb ')){
$bm=str_replace("/hb ","",$_POST['comment']);
$cf=fopen('hb.old', "w") or pint($m,__LINE__);flock($cf,LOCK_EX);fwrite($cf, htmlspecialchars($bm)) or pint($m,__LINE__);fclose($cf);$z=3;}
#Read blacklist
elseif(str_starts_with($_POST['comment'],'/hb')){echo '<mark>'.@file_get_contents('hb.old').'</mark>';$z=3;}
#Kick
elseif(str_starts_with($_POST['comment'],"/k ")){$cf=fopen($hpu,"w") or pint($m,__LINE__);$e=htmlspecialchars(str_replace("/k ","",$_POST['comment']));flock($cf,LOCK_EX);fwrite($cf, $e) or pint($m,__LINE__);fclose($cf);$z=4;echo"<mark>Kicked $e</mark>";file_put_contents("whokicked.txt",htmlspecialchars($_COOKIE['name'])) or pint($m,__LINE__);
unlink(''.str_replace("/k ","",$_POST['comment']).'.visit.cache');$_POST['comment']=' ';}
#AntiRaid
elseif(str_starts_with($_POST['comment'],"/r")){if(file_get_contents($hpu)=='"'){unlink($hpu);echo"<mark>Anti-Raid off</mark>";}else{
#prevent ppstmail glitch
if(@file_get_contents('whitelist.txt')=='off'){unlink('whitelist.txt');}
$cf=fopen($hpu,"w") or pint($m,__LINE__);flock($cf,LOCK_EX);fwrite($cf,'"') or pint($m,__LINE__);fclose($cf);echo"<mark>Anti-Raid on</mark>";}$z=4;file_put_contents("whokicked.txt",htmlspecialchars($_COOKIE['name'])) or pint($m,__LINE__);}}
if(($config[5]&1)==1||isset($_COOKIE['9u9dyi'])){
#Filter add
if(str_starts_with($_POST['comment'],"/fa ")){$cf=fopen("3.html","a") or pint($m,__LINE__);$e=htmlspecialchars(str_replace("/fa ","",$_POST['comment']));flock($cf,LOCK_EX);fwrite($cf, $e."\n") or pint($m,__LINE__);fclose($cf);echo"<mark>Filter added: $e</mark>";$z=4;}
#Emoji add
if(str_starts_with($_POST['comment'],"/ea ")){$cf=fopen("3.html","a") or pint($m,__LINE__);$e=htmlspecialchars(str_replace("/ea ","",$_POST['comment']));flock($cf,LOCK_EX);fwrite($cf, $e.'|<mark>'.$e."</mark> \n") or pint($m,__LINE__);fclose($cf);echo"<mark>Emoji added: <b>$e</b></mark>";$z=4;}
#Filter remove
if(str_starts_with($_POST['comment'],"/fr ")){$file=db("3.html");$e=str_replace("/fr ","",$_POST['comment']);
for($i=0;$i<count($file);$i++){if($e!=($i+1)){$p[]=$file[$i];}}file_put_contents("3.html",implode('',$p),LOCK_EX) or pint($m,__LINE__);$z=4;
echo"<mark>Filter $e removed</mark>";}
#Filter list
if(str_starts_with($_POST['comment'],"/fl")){$z=4;
$db=db("3.html");$i=0;$e='';
foreach($db as $z){$i++;$e.=$i.'&gt;'.$z.'<br>';}
echo"<mark>$e</mark>";}}}
#Backend beep
if(str_starts_with($_POST['comment']??'',"/t")){
if(file_exists('beep.txt')){
if(function_exists('system')){#4d1h25m
system("ffplay '/media/peplive/1844AEA344AE82DC/Aera23/Downloads/files/X-t.mp3' -autoexit -nodisp");echo'<mark>Triggered beep - Prize: Summon Aera23?</mark><audio src="X-t.mp3" autoplay controls></audio>';}else{echo'<mark>system() is unavailable for beeping</mark>';}}
else{echo"<mark>Beep disabled (will be enabled later, press play to hear the prize)<audio src='X-t.mp3' controls></audio></mark>";}$z=4;}

if(str_starts_with($_POST['comment']??'',"/math ")){
if(file_exists('activate/math.php')){$_GET['i']=str_replace(' ','',str_replace('/math ','',htmlspecialchars($_POST['comment'])));
include('activate/math.php');$txt=$txt.'<br><mark>'.$a.'</mark>';}
else{echo'<mark>activate/math.php is unavailable. Contact aera23 for assistance.</mark>';}}

#Writing
if($z==5){$e='';
if(isset($_POST['rpl'])){$file=db("1id8sjl.txt");}
 #Find the message number that was replied to, cannot be more than 300 below the current message
 if(isset($_POST['rpl'])&&$_POST['rpl']>=(max(0,count($file)-(((5+$config[4])??30)*2)))){$file=db("1id8sjl.txt");$reply=$file[$_POST['rpl']];if(strpos($reply,"^!<")!==false){unset($reply);}if(empty($reply)){$reply="
";}
$e='[Msg Quote]|<br><button style="background:inherit;font-size:0.99em;border:2px solid #afa;line-height:0.8em;float:right;margin-top:-3em;max-height:3em">'.$_POST['crc'].'-'.$reply.'</button>
';}
elseif(!empty($_POST['rpl'])&&$_POST['rpl']<0){$line=str_replace('-','',$_POST['rpl']);$reply=$file[$line];}
#Prepend the CRC code to the message
$e.=$_POST['crc'];
if(isset($_POST['col'])&&strlen($_POST['col'])==7){$colour = htmlspecialchars($_POST['col']);}
else{$colour=htmlspecialchars($_COOKIE['col']);}
$write=$e.'-'.'<i>'.date("m-jS H:i:s").'</i> |<span style="color:'.$colour.';font-size:'.($em??'1').'em;font-family:'.htmlspecialchars(str_replace(';','',$_POST['f']??'inherit')).'">'.$txt."</span>";$nl="

";preg_match("/\/pm ([0-9]{3}) ?/i",strtolower(process($_POST['comment'],$find,$change,$config)),$matches);
#Check for PM command, before writing somewhere.

if(isset($matches[1])&&strpos($_POST['comment'],'/pm')===0){
$write=str_replace($matches[0],'',$write.$nl);
if(strlen($_POST['comment'])==8||strlen($_POST['comment'])==7){$z=4;}
$write="/pm ".$matches[1].$_POST['crc']."-^!<b><u>PM</u></b>--".$write;

if(isset($_POST['rpl'])&&isset($e)&&!empty($line)&&strpos($file[$line],$e)!==false){
$file[$line]=$write."\n";file_put_contents("1id8sjl.txt",implode('',$file),LOCK_EX) or pint($m,__LINE__);}#Editing PM
elseif($z!=4){$cf=fopen('1id8sjl.txt','a') or pint($m,__LINE__);
flock($cf,LOCK_EX);fwrite($cf,$write) or pint($m,__LINE__);fclose($cf);}}

elseif(isset($_POST['rpl'])&&!empty($e)&&!empty($line)&&strpos($file[$line],$e)!==false){
$file[$line]=$write."\n";file_put_contents("1id8sjl.txt",implode('',$file),LOCK_EX) or pint($m,__LINE__);}#Editing
else{
if(stripos($_POST['comment'],'system')!==false){
$sys=$nl.$e.'-'.'<i>'.date("m-jS H:i:s").'</i> |<span style="color:'.$colour.';font-size:'.($em??'1').'em;font-family:'.htmlspecialchars(str_replace(';','',$_POST['f']??'inherit')).'">System: '.$change[time()%158]."</span>$nl";}
$cf=fopen('1id8sjl.txt','a');
flock($cf,LOCK_EX);
fwrite($cf, $write.($sys??$nl)) or pint($m,__LINE__);fclose($cf);}}}

if(!isset($_GET['b'])||$_GET['b']!="d"){echo'<!DOCTYPE html><html id="f"><title>'.$phrase.'</title>';}
#if(empty($_REQUEST['lines'])){$l=12;}else{$l=min($_REQUEST['lines'],48);}
$e=microtime(true);
$token=crc32($e."|314159");
#Light theme: bg #ff9, txt #930
echo $v.'<style>
@media(max-width:929px){#tx{width:99%;height:10em}#d{width:99%}#aaa{width:99%}}
@media(min-width:930px){#tx{width:32%;height:13.5em;margin-top:-3.5em}#d{width:65%}#aa{width:100% !important}}#f:nth-child(1){'.qq().'}
html{color:#fff}pre{font-family:sans-serif}a{color:#afa;font-family:monospace;font-size:1.2em}a:hover{color:#28f}input,button,iframe{border-radius:8px;border:1px solid #050}* mark{padding:0.2em;border-radius:10px}
';if($safe=="Anonymo"){echo'input[type=submit]{background-image:url(\'X-media1.tenor.com__m__ShphQRiwlEgAAAAC__matrix-code.gif\') !important}';}
echo'
input{padding:0.5em;border:3px solid #050;color:#fff !important;font-family:'.htmlspecialchars(str_replace(';','',$_POST['f']??'sans-serif')).'}button:hover,input:hover{padding:0.5em;background:#560;border:3px solid #060}
.n:hover{background:#f00}h3{margin-top:0.3em}</style><body style="margin:1.5em;background:#000">';

if(isset($_REQUEST['show'])){
if(file_exists('x')){$total=file_get_contents('x');}
else{$total = substr_count(file_get_contents("9u9dyi"),"\n");file_put_contents('x',$total) or pint($m,__LINE__);}

echo'<h3 style="padding:0px;margin:0px" id="#top"><center style="margin-top:-1.15em">'.$q.' | Score: '.number_format($total).'</center></h3>';}
echo'<style>input{padding:0.5em;background:#000}input:hover{padding:0.5em; background:#060}';
for($i=0;$i<24;$i++){echo'.e'.$i.'{animation:s 86400s steps(4) infinite;animation-delay:'.(0-((time())%86400)-($i*3600)).'s;opacity:0;font-size:0.1px}';}
for($i=0;$i<6;$i++){echo'.d'.$i.'{animation:k 3600s steps(4) infinite;animation-delay:'.(0-((time()-2999)%3600)-($i*600)).'s;opacity:0;font-size:0.1px}';}
for($i=0;$i<10;$i++){echo'.c'.$i.'{animation:c 600s steps(4) infinite;animation-delay:'.(0-((time()-539)%600)-($i*60)).'s;opacity:0;font-size:0.1px}';}
for($i=0;$i<6;$i++){echo'.b'.$i.'{animation:i 60s steps(4) infinite;animation-delay:'.(0-((time()-28)%60)-($i*10)).'s;opacity:0;font-size:0.1px}';}
for($i=0;$i<10;$i++){echo'.a'.$i.'{animation:t 10s steps(1) infinite;animation-delay:'.((10-(time()-28)%10)-$i).'s;opacity:0;font-size:0.1px}';}
$oa='opacity:1;font-size:20px';$ob='opacity:0;font-size:20px';$oc='opacity:0;font-size:0.1px';
echo'.r{color:#6f6;font-size:14px !important}.g{width:10em;margin-right:8em;margin-left:0.5em;background:#040;padding:0.4em;border-radius:10px}
/*Clock :)*/
@keyframes t{
 0%{'.$oa.'}9.98%{'.$oa.'}9.99%{'.$ob.'}10%{'.$oc.'}}
@keyframes i{
 35%{'.$oc.'}35.1%{'.$ob.'}35.2%{'.$oa.'}51.7%{'.$oa.'}51.8%{'.$ob.'}51.9%{'.$oc.'}}
@keyframes c{
 0%{'.$oc.'}0.01%{'.$ob.'}0.02%{'.$oa.'}10.01%{'.$oa.'}10.02%{'.$ob.'}10.03%{'.$oc.'}}
@keyframes k{
 0%{'.$oc.'}0.01%{'.$ob.'}0.02%{'.$oa.'}16.67%{'.$oa.'}16.68%{'.$ob.'}16.69%{'.$oc.'}}
@keyframes s{
 0%{'.$oc.'}0.0001%{'.$ob.'}0.0002%{'.$oa.'}4.1657%{'.$oa.'}4.1658%{'.$ob.'}4.1659%{'.$oc.'}}
/*https://stackoverflow.com/questions/4148499/how-to-style-a-checkbox-using-css*/
.l,.r{font-family:monospace}.l{font-size:1.1em}.l span:hover{border:2px solid #0a0}.l span{height:15px;width:15px;border:2px solid grey;background:'.$cfi.';display:inline-block;position:relative;margin-top:5px;}.l input{opacity:0.01}
[type=checkbox]:checked+span:before{content:"✔️";position:absolute;top:-4px;left:0}</style>';

if(isset($_GET['b'])&&$_GET['b']=='d'){echo'<span id="b" style="color:#060">0</span><span id="ti" style="display:none;font-family:sans-serif">';
include('te.php');echo'</span><script>document.getElementById("ti").style.display="inline-block";function godown(){document.getElementById("b").innerHTML = document.getElementById("b").innerHTML - 1;}</script>
<form action="" target="_self" method="post"><span class="l">Colour:</span>
<input type="color" name="col" value="'.$cfi.'" style="padding:0em">...
<input name="name" size="15" value="'.htmlspecialchars($_POST['name']??$_COOKIE['name']).'" style="background:#464" placeholder="Nick" required><br>
<input style="color:#fff;background:linear-gradient(to left,#252, #525);" name="comment" maxlength="'.($config[1]??500).'" ';
#PM/M
preg_match("/^\/pm ([0-9]{3}) ?/i",strtolower(htmlspecialchars($_POST['pm']??$_POST['comment']??'')),$matches);
if(!empty($matches[0])){echo' value="'.$matches[0].'"';}

preg_match("/^\/m[^ea]|\/m$/i",strtolower(htmlspecialchars($_POST['pm']??$_POST['comment']??'')),$matches);
if(!empty($matches[0])){echo' value="'.$matches[0].'"';}

echo' placeholder="';if(!isset($_REQUEST['reply'])){echo'Type a message.';
if(isset($_REQUEST['show'])){
echo' Current heuristics: '.$limit.'/'.$config[6].'L, '.$config[0].' C/s,  '.$config[1].'C."';}
}elseif(isset($_REQUEST['reply'])&&$_REQUEST['reply']>0){echo'Reply (refresh to cancel)"';}else{echo'Edit (send a blank message to cancel)"';}
if(isset($_REQUEST['reply'])&&$_REQUEST['reply']<0){$file=db("1id8sjl.txt");

if(strpos($file[abs((int)$_REQUEST['reply'])],"/pm")===false){
preg_match('/\">('.preg_quote(htmlspecialchars($safe)).') (- )?(.*)<\/span>/i',$file[abs((int)$_REQUEST['reply'])],$matches);
$e=s_t($matches[2]!='- '?'/me '.$matches[3]:$matches[3]);
}
else{
preg_match("/\/pm ([0-9]{3})([0-9]{3})-\^!/i",$file[abs((int)$_REQUEST['reply'])],$x);
preg_match('/\">('.preg_quote(htmlspecialchars($safe)).') (- )?(.*)<\/span>/i',$file[abs((int)$_REQUEST['reply'])],$matches);
$e='/pm '.$x[1].' '.s_t($matches[2]!='- '?'/me '.$matches[3]:$matches[3]);}
echo' value="'.str_replace('magicCcCcCcCcC','magic',str_replace('o--0-oo-0--oo0---oo00--oo00-oo',':whirl:',str_replace('style="background:#f44"','',$e))).'"';}echo'" size="54" autofocus="true" id="a" onkeyup="godown()"><script>setTimeout(function(){var a=document.getElementById("a");a.focus();a.selectionStart=a.selectionEnd='.($config[1]??500).';},0);//https://stackoverflow.com/questions/511088/use-javascript-to-place-cursor-at-end-of-text-in-text-input-element
';
if(strpos(($_SERVER['HTTP_REFERER']??' '),'ngrok')===false){
echo'setInterval(sync,2000);';}
echo'
var n=0;
function sync(){n+=2;
 var xhttp = new XMLHttpRequest();
 xhttp.timeout=10000;
 xhttp.ontimeout=(e)=>{}
 xhttp.onreadystatechange=function() {
  if (this.readyState==4&&this.status==200){
   document.getElementById("ti").innerHTML=this.responseText;}};
  if(document.getElementById("b").innerHTML!=0){document.getElementById("b").innerHTML=0;
   xhttp.open("GET","te.php?nq='.htmlspecialchars($_COOKIE['name']).'&len="+document.getElementById("a").value.length,true);}
   else{xhttp.open("GET","te.php?nq='.htmlspecialchars($_COOKIE['name']).'&test=" +n+"&len="+document.getElementById("a").value.length,true);}
 xhttp.send();
}
sync();
</script>';
if(isset($_REQUEST['show'])){
echo'<span>. . Emphasis (0.7-1.5em):</span>
<input name="e" size="3" value="'.min(htmlspecialchars($_REQUEST['e']??$_COOKIE['e']??1),1.5).'" max="1.5"><span> Auto-Refresh:</span>
<input name="refresh" size="3" value="'.htmlspecialchars($_POST['refresh']??$_COOKIE['refresh']??'').'" min="3" placeholder="4">+s <span>Audio (on|off)</span>
<input name="audio" size="3" value="'.htmlspecialchars($_POST['audio']??$_COOKIE['audio']??'').'">
<span>Font</span><input name="f" value="'.htmlspecialchars(str_replace(';','',$_POST['f']??$_COOKIE['f']??'')).'" placeholder="Type s for fonts" list="f">
<datalist id="f"><option value="monospace"><option value="sans-serif"><option value="serif"><option value="cursive"><option value="fantasy"></datalist>
<input name="ign" value="'.htmlspecialchars($_POST['ign']??$_COOKIE['ign']??'').'" placeholder="Ignore,these,keywords">
<!--span>Messages:</span><input name="lines" size="2" value="htmlspecialchars($l)" max="64"-->';}
else{echo'<input type="hidden" name="f" value="'.htmlspecialchars(str_replace(';','',$_POST['f']??'')).'"><input type="hidden" name="e" value="'.min(htmlspecialchars($_REQUEST['e']??1),1.5).'">';}

#Chat form
echo'<input type="hidden" name="t" value="'.$e.'|314159"><input type="hidden" name="q" value="'.$token.'"><input type="hidden" name="rpl" value="'.htmlspecialchars($_REQUEST['reply']??'').'">'; if(!empty($_COOKIE['9u9dyi'])){echo'<span class="n"><input type="checkbox" name="del" value="n"></span>';}
echo'<input type="submit" onclick="window.navigator.vibrate(10);" value="Send"><label class="l"><input type="checkbox" name="show" value="y" ';if(isset($_REQUEST['show'])){echo' checked';}exit('><span></span>&nbsp;&nbsp;Check me!</label></form>');}

else{if(isset($_COOKIE['9u9dyi'])&&!isset($_GET['9u9dyi'])){echo' <form action="28.php" style="display:inline"><input type="submit" name="a" value="Settings"></form>';}

echo'<style>#show,#utc,.content,#lo{display:none}
#show:checked~.content{display:block !important}label u{color:#0af;font-size:1.1em}label u:hover{color:#afa}
show,.hidden{display:block;font-family:sans-serif !important}#show:checked~.hidden{display:none}#bl{background:#000;font-family:monospace !important;font-size:1.3em}
#utc:checked~.g{opacity:1 !important}.g{opacity:0.01}
#lo:checked~#tx{display:none !important}*{font-family:sans-serif}.x{font-size:16px;font-weight:bold}
</style><input id="show" type="checkbox"><label for="show"><u id="bl">'.colx($phrase).' QUICK Help, LINKS, ETH address<b></b></u></label>
<div class="content" style="font-family:sans-serif !important"><a href="dashboard" target="_blank">🌡 Dashboard</a> | <a href="music.php" target="_blank">🎵 Music</a> | <a href="22.php" target="_blank">🎨 RDTSC() colours</a> | <a href="colour.php" target="_blank">🚅 SpeedTest</a> | <a href="testx.php" target="_blank">⬆️ Files</a> | <a href="54.php" target="_blank">⬆️ Legacy files</a> | <a href="add.php" target="_blank">🏜️ Pyramid Puzzle</a><br> Donations welcome - ETH: 0x223Da527733500ce9C914Bfacc889D4a90f0b26a<br>
&gt; Last Online is based on browser refresh, which can mislead if a user leaves their tab open while AFK, or their browser stops refreshing due to temporary network timeout.</span>
<p style="color:#8e8">
<mark style="background:#600;color:#8f8">PROTECT your nick with nickprotect! Helps prevent impersonation | Syntax:/np codename | (type /nick and /np1 for more info)</mark><br>
Emojis and commands: :alien: :books: :tree: :book: :kiss: :dog: :fire: :ice: :cash:<br><i style="color:#afa">MORE: :bat: :egg: :taco: :eggplant: :rocket: :ghost: :elephant: :snail: :lips: :pumpkin: :xmas: :bird: :lovedock: :docking: :spacedock: :miii: :whirl: :clock: ``code``</i><br><span style="color:#e6e">:shrug: /shrug :goat: :rainbow: /wow /symbols :cat: :music: :shroom: /me, /dice, <mark style="color:red;background:#400"><3</mark>, <mark>:)</mark>, <mark>:3)</mark> , <mark>XD</mark>, <mark>^.^</mark>, <mark>*.*</mark>, <mark>*-*</mark></a>, :panda: :fox: :duck:</span></p>';if(file_exists('beep.txt')){
echo'"/t" sends a server beep to the server laptop. It can be disabled when I\'m unable to hear it, resting/sleeping, etc.<br>';}
if(($config[5]&1)==1||isset($_COOKIE['9u9dyi'])){echo'"/fa test1|test2 " (with space at the end) autoreplaces test1 with test 2<br>"/fl" lists the autoreplacements in a tiny frame<br>
"/fr 1" removes the first replacement<br>
"/ea [emoji]" adds highlighted emojis<br>';}if(isset($_COOKIE['9u9dyi'])){echo'
"/k [spammer]" kicks a bad actor<br>
"/bm [message]" changes the subtitle<br>
"/m [message]" sends moderator mail<br>
"/r" enables or disables anti-raid. "/w off" removes the whitelist file.<br>
"/w 223 100" whitelists user with tags of 223 and 100. Also "/w known" prevents unseen usernames from entering.<br>';}
echo'</div><br><span class="r"><input id="utc" type="checkbox" checked><label for="utc"><u>Toggle UTC clock</u></label><input id="lo" type="checkbox"><label for="lo" checked> | <u>Toggle Last Online</u></label><span class="g"><span class="e0">0</span>';
for($i=0;$i<15;$i++){if($i!="0"){$e=((24-$i)%24);}else{$e="00";}echo'<span class="e'.$i.'">'.((24-$i)%24).'</span>';}
for($i=15;$i<24;$i++){echo'<span class="e'.$i.'">0'.(24-$i).'</span>';}echo'<span class="x">:</span>';
for($i=0;$i<6;$i++){echo'<span class="d'.$i.'">'.(5-$i).'</span>';}
for($i=0;$i<10;$i++){echo'<span class="c'.$i.'">'.(9-$i).'</span>';} echo'<span class="x">:</span>';
for($i=0;$i<6;$i++){echo'<span class="b'.$i.'">'.(5-$i).'</span>';} for($i=0;$i<10;$i++){echo'<span class="a'.$i.'">'.(9-$i).'</span>';}
echo'</span><br>';
if(isset($_GET['bottom'])){
$bo[0]='src="28.php?a=a" name="aa" id="aa" autofocus style="height:64vh;width:90vw"';
$bo[1]='class="v" src="28.php?b=d" name="d" id="d" style="height:12em"';
$bo[2]='<iframe id="tx" style="float:right;height:12em;margin-top:0em" src="28.php?b=b"></iframe>';$bo[3]='';
}
else{
$bo[0]='class="v" src="28.php?b=d" name="d" id="d" style="height:10em"';
$bo[1]='name="aa" src="28.php?a=a" autofocus style="width:99%;height:42em" id="aa"';
$bo[3]='<iframe id="tx" style="float:right" src="28.php?b=b"></iframe>';$bo[2]='';}

echo'<p style="display:inline">Please bookmark me <mark>:)</mark></p><br>'.$bo[3].'<iframe '.$bo[0].'></iframe><br><b style="color:#afa"><a href="28.php?a=a" target="aa">🔄 messages</a> | <a href="28.ph'.(isset($_GET['bottom'])?'p':'p?bottom=1').'">🔁 Flip</a></b><br><iframe '.$bo[1].'></iframe>'.$bo[2].'</body></html>';exit;}}

else{if(!isset($_COOKIE['col'])){$_COOKIE['col']='#88ff88';}function pt($a,$i,$j=null){$a=str_replace('``','',$a);
$z='</button></form>';$e=$_POST['crc']."-";$b='';if(str_contains($_SERVER['HTTP_USER_AGENT'],'obile')){$a=str_replace('-3em','-2em',str_replace('float:right','width:95vw',str_replace('<br><bu','<br><br><br><bu',$a)));}
if(isset($_COOKIE['9u9dyi'])){$v=$i;}else{$v=str_pad(strval($i%1000),3,"0",STR_PAD_LEFT);}
if(($i&1)==0){$b.='<form action="28.php?b=d'.((isset($_COOKIE['n'])&&$_COOKIE['n']!=1)?'&show=1':'').'" method="post" target="d"><button name="reply" title="Reply" value="'.$i.'" class="z"'.(isset($j)?' disabled':'').'>'.(isset($j)?'🗄️':'↩️').'<b>'.$v.'</b></button></form>';}
$btn=' <form action="" method="post"><button name="del" value="'.$i.'" class="';
if(isset($e)&&strpos($a,$e)!==false){$b.=$btn.'y" title="Delete message">❌'.$z;}
elseif(isset($_COOKIE['9u9dyi'])&&($i&1)==0){$b.=$btn.'w" title="Remove message">❌'.$z;}
elseif(($i&1)==0){$b.=$btn.'z" title="Delete (unavailable)">🗄️'.$z;}

$btn='&nbsp;<form action="28.php?b=d'.((isset($_COOKIE['n']))?'&show=1':'').'" method="post" target="d"><button name="reply" value="-'.$i.'" class="';
if(isset($e)&&strpos($a,$e)!==false){$b.=$btn.'v" title="Edit message">'.(strpos($_SERVER['HTTP_USER_AGENT'],'(Windows NT 10.0; Win64; x64; rv:1)')||strpos($_SERVER['HTTP_USER_AGENT'],'Edg')?'':'_').'🖌️'.$z;}
elseif(($i&1)==0){#Preg match for PM id
preg_match("/([0-9]{3})-/i",strtolower($a),$matches);
$b.='&nbsp;<form action="28.php?b=d'.((isset($_COOKIE['n']))?'&show=1':'').'" target="d" method="post"><button class="v" title="Private message user" name="pm" value="/pm '.$matches[1].' "><span style="font-size:0.4em">&nbsp;</span><b>PM</b><span style="font-size:0.4em">&nbsp;</span></button></form>';}

if(strpos($a,'/m ')!==false){$b=str_ireplace('<b>PM</b>','<b>*M</b>',str_ireplace('/pm '.$matches[1],'/m ',str_ireplace('Private message user','Send moderator message',$b)));}

echo$b.'[';
#Bugfix
if(strpos($a,'<button style')!==false){$a.='</button>';}
#Transformations
$a=str_replace('http://http://','http://',$a);
$a=str_replace('https://http://','https://',$a);
if(str_contains($a,'http')&&!str_contains($a,'!!')){
$a=rehost($a);
}
return str_replace('-</button>','-]</button>',str_replace('float:right','margin-left:20em;float:left',str_replace(':3em">',':3em">[',str_replace(']|',']]',str_replace(' |<','] <',str_replace(date(">m-"),">",str_replace(date(">m-jS "),">",$a)))))));}

$file=db("1id8sjl.txt");
echo'<!DOCTYPE html><html>';$cfi=htmlspecialchars($_POST['col']??$_COOKIE['col']);
#Prevents downtime from going unnoticed
if(file_exists('torok.txt')){$ok=filemtime('torok.txt');
if(($ok+350)<time()){echo '<mark>'.diff(time()-($ok+350)).' 🌰⏱!</mark>';}}
#Advanced notifications
$b=(($config[4]-1)*2)??80;#((int)$_REQUEST['m']*2)??24;#$b=abs(min($b,48));5/2=2.5;2;4;
function p($file,$b){
 if(empty($_GET['q'])){$j=count($file)-2;}else{$j=round(($_GET['t']%count($file))/2)*2;if($j==count($file)){$j-=2;}echo'<mark>'.$j.'</mark>';}
for($i=$j;$i>=max(0,$j-$b);$i-=2){
if((!empty($_COOKIE['ign'])&&strpos($file[$i],$_COOKIE['ign'])!==false)||(isset($ignore)&&strpos($file[$i],$ignore)!==false)){$b+=2;}#Ignore
if(isset($_COOKIE['9u9dyi'])&&strpos($file[$i],"/m ")!==false){return$i;}else{$b+=2;}
#PM/CRC checks
if(!preg_match("/\/pm ([0-9]{3})([0-9]{3})-\^!/i",strtolower($file[$i]),$matches)){
if(strlen($file[$i])>3){return$i;}}
else{if($matches[1]==$_POST['crc']||$matches[2]==$_POST['crc']){return$i;}else{$b+=2;}}}}}
$time=p($file,$b);if(!empty($_GET['q'])){$time=(($_GET['t']??0)+4)%count($file);}
if(file_exists("load.old")&&!empty($_COOKIE['9u9dyi'])){$e=file_get_contents("load.old");}
elseif(file_exists("load.txt")&&file_get_contents("load.txt")!=" "){$e=rehost(file_get_contents("load.txt"));

$e=str_replace('https://192.168.43.169','auto23',str_replace('https://192.168.0.157','auto23',str_replace('https://aera23.net','auto23',str_replace('https://cockatoo-unified-implicitly.ngrok-free.app','auto23',str_replace('http://forwhoallvglhpsx6dhycfb4fu4a2lqkvxtwlivruw765qxofyns7wqd.onion','auto23',$e)))));
$e=str_replace('http://192','https://192',str_replace('auto23',htmlspecialchars($_SERVER['HTTP_ORIGIN']??''),$e));
$e='><mark style="display:inline;background:#000;color:'.$cfi.';padding:0.3em;font-family:monospace;font-size:14px;word-wrap:break-word">'.$e.'</mark>';
$e.='<mark class="ref" style="background:#000;color:'.$cfi.'">'.(time()%60).'<span style="color:#000">Refresh manually (Ctrl + Shift + L if tor circuit is bad)?</span></mark>';
#&m='.htmlspecialchars(($_REQUEST['m']??'0')).'
echo'<meta http-equiv="refresh" content="'.$sec.' ?a=a&t='.$time.(!empty($_GET['q'])?'&q='.htmlspecialchars($_GET['q']):'').'">';

#Anti boosting, use exit to enforce
if(is_dir('/tmp')){$sess='/tmp/'.crc32($_COOKIE['name'])%1000;
if(!file_exists($sess)){file_put_contents($sess,time()) or pint($m,__LINE__);}
elseif(time()-file_get_contents($sess)<4&&($a??2)!=1){echo'<mark>Pls wait 4s and/or close excess chat tabs</mark><br>';file_put_contents('fault28.old',htmlspecialchars($_COOKIE['name']),8);unset($_COOKIE['name']);}
else{file_put_contents($sess,time()) or pint($m,__LINE__);}
}

echo'<style>pre{color:#9f9;font-family:sans-serif;background:inherit;white-space:pre-wrap;word-wrap:break-word}a{color:#0af}a:hover{color:#8f8}form{display:inline}.y,.v{background:'.$cfi.';color:#008}.v{padding:0.2em;}.w,.z{background:#000;color:'.$cfi.'}.v:hover{border:3px solid #0f0}.w:hover{border:3px solid #f80}.y:hover{border:3px solid #f22}.z:hover{border:3px solid #0af}button{border-radius:8px;border:3px solid #000;font-family:monospace;color:#8f8}.ref{animation:ref 4s infinite;animation-delay:'.($sec+7).'s;'.qq().'}@keyframes ref{0%{background:#fe2}100%{background:#fee}}
@keyframes AERA{0%{color:#0f0;margin-left:0em}50%{color:#ff0;margin-left:2em}100%{color:#f00;margin-left:4em}}.a0{animation:t 10s linear infinite;animation-delay:4s;opacity:0;font-size:0.1px}.a1{animation:t 10s linear infinite;animation-delay:3s;opacity:0;font-size:0.1px}.a2{animation:t 10s linear infinite;animation-delay:2s;opacity:0;font-size:0.1px}.a3{animation:t 10s linear infinite;animation-delay:1s;opacity:0;font-size:0.1px}.a4{animation:t 10s linear infinite;animation-delay:0s;opacity:0;font-size:0.1px}.a5{animation:t 10s linear infinite;animation-delay:-1s;opacity:0;font-size:0.1px}.a6{animation:t 10s linear infinite;animation-delay:-2s;opacity:0;font-size:0.1px}.a7{animation:t 10s linear infinite;animation-delay:-3s;opacity:0;font-size:0.1px}.a8{animation:t 10s linear infinite;animation-delay:-4s;opacity:0;font-size:0.1px}.a9{animation:t 10s linear infinite;animation-delay:-5s;opacity:0;font-size:0.1px}@keyframes t{0%{opacity:1;font-size:16px}9.998%{opacity:1;font-size:16px}9.999%{opacity:0;font-size:16px}10%{opacity:0;font-size:0.1px}}button{margin-top:2px;margin-bottom:2px}mark{border-radius:15px;padding:0.2em}
@keyframes mymv{0%{transform:rotate(0deg);}50%{transform:rotate(180deg);}1000%{transform:rotate(180deg);}}/*w3schools*/
.mv'.(!empty($_GET['roll'])?',*{background:#000;':'{').'animation: mymv 5s alternate;display:inline !important}
.lunchhamstyle1{color:#c0bfbc;font-family: Consolas, \'Lucida Console\', monospace;}         
.lunchbox1{display:inline-flex;}         
@keyframes type-lunchbreak1{0%{width: 0%;}33%{width: 100%;}100%{width: 100%;}}
@keyframes lunch-cursor-blink1{0%{border-color:transparent;}100%{border-color:green;}}
.lunchbreak1{overflow:hidden;white-space:nowrap;color:#c0bfbc;display:inline-flex;
font-family:Consolas,\'Lucida Console\',monospace;border-right:solid 3px transparent;
animation:type-lunchbreak1 2s linear infinite alternate,
lunch-cursor-blink1 .48s infinite;animation-timing-function: steps(20);}
</style'.$e;
#Audio ping, message retrieval
if(isset($_GET['t'])&&empty($_GET['q'])&&$_GET['t']!=$time&&isset($_COOKIE['audio'])&&$_COOKIE['audio']!="off"){pn();
$sym=['🌀','🌁','🌂','🌃','🌄','🌅','🌆','🌇','🌈','🌉','🌊','🌋','🌌'];$sym=$sym[(($time%26)/2)];
echo'<script>window.parent.document.title = "'.$sym.' '.$time.'";</script>';
echo'<mark style="display:inline">'.$sym.' *</mark>';}
echo'<pre style="word-wrap:break-word;line-height:1.1;background:#000 !important;margin-top:-0.1em"><a href="canary.txt" target="_blank">'.htmlspecialchars_decode($config[3]).'</a><br>';

echo '<form action="?a=a" method="post"><button name="n" value="n" class="y" style="color:#f00;background:#400">Stop chat for 2m</button> | "/t" to help summon @Aera23... o'.(file_exists('beep.txt')?'n (not between 13 and 22 utc)':'ff (for now)').'</form><br>';

if(!empty($_POST['n'])&&!empty($_SESSION['safe'])&&($_SESSION['time']??0)+180<time()){file_put_contents('es.txt',$_SESSION['safe'].'|',8);
echo '<mark>Activated partial stop.</mark><br>';$_SESSION['time']=time();}

if(@filemtime('es.txt')+120>time()){$b=10;echo'<mark>System has stopped.<br></mark>';}

if(isset($_COOKIE['9u9dyi'])){$v='*';}else{$v='';}
if(isset($_COOKIE['name'])&&empty($_GET['q'])){
$log=strtr($safe,chr(0).":?/\\*|<> \"'","___________").'.visit';
$output='|<span style="color:'.htmlspecialchars($_COOKIE['col']??'#ffffff').'">'.date("m-jS H:i:</\s\p\a\\n>s").$v;
file_put_contents($log,$output,FILE_APPEND) or pint($m,__LINE__);
#Cache score
if(is_dir('/home/peplive')){
if(!file_exists(''.$log.'.cache')){$score=substr_count(file_get_contents($log),'|');}
else{$score=(int)explode('|',file_get_contents(''.$log.'.cache'))[0]+1;}
file_put_contents(''.$log.'.cache',$score.$output) or pint($m,__LINE__);}}
$i=$time;$check = explode(',',$_COOKIE['ign']??'/x ');$chkt=explode(',',$ignore??'kill ya');

while($i>=max(0,$time-$b)){$ok=1;
#Ensure the blacklist doesn't apply to self, then apply it
foreach($chkt as $ign){if(!empty($ign)&&isset($file[$i])&&strpos($file[$i],$ign)!==false&&stripos($file[$i],$_POST['crc'].'-')===false){$ok=-1;}}
foreach($check as $ign){if(!empty($ign)&&isset($file[$i])&&strpos($file[$i],$ign)!==false){$ok=-1;}}
if($ok==-1){$b+=2;$i-=2;continue;}
#M/PM/CRC checks
if(isset($file[$i])&&strpos($file[$i],"/m ")!==false){
if(isset($_COOKIE['9u9dyi'])){echo str_replace('/m ','',preg_replace('|([0-9]{3}-)|i','<b><u>M</u></b>---$1',pt($file[$i],$i)));$i-=2;continue;}else{$b+=2;$i-=2;continue;}}
if(!preg_match("/\/pm ([0-9]{3})([0-9]{3})-\^!/i",strtolower($file[$i]??' '),$matches)){
if(strlen($file[$i]??' ')>3){echo pt($file[$i],$i);}else{/*echo pt($file[$i-1],$i-1);*/}}
else{if($matches[1]==$_POST['crc']||$matches[2]==$_POST['crc']){echo str_replace($_POST['crc'],'<b>'.htmlspecialchars($_POST['crc']).'</b>',str_replace($matches[2].'-',$matches[2].'>'.$matches[1].'|',explode("^!",pt($file[$i],$i,1))[1]));}else{$b+=2;}}
$i-=2;}}
#echo'<!--span class="w">Load: </span><a href="28.php?a=a&m='.min($b,64).'&refresh='.($sec*3).'">More</a> | <a href="28.php?a=a&m='.round($b/4).'&refresh='.max($sec/3,4).'">Less</a-->';
?></pre></html>
