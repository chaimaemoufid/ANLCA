<?php require 'config.php';require 'layout.php';need();
$s=$pdo->prepare("SELECT c.*,s.name_$DB service,u.name agent FROM courriers c LEFT JOIN services s ON s.id=c.service_id LEFT JOIN users u ON u.id=c.agent_id WHERE c.id=?");$s->execute([(int)$_GET['id']]);$c=$s->fetch();
if(!$c||!can($c)){fail(404);}
head($c['num']);$url=BASE_URL.'/verify.php?t='.$c['token'];?>
<div class="max-w-2xl mx-auto bg-white text-slate-900 border rounded-xl p-8 print:border-0 fiche-sheet">
<img src="assets/logo.png" alt="ANLCA" class="fiche-logo"><h1 class="text-xl font-bold text-center mb-6"><?=t('fiche')?></h1>
<table class="w-full text-sm"><?php foreach([['num',$c['num']],['type',t($c['type'])],['date',$c['date_courrier']],['party',$c['party']],['subject',$c['subject']],['service',$c['service']],['agent',$c['agent']],['status',t($c['status'])],['archive',$c['archive_location']],['priority',t($c['priority'])],['channel',$c['channel']?t($c['channel']==='email'?'ch_email':$c['channel']):''],['ref_ext',$c['ref_ext']],['pages',$c['pages']],['confidential',$c['confidential']?'🔒':''],['notes',$c['notes']]] as [$l,$v])
echo '<tr class="border-b"><td class="py-2 font-semibold w-48">'.t($l).'</td><td>'.e($v).'</td></tr>';?></table>
<div class="mt-6 flex justify-between items-end"><div id="qr"></div><small class="text-slate-500 max-w-xs break-all"><?=e($url)?></small></div></div>
<div class="text-center mt-4 print:hidden flex gap-2 justify-center flex-wrap"><button class="btn" onclick="print()"><?=t('print')?></button><a class="btn2" target="_blank" href="etiquette.php?id=<?=(int)$c['id']?>"><?=t('label')?></a><a class="btn2" href="dossier.php?id=<?=(int)$c['id']?>"><?=t('follow')?></a></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>new QRCode(document.getElementById('qr'),{text:<?=json_encode($url)?>,width:120,height:120});</script><?php foot();
