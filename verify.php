<?php require 'config.php';require 'layout.php';
$s=$pdo->prepare("SELECT c.num,c.type,c.date_courrier,c.status,s.name_$DB service FROM courriers c LEFT JOIN services s ON s.id=c.service_id WHERE c.token=?");$s->execute([$_GET['t']??'']);$c=$s->fetch();
head(t('authentic'));?><div class="max-w-md mx-auto mt-16 card p-6 text-center"><img src="assets/logo.png" alt="ANLCA" class="fiche-logo">
<?php if($c):?><div class="text-5xl">✅</div><h1 class="text-xl font-bold my-2"><?=t('authentic')?></h1>
<p><?=e($c['num'])?> — <?=t($c['type'])?> — <?=e($c['date_courrier'])?></p><p><?=e($c['service'])?></p><p class="font-semibold mt-2"><?=t($c['status'])?></p>
<?php else:?><div class="text-5xl">❌</div><h1 class="text-xl font-bold"><?=t('notfound')?></h1><?php endif;?></div><?php foot();
