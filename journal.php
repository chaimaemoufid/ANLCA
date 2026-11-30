<?php require 'config.php';require 'layout.php';need(['super_admin']);
$per=40;$pg=max(1,(int)($_GET['p']??1));$w=['1=1'];$p=[];
if(!empty($_GET['u'])){$w[]='a.user_id=?';$p[]=(int)$_GET['u'];}
if(!empty($_GET['act'])){$w[]='a.action=?';$p[]=$_GET['act'];}
$W=implode(' AND ',$w);$c=$pdo->prepare("SELECT COUNT(*) FROM audit_log a WHERE $W");$c->execute($p);$tot=(int)$c->fetchColumn();$pages=max(1,(int)ceil($tot/$per));$pg=min($pg,$pages);
$s=$pdo->prepare("SELECT a.*,u.name uname FROM audit_log a LEFT JOIN users u ON u.id=a.user_id WHERE $W ORDER BY a.id DESC LIMIT $per OFFSET ".(($pg-1)*$per));$s->execute($p);$rows=$s->fetchAll();
$us=$pdo->query('SELECT id,name FROM users ORDER BY name')->fetchAll();$ac=$pdo->query('SELECT DISTINCT action FROM audit_log ORDER BY action')->fetchAll(PDO::FETCH_COLUMN);
$qs=fn($n)=>'?'.http_build_query(array_filter(['u'=>$_GET['u']??'','act'=>$_GET['act']??'','p'=>$n]));
head(t('journal'));?>
<div class="flex flex-wrap items-end gap-2 mb-4"><h1 class="font-bold text-lg flex-1"><?=icon('M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4')?> <?=t('journal')?> <small class="opacity-60">(<?=$tot?>)</small></h1>
<form method="get" class="flex flex-wrap gap-2"><select class="inp !w-auto" name="u" onchange="this.form.submit()"><option value=""><?=t('user')?></option><?php foreach($us as $x)echo '<option value="'.$x['id'].'"'.(($_GET['u']??'')==$x['id']?' selected':'').'>'.e($x['name']).'</option>';?></select>
<select class="inp !w-auto" name="act" onchange="this.form.submit()"><option value=""><?=t('action')?></option><?php foreach($ac as $x)echo '<option'.(($_GET['act']??'')===$x?' selected':'').'>'.e($x).'</option>';?></select></form></div>
<div class="card overflow-x-auto"><table class="w-full text-sm"><thead class="thead-g"><tr><?php foreach(['date','user','action','detail','IP'] as $h)echo '<th class="th">'.e(t($h)).'</th>';?></tr></thead><tbody>
<?php foreach($rows as $r)echo '<tr class="border-t"><td class="td whitespace-nowrap">'.e($r['created_at']).'</td><td class="td">'.e($r['uname']??'—').'</td><td class="td"><span class="pill act">'.e($r['action']).'</span></td><td class="td">'.e($r['detail']).'</td><td class="td opacity-70">'.e($r['ip']).'</td></tr>';
if(!$rows)echo '<tr><td colspan="5" class="empty">'.t('no_result').'</td></tr>';?></tbody></table></div>
<div class="pager"><?php if($pg>1)echo '<a class="btn2" href="'.$qs($pg-1).'">← '.t('prev').'</a>';?><span><?=$pg?> / <?=$pages?></span><?php if($pg<$pages)echo '<a class="btn2" href="'.$qs($pg+1).'">'.t('next').' →</a>';?></div><?php foot();
