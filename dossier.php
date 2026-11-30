<?php require 'config.php';require 'layout.php';need();
$s=$pdo->prepare("SELECT c.*,s.name_$DB service,u.name agent FROM courriers c LEFT JOIN services s ON s.id=c.service_id LEFT JOIN users u ON u.id=c.agent_id WHERE c.id=?");$s->execute([(int)($_GET['id']??0)]);$c=$s->fetch();
if(!$c||!can($c)){fail(404);}
$col=['en_attente'=>'bg-red-100 text-red-700','transmis'=>'bg-blue-100 text-blue-700','en_cours'=>'bg-yellow-100 text-yellow-700','traite'=>'bg-green-100 text-green-700'];
head(t('follow'));?>
<div class="dos-head card"><div class="dos-top"><div><div class="dos-num"><?=e($c['num'])?> <span class="pill <?=e($c['priority'])?>"><?=$c['priority']!=='normale'?t($c['priority']):''?></span><?=$c['confidential']?' 🔒':''?></div>
<h1 class="dos-subj"><?=e($c['subject'])?></h1>
<p class="dos-meta"><?=t($c['type'])?> · <?=e($c['date_courrier'])?> · <?=e($c['party'])?><?=$c['service']?' · '.e($c['service']):''?><?=$c['agent']?' · '.e($c['agent']):''?></p></div>
<div class="dos-act"><span class="px-3 py-1 rounded-full font-bold text-sm <?=$col[$c['status']]?>"><?=t($c['status'])?></span>
<a class="btn2" href="fiche.php?id=<?=(int)$c['id']?>"><?=t('fiche')?></a><a class="btn2" target="_blank" href="etiquette.php?id=<?=(int)$c['id']?>"><?=t('label')?></a><a class="btn" href="courriers.php?open=<?=(int)$c['id']?>"><?=t('edit')?></a></div></div>
<div id="stages" class="stages"></div></div>
<div class="dos-grid">
<section class="card dos-col"><h2><?=icon('M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z')?> <?=t('timeline')?></h2><ol id="tl" class="tl"></ol></section>
<section class="card dos-col"><h2><?=icon('M8 10h8M8 14h5m9-2a9 9 0 11-4.1-7.6L21 3v6h-6')?> <?=t('comments')?></h2><div id="cm" class="cm"></div>
<div class="cm-form"><div class="cm-wrap"><textarea id="cb" class="inp" rows="3" maxlength="1000" placeholder="<?=e(t('add_comment'))?>"></textarea><ul id="mn" class="mn hidden"></ul></div><div class="cm-bar"><small><?=t('mention_note')?></small><button class="btn" id="cs"><?=t('send')?></button></div></div></section></div>
<script>
const ID=<?=(int)$c['id']?>,CSRF=<?=json_encode(csrf())?>,$=s=>document.querySelector(s);
const T=<?=json_encode(['st'=>array_map('t',array_combine(statuses(),statuses())),'ev'=>['create'=>t('ev_create'),'update'=>t('ev_update'),'status'=>t('ev_status'),'submit'=>t('ev_submit'),'review_valide'=>t('ev_review_valide'),'review_a_corriger'=>t('ev_review_a_corriger'),'comment'=>t('ev_comment'),'delegate'=>t('ev_delegate')],
 'by'=>t('by'),'still'=>t('still'),'total'=>t('total_time'),'stage'=>t('stage_times'),'dbd'=>t('deleg_by'),'nc'=>t('no_comments'),'ne'=>t('no_events'),'u_d'=>t('u_d'),'u_h'=>t('u_h'),'u_m'=>t('u_m'),'now'=>t('u_now'),'err'=>t('err'),'saved'=>t('saved')],JSON_UNESCAPED_UNICODE)?>;
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const COL={en_attente:'bg-red-100 text-red-700',transmis:'bg-blue-100 text-blue-700',en_cours:'bg-yellow-100 text-yellow-700',traite:'bg-green-100 text-green-700'};
const dur=s=>{s=Math.round(s);if(s<60)return T.now;const d=Math.floor(s/86400),h=Math.floor(s%86400/3600),m=Math.floor(s%3600/60);return d?d+' '+T.u_d+(h?' '+h+' '+T.u_h:''):h?h+' '+T.u_h+(m?' '+m+' '+T.u_m:''):m+' '+T.u_m;};
const chip=k=>`<span class="px-2 rounded ${COL[k]||''}">${esc(T.st[k]||k)}</span>`;
async function tl(){const d=await (await fetch('api.php?action=timeline&id='+ID)).json();
 $('#stages').innerHTML=d.stages.length?`<div class="stg-t">${esc(T.stage)}</div>`+d.stages.map(x=>`<div class="stg ${x.open?'open':''}">${chip(x.status)}<b>${dur(x.sec)}</b>${x.open?`<small>${esc(T.still)}</small>`:''}</div>`).join('')+`<div class="stg tot"><span>${esc(T.total)}</span><b>${dur(d.total)}</b></div>`:'';
 $('#tl').innerHTML=d.events.map((e,i)=>{const lab=T.ev[e.action]||e.action;let det='';
  if(e.from_status&&e.to_status)det=`<div class="tl-chg">${chip(e.from_status)} → ${chip(e.to_status)}</div>`;else if(e.to_status&&e.action!=='create')det=`<div class="tl-chg">${chip(e.to_status)}</div>`;
  if(e.action==='delegate'&&e.detail)det+=`<div class="tl-d">${esc(T.dbd)} <b>${esc(e.detail)}</b></div>`;
  else if(e.detail&&e.action!=='create')det+=`<div class="tl-d">${esc(e.detail)}</div>`;
  return `<li class="tl-i ${e.action}"><span class="tl-dot"></span><div class="tl-b"><div class="tl-h"><b>${esc(lab)}</b>${e.uname?` <small>${esc(T.by)} ${esc(e.uname)}</small>`:''}</div>${det}<div class="tl-t">${esc(e.created_at)}${i?` · <span class="tl-gap">+${dur(e.since_prev)}</span>`:''}</div></div></li>`;}).join('')||`<li class="empty">${esc(T.ne)}</li>`;}
const hl=(b,names)=>{let h=esc(b);(names||[]).forEach(n=>{const r=new RegExp('@'+esc(n).replace(/[.*+?^${}()|[\]\\]/g,'\\$&'),'gi');h=h.replace(r,m=>`<span class="mention">${m}</span>`);});return h.replace(/\n/g,'<br>');};
async function cm(){const d=await (await fetch('api.php?action=comments&id='+ID)).json();
 $('#cm').innerHTML=d.map(c=>`<div class="cm-i"><span class="avatar sm">${esc((c.name||'?').charAt(0).toUpperCase())}</span><div><div><b>${esc(c.name)}</b> <small>${esc(c.created_at)}</small></div><div class="cm-b">${hl(c.body,c.mentions)}</div></div></div>`).join('')||`<p class="empty">${esc(T.nc)}</p>`;$('#cm').scrollTop=1e6;}
let users=[];fetch('api.php?action=mentionable').then(r=>r.json()).then(d=>users=d);
const cb=$('#cb'),mn=$('#mn');
cb.addEventListener('input',()=>{const pos=cb.selectionStart,m=/@([^\s@]*)$/.exec(cb.value.slice(0,pos));if(!m){mn.classList.add('hidden');return;}
 const q=m[1].toLowerCase(),L=users.filter(u=>u.name.toLowerCase().includes(q)).slice(0,6);
 mn.innerHTML=L.map(u=>`<li data-n="${esc(u.name)}">@${esc(u.name)}</li>`).join('');mn.classList.toggle('hidden',!L.length);mn.dataset.start=pos-m[0].length;});
mn.addEventListener('click',e=>{const li=e.target.closest('li');if(!li)return;const st=+mn.dataset.start,pos=cb.selectionStart;cb.value=cb.value.slice(0,st)+'@'+li.dataset.n+' '+cb.value.slice(pos);mn.classList.add('hidden');cb.focus();});
$('#cs').onclick=async()=>{const b=cb.value.trim();if(!b)return;const f=new FormData();f.append('csrf',CSRF);f.append('id',ID);f.append('body',b);
 const r=await (await fetch('api.php?action=comment',{method:'POST',body:f})).json();if(r.ok){cb.value='';toast(T.saved);cm();tl();}else toast(T.err,'err');};
tl();cm();
</script><?php foot();
