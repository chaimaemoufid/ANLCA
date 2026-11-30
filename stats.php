<?php require 'config.php';require 'layout.php';need();[$w,$p]=scope();
function q($sql,$p){global $pdo;$s=$pdo->prepare($sql);$s->execute($p);return $s;}
$k=q("SELECT COUNT(*) total,SUM(c.priority<>'normale' AND c.status<>'traite') urg,SUM(YEAR(c.date_courrier)=YEAR(CURDATE())) yr,SUM(status='en_cours') en_cours,SUM(status='traite') traite,SUM(c.due_date<CURDATE() AND status<>'traite') late,AVG(TIMESTAMPDIFF(HOUR,created_at,treated_at)) avg_h FROM courriers c WHERE $w",$p)->fetch();
$byst=q("SELECT status,COUNT(*) n FROM courriers c WHERE $w GROUP BY status",$p)->fetchAll(PDO::FETCH_KEY_PAIR);
$mm=q("SELECT DATE_FORMAT(date_courrier,'%Y-%m') m,c.type,COUNT(*) n FROM courriers c WHERE $w AND date_courrier>=DATE_SUB(CURDATE(),INTERVAL 12 MONTH) GROUP BY m,c.type",$p)->fetchAll();
$months=[];for($i=11;$i>=0;$i--)$months[]=date('Y-m',mktime(0,0,0,(int)date('n')-$i,1));
$mon=['arrive'=>array_fill_keys($months,0),'depart'=>array_fill_keys($months,0)];
foreach($mm as $r)if(isset($mon[$r['type']][$r['m']]))$mon[$r['type']][$r['m']]=(int)$r['n'];
$bysv=q("SELECT COALESCE(s.name_$DB,'—') n,COUNT(*) c2 FROM courriers c LEFT JOIN services s ON s.id=c.service_id WHERE $w GROUP BY n",$p)->fetchAll(PDO::FETCH_KEY_PAIR);
$tot=(int)$k['total'];$rate=$tot?round(100*$k['late']/$tot,1):0;
$prio=q("SELECT c.id,c.num,c.subject,c.due_date,c.priority,(c.due_date IS NOT NULL AND c.due_date<CURDATE()) late FROM courriers c WHERE $w AND c.status<>'traite' AND ((c.due_date IS NOT NULL AND c.due_date<=DATE_ADD(CURDATE(),INTERVAL 3 DAY)) OR c.priority<>'normale') ORDER BY late DESC,c.due_date IS NULL,c.due_date ASC LIMIT 5",$p)->fetchAll();
$men=[];$dg=null;try{$men=q("SELECT m.courrier_id,c.num,c.subject,u.name FROM mentions m JOIN comments cm ON cm.id=m.comment_id JOIN users u ON u.id=cm.user_id JOIN courriers c ON c.id=m.courrier_id WHERE m.user_id=? AND m.seen=0 ORDER BY m.id DESC LIMIT 5",[me()['id']])->fetchAll();
 $dg=q("SELECT d.end_date,u.name FROM delegations d JOIN users u ON u.id=d.to_user_id WHERE d.from_user_id=? AND CURDATE() BETWEEN d.start_date AND d.end_date LIMIT 1",[me()['id']])->fetch();}catch(Throwable $e){}
head(t('dashboard'));
$pend=(int)q("SELECT COUNT(*) FROM courriers c WHERE $w AND c.status<>'traite'",$p)->fetchColumn();?>
<section class="hero-bar"><div class="letters"><?=letters(16,5,54,22)?></div><div><h1><?=t('hello')?>, <?=e(me()['name'])?></h1><p><b class="count" data-n="<?=$pend?>">0</b> <?=t('todo_today')?></p></div>
<div class="flex flex-wrap gap-2"><a class="btn" href="courriers.php?new=1" style="background:#fff;color:#064e3b;border-bottom-color:#a7f3d0">+ <?=t('new_courrier')?></a><a class="btn2 ghost" href="archive.php"><?=t('open_archive')?></a></div></section>
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
<?php $I=['list'=>'M4 6h16M4 12h16M4 18h10','clock'=>'M12 6v6l4 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z','check'=>'M5 13l4 4L19 7','trend'=>'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6','timer'=>'M12 8v4l2 2M9 2h6M12 5a8 8 0 100 16 8 8 0 000-16z','bolt'=>'M13 10V3L4 14h7v7l9-11h-7z','cal'=>'M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z'];
foreach([[t('total'),$tot,'list','k-blue'],[t('en_cours'),(int)$k['en_cours'],'clock','k-amber'],[t('traite'),(int)$k['traite'],'check','k-green'],[t('late'),$rate.' %','trend','k-red'],[t('avg'),round((float)$k['avg_h'],1).' '.t('hours'),'timer','k-violet'],[t('urg_kpi'),(int)$k['urg'],'bolt','k-red'],[t('year_kpi'),(int)$k['yr'],'cal','k-blue']] as [$l,$v,$ic,$cl])
echo '<div class="card card3d kpi '.$cl.'"><span class="kpi-ic">'.icon($I[$ic]).'</span><div class="text-sm kpi-l">'.e($l).'</div><div class="text-2xl font-bold kpi-v">'.(is_int($v)?'<span class="count" data-n="'.$v.'">0</span>':e($v)).'</div></div>';?></div>
<?php if($dg)echo '<p class="deleg-banner">'.icon('M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4').' '.t('deleg_banner').' <b>'.e($dg['name']).'</b> · '.t('until').' '.e($dg['end_date']).'</p>';?>
<?php if($men):?><div class="card prio mb-4"><h2 class="font-semibold mb-2"><?=icon('M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-3.4 7')?> <?=t('mentioned')?></h2>
<?php foreach($men as $r)echo '<a class="prio-row" href="dossier.php?id='.(int)$r['courrier_id'].'"><span><b>'.e($r['name']).'</b> '.t('mention_in').' <b>'.e($r['num']).'</b> — '.e($r['subject']).'</span></a>';?></div><?php endif;?>
<div class="card prio mb-4" id="prio"><h2 class="font-semibold mb-2"><?=icon('M13 10V3L4 14h7v7l9-11h-7z')?> <?=t('prio_list')?></h2>
<?php if(!$prio)echo '<p class="prio-empty">'.t('nothing').'</p>';foreach($prio as $r):?>
<a class="prio-row" href="courriers.php?open=<?=(int)$r['id']?>"><span><b><?=e($r['num'])?></b> <?=e($r['subject'])?></span>
<span class="prio-meta"><?php if($r['priority']!=='normale')echo '<span class="pill '.e($r['priority']).'">'.t($r['priority']).'</span> ';?><?php if($r['due_date'])echo '<span class="pill '.($r['late']?'tres_urgent':'urgent').'">'.($r['late']?t('overdue'):t('due_on')).' · '.e($r['due_date']).'</span>';?></span></a>
<?php endforeach;?></div>
<div class="grid md:grid-cols-3 gap-4">
<div class="card card3d p-4 md:col-span-2"><div class="flex items-center justify-between mb-2"><h2 class="font-semibold"><?=t('monthly')?></h2><button class="btn2" id="replay" title="Replay">↻</button></div><div class="chart3d" style="height:340px"><canvas id="c2"></canvas></div></div>
<div class="card card3d p-4"><h2 class="font-semibold mb-2"><?=t('by_status')?></h2><div class="chart3d" style="height:340px"><canvas id="c1"></canvas></div></div>
<div class="card card3d p-4 md:col-span-3"><h2 class="font-semibold mb-2"><?=t('by_service')?></h2><div class="chart3d" style="height:<?=max(200,64*max(1,count($bysv)))?>px"><canvas id="c3"></canvas></div></div></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const INK=getComputedStyle(document.body).color;Chart.defaults.color=INK;Chart.defaults.font.family="Manrope,Cairo,sans-serif";
const L=<?=json_encode(['arrive'=>t('arrive'),'depart'=>t('depart'),'date'=>t('date'),'n'=>t('n_courriers')],JSON_UNESCAPED_UNICODE)?>,
st=<?=json_encode(array_map(fn($s)=>t($s),array_combine(statuses(),statuses())),JSON_UNESCAPED_UNICODE)?>,bs=<?=json_encode($byst)?>,mo=<?=json_encode($mon)?>,sv=<?=json_encode($bysv,JSON_UNESCAPED_UNICODE)?>,TOT=<?=(int)$tot?>;
const shadow={id:'shadow',beforeDatasetsDraw(c){c.ctx.save();c.ctx.shadowColor='rgba(0,0,0,.28)';c.ctx.shadowBlur=14;c.ctx.shadowOffsetX=5;c.ctx.shadowOffsetY=9;},afterDatasetsDraw(c){c.ctx.restore();}};
const center={id:'center',afterDraw(c){const a=c.chartArea;c.ctx.save();c.ctx.textAlign='center';c.ctx.fillStyle=INK;c.ctx.font='700 32px Manrope,Cairo,sans-serif';c.ctx.fillText(TOT,(a.left+a.right)/2,(a.top+a.bottom)/2+10);c.ctx.restore();}};
const GR={color:'rgba(59,130,246,.22)',borderDash:[3,3]},AX={color:'#3b82f6',width:4};
const labels=Object.keys(mo.arrive);
const ds=(label,obj,col)=>({label,data:Object.values(obj),borderColor:col,backgroundColor:col,borderWidth:4,tension:.4,pointRadius:6,pointHoverRadius:9,pointBackgroundColor:col,pointBorderColor:'#fff',pointBorderWidth:2});
let c2;
function drawMonthly(){
 if(c2)c2.destroy();
 const D=2600/labels.length;
 const prevY=ctx=>ctx.index===0?ctx.chart.scales.y.getPixelForValue(0):ctx.chart.getDatasetMeta(ctx.datasetIndex).data[ctx.index-1].getProps(['y'],true).y;
 c2=new Chart(document.getElementById('c2'),{type:'line',plugins:[shadow],data:{labels,datasets:[ds(L.arrive,mo.arrive,'#ef4444'),ds(L.depart,mo.depart,'#059669')]},
  options:{responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},
   animation:{x:{type:'number',easing:'linear',duration:D,from:NaN,delay(ctx){if(ctx.type!=='data'||ctx.xStarted)return 0;ctx.xStarted=true;return ctx.index*D;}},
              y:{type:'number',easing:'linear',duration:D,from:prevY,delay(ctx){if(ctx.type!=='data'||ctx.yStarted)return 0;ctx.yStarted=true;return ctx.index*D;}}},
   plugins:{legend:{labels:{usePointStyle:true,pointStyle:'circle',font:{size:14,weight:'600'}}}},
   scales:{x:{grid:GR,border:AX,title:{display:true,text:L.date}},y:{beginAtZero:true,grid:GR,border:AX,ticks:{precision:0},title:{display:true,text:L.n}}}}});
}
drawMonthly();document.getElementById('replay').onclick=drawMonthly;
new Chart(document.getElementById('c1'),{type:'doughnut',plugins:[shadow,center],data:{labels:Object.keys(st).map(k=>st[k]),datasets:[{data:Object.keys(st).map(k=>+bs[k]||0),backgroundColor:['#ef4444','#3b82f6','#eab308','#22c55e'],borderColor:'#fff',borderWidth:3,hoverOffset:16}]},
 options:{responsive:true,maintainAspectRatio:false,cutout:'60%',animation:{animateRotate:true,animateScale:true,duration:2200,easing:'easeOutBack'},plugins:{legend:{position:'bottom',labels:{usePointStyle:true,font:{size:13}}}}}});
const grad=c=>{const a=c.chart.chartArea;if(!a)return '#059669';const g=c.chart.ctx.createLinearGradient(a.left,0,a.right,0);g.addColorStop(0,'#34d399');g.addColorStop(1,'#047857');return g;};
new Chart(document.getElementById('c3'),{type:'bar',plugins:[shadow],data:{labels:Object.keys(sv),datasets:[{data:Object.values(sv),backgroundColor:grad,borderRadius:12,borderSkipped:false,barThickness:28}]},
 options:{indexAxis:'y',responsive:true,maintainAspectRatio:false,animation:{duration:1500,easing:'easeOutBack',delay:c=>c.type==='data'?c.dataIndex*200:0},plugins:{legend:{display:false}},scales:{x:{beginAtZero:true,grid:GR,border:AX,ticks:{precision:0}},y:{grid:{display:false},border:AX}}}});
document.querySelectorAll('.count').forEach(el=>{const n=+el.dataset.n,t0=performance.now();(function f(t){const k=Math.min(1,(t-t0)/1400);el.textContent=Math.round(n*(1-Math.pow(1-k,3)));if(k<1)requestAnimationFrame(f);})(t0);});
</script><?php foot();
