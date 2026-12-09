// Run against an isolated, seeded test database only. See docs/TESTING.md.
const {chromium}=require(process.env.PLAYWRIGHT_MODULE || 'playwright');
const assert=require('node:assert/strict');
(async()=>{
 const browser=await chromium.launch({channel:'msedge',headless:true});
 const base=process.env.SAFETRACE_TEST_URL;
 assert(base,'Set SAFETRACE_TEST_URL to the isolated test server');
 try {
  const reporter=await browser.newPage(),staff=await browser.newPage(),errors=[];
  for(const p of [reporter,staff]){p.setDefaultTimeout(60000);p.on('pageerror',e=>errors.push(e.message))}
  await reporter.goto(base+'/report');
  const token=await reporter.locator('#report-form [name=_token]').inputValue();
  const category=await reporter.locator('[name=category] option').nth(1).textContent();
  const data={_token:token,category,narrative:'SIMULASI PENGUJIAN: kejadian fiktif untuk pemeriksaan alur.',incident_time:'Tidak ingat tanggal pasti',incident_context:'Ruang simulasi'};
  let res=await reporter.request.post(base+'/report',{form:data,headers:{Accept:'application/json'}});
  assert.equal(res.status(),422);assert((await res.json()).errors.good_faith);
  res=await reporter.request.post(base+'/report',{form:{...data,good_faith:'1',website:'bot.example'},headers:{Accept:'application/json'}});
  assert.equal(res.status(),422);assert((await res.json()).errors.website);
  await reporter.locator('[name=category]').selectOption(category);
  for(const n of ['narrative','incident_time','incident_context'])await reporter.locator(`[name=${n}]`).fill(data[n]);
  await reporter.locator('[name=good_faith]').check();await reporter.locator('[name=urgent]').check();
  await reporter.locator('[data-next]').click();await reporter.locator('[data-send]').click();
  await reporter.locator('#saved-access').check();await reporter.locator('#open-case').click();
  const text=await reporter.locator('body').innerText();const id=text.match(/Referensi kasus ([0-9A-Z]{26})/)[1];
  await staff.goto(base+'/staff/login');await staff.locator('[name=email]').fill('satgas@safetrace.test');await staff.locator('[name=password]').fill('DemoSafeTrace!2026');await staff.locator('#staff-login').evaluate(f=>f.requestSubmit());
  await staff.waitForURL(base+'/staff');await staff.goto(base+'/staff/cases/'+id);
  assert.equal(await staff.locator('[name=priority]').inputValue(),'high');
  const endpoint=base+'/staff/cases/'+id+'/transition';
  const csrf=await staff.locator('form[action$="/transition"] [name=_token]').inputValue();
  const decision={_token:csrf,reason:'INTERNAL-ONLY-TEST',public_update:'Mohon lengkapi konteks kejadian simulasi.',priority:'high',urgency_reviewed:'1'};
  const post=async data=>staff.request.post(endpoint,{form:{...decision,...data},headers:{Accept:'application/json'}});
  res=await post({status:'verified'});assert.equal(res.status(),422);assert((await res.json()).errors.relevant);
  res=await post({status:'handling',relevant:'1',sufficient:'1'});assert.equal(res.status(),422);
  res=await post({status:'waiting',public_update:''});assert.equal(res.status(),422);
  await staff.locator('[name=status]').selectOption('waiting');
  assert(await staff.locator('[data-review-checks]').isHidden());
  await staff.locator('[name=urgency_reviewed]').check();await staff.locator('[name=reason]').fill(decision.reason);await staff.locator('[name=public_update]').fill(decision.public_update);
  await staff.getByRole('button',{name:'Perbarui status'}).click();await staff.getByText('Status diperbarui.',{exact:true}).waitFor();
  await reporter.reload();assert((await reporter.locator('body').innerText()).includes(decision.public_update));assert(!(await reporter.locator('body').innerText()).includes(decision.reason));
  await reporter.locator('[name=message]').fill('SIMULASI: keterangan tambahan telah diberikan.');await reporter.getByRole('button',{name:/Kirim pesan/}).click();
  for(const status of ['verified','handling','resolved','received','closed']){
   res=await post({status,relevant:'1',sufficient:'1',public_update:'SIMULASI keputusan '+status});assert(res.ok(),status+': '+res.status());
  }
  await reporter.reload();assert((await reporter.locator('body').innerText()).includes('SIMULASI keputusan closed'));
  const rt=await reporter.locator('[name=_token]').first().inputValue();
  res=await reporter.request.post(base+'/case/message',{form:{_token:rt,message:'should fail'},headers:{Accept:'application/json'}});assert.equal(res.status(),409);
  await staff.reload();assert.equal(await staff.locator('[name=status] option').count(),1);
  await staff.setViewportSize({width:390,height:844});
  assert(await staff.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));
  await staff.screenshot({path:'.runtime/triage-mobile.png',fullPage:true});
  const nojs=await browser.newContext({javaScriptEnabled:false});const plain=await nojs.newPage();await plain.goto(base+'/report');assert(await plain.locator('[name=good_faith]').isVisible());assert(await plain.locator('[data-send]').isVisible());await nojs.close();
  assert.deepEqual(errors,[]);console.log('PASS: form validation, honeypot, urgent priority, review enforcement, early clarification, private notes, reporter reply, resolution, reopening, closing, read-only terminal state, mobile and no-JS form.');
 }finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
