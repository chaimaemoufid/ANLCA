<?php require 'config.php';require 'layout.php';need();
$sv=$pdo->query("SELECT id,name_$DB n FROM services")->fetchAll();$ag=$pdo->query('SELECT id,name FROM users WHERE active=1 ORDER BY name')->fetchAll();
function opts($rows,$k='n'){$h='<option value="">'.t('none').'</option>';foreach($rows as $r)$h.='<option value="'.$r['id'].'">'.e($r[$k]).'</option>';return $h;}
head(t('courriers'));?>
<div id="inbox" class="grid md:grid-cols-2 gap-3 mb-4"></div>
<div class="flex flex-wrap gap-2 items-end mb-4 print:hidden">
<input class="inp f !w-56" name="q" placeholder="<?=t('search')?>">
<select class="inp f !w-auto" name="type"><option value=""><?=t('type')?></option><option value="arrive"><?=t('arrive')?></option><option value="depart"><?=t('depart')?></option></select>
<select class="inp f !w-auto" name="status"><option value=""><?=t('status')?></option><?php foreach(statuses() as $s)echo "<option value=$s>".t($s).'</option>';?></select>
<select class="inp f !w-auto" name="service_id"><option value=""><?=t('service')?></option><?php foreach($sv as $r)echo '<option value="'.$r['id'].'">'.e($r['n']).'</option>';?></select>
<input class="inp f !w-auto" type="date" name="from" title="<?=t('from')?>"><input class="inp f !w-auto" type="date" name="to" title="<?=t('to')?>">
<span class="flex-1"></span><a class="btn2" id="xcsv" href="export.php?format=csv">CSV</a><a class="btn2" id="xpdf" target="_blank" href="export.php?format=pdf">PDF</a>
<button class="btn" id="add">+ <?=t('add')?></button></div>
<div class="overflow-x-auto card"><table class="w-full text-sm"><thead class="thead-g"><tr>
<?php foreach(['num','type','date','party','subject','service','status','actions'] as $h)echo '<th class="th">'.t($h).'</th>';?></tr></thead><tbody id="rows"></tbody></table></div>

<div id="m" class="hidden fixed inset-0 bg-black/50 z-50 overflow-auto p-4"><form id="form" class="card max-w-2xl mx-auto p-5 grid grid-cols-2 gap-3">
<input type="hidden" name="id"><input type="hidden" name="csrf" value="<?=csrf()?>">
<label><?=t('type')?><select class="inp" name="type" required><option value="arrive"><?=t('arrive')?></option><option value="depart"><?=t('depart')?></option></select></label>
<label><?=t('date')?><input class="inp" type="date" name="date_courrier" required></label>
<label class="col-span-2"><?=t('party')?><input class="inp" name="party" maxlength="200" required list="dirlist" autocomplete="off"><datalist id="dirlist"></datalist></label>
<label class="col-span-2"><?=t('subject')?><input class="inp" name="subject" maxlength="300" required></label>
<label><?=t('service')?><select class="inp" name="service_id"><?=opts($sv)?></select></label>
<label><?=t('agent')?><select class="inp" name="agent_id"><?=opts($ag,'name')?></select></label>
<label><?=t('archive')?><input class="inp" name="archive_location" maxlength="150"></label>
<label><?=t('due')?><input class="inp" type="date" name="due_date"></label>
<label class="col-span-2"><?=t('linked')?><select class="inp" name="linked_id" id="linked"></select></label>
<label><?=t('priority')?><select class="inp" name="priority"><option value="normale"><?=t('normale')?></option><option value="urgent"><?=t('urgent')?></option><option value="tres_urgent"><?=t('tres_urgent')?></option></select></label>
<label><?=t('channel')?><select class="inp" name="channel"><option value=""><?=t('none')?></option><option value="poste"><?=t('poste')?></option><option value="email"><?=t('ch_email')?></option><option value="main"><?=t('main')?></option><option value="autre"><?=t('autre')?></option></select></label>
<label><?=t('ref_ext')?><input class="inp" name="ref_ext" maxlength="80"></label>
<label><?=t('pages')?><input class="inp" type="number" name="pages" min="1" max="9999"></label>
<label class="col-span-2 flex items-center gap-2"><input type="checkbox" name="confidential" value="1"> <?=t('confidential')?></label>
<label class="col-span-2"><?=t('notes')?><textarea class="inp" name="notes" rows="2" maxlength="1000"></textarea></label>
<label class="col-span-2"><?=t('files')?> (PDF/Word/Excel/JPG/PNG ≤10MB)<input class="inp" type="file" name="files[]" multiple accept=".pdf,.jpg,.jpeg,.png,.docx,.xlsx"></label>
<div class="col-span-2 flex flex-wrap gap-2" id="fl"></div>
<div class="col-span-2 hidden border-t pt-3 space-y-2" id="rv"><b><?=t('history')?></b><div id="rvh" class="text-sm space-y-1"></div>
<div id="rvs" class="flex flex-wrap gap-2 items-end"><select class="inp !w-auto" id="rvsel"></select><input class="inp !w-64" id="rvmsg" maxlength="300" placeholder="<?=t('message')?>"><button type="button" class="btn" id="rvsend">📤 <?=t('submit_rv')?></button></div>
<div id="rvd" class="hidden space-y-2"><input type="hidden" name="review_id"><textarea class="inp" name="comment" rows="3" placeholder="<?=t('comment')?>"></textarea>
<div class="flex gap-2"><button type="button" class="btn" data-dec="valide">✅ <?=t('valide')?></button><button type="button" class="btn2" data-dec="a_corriger">✏️ <?=t('a_corriger')?></button></div></div></div>

<div class="col-span-2 flex gap-2 justify-end"><button type="button" class="btn2" data-close><?=t('cancel')?></button><button class="btn"><?=t('save')?></button></div></form></div>
<div id="pv" class="hidden fixed inset-0 bg-black/70 z-[60] p-4" data-close><div class="bg-white h-full max-w-4xl mx-auto rounded-xl overflow-auto p-2" id="pvb"></div></div>
<script>window.I18N=<?=json_encode(['st'=>array_map('t',array_combine(statuses(),statuses())),'edit'=>t('edit'),'del'=>t('delete'),'confirm'=>t('confirm_del'),'arrive'=>t('arrive'),'depart'=>t('depart'),'priv'=>priv(),'none'=>t('none'),'prio'=>['normale'=>t('normale'),'urgent'=>t('urgent'),'tres_urgent'=>t('tres_urgent')],'todo'=>t('todo'),'saved'=>t('saved'),'follow'=>t('follow'),'label'=>t('label'),'err'=>t('err'),'deleted'=>t('deleted'),'updated'=>t('updated'),'loading'=>t('loading'),'examine'=>t('examine'),'feedback'=>t('feedback'),'pending'=>t('pending'),'valide'=>t('valide'),'a_corriger'=>t('a_corriger')],JSON_UNESCAPED_UNICODE)?>;window.CSRF=<?=json_encode(csrf())?>;</script>
<script src="assets/app.js?v=<?=filemtime(__DIR__."/assets/app.js")?>"></script><?php foot();
