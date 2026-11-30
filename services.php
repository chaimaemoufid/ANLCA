<?php require 'config.php';require 'layout.php';need(['super_admin']);
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$a=$_POST['a'];$i=(int)($_POST['id']??0);
 if($a==='add'){$pdo->prepare('INSERT INTO services(name_fr,name_ar) VALUES(?,?)')->execute([trim($_POST['name_fr']),trim($_POST['name_ar'])]);audit('service_add',$_POST['name_fr']);}
 if($a==='save'){$pdo->prepare('UPDATE services SET name_fr=?,name_ar=? WHERE id=?')->execute([trim($_POST['name_fr']),trim($_POST['name_ar']),$i]);audit('service_edit',"#$i");}
 if($a==='del'){$pdo->prepare('DELETE FROM services WHERE id=?')->execute([$i]);audit('service_del',"#$i");}
 header('Location: services.php');exit;}
head(t('services'));$r=$pdo->query('SELECT * FROM services')->fetchAll();?>
<div class="card p-4 max-w-2xl space-y-2">
<?php foreach($r as $s):?><form method="post" class="flex gap-2"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$s['id']?>">
<input class="inp" name="name_fr" value="<?=e($s['name_fr'])?>" required><input class="inp" dir="rtl" name="name_ar" value="<?=e($s['name_ar'])?>" required>
<button class="btn" name="a" value="save">✔</button><button class="btn2" name="a" value="del" onclick="return confirm('?')">🗑️</button></form><?php endforeach;?>
<form method="post" class="flex gap-2 pt-3 border-t"><input type="hidden" name="csrf" value="<?=csrf()?>"><input class="inp" name="name_fr" placeholder="<?=t('name_fr')?>" required><input class="inp" dir="rtl" name="name_ar" placeholder="<?=t('name_ar')?>" required><button class="btn" name="a" value="add">+</button></form></div><?php foot();
