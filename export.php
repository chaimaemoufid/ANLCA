<?php require 'config.php';require 'layout.php';need();$rows=query_courriers($_GET);
if(($_GET['format']??'')==='csv'){header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="courriers_'.date('Ymd').'.csv"');audit('export','csv');
 $o=fopen('php://output','w');fwrite($o,"\xEF\xBB\xBF");fputcsv($o,['num','type','date','party','subject','service','agent','status','due_date'],';');
 $x=fn($v)=>preg_match('/^[=+\-@]/',(string)$v)?"'".$v:$v;
 foreach($rows as $r)fputcsv($o,array_map($x,[$r['num'],$r['type'],$r['date_courrier'],$r['party'],$r['subject'],$r['service'],$r['agent'],$r['status'],$r['due_date']]),';');exit;}
audit('export','pdf');head(t('courriers'));?>
<div class="export-head"><img src="assets/logo.png" alt="ANLCA"><small><?=date('d/m/Y')?></small></div>
<div class="print:hidden mb-3"><button class="btn" onclick="print()"><?=t('print')?></button></div>
<table class="w-full text-xs border-collapse"><tr><?php foreach(['num','type','date','party','subject','service','status'] as $h)echo '<th class="border p-1 text-start">'.t($h).'</th>';?></tr>
<?php foreach($rows as $r){echo '<tr>';foreach([$r['num'],t($r['type']),$r['date_courrier'],$r['party'],$r['subject'],$r['service'],t($r['status'])] as $v)echo '<td class="border p-1">'.e($v).'</td>';echo '</tr>';}?></table><?php foot();
