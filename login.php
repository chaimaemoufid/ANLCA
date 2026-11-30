<?php require 'config.php';require 'layout.php';$err='';
if(me()){header('Location: stats.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();
 if(($_SESSION['try']??0)>=5&&time()-($_SESSION['try_t']??0)<300){$err='Trop de tentatives. Réessayez dans '.max(1,ceil((300-(time()-($_SESSION['try_t']??0)))/60)).' min.';}else{
 $s=$pdo->prepare('SELECT * FROM users WHERE email=? AND active=1');$s->execute([trim($_POST['email'])]);$u=$s->fetch();
 if($u&&password_verify($_POST['password'],$u['password'])){session_regenerate_id(true);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role'],'service_id'=>$u['service_id']];$_SESSION['try']=0;audit('login');header('Location: stats.php');exit;}
 $_SESSION['try']=($_SESSION['try']??0)+1;$_SESSION['try_t']=time();$err=t('bad_login');}}
head(t('login'));?>
<div class="auth">
<section class="hero"><div class="letters" id="letters"><?=letters(30,11)?></div>
<div class="hero-copy">
  <img class="hero-logo" src="assets/logo-white.png" alt="ANLCA — Agence Nationale de Lutte Contre l'Analphabétisme">
  <h1 class="sr-only">ANLCA</h1>
  <span class="hero-rule"></span>
  <p class="lead"><?=e($L['fr']['hero'])?></p>
</div></section>
<section class="panel"><form method="post" class="login-card" autocomplete="on">
<div class="lc-head"><img src="assets/favicon.png" alt="" class="lc-ico"><div><h2><?=t('login')?></h2><p class="lc-sub"><?=t('secure')?></p></div></div>
<?php if($err)echo '<p class="lc-err" role="alert">'.e($err).'</p>';?>
<input type="hidden" name="csrf" value="<?=csrf()?>">
<label class="fld"><span><?=t('email')?></span><input class="inp" type="email" name="email" placeholder="nom@anlca.ma" required autofocus autocomplete="username"></label>
<label class="fld"><span><?=t('password')?></span><span class="pw"><input class="inp" type="password" name="password" id="pw" placeholder="••••••••" required autocomplete="current-password"><button type="button" class="pw-t" id="pwt" aria-label="<?=t('show')?>"><?=icon('M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12zm10 3a3 3 0 100-6 3 3 0 000 6z')?></button></span></label>
<button class="btn w-full justify-center lc-btn"><?=t('login')?></button>
<div class="lc-lang"><?php foreach(['fr'=>'Français','ar'=>'العربية','tz'=>'ⵜⴰⵎⴰⵣⵉⵖⵜ'] as $c=>$n)echo '<a href="?lang='.$c.'" class="'.($LANG===$c?'on':'').'" lang="'.($c==='tz'?'zgh':$c).'">'.e($n).'</a>';?></div></form></section></div>
<script>const h=document.querySelector('.hero'),L=document.getElementById('letters');
h.addEventListener('mousemove',e=>{const r=h.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;L.style.transform='rotateY('+x*16+'deg) rotateX('+(-y*12)+'deg)';});
h.addEventListener('mouseleave',()=>{L.style.transform='';});
document.getElementById('pwt').onclick=()=>{const p=document.getElementById('pw');p.type=p.type==='password'?'text':'password';};</script><?php foot();
