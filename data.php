<!DOCTYPE html><html><meta name="viewport" content="width=device-width,initial-scale=1.0">
<style>body,p{font-family:corbel,arial;background:#dfd;margin-left:2%}th,tr,td{background:#fff;padding-left:1em; border:1px solid #930;border-collapse:collapse;width:30em}
th{background:#2e2}td:nth-child(2n){color:#000}
tr:nth-child(2n-1){background:#ddf}*(not:style){display:table}
table,tr,td{display:inline;margin-left:1em;width:20%}*:hover{background:#dfd}
</style>
<?php
date_default_timezone_set('Australia/Adelaide');
#File for latency conversion array
$str = file_get_contents(date('j')."l.txt");

$data="<center><h1>Server Speed Monitor</h1></center><br><body><p>How fast is the server? <a href='colour.php'>Check your speed</a> and come back.
The speed of the site is displayed below. <a href='timing.php".(empty($_GET['sort'])?'?sort=1':'')."'>Sort by ".(empty($_GET['sort'])?'speed':'time')."</a>. 241d after the previous update, numbers are neater.</p>";
echo'Date: '.date("m-d @ G").'h Adelaide time';$x=0;
foreach(explode('<br>',$str) as $r){$rr[$x]=$r;$x++;}
if(!empty($_GET['sort'])){sort($rr,SORT_NUMERIC);}
$late=0;$i=0;

#Prepares and displays data
foreach($rr as $bow){
  $row=explode(',',$bow);#81d23h44m

if((time()-intval($row[2]??0))<86400){
  $l = $row[0];
if($l<0){$l+=100000;}
#Comments on the latency, and sets the colour
if($l<90000){$q="Pain!";}
if($l<4500){$q="Tor";}
if($l<900){$q="Slooow";}
if($l<800){$q="Slow";}
if($l<700){$q="Ok-ish";}
if($l<600){$q="Ok";}
if($l<500){$q="Good";}
if($l<400){$q="Nice";}
if($l<300){$q="Great";}
if($l<200){$q="Fast!";}
if($l<100){$q="WOW";}
$col='hsl('.round((1000-$l)/5).',90%,70%)';

#Allow switching between modes of data
if(empty($_GET['r'])){$y=date("H:i:s",$row[2]);}
else{$y=$row[$_GET['r']%6];}

#Prep data display
if(!empty($row[0])){
$data.= "<table><tr><td style='background:$col'>$y</td><td>".number_format($row[0])."ms ($q)</td></tr></table>";
$i++;
#Averages latency
$late+=$l;}}}
if($i!=0){$r=round($late/$i);}else{$r = '?';}
#Page
echo "<title>$i</title><br>$r ms average speed, $i result(s)<br>".$data.'</blockquote>';
?>
</body></html>
