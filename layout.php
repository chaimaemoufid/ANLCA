<?php
/* Lettres 3D (arabe, tifinagh, latin) qui tombent du haut de l'écran */
function letters($n=14,$seed=3,$max=96,$min=34){
 $S=[['ar',['ا','ب','ت','ج','د','ر','س','ع','ل','م','ن','ي','ح','ك','و','ه','ق','ف','ص','ط','ز','ش']],
     ['tf',['ⴰ','ⴱ','ⴳ','ⴷ','ⴹ','ⴻ','ⴼ','ⴽ','ⵀ','ⵄ','ⵅ','ⵇ','ⵉ','ⵊ','ⵍ','ⵎ','ⵏ','ⵓ','ⵔ','ⵖ','ⵙ','ⵛ','ⵜ','ⵡ','ⵢ','ⵣ']],
     ['la',['A','N','L','C','B','D','E','R','S','M','T','é','ç']]];
 mt_srand($seed);$h='';
 for($i=0;$i<$n;$i++){[$k,$set]=$S[$i%3];$c=$set[mt_rand(0,count($set)-1)];
  $z=mt_rand(-160,120);$dp=($z+160)/280;$a=round(.30+.60*$dp,2);$d=mt_rand(110,220)/10;
  $h.='<span class="ch '.$k.'" data-c="'.$c.'" style="--x:'.mt_rand(1,96).'%;--s:'.round($min+($max-$min)*(.35+.65*$dp)).'px;--z:'.$z.'px;--a:'.$a
   .';--d:'.$d.'s;--dl:-'.round(mt_rand(0,(int)($d*10))/10,1).'s;--rx:'.mt_rand(-35,35).'deg;--ry:'.(mt_rand(0,1)?360:-360).'deg;--sw:'.mt_rand(-70,70).'px;--y0:'.mt_rand(0,85).'%" aria-hidden="true">'.$c.'</span>';}
 return $h;}
function icon($d,$cls='ic'){return '<svg class="'.$cls.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.$d.'"/></svg>';}
function head($title,$wide=false){global $LANG;$dir=$LANG==='ar'?'rtl':'ltr';$m=me();$LN=['fr'=>'Français','ar'=>'العربية','tz'=>'ⵜⴰⵎⴰⵣⵉⵖⵜ'];?>
<!DOCTYPE html><html lang="<?=$LANG==='tz'?'zgh':e($LANG)?>" dir="<?=$dir?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#064e3b"><title><?=e($title)?> · ANLCA</title><link rel="icon" type="image/png" href="assets/favicon.png">
<script>document.addEventListener("click",function(e){document.querySelectorAll("details.menu[open]").forEach(function(d){if(!d.contains(e.target))d.removeAttribute("open")})});if(localStorage.theme==='dark')document.documentElement.classList.add('dark');</script>
<script src="https://cdn.tailwindcss.com"></script><script>tailwind.config={darkMode:'class'}</script>
<link rel="stylesheet" href="assets/style.css?v=<?=filemtime(__DIR__."/assets/style.css")?>">
</head><body class="min-h-screen">
<?php $nb=0;if($m){try{global $pdo;[$w,$p]=scope();$q=$pdo->prepare("SELECT COUNT(*) FROM courriers c WHERE $w AND c.status<>'traite' AND c.due_date IS NOT NULL AND c.due_date<CURDATE()");$q->execute($p);$nb+=(int)$q->fetchColumn();$in=implode(',',my_ids());$nb+=(int)$pdo->query("SELECT COUNT(*) FROM reviews WHERE reviewer_id IN ($in) AND decision IS NULL")->fetchColumn();$q=$pdo->prepare('SELECT COUNT(*) FROM mentions WHERE user_id=? AND seen=0');$q->execute([$m['id']]);$nb+=(int)$q->fetchColumn();}catch(Throwable $e){}}?>
<?php if($m):?><nav class="topbar print:hidden"><a class="brand" href="stats.php"><img src="assets/logo-white.png" alt="ANLCA"><span class="brand-t"><small><?=t('app')?></small></span></a>
<?php $pg=basename($_SERVER['SCRIPT_NAME']);$lk=[['stats.php','dashboard'],['courriers.php','courriers'],['archive.php','archive']];if(priv())$lk[]=['registre.php','registre'];
foreach($lk as [$h,$l])echo '<a href="'.$h.'" class="nv '.($pg===$h?'on':'').'">'.t($l).'</a>';
$ad=[];if(priv()){$ad[]=['correspondants.php','correspondents'];$ad[]=['rappels.php','reminders'];}if($m['role']==='super_admin'){$ad[]=['services.php','services'];$ad[]=['users.php','users'];$ad[]=['journal.php','journal'];}
if($ad){$on=in_array($pg,array_column($ad,0));echo '<details class="menu"><summary class="nv '.($on?'on':'').'">'.t('admin').' ▾</summary><div class="menu-p">';foreach($ad as [$h,$l])echo '<a href="'.$h.'" class="'.($pg===$h?'on':'').'">'.t($l).'</a>';echo '</div></details>';}?>
<span class="flex-1"></span><details class="menu"><summary class="nv" title="Language"><?=icon('M3 5h12M9 3v2m1.05 10.05C8.6 13.4 7 10.6 6.5 8m3.6 0c.4 2.4 2.2 4.6 4.9 5.9M12 21l5-11 5 11m-1.5-3.5h-7','ic')?> <span><?=e($LN[$LANG])?></span></summary><div class="menu-p menu-r"><?php foreach($LN as $c=>$n)echo '<a href="?lang='.$c.'" class="'.($c===$LANG?'on':'').'" lang="'.($c==='tz'?'zgh':$c).'">'.e($n).'</a>';?></div></details>
<button class="nv" type="button" title="Dark / Light" aria-label="Dark / Light" onclick="document.documentElement.classList.toggle('dark');localStorage.theme=document.documentElement.classList.contains('dark')?'dark':'light'"><?=icon('M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z','ic')?></button>
<a class="nv bell" href="stats.php#prio" title="<?=t('notif')?>"><?=icon('M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0')?><?php if($nb)echo '<b class="badge">'.($nb>99?'99+':$nb).'</b>';?></a>
<a class="user" href="profil.php" title="<?=t('profile')?>"><span class="avatar"><?=e(mb_strtoupper(mb_substr($m['name'],0,1)))?></span><span class="uname"><?=e($m['name'])?></span></a>
<a class="nv" href="logout.php" title="<?=t('logout')?>"><?=icon('M15 12H3m0 0l4-4m-4 4l4 4M9 5V4a2 2 0 012-2h8a2 2 0 012 2v16a2 2 0 01-2 2h-8a2 2 0 01-2-2v-1','ic')?> <span><?=t('logout')?></span></a></nav><?php endif;?>
<main class="<?=$wide?'':'p-4 max-w-7xl mx-auto'?>"><?php }
function foot(){?></main>
<footer class="foot print:hidden"><img src="assets/logo.png" alt="ANLCA"><span>© <?=date('Y')?> ANLCA · Agence Nationale de Lutte Contre l'Analphabétisme · الوكالة الوطنية لمحاربة الأمية</span></footer>
<div id="toasts" aria-live="polite"></div>
<script>window.toast=function(msg,type){var b=document.getElementById('toasts'),d=document.createElement('div');d.className='toast '+(type||'ok');d.textContent=msg;b.appendChild(d);setTimeout(function(){d.classList.add('out');setTimeout(function(){d.remove()},350)},3200)};</script>
</body></html><?php }
function fail($code){global $LANG;http_response_code($code);head((string)$code);$k='e'.$code;?>
<div class="errbox"><div class="errcode"><?=$code?></div><h1><?=t($k)?></h1><p><?=t($k.'_d')?></p><a class="btn" href="<?=me()?'stats.php':'login.php'?>"><?=t('home')?></a></div><?php foot();exit;}
