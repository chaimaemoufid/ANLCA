<?php require 'config.php';require 'layout.php';need(['super_admin']);
$roles=['super_admin','chef','agent'];
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$i=(int)($_POST['id']??0);$role=in_array($_POST['role'],$roles)?$_POST['role']:'agent';$sid=$_POST['service_id']!==''?$_POST['service_id']:null;
 if($_POST['a']==='add'&&strlen($_POST['password'])>=8){$pdo->prepare('INSERT INTO users(name,email,password,role,service_id) VALUES(?,?,?,?,?)')->execute([trim($_POST['name']),trim($_POST['email']),password_hash($_POST['password'],PASSWORD_DEFAULT),$role,$sid]);audit('user_add',$_POST['email']);}
 if($_POST['a']==='save'){$act=isset($_POST['active'])?1:0;if($i==me()['id']){$act=1;$role='super_admin';}
  $pdo->prepare('UPDATE users SET role=?,service_id=?,active=? WHERE id=?')->execute([$role,$sid,$act,$i]);
  if(strlen($_POST['password'])>=8)$pdo->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($_POST['password'],PASSWORD_DEFAULT),$i]);audit('user_edit',"#$i");}
 header('Location: users.php');exit;}
$sv=$pdo->query("SELECT id,name_$DB n FROM services")->fetchAll();$us=$pdo->query('SELECT * FROM users ORDER BY id')->fetchAll();
function so($sv,$sel){$h='<option value="">'.t('none').'</option>';foreach($sv as $s)$h.='<option value="'.$s['id'].'"'.($s['id']==$sel?' selected':'').'>'.e($s['n']).'</option>';return $h;}
function ro($roles,$sel){$h='';foreach($roles as $r)$h.='<option value="'.$r.'"'.($r==$sel?' selected':'').'>'.t($r==='agent'?'r_agent':$r).'</option>';return $h;}
head(t('users'));?>
<div class="card p-4 space-y-2">
<?php foreach($us as $u):?><form method="post" class="flex flex-wrap gap-2 items-center"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$u['id']?>">
<span class="w-56"><b><?=e($u['name'])?></b><br><small><?=e($u['email'])?></small></span>
<select class="inp !w-auto" name="role"><?=ro($roles,$u['role'])?></select><select class="inp !w-auto" name="service_id"><?=so($sv,$u['service_id'])?></select>
<label><input type="checkbox" name="active" <?=$u['active']?'checked':''?>> <?=t('active')?></label>
<input class="inp !w-56" type="password" name="password" placeholder="<?=t('newpass')?>" autocomplete="new-password"><button class="btn" name="a" value="save"><?=t('save')?></button></form><?php endforeach;?>
<form method="post" class="flex flex-wrap gap-2 pt-3 border-t"><input type="hidden" name="csrf" value="<?=csrf()?>">
<input class="inp !w-44" name="name" placeholder="<?=t('name')?>" required><input class="inp !w-52" type="email" name="email" placeholder="<?=t('email')?>" required>
<input class="inp !w-44" type="password" name="password" placeholder="<?=t('password')?> (8+)" minlength="8" required autocomplete="new-password">
<select class="inp !w-auto" name="role"><?=ro($roles,'agent')?></select><select class="inp !w-auto" name="service_id"><?=so($sv,null)?></select><button class="btn" name="a" value="add">+ <?=t('add')?></button></form></div><?php foot();
