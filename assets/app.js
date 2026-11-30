const $=s=>document.querySelector(s),T=window.I18N;
document.body.append($("#m"),$("#pv")); // sortir les modals de <main> : position:fixed ne dépend plus des ancêtres
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const COL={en_attente:'bg-red-100 text-red-700',transmis:'bg-blue-100 text-blue-700',en_cours:'bg-yellow-100 text-yellow-700',traite:'bg-green-100 text-green-700'};
const qs=()=>new URLSearchParams(Object.fromEntries([...document.querySelectorAll('.f')].map(i=>[i.name,i.value])));
const post=(a,o)=>{const f=new FormData();f.append('csrf',CSRF);for(const k in o)f.append(k,o[k]);return fetch('api.php?action='+a,{method:'POST',body:f}).then(r=>r.json());};
async function load(){
  if(!$('#rows').children.length)$('#rows').innerHTML='<tr><td colspan="8" class="empty"><span class="spin"></span> '+T.loading+'</td></tr>';
  const d=await (await fetch('api.php?action=list&'+qs())).json();
  $('#xcsv').href='export.php?format=csv&'+qs();$('#xpdf').href='export.php?format=pdf&'+qs();
  $('#rows').innerHTML=d.map(r=>`<tr class="border-t dark:border-slate-700 ${r.late==1?'bg-red-50 dark:bg-red-950/30':''}">
  <td class="td"><a class="text-emerald-600" href="dossier.php?id=${+r.id}">${esc(r.num)}</a> ${r.priority&&r.priority!=='normale'?`<span class="pill ${r.priority}">${esc(T.prio[r.priority])}</span>`:''}${+r.confidential?' 🔒':''}</td>
  <td class="td">${T[r.type]}</td><td class="td">${esc(r.date_courrier)}</td><td class="td">${esc(r.party)}</td><td class="td">${esc(r.subject)}</td>
  <td class="td">${esc(r.service||'')}</td>
  <td class="td"><select data-st="${+r.id}" class="rounded px-1 py-0.5 ${COL[r.status]}">${Object.entries(T.st).map(([k,v])=>`<option value="${k}" ${k==r.status?'selected':''}>${esc(v)}</option>`).join('')}</select></td>
  <td class="td whitespace-nowrap">${r.pdf_id?`<a class="ab" target="_blank" href="file.php?id=${+r.pdf_id}" title="PDF">📄</a> `:''}<a class="ab" href="dossier.php?id=${+r.id}" title="${esc(T.follow)}">🕑</a> <a class="ab" target="_blank" href="etiquette.php?id=${+r.id}" title="${esc(T.label)}">🏷️</a> <button data-ed="${+r.id}" title="${esc(T.edit)}">✏️</button> ${T.priv?`<button data-del="${+r.id}" title="${esc(T.del)}">🗑️</button>`:''}</td></tr>`).join('')||'<tr><td colspan="8" class="empty">'+T.none+'</td></tr>';
}
let tm;document.querySelectorAll('.f').forEach(i=>i.addEventListener('input',()=>{clearTimeout(tm);tm=setTimeout(load,250);}));
async function openForm(id,rid){try{await openForm2(id,rid);}catch(e){console.error(e);toast(T.err+' — '+e.message,'err');}}
async function openForm2(id,rid){
  const f=$('#form');f.reset();f.id.value=id||'';$('#fl').innerHTML='';$('#rv').classList.toggle('hidden',!id);$('#rvd').classList.toggle('hidden',!rid);$('#rvs').classList.toggle('hidden',!!rid);if(f.review_id)f.review_id.value=rid||'';
  const all=await (await fetch('api.php?action=list')).json();
  $('#linked').innerHTML='<option value="">'+T.none+'</option>'+all.filter(x=>x.id!=id).map(x=>`<option value="${+x.id}">${esc(x.num)} — ${esc(x.subject)}</option>`).join('');
  if(id){const r=await (await fetch('api.php?action=get&id='+id)).json();if(r.error)throw new Error('API '+r.error);
    for(const k of ['type','date_courrier','party','subject','service_id','agent_id','archive_location','due_date','linked_id','priority','channel','ref_ext','pages','notes'])if(f[k])f[k].value=r[k]??'';if(f.confidential)f.confidential.checked=+r.confidential===1;
    const rs=await (await fetch('api.php?action=reviewers')).json();$('#rvsel').innerHTML=rs.map(x=>`<option value="${+x.id}">${esc(x.name)}</option>`).join('');
    $('#rvh').innerHTML=(r.reviews||[]).map(v=>`<div class="p-2 rounded ${v.decision==='valide'?'bg-green-100 text-green-800':v.decision?'bg-yellow-100 text-yellow-800':'bg-slate-100 text-slate-700'}">${v.decision==='valide'?'✅':v.decision?'✏️':'⏳'} <b>${esc(v.submitter)} → ${esc(v.reviewer)}</b> ${esc(v.message||'')}${v.comment?`<br>💬 ${esc(v.comment)}`:`<br><i>${esc(T.pending)}</i>`}</div>`).join('');
    $('#fl').innerHTML=r.files.map(x=>`<button type="button" class="btn2" data-pv="${+x.id}" data-mime="${esc(x.mime)}">📎 ${esc(x.orig_name)}</button>`).join('');}
  $('#m').classList.remove('hidden');
}
document.addEventListener('click',async e=>{
  const b=e.target.closest('button');
  if(e.target.id==='pv'||e.target.closest('[data-close]')&&e.target.closest('#m')){$('#m').classList.add('hidden');}
  if(e.target.id==='pv')$('#pv').classList.add('hidden');
  if(!b)return;
  if(b.id==='add')openForm();
  if(b.dataset.ed)openForm(b.dataset.ed);
  if(b.dataset.del&&confirm(T.confirm)){await post('delete',{id:b.dataset.del});toast(T.deleted);load();}
  if(b.dataset.rv)openForm(b.dataset.rv,b.dataset.rid);
  if(b.id==='rvsend'||b.dataset.dec){const fd=new FormData($('#form'));fd.append('csrf',CSRF);let act='submit';
    if(b.id==='rvsend'){fd.append('reviewer_id',$('#rvsel').value);fd.append('message',$('#rvmsg').value);}else{act='review';fd.append('decision',b.dataset.dec);}
    const r=await (await fetch('api.php?action='+act,{method:'POST',body:fd})).json();if(r.ok){$('#m').classList.add('hidden');toast(T.saved);load();inbox();}else toast(T.err,'err');}
  if(b.dataset.pv&&!/pdf|image/.test(b.dataset.mime)){location='file.php?id='+(+b.dataset.pv);return;}
  if(b.dataset.pv){const u='file.php?id='+(+b.dataset.pv);$('#pvb').innerHTML=b.dataset.mime==='application/pdf'?`<iframe class="w-full h-full" src="${u}"></iframe>`:`<img class="mx-auto max-h-full" src="${u}">`;$('#pv').classList.remove('hidden');}
});
document.addEventListener('change',async e=>{if(e.target.dataset.st){await post('status',{id:e.target.dataset.st,status:e.target.value});toast(T.updated);load();}});
$('#form').addEventListener('submit',async e=>{e.preventDefault();
  const r=await (await fetch('api.php?action=save',{method:'POST',body:new FormData(e.target)})).json();
  if(r.ok){$('#m').classList.add('hidden');toast(T.saved);load();}else toast(T.err,'err');});
load();

async function inbox(){const d=await (await fetch('api.php?action=inbox')).json();
 const todo=d.todo.length?`<div class="card p-4"><h3 class="font-semibold mb-2">📥 ${esc(T.todo)} (${d.todo.length})</h3>${d.todo.map(v=>`<div class="flex justify-between gap-2 py-2 border-t"><span><b>${esc(v.num)}</b> ${esc(v.subject)}<br><small>${esc(v.submitter)} — ${esc(v.message||'')}</small></span><button class="btn" data-rv="${+v.courrier_id}" data-rid="${+v.id}">${esc(T.examine)}</button></div>`).join('')}</div>`:'';
 const fb=d.feedback.length?`<div class="card p-4"><h3 class="font-semibold mb-2">💬 ${esc(T.feedback)}</h3>${d.feedback.slice(0,5).map(v=>`<div class="flex justify-between gap-2 py-2 border-t"><span>${v.decision==='valide'?'✅':'✏️'} <b>${esc(v.num)}</b><br><small>${esc(v.reviewer)}: ${esc(v.comment)}</small></span><button class="btn2" data-ed="${+v.courrier_id}">${esc(T.edit)}</button></div>`).join('')}</div>`:'';
 $('#inbox').innerHTML=todo+fb;}
inbox();

const op=new URLSearchParams(location.search).get('open');if(op)openForm(+op);
if(new URLSearchParams(location.search).get('new'))openForm();

// Annuaire des correspondants : auto-complétion du champ Expéditeur / Destinataire
(()=>{const i=document.querySelector('#form [name=party]'),dl=$('#dirlist');if(!i||!dl)return;let t2;
 i.addEventListener('input',()=>{clearTimeout(t2);t2=setTimeout(async()=>{try{const d=await (await fetch('api.php?action=directory&q='+encodeURIComponent(i.value.trim()))).json();dl.innerHTML=d.map(x=>'<option value="'+esc(x.name)+'">').join('');}catch(e){}},200);});
 i.addEventListener('focus',()=>i.dispatchEvent(new Event('input')));})();
