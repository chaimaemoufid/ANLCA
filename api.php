<?php require 'config.php';need();header('Content-Type: application/json');
function out($d,$c=200){http_response_code($c);echo json_encode($d,JSON_UNESCAPED_UNICODE);exit;}
$a=$_GET['action']??'';$m=me();
if($_SERVER['REQUEST_METHOD']==='POST')check_csrf();
function row($id){global $pdo;$s=$pdo->prepare('SELECT * FROM courriers WHERE id=?');$s->execute([$id]);$r=$s->fetch();if(!$r||!can($r))out(['error'=>'404'],404);return $r;}
function upload_files($id){global $pdo;$D='application/vnd.openxmlformats-officedocument.wordprocessingml.document';$X='application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
 $ok=['pdf'=>['application/pdf'],'jpg'=>['image/jpeg'],'jpeg'=>['image/jpeg'],'png'=>['image/png'],'docx'=>[$D,'application/zip'],'xlsx'=>[$X,'application/zip']];$fi=new finfo(FILEINFO_MIME_TYPE);
 foreach($_FILES['files']['name']??[] as $i=>$n){if($_FILES['files']['error'][$i]!==0||$_FILES['files']['size'][$i]>20*1024*1024)continue;
  $ext=strtolower(pathinfo($n,PATHINFO_EXTENSION));$mime=$fi->file($_FILES['files']['tmp_name'][$i]);if(!isset($ok[$ext])||!in_array($mime,$ok[$ext]))continue;if($ext==='docx')$mime=$D;if($ext==='xlsx')$mime=$X;
  $st=bin2hex(random_bytes(16)).'.'.$ext;move_uploaded_file($_FILES['files']['tmp_name'][$i],__DIR__.'/uploads/'.$st);
  $pdo->prepare('INSERT INTO attachments(courrier_id,orig_name,stored_name,mime,size) VALUES(?,?,?,?,?)')->execute([$id,basename($n),$st,$mime,$_FILES['files']['size'][$i]]);}}
function rv($w,$p){global $pdo;try{return rv2($w,$p);}catch(PDOException $e){return [];}}
function rv2($w,$p){global $pdo;$s=$pdo->prepare("SELECT v.*,c.num,c.subject,u1.name submitter,u2.name reviewer FROM reviews v JOIN courriers c ON c.id=v.courrier_id JOIN users u1 ON u1.id=v.submitter_id JOIN users u2 ON u2.id=v.reviewer_id WHERE $w ORDER BY v.id DESC LIMIT 20");$s->execute($p);return $s->fetchAll();}
if($a==='list')out(query_courriers($_GET));
if($a==='get'){$r=row((int)$_GET['id']);$s=$pdo->prepare('SELECT id,orig_name,mime FROM attachments WHERE courrier_id=?');$s->execute([$r['id']]);$r['files']=$s->fetchAll();$r['reviews']=rv('v.courrier_id=?',[$r['id']]);out($r);}
if($a==='status'){$r=row((int)$_POST['id']);$st=$_POST['status'];if(!in_array($st,statuses()))out(['error'=>'bad'],400);
 $pdo->prepare('UPDATE courriers SET status=?,treated_at=IF(?="traite",NOW(),NULL) WHERE id=?')->execute([$st,$st,$r['id']]);ev($r['id'],'status','',$r['status'],$st);audit('status',$r['num'].' → '.$st);out(['ok'=>1]);}
if($a==='delete'){if(!priv())out(['error'=>'403'],403);$r=row((int)$_POST['id']);
 $s=$pdo->prepare('SELECT stored_name FROM attachments WHERE courrier_id=?');$s->execute([$r['id']]);foreach($s->fetchAll() as $f)@unlink(__DIR__.'/uploads/'.$f['stored_name']);
 $pdo->prepare('DELETE FROM courriers WHERE id=?')->execute([$r['id']]);audit('delete',$r['num']);out(['ok'=>1]);}
if($a==='save'){$id=(int)($_POST['id']??0);$P=$_POST;
 if(!in_array($P['type']??'',['arrive','depart'])||!strtotime($P['date_courrier']??'')||trim($P['party']??'')===''||trim($P['subject']??'')==='')out(['error'=>'invalid'],400);
 $nn=fn($k)=>($P[$k]??'')!==''?$P[$k]:null;
 $vals=[$P['type'],$P['date_courrier'],trim($P['party']),trim($P['subject']),$nn('service_id'),$nn('agent_id'),$nn('archive_location'),$nn('due_date'),$nn('linked_id'),in_array($P['priority']??'',['normale','urgent','tres_urgent'])?$P['priority']:'normale',isset($P['confidential'])?1:0,in_array($P['channel']??'',['poste','email','main','autre'])?$P['channel']:null,$nn('ref_ext'),($P['pages']??'')!==''?(int)$P['pages']:null,$nn('notes')];
 $isNew=!$id;
 if($id){$r=row($id);$pdo->prepare('UPDATE courriers SET type=?,date_courrier=?,party=?,subject=?,service_id=?,agent_id=?,archive_location=?,due_date=?,linked_id=?,priority=?,confidential=?,channel=?,ref_ext=?,pages=?,notes=? WHERE id=?')->execute([...$vals,$id]);ev($id,'update');audit('update',$r['num']);}
 else{$pre=($P['type']==='arrive'?'A':'D').'-'.date('Y',strtotime($P['date_courrier'])).'-';
  $s=$pdo->prepare("SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(num,'-',-1) AS UNSIGNED)),0)+1 FROM courriers WHERE num LIKE ?");$s->execute([$pre.'%']);$num=$pre.sprintf('%04d',$s->fetchColumn());
  $pdo->prepare('INSERT INTO courriers(type,date_courrier,party,subject,service_id,agent_id,archive_location,due_date,linked_id,priority,confidential,channel,ref_ext,pages,notes,num,token,created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute([...$vals,$num,bin2hex(random_bytes(16)),$m['id']]);
  $id=(int)$pdo->lastInsertId();ev($id,'create',$num,null,'en_attente');audit('create',$num);}
 upload_files($id);
 if($isNew&&!empty($P['archive_now'])){$pdo->prepare("UPDATE courriers SET status='traite',treated_at=NOW() WHERE id=?")->execute([$id]);ev($id,'status','archive',null,'traite');}
 out(['ok'=>1,'id'=>$id]);}
if($a==='reviewers')out($pdo->query("SELECT id,name FROM users WHERE active=1 AND role IN('chef','super_admin') ORDER BY name")->fetchAll());
if($a==='submit'){$r=row((int)$_POST['id']);$rv=(int)$_POST['reviewer_id'];
 $s=$pdo->prepare("SELECT name FROM users WHERE id=? AND active=1 AND role IN('chef','super_admin')");$s->execute([$rv]);$rn=$s->fetchColumn();if(!$rn)out(['error'=>'bad'],400);
 $to=$rv;$from=null;$tn=$rn;
 try{$q=$pdo->prepare("SELECT d.to_user_id,u.name FROM delegations d JOIN users u ON u.id=d.to_user_id AND u.active=1 WHERE d.from_user_id=? AND CURDATE() BETWEEN d.start_date AND d.end_date ORDER BY d.id DESC LIMIT 1");$q->execute([$rv]);if($d=$q->fetch()){$to=(int)$d['to_user_id'];$from=$rv;$tn=$d['name'];}}catch(Throwable $e){}
 upload_files($r['id']);
 $ins=$from?'INSERT INTO reviews(courrier_id,submitter_id,reviewer_id,message,delegated_from) VALUES(?,?,?,?,?)':'INSERT INTO reviews(courrier_id,submitter_id,reviewer_id,message) VALUES(?,?,?,?)';
 $args=[$r['id'],$m['id'],$to,mb_substr(trim($_POST['message']??''),0,300)];if($from)$args[]=$from;$pdo->prepare($ins)->execute($args);
 $pdo->prepare("UPDATE courriers SET status='transmis' WHERE id=?")->execute([$r['id']]);
 ev($r['id'],'submit',$tn.($from?' ('.$rn.' → '.t('delegated').')':''),$r['status'],'transmis');audit('submit',$r['num'].' -> #'.$to);out(['ok'=>1,'routed'=>$tn]);}
if($a==='review'){$s=$pdo->prepare('SELECT * FROM reviews WHERE id=? AND decision IS NULL');$s->execute([(int)$_POST['review_id']]);$v=$s->fetch();
 if(!$v||(!in_array((int)$v['reviewer_id'],my_ids())&&$m['role']!=='super_admin'))out(['error'=>'403'],403);
 $d=$_POST['decision']??'';if(!in_array($d,['valide','a_corriger'])||trim($_POST['comment']??'')==='')out(['error'=>'invalid'],400);
 upload_files($v['courrier_id']);
 $ost=$pdo->prepare('SELECT status FROM courriers WHERE id=?');$ost->execute([$v['courrier_id']]);$old=$ost->fetchColumn();
 $pdo->prepare('UPDATE reviews SET decision=?,comment=?,answered_at=NOW(),answered_by=? WHERE id=?')->execute([$d,trim($_POST['comment']),$m['id'],$v['id']]);
 $st=$d==='valide'?'traite':'en_cours';$pdo->prepare('UPDATE courriers SET status=?,treated_at=IF(?="traite",NOW(),NULL) WHERE id=?')->execute([$st,$st,$v['courrier_id']]);
 ev($v['courrier_id'],'review_'.$d,mb_substr(trim($_POST['comment']),0,200),$old,$st);
 if($v['reviewer_id']!=$m['id']){$q=$pdo->prepare('SELECT name FROM users WHERE id=?');$q->execute([$v['reviewer_id']]);ev($v['courrier_id'],'delegate',(string)$q->fetchColumn());}
 audit('review','#'.$v['courrier_id'].' '.$d);out(['ok'=>1]);}
if($a==='inbox')out(['todo'=>rv('v.reviewer_id IN ('.implode(',',my_ids()).') AND v.decision IS NULL',[]),'feedback'=>rv('v.submitter_id=? AND v.decision IS NOT NULL',[$m['id']])]);
if($a==='archive'){[$w,$p]=scope();$s=$pdo->prepare("SELECT c.type,YEAR(c.date_courrier) y,COUNT(*) n FROM courriers c WHERE $w GROUP BY c.type,y ORDER BY y DESC");$s->execute($p);out($s->fetchAll());}
if($a==='comments'){$r=row((int)$_GET['id']);$s=$pdo->prepare('SELECT c.id,c.body,c.created_at,u.name FROM comments c JOIN users u ON u.id=c.user_id WHERE c.courrier_id=? ORDER BY c.id');$s->execute([$r['id']]);$cs=$s->fetchAll();
 $mm=$pdo->prepare('SELECT m.comment_id,u.name FROM mentions m JOIN users u ON u.id=m.user_id WHERE m.courrier_id=?');$mm->execute([$r['id']]);$by=[];foreach($mm->fetchAll() as $x)$by[$x['comment_id']][]=$x['name'];
 foreach($cs as &$c)$c['mentions']=$by[$c['id']]??[];unset($c);
 $pdo->prepare('UPDATE mentions SET seen=1 WHERE courrier_id=? AND user_id=?')->execute([$r['id'],$m['id']]);out($cs);}
if($a==='comment'){$r=row((int)$_POST['id']);$b=trim($_POST['body']??'');if($b===''||mb_strlen($b)>1000)out(['error'=>'invalid'],400);
 $pdo->prepare('INSERT INTO comments(courrier_id,user_id,body) VALUES(?,?,?)')->execute([$r['id'],$m['id'],$b]);$cid=(int)$pdo->lastInsertId();
 $us=$pdo->query('SELECT id,name FROM users WHERE active=1')->fetchAll();usort($us,fn($x,$y)=>mb_strlen($y['name'])<=>mb_strlen($x['name']));$work=mb_strtolower($b);$ids=[];
 foreach($us as $u){$tag='@'.mb_strtolower($u['name']);if($u['id']!=$m['id']&&mb_strpos($work,$tag)!==false){$ids[]=(int)$u['id'];$work=str_replace($tag,' ',$work);}}
 foreach(array_unique($ids) as $uid)$pdo->prepare('INSERT INTO mentions(comment_id,courrier_id,user_id) VALUES(?,?,?)')->execute([$cid,$r['id'],$uid]);
 ev($r['id'],'comment',mb_substr($b,0,120));audit('comment',$r['num']);out(['ok'=>1,'mentioned'=>count($ids)]);}
if($a==='mentionable')out($pdo->query('SELECT id,name FROM users WHERE active=1 ORDER BY name')->fetchAll());
if($a==='timeline'){$r=row((int)$_GET['id']);$s=$pdo->prepare('SELECT e.*,u.name uname FROM courrier_events e LEFT JOIN users u ON u.id=e.user_id WHERE e.courrier_id=? ORDER BY e.created_at,e.id');$s->execute([$r['id']]);$ev=$s->fetchAll();
 $st=[];$cur=null;$curT=0;$n=count($ev);
 for($i=0;$i<$n;$i++){$t=strtotime($ev[$i]['created_at']);$ev[$i]['since_prev']=$i?max(0,$t-strtotime($ev[$i-1]['created_at'])):0;
  if($ev[$i]['to_status']){if($cur!==null)$st[$cur]=($st[$cur]??0)+max(0,$t-$curT);$cur=$ev[$i]['to_status'];$curT=$t;}}
 $open=($cur!==null&&$cur!=='traite');if($open)$st[$cur]=($st[$cur]??0)+max(0,time()-$curT);
 $first=$n?strtotime($ev[0]['created_at']):time();$end=$open?time():($n?strtotime($ev[$n-1]['created_at']):time());
 $stages=[];foreach($st as $k=>$v)$stages[]=['status'=>$k,'sec'=>$v,'open'=>$open&&$k===$cur];
 out(['events'=>$ev,'stages'=>$stages,'total'=>max(0,$end-$first),'open'=>$open]);}
if($a==='directory'){$q='%'.trim($_GET['q']??'').'%';$s=$pdo->prepare('SELECT name_fr,name_ar FROM correspondents WHERE name_fr LIKE ? OR name_ar LIKE ? ORDER BY name_fr LIMIT 8');$s->execute([$q,$q]);
 out(array_map(fn($x)=>['name'=>($GLOBALS['DB']==='ar'&&$x['name_ar'])?$x['name_ar']:$x['name_fr']],$s->fetchAll()));}
out(['error'=>'unknown'],400);
