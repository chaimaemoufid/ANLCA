<?php require 'config.php';require 'layout.php';need();
$s=$pdo->prepare("SELECT c.*,s.name_$DB service FROM courriers c LEFT JOIN services s ON s.id=c.service_id WHERE c.id=?");$s->execute([(int)($_GET['id']??0)]);$c=$s->fetch();if(!$c||!can($c)){fail(404);}
$n=max(1,min(60,(int)($_GET['n']??1)));$url=BASE_URL.'/verify.php?t='.$c['token'];
head(t('label'));?>
<div class="lbl-bar print:hidden"><div><h1 class="font-bold text-lg"><?=t('label')?> — <?=e($c['num'])?></h1><p class="text-sm opacity-70"><?=t('lbl_hint')?></p></div>
<form method="get" class="flex items-end gap-2"><input type="hidden" name="id" value="<?=(int)$c['id']?>"><label class="text-sm"><?=t('lbl_copies')?><input class="inp !w-24" type="number" min="1" max="60" name="n" value="<?=$n?>"></label><button class="btn2">OK</button><button type="button" class="btn" onclick="window.print()"><?=t('lbl_print')?></button></form></div>
<style>@media print{@page{size:70mm 38mm;margin:0}main{padding:0!important;max-width:none!important}.lbl{width:70mm;height:38mm;page-break-after:always;border:0}.lbl-sheet{display:block}}</style>
<div class="lbl-sheet"><?php for($i=0;$i<$n;$i++):?><div class="lbl"><div class="lbl-qr"></div><div class="lbl-t"><img src="assets/logo.png" alt="ANLCA"><b class="lbl-n"><?=e($c['num'])?></b><span><?=t($c['type'])?> · <?=e($c['date_courrier'])?></span><?php if($c['service'])echo '<span class="lbl-s">'.e($c['service']).'</span>';?></div></div><?php endfor;?></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>document.querySelectorAll('.lbl-qr').forEach(e=>new QRCode(e,{text:<?=json_encode($url)?>,width:96,height:96,correctLevel:QRCode.CorrectLevel.M}));</script><?php foot();
