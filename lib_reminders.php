<?php
/* Rappels par email : courriers non traités dont l'échéance approche (J-N) ou est dépassée.
 * - "j2"   : envoyé une seule fois quand l'échéance est dans $days jours ou moins
 * - "over" : envoyé tous les 3 jours tant que le courrier est en retard
 * Destinataires : agent affecté + chef(s) du service (utilisateurs actifs avec email). */
function reminders_pending($days=2){global $pdo;
 $s=$pdo->prepare("SELECT c.id,c.num,c.subject,c.due_date,c.agent_id,c.service_id,c.priority,(c.due_date<CURDATE()) late FROM courriers c WHERE c.status<>'traite' AND c.due_date IS NOT NULL AND c.due_date<=DATE_ADD(CURDATE(),INTERVAL ? DAY) ORDER BY c.due_date");$s->execute([(int)$days]);$out=[];
 foreach($s->fetchAll() as $c){$kind=$c['late']?'over':'j2';
  $q=$pdo->prepare('SELECT sent_at,due_date FROM reminders_log WHERE courrier_id=? AND kind=? AND ok=1 ORDER BY id DESC LIMIT 1');$q->execute([$c['id'],$kind]);$last=$q->fetch();
  if($last){if($kind==='j2'&&$last['due_date']===$c['due_date'])continue;if($kind==='over'&&strtotime($last['sent_at'])>time()-3*86400)continue;}
  $r=$pdo->prepare("SELECT DISTINCT email,name FROM users WHERE active=1 AND email<>'' AND (id=? OR (role='chef' AND service_id=?))");$r->execute([$c['agent_id'],$c['service_id']]);$c['to']=$r->fetchAll();$c['kind']=$kind;$out[]=$c;}
 return $out;}
function reminders_send($days=2,$dry=false){global $pdo;$list=reminders_pending($days);$sent=0;$failed=0;
 foreach($list as $c){if(!$c['to']){continue;}$emails=array_column($c['to'],'email');
  $late=$c['kind']==='over';
  $sub=($late?'[ANLCA] Courrier en retard : ':'[ANLCA] Échéance proche : ').$c['num'];
  $body="Bonjour,\n\n".($late?"Le courrier suivant a dépassé son échéance":"Le courrier suivant arrive à échéance")." :\n\nN° : {$c['num']}\nObjet : {$c['subject']}\nÉchéance : {$c['due_date']}\nLien : ".BASE_URL."/dossier.php?id={$c['id']}\n\n"
   ."السلام عليكم،\n".($late?"تجاوزت المراسلة التالية أجلها":"يقترب أجل المراسلة التالية")." :\nالرقم : {$c['num']}\nالموضوع : {$c['subject']}\nالأجل : {$c['due_date']}\n\nANLCA — Gestion des courriers";
  $ok=0;if(!$dry){$h="From: ".MAIL_FROM."\r\nContent-Type: text/plain; charset=UTF-8\r\nMIME-Version: 1.0";$ok=@mail(implode(',',$emails),'=?UTF-8?B?'.base64_encode($sub).'?=',$body,$h)?1:0;
   $pdo->prepare('INSERT INTO reminders_log(courrier_id,kind,due_date,sent_to,ok) VALUES(?,?,?,?,?)')->execute([$c['id'],$c['kind'],$c['due_date'],implode(', ',$emails),$ok]);}
  $ok?$sent++:$failed++;}
 return ['pending'=>count($list),'sent'=>$sent,'failed'=>$failed];}
