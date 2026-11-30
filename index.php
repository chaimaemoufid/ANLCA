<?php require 'config.php';require 'layout.php';if(me()){header('Location: stats.php');exit;}
$C=['fr'=>['t'=>'Gestion des courriers','sub'=>'Une plateforme numérique pour enregistrer, suivre, valider et archiver chaque courrier arrivé et départ de l\'Agence — zéro papier.','cta'=>'Accéder à la plateforme','more'=>'Découvrir les services',
 'sv'=>'Nos services','svs'=>'Tout ce qu\'il faut pour maîtriser le flux des correspondances.','how'=>'Comment ça marche','ver'=>'Vérifier l\'authenticité d\'un courrier','verd'=>'Saisissez le code figurant sur la fiche officielle (ou scannez son QR Code).','verp'=>'Code de vérification','verb'=>'Vérifier',
 'f'=>[['Courriers arrivés et départs','Enregistrement numéroté automatiquement, avec priorité, mode de réception, référence de l\'expéditeur et pièces jointes (PDF, Word, Excel, images).','M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z'],
  ['Suivi et validation','Statuts En attente, Transmis, En cours, Traité, échéances, alertes de retard et circuit de validation par le responsable.','M5 13l4 4L19 7'],
  ['Archive numérique','Dossiers Arrivé / Départ classés par année, avec recherche instantanée par date, numéro ou mot-clé.','M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z'],
  ['Fiche officielle et QR Code','Accusé de réception imprimable en PDF, avec QR Code permettant de contrôler l\'authenticité du courrier.','M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h2v2h-2v-2zm4 0h2v6h-2v-6zm-4 4h2v2h-2v-2z'],
  ['Tableau de bord et statistiques','Indicateurs clés, volumes mensuels, répartition par statut et par service, temps moyen de traitement.','M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
  ['Sécurité et traçabilité','Rôles (Super Admin, Chef de service, Agent), journal d\'audit, protection CSRF et déconnexion automatique.','M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4']],
 's'=>['Enregistrer','Transmettre','Valider','Archiver'],'sd'=>['Le courrier est saisi et numéroté.','Il est affecté au service et à l\'agent concernés.','Le responsable examine et valide la réponse.','Le dossier est classé et retrouvable en un instant.'],
 'ct'=>'Agence Nationale de Lutte Contre l\'Analphabétisme'],
 'ar'=>['t'=>'تدبير المراسلات','sub'=>'منصة رقمية لتسجيل ومتابعة والمصادقة وأرشفة كل مراسلة واردة وصادرة للوكالة — بدون ورق.','cta'=>'الولوج إلى المنصة','more'=>'اكتشف الخدمات',
 'sv'=>'خدماتنا','svs'=>'كل ما يلزم للتحكم في تدفق المراسلات.','how'=>'كيف يشتغل النظام','ver'=>'التحقق من صحة مراسلة','verd'=>'أدخل الرمز الموجود في البطاقة الرسمية (أو امسح رمز QR الخاص بها).','verp'=>'رمز التحقق','verb'=>'تحقق',
 'f'=>[['المراسلات الواردة والصادرة','تسجيل بترقيم تلقائي، مع الأولوية وطريقة الاستلام ومرجع المرسل والمرفقات (PDF وWord وExcel وصور).','M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z'],
  ['التتبع والمصادقة','حالات: قيد الانتظار، تمت الإحالة، قيد المعالجة، تمت المعالجة، مع الآجال وتنبيهات التأخر ومسار مصادقة المسؤول.','M5 13l4 4L19 7'],
  ['أرشيف رقمي','ملفات وارد / صادر مصنفة حسب السنة، مع بحث فوري بالتاريخ أو الرقم أو الكلمة.','M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z'],
  ['بطاقة رسمية ورمز QR','وصل استلام قابل للطباعة بصيغة PDF، مع رمز QR للتحقق من أصالة المراسلة.','M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h2v2h-2v-2zm4 0h2v6h-2v-6zm-4 4h2v2h-2v-2z'],
  ['لوحة القيادة والإحصائيات','مؤشرات رئيسية، الحجم الشهري، التوزيع حسب الحالة والمصلحة، ومتوسط مدة المعالجة.','M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
  ['الأمان والتتبع','أدوار (مدير عام، رئيس مصلحة، موظف)، سجل العمليات، حماية CSRF وتسجيل خروج تلقائي.','M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4']],
 's'=>['تسجيل','إحالة','مصادقة','أرشفة'],'sd'=>['تُسجَّل المراسلة وتُرقَّم.','تُحال إلى المصلحة والموظف المعنيين.','يفحص المسؤول الجواب ويصادق عليه.','يُصنَّف الملف ويمكن إيجاده في لحظات.'],
 'ct'=>'الوكالة الوطنية لمحاربة الأمية']];
$c=$C[$LANG]??$C['fr'];$LN=['fr'=>'Français','ar'=>'العربية','tz'=>'ⵜⴰⵎⴰⵣⵉⵖⵜ'];
if(isset($_GET['code'])){$cd=preg_replace('/[^a-f0-9]/i','',(string)$_GET['code']);header('Location: verify.php?t='.$cd);exit;}
head('ANLCA',true);?>
<header class="lp-nav"><a href="index.php"><img src="assets/logo.png" alt="ANLCA"></a><span class="flex-1"></span>
<a class="lp-link" href="#services"><?=e($c['sv'])?></a><a class="lp-link" href="#verifier"><?=e($c['verb'])?></a>
<?php foreach($LN as $lc=>$ln)echo '<a class="lp-lang '.($lc===$LANG?'on':'').'" href="?lang='.$lc.'" lang="'.($lc==='tz'?'zgh':$lc).'">'.e($ln).'</a>';?><a class="btn" href="login.php"><?=e($c['cta'])?></a></header>
<section class="lp-hero"><div class="letters"><?=letters(34,21)?></div>
<div class="lp-hero-in"><img class="lp-logo" src="assets/logo-white.png" alt="ANLCA"><h1><?=e($c['t'])?></h1><p><?=e($c['sub'])?></p>
<div class="lp-cta"><a class="btn lp-btn" href="login.php"><?=e($c['cta'])?></a><a class="btn2 ghost" href="#services"><?=e($c['more'])?></a></div></div></section>
<section class="lp-sec" id="services"><h2><?=e($c['sv'])?></h2><p class="lp-sub"><?=e($c['svs'])?></p>
<div class="feat"><?php foreach($c['f'] as [$ti,$de,$ic])echo '<article class="card feat-c"><span class="feat-i">'.icon($ic).'</span><h3>'.e($ti).'</h3><p>'.e($de).'</p></article>';?></div></section>
<section class="lp-sec lp-alt"><h2><?=e($c['how'])?></h2>
<ol class="steps"><?php foreach($c['s'] as $i=>$st)echo '<li><b>'.($i+1).'</b><h3>'.e($st).'</h3><p>'.e($c['sd'][$i]).'</p></li>';?></ol></section>
<section class="lp-sec" id="verifier"><div class="card ver-box"><h2><?=e($c['ver'])?></h2><p class="lp-sub"><?=e($c['verd'])?></p>
<form method="get" class="ver-f"><input class="inp" name="code" placeholder="<?=e($c['verp'])?>" required pattern="[A-Fa-f0-9]{8,64}" autocomplete="off"><button class="btn"><?=e($c['verb'])?></button></form></div></section>
<?php foot();
