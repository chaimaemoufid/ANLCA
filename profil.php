<?php require 'config.php';require 'layout.php';need();$m=me();$msg='';$err='';
$s=$pdo->prepare('SELECT u.*,s.name_'.$DB.' service FROM users u LEFT JOIN services s ON s.id=u.service_id WHERE u.id=?');$s->execute([$m['id']]);$u=$s->fetch();
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();
 if(($_POST['a']??'')==='name'){$n=trim($_POST['name']??'');if($n!==''){$pdo->prepare('UPDATE users SET name=? WHERE id=?')->execute([mb_substr($n,0,120),$m['id']]);$_SESSION['user']['name']=mb_substr($n,0,120);audit('profile_edit');header('Location: profil.php?ok=prof_ok');exit;}}
 if(($_POST['a']??'')==='pw'){
  if(!password_verify($_POST['cur']??'',$u['password']))$err=t('pw_bad');
  elseif(strlen($_POST['new']??'')<8)$err=t('pw_short');
  elseif(($_POST['new']??'')!==($_POST['conf']??''))$err=t('pw_diff');
  else{$pdo->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($_POST['new'],PASSWORD_DEFAULT),$m['id']]);audit('password_change');header('Location: profil.php?ok=pw_ok');exit;}}}
if($_SERVER['REQUEST_METHOD']==='POST'&&priv()&&in_array($_POST['a']??'',['deleg_add','deleg_del'])){
 if($_POST['a']==='deleg_del'){$pdo->prepare('DELETE FROM delegations WHERE id=? AND from_user_id=?')->execute([(int)$_POST['did'],$m['id']]);audit('deleg_del');header('Location: profil.php');exit;}
 $to=(int)($_POST['to']??0);$d1=$_POST['d1']??'';$d2=$_POST['d2']??'';$q=$pdo->prepare("SELECT 1 FROM users WHERE id=? AND active=1 AND role IN('chef','super_admin') AND id<>?");$q->execute([$to,$m['id']]);
 if($q->fetch()&&strtotime($d1)&&strtotime($d2)&&$d2>=$d1){$pdo->prepare('INSERT INTO delegations(from_user_id,to_user_id,start_date,end_date) VALUES(?,?,?,?)')->execute([$m['id'],$to,$d1,$d2]);audit('deleg_add',"#$to $d1>$d2");header('Location: profil.php?ok=deleg_ok');exit;}
 $err=t('deleg_bad');}
if(isset($_GET['ok'])&&in_array($_GET['ok'],['prof_ok','pw_ok','deleg_ok']))$msg=t($_GET['ok']);
$dl=[];$sub=[];if(priv()){$q=$pdo->prepare('SELECT d.*,u.name tname FROM delegations d JOIN users u ON u.id=d.to_user_id WHERE d.from_user_id=? AND d.end_date>=CURDATE() ORDER BY d.start_date');$q->execute([$m['id']]);$dl=$q->fetchAll();
 $q=$pdo->prepare('SELECT d.*,u.name fname FROM delegations d JOIN users u ON u.id=d.from_user_id WHERE d.to_user_id=? AND d.end_date>=CURDATE() ORDER BY d.start_date');$q->execute([$m['id']]);$sub=$q->fetchAll();
 $cands=$pdo->prepare("SELECT id,name FROM users WHERE active=1 AND role IN('chef','super_admin') AND id<>? ORDER BY name");$cands->execute([$m['id']]);$cands=$cands->fetchAll();}
head(t('profile'));?>
<div class="prof-grid">
<section class="card prof-card prof-id"><span class="avatar big"><?=e(mb_strtoupper(mb_substr($u['name'],0,1)))?></span>
<h1><?=e($u['name'])?></h1><p class="prof-mail"><?=e($u['email'])?></p>
<div class="prof-tags"><span class="pill urgent"><?=t($u['role']==='agent'?'r_agent':$u['role'])?></span><?php if($u['service'])echo '<span class="pill">'.e($u['service']).'</span>';?></div></section>
<div class="prof-forms">
<?php if($msg)echo '<p class="ok-box" role="status">'.e($msg).'</p>';if($err)echo '<p class="lc-err" role="alert">'.e($err).'</p>';?>
<form method="post" class="card prof-card"><h2><?=icon('M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21a8 8 0 0116 0')?> <?=t('info')?></h2><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="a" value="name">
<label class="fld"><span><?=t('name')?></span><input class="inp" name="name" value="<?=e($u['name'])?>" maxlength="120" required></label>
<label class="fld"><span><?=t('email')?></span><input class="inp" value="<?=e($u['email'])?>" disabled></label><button class="btn"><?=t('save')?></button></form>
<form method="post" class="card prof-card"><h2><?=icon('M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4')?> <?=t('security')?></h2><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="a" value="pw">
<label class="fld"><span><?=t('cur_pw')?></span><input class="inp" type="password" name="cur" required autocomplete="current-password"></label>
<label class="fld"><span><?=t('new_pw')?></span><input class="inp" type="password" name="new" minlength="8" required autocomplete="new-password"></label>
<label class="fld"><span><?=t('conf_pw')?></span><input class="inp" type="password" name="conf" minlength="8" required autocomplete="new-password"></label><button class="btn"><?=t('save')?></button></form>
<?php if(priv()):?><section class="card prof-card"><h2><?=icon('M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4')?> <?=t('deleg')?></h2><p class="text-sm opacity-70 mb-3"><?=t('deleg_hint')?></p>
<?php foreach($dl as $d)echo '<form method="post" class="deleg-row"><input type="hidden" name="csrf" value="'.csrf().'"><input type="hidden" name="a" value="deleg_del"><input type="hidden" name="did" value="'.(int)$d['id'].'"><span><b>'.e($d['tname']).'</b> · '.e($d['start_date']).' → '.e($d['end_date']).($d['start_date']<=date('Y-m-d')?' <span class="pill act">'.t('deleg_banner').'</span>':'').'</span><button class="btn2" title="'.t('deleg_del').'">🗑️</button></form>';
if(!$dl)echo '<p class="text-sm opacity-60 mb-2">'.t('deleg_none').'</p>';
foreach($sub as $d)echo '<p class="deleg-sub">↪ '.t('deleg_to_you').' <b>'.e($d['fname']).'</b> · '.e($d['start_date']).' → '.e($d['end_date']).'</p>';?>
<form method="post" class="deleg-form"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="a" value="deleg_add">
<label class="fld"><span><?=t('deleg_to')?></span><select class="inp" name="to" required><?php foreach($cands as $c)echo '<option value="'.$c['id'].'">'.e($c['name']).'</option>';?></select></label>
<div class="grid grid-cols-2 gap-3"><label class="fld"><span><?=t('from')?></span><input class="inp" type="date" name="d1" value="<?=date('Y-m-d')?>" required></label><label class="fld"><span><?=t('to')?></span><input class="inp" type="date" name="d2" value="<?=date('Y-m-d',strtotime('+7 days'))?>" required></label></div>
<button class="btn"><?=t('deleg_add')?></button></form></section><?php endif;?>
</div></div><?php foot();
