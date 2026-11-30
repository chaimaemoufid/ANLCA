<?php require 'config.php';require 'layout.php';need();$sv=$pdo->query("SELECT id,name_$DB n FROM services")->fetchAll();head(t('archive'));?>
<div class="flex flex-wrap items-center gap-3 mb-4"><button class="btn2" id="back" style="display:none">← <?=t('back')?></button><h1 class="font-bold text-lg" id="crumb"></h1><span class="flex-1"></span>
<input class="inp !w-96 max-w-full" id="q" placeholder="<?=t('search_arch')?>"><button class="btn" id="addpdf">📄 + <?=t('add_pdf')?></button></div>
<div id="pm" class="hidden fixed inset-0 bg-black/50 z-50 overflow-auto p-4"><form id="pf" class="card max-w-xl mx-auto p-5 grid grid-cols-2 gap-3" enctype="multipart/form-data">
<h2 class="col-span-2 font-bold text-lg"><?=t('pdf_title')?></h2><p class="col-span-2 text-sm opacity-70"><?=t('pdf_hint')?></p><input type="hidden" name="csrf" value="<?=csrf()?>">
<label class="col-span-2 pdf-drop" id="drop"><input type="file" name="files[]" id="pfile" accept="application/pdf,.pdf" multiple required><span id="pname">📎 <?=t('choose_pdf')?></span></label>
<label><?=t('type')?><select class="inp" name="type" required><option value="arrive"><?=t('arrive')?></option><option value="depart"><?=t('depart')?></option></select></label>
<label><?=t('date')?><input class="inp" type="date" name="date_courrier" value="<?=date('Y-m-d')?>" required></label>
<label class="col-span-2"><?=t('party')?><input class="inp" name="party" maxlength="200" required list="dirlist2" autocomplete="off"><datalist id="dirlist2"></datalist></label>
<label class="col-span-2"><?=t('subject_opt')?><input class="inp" name="subject" maxlength="300"></label>
<label><?=t('service')?><select class="inp" name="service_id"><option value=""><?=t('none')?></option><?php foreach($sv as $r)echo '<option value="'.$r['id'].'">'.e($r['n']).'</option>';?></select></label>
<label><?=t('channel')?><select class="inp" name="channel"><option value="email"><?=t('ch_email')?></option><option value="poste"><?=t('poste')?></option><option value="main"><?=t('main')?></option><option value="autre"><?=t('other')?></option></select></label>
<label class="col-span-2 flex items-center gap-2"><input type="checkbox" name="archive_now" value="1" checked> <?=t('mark_arch')?></label>
<div class="col-span-2 flex justify-end gap-2"><button type="button" class="btn2" id="pcancel"><?=t('cancel')?></button><button class="btn"><?=t('save')?></button></div></form></div>
<div id="view" class="flex flex-wrap"></div>
<script>
const T=<?=json_encode(['archive'=>t('archive'),'arrive'=>t('arrive'),'depart'=>t('depart'),'arrives'=>t('arrives'),'departs'=>t('departs'),'n'=>t('n_courriers'),'no'=>t('no_result'),'saved'=>t('saved'),'err'=>t('err'),'big'=>t('pdf_big'),'only'=>t('pdf_only'),'choose'=>t('choose_pdf'),'pdf'=>t('open_pdf'),'st'=>array_map('t',array_combine(statuses(),statuses())),'h'=>[t('num'),t('type'),t('date'),t('party'),t('subject'),t('service'),t('status'),'']],JSON_UNESCAPED_UNICODE)?>;
const $=s=>document.querySelector(s),esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const COL={en_attente:'bg-red-100 text-red-700',transmis:'bg-blue-100 text-blue-700',en_cours:'bg-yellow-100 text-yellow-700',traite:'bg-green-100 text-green-700'};
let data=[],type=null,year=null,tm;
const cnt=(t,y)=>data.filter(r=>(!t||r.type===t)&&(!y||r.y==y)).reduce((a,r)=>a+ +r.n,0);
const folder=(ic,title,n,attr)=>`<button class="folder" ${attr}><span class="big">${ic}</span><b>${esc(title)}</b><span>${n} ${esc(T.n)}</span></button>`;
function table(rows){return rows.length?`<div class="card overflow-x-auto w-full"><table class="w-full text-sm"><thead class="thead-g"><tr>${T.h.map(h=>`<th class="th">${esc(h)}</th>`).join('')}</tr></thead><tbody>`+rows.map(r=>`<tr class="border-t">
 <td class="td"><a class="text-emerald-600" href="fiche.php?id=${+r.id}">${esc(r.num)}</a></td><td class="td">${esc(T[r.type])}</td><td class="td">${esc(r.date_courrier)}</td><td class="td">${esc(r.party)}</td><td class="td">${esc(r.subject)}</td>
 <td class="td">${esc(r.service||'')}</td><td class="td"><span class="px-2 rounded ${COL[r.status]}">${esc(T.st[r.status])}</span></td><td class="td whitespace-nowrap">${r.pdf_id?`<a target="_blank" href="file.php?id=${+r.pdf_id}" title="${esc(T.pdf)}">📄</a> `:''}<a href="dossier.php?id=${+r.id}" title="🕑">🕑</a> <a href="courriers.php?open=${+r.id}">✏️</a></td></tr>`).join('')+'</tbody></table></div>':`<p class="p-6">${esc(T.no)}</p>`;}
async function show(){
 const q=$('#q').value.trim();$('#back').style.display=(type||q)?'':'none';
 if(q||year){const p=new URLSearchParams({q});if(type)p.set('type',type);if(year)p.set('year',year);
   $('#crumb').textContent=(type?T[type+'s']:T.archive)+(year?' › '+year:'')+(q?' › 🔍 '+q:'');
   $('#view').innerHTML=table(await (await fetch('api.php?action=list&'+p)).json());return;}
 if(!type){$('#crumb').textContent='🗄️ '+T.archive;$('#view').innerHTML=folder('📁',T.arrives,cnt('arrive'),'data-t="arrive"')+folder('📁',T.departs,cnt('depart'),'data-t="depart"');return;}
 $('#crumb').textContent=T[type+'s'];const ys=[...new Set(data.filter(r=>r.type===type).map(r=>r.y))];
 $('#view').innerHTML=ys.map(y=>folder('📂',y,cnt(type,y),`data-y="${+y}"`)).join('')||`<p class="p-6">${esc(T.no)}</p>`;}
$('#view').addEventListener('click',e=>{const b=e.target.closest('.folder');if(!b)return;if(b.dataset.t)type=b.dataset.t;if(b.dataset.y)year=b.dataset.y;show();});
$('#back').addEventListener('click',()=>{if($('#q').value){$('#q').value='';}else if(year)year=null;else type=null;show();});
$('#q').addEventListener('input',()=>{clearTimeout(tm);tm=setTimeout(show,250);});
fetch('api.php?action=archive').then(r=>r.json()).then(d=>{data=d;show();});
document.body.append($('#pm'));
$('#addpdf').onclick=()=>$('#pm').classList.remove('hidden');$('#pcancel').onclick=()=>$('#pm').classList.add('hidden');
$('#pfile').addEventListener('change',e=>{const f=[...e.target.files];$('#pname').textContent=f.length?'📎 '+f.map(x=>x.name).join(', '):'📎 '+T.choose;
 if(f.length&&!$('#pf').subject.value)$('#pf').subject.placeholder=f[0].name.replace(/\.pdf$/i,'');});
$('#pf').addEventListener('submit',async e=>{e.preventDefault();const f=[...$('#pfile').files];
 if(!f.length||f.some(x=>!/\.pdf$/i.test(x.name)))return toast(T.only,'err');if(f.some(x=>x.size>20*1024*1024))return toast(T.big,'err');
 const fd=new FormData($('#pf'));if(!fd.get('subject').trim())fd.set('subject',f[0].name.replace(/\.pdf$/i,''));
 try{const r=await (await fetch('api.php?action=save',{method:'POST',body:fd})).json();
  if(r.ok){toast(T.saved);$('#pm').classList.add('hidden');$('#pf').reset();$('#pname').textContent='📎 '+T.choose;const d=await (await fetch('api.php?action=archive')).json();data=d;type=fd.get('type');year=String(new Date(fd.get('date_courrier')).getFullYear());$('#q').value='';show();}else toast(T.err,'err');}catch(x){toast(T.err,'err');}});
(()=>{const i=document.querySelector('#pf [name=party]'),dl=$('#dirlist2');let t2;i.addEventListener('input',()=>{clearTimeout(t2);t2=setTimeout(async()=>{try{const d=await (await fetch('api.php?action=directory&q='+encodeURIComponent(i.value.trim()))).json();dl.innerHTML=d.map(x=>'<option value="'+esc(x.name)+'">').join('');}catch(e){}},200);});})();

</script><?php foot();
