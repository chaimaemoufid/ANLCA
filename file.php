<?php require 'config.php';need();$s=$pdo->prepare('SELECT a.*,c.service_id,c.agent_id,c.created_by FROM attachments a JOIN courriers c ON c.id=a.courrier_id WHERE a.id=?');$s->execute([(int)$_GET['id']]);$f=$s->fetch();
if(!$f||!can($f)){http_response_code(404);exit;}
header('Content-Type: '.$f['mime']);header('X-Content-Type-Options: nosniff');header('Content-Disposition: '.(strpos($f['mime'],'openxmlformats')?'attachment':'inline').'; filename="'.rawurlencode($f['orig_name']).'"');readfile(__DIR__.'/uploads/'.$f['stored_name']);
