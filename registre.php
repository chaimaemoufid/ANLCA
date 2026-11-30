<?php require 'config.php';require 'layout.php';need(['super_admin','chef']);$m=me();
$type=in_array($_GET['type']??'',['arrive','depart'])?$_GET['type']:'arrive';$yr=(int)($_GET['year']??date('Y'));if($yr<2000||$yr>2100)$yr=(int)date('Y');
[$w,$p]=scope();$sq=$pdo->prepare("SELECT c.*,s.name_$DB service FROM courriers c LEFT JOIN services s ON s.id=c.service_id WHERE $w AND c.type=? AND YEAR(c.date_courrier)=? ORDER BY CAST(SUBSTRING_INDEX(c.num,'-',-1) AS UNSIGNED),c.id");$sq->execute([...$p,$type,$yr]);$rows=$sq->fetchAll();
$ys=$pdo->prepare("SELECT DISTINCT YEAR(c.date_courrier) y FROM courriers c WHERE $w ORDER BY y DESC");$ys->execute($p);$years=$ys->fetchAll(PDO::FETCH_COLUMN);if(!in_array($yr,$years))array_unshift($years,$yr);
$ch=['poste'=>t('poste'),'email'=>t('ch_email'),'main'=>t('main'),'autre'=>t('other')];
$title=($type==='arrive'?'Registre des courriers arrivés':'Registre des courriers départ').' — '.$yr;$titleAr=($type==='arrive'?'سجل المراسلات الواردة':'سجل المراسلات الصادرة').' — '.$yr;
head(t('registre'));?>
<form method="get" class="flex flex-wrap items-end gap-3 mb-4 print:hidden"><div class="flex-1"><h1 class="font-bold text-lg"><?=t('registre')?></h1><p class="text-sm opacity-70"><?=t('reg_hint')?></p></div>
<select class="inp !w-auto" name="type"><option value="arrive"<?=$type==='arrive'?' selected':''?>><?=t('arrive')?></option><option value="depart"<?=$type==='depart'?' selected':''?>><?=t('depart')?></option></select>
<select class="inp !w-auto" name="year"><?php foreach($years as $y)echo '<option'.($y==$yr?' selected':'').'>'.$y.'</option>';?></select>
<button class="btn2"><?=t('reg_show')?></button><button type="button" class="btn" onclick="window.print()"><?=t('reg_print')?></button></form>
<style>@page{size:A4 landscape;margin:12mm 10mm 14mm;@bottom-center{content:counter(page) ' / ' counter(pages);font-size:9pt;color:#444}}@media print{main{padding:0!important;max-width:none!important}}</style>
<article class="reg">
<header class="reg-h"><img src="assets/logo.png" alt="ANLCA"><div class="reg-t"><h2><?=e($title)?></h2><h2 dir="rtl" lang="ar"><?=e($titleAr)?></h2><small>Agence Nationale de Lutte Contre l'Analphabétisme · <?=t('reg_official')?></small></div></header>
<table class="reg-tb"><thead><tr><th><?=t('reg_num')?></th><th><?=t('date')?></th><th><?=t($type==='arrive'?'party':'party')?></th><th><?=t('subject')?></th><th><?=t('service')?></th><th><?=t('ref_ext')?></th><th><?=t('channel')?></th><th><?=t('reg_obs')?></th></tr></thead><tbody>
<?php foreach($rows as $i=>$r)echo '<tr><td>'.e($r['num']).'</td><td>'.e($r['date_courrier']).'</td><td>'.e($r['party']).'</td><td>'.e($r['subject']).($r['confidential']?' 🔒':'').'</td><td>'.e($r['service']).'</td><td>'.e($r['ref_ext']).'</td><td>'.e($ch[$r['channel']]??'').'</td><td class="obs"></td></tr>';
if(!$rows)echo '<tr><td colspan="8" class="empty">'.t('no_result').'</td></tr>';?></tbody></table>
<footer class="reg-f"><p><?=t('reg_close')?> <b><?=count($rows)?></b> · <?=e(date('d/m/Y'))?></p><div class="reg-sign"><span><?=t('reg_made')?> ____________ , <?=e(date('d/m/Y'))?></span><span><?=t('reg_resp')?> :<br><br><br>________________________</span></div></footer></article>
<?php foot();
