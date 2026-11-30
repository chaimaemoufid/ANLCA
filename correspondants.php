<?php require 'config.php';require 'layout.php';need(['super_admin','chef']);
$kinds=['ministere','institution','wilaya','academie','commune','entreprise','autre'];
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$a=$_POST['a']??'';$i=(int)($_POST['id']??0);$k=in_array($_POST['kind']??'',$kinds)?$_POST['kind']:'autre';
 $fr=mb_substr(trim($_POST['name_fr']??''),0,200);$ar=mb_substr(trim($_POST['name_ar']??''),0,200)?:null;$city=mb_substr(trim($_POST['city']??''),0,80)?:null;
 if($a==='add'&&$fr!==''){$pdo->prepare('INSERT INTO correspondents(name_fr,name_ar,kind,city) VALUES(?,?,?,?)')->execute([$fr,$ar,$k,$city]);audit('dir_add',$fr);}
 if($a==='save'&&$fr!==''){$pdo->prepare('UPDATE correspondents SET name_fr=?,name_ar=?,kind=?,city=? WHERE id=?')->execute([$fr,$ar,$k,$city,$i]);audit('dir_edit',"#$i");}
 if($a==='del'){$pdo->prepare('DELETE FROM correspondents WHERE id=?')->execute([$i]);audit('dir_del',"#$i");}
 header('Location: correspondants.php?ok=1'.(!empty($_POST['q'])?'&q='.urlencode($_POST['q']):''));exit;}
$q=trim($_GET['q']??'');$s=$pdo->prepare('SELECT * FROM correspondents WHERE name_fr LIKE ? OR name_ar LIKE ? OR city LIKE ? ORDER BY kind,name_fr');$s->execute(["%$q%","%$q%","%$q%"]);$rows=$s->fetchAll();
function kopts($sel,$kinds){$h='';foreach($kinds as $k)$h.='<option value="'.$k.'"'.($sel===$k?' selected':'').'>'.e(t('k_'.$k)).'</option>';return $h;}
head(t('correspondents'));?>
<div class="flex flex-wrap items-end gap-3 mb-3"><div class="flex-1"><h1 class="font-bold text-lg"><?=icon('M17 20h5v-2a3 3 0 00-5.4-1.8M17 20H7m10 0v-2c0-.7-.1-1.4-.4-1.8M7 20H2v-2a3 3 0 015.4-1.8M7 20v-2c0-.7.1-1.4.4-1.8m0 0a5 5 0 019.2 0M15 7a3 3 0 11-6 0 3 3 0 016 0z')?> <?=t('dir_title')?> <small class="opacity-60">(<?=count($rows)?>)</small></h1><p class="text-sm opacity-70"><?=t('dir_hint')?></p></div>
<form method="get"><input class="inp !w-64" name="q" value="<?=e($q)?>" placeholder="<?=t('search')?>"></form></div>
<?php if(isset($_GET['ok']))echo '<p class="ok-box mb-3" role="status">'.t('dir_saved').'</p>';?>
<div class="card p-4 space-y-2 dir-list">
<?php foreach($rows as $r):?><form method="post" class="dir-row"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$r['id']?>"><input type="hidden" name="q" value="<?=e($q)?>">
<select class="inp" name="kind"><?=kopts($r['kind'],$kinds)?></select><input class="inp" name="name_fr" value="<?=e($r['name_fr'])?>" required><input class="inp" dir="rtl" name="name_ar" value="<?=e($r['name_ar'])?>"><input class="inp" name="city" value="<?=e($r['city'])?>" placeholder="<?=t('city')?>">
<button class="btn" name="a" value="save" title="<?=t('save')?>">✔</button><button class="btn2" name="a" value="del" onclick="return confirm('?')" title="<?=t('delete')?>">🗑️</button></form><?php endforeach;?>
<form method="post" class="dir-row dir-new"><input type="hidden" name="csrf" value="<?=csrf()?>"><select class="inp" name="kind"><?=kopts('ministere',$kinds)?></select><input class="inp" name="name_fr" placeholder="<?=t('name_fr')?>" required><input class="inp" dir="rtl" name="name_ar" placeholder="<?=t('name_ar')?>"><input class="inp" name="city" placeholder="<?=t('city')?>"><button class="btn" name="a" value="add">+ <?=t('add')?></button></form></div><?php foot();
