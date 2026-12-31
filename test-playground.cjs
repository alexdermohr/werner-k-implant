const {chromium}=require('@playwright/test'),assert=require('node:assert/strict'),fs=require('fs');(async()=>{
const b=await chromium.launch({executablePath:process.env.CHROME_BIN || undefined,headless:true,args:['--disable-dev-shm-usage']});let p,w;
try{
const ctx=await b.newContext({viewport:{width:1360,height:940},colorScheme:'light'});p=await ctx.newPage();p.setDefaultTimeout(7500);const log=console.log;const base='https://alexdermohr.github.io/werner-k-implant/';const shot=async()=>log((await p.screenshot({type:'jpeg',quality:40})).toString('base64'));
p.on('pageerror',e=>log('PageError',e.message.slice(0,200)));p.on('response',x=>{if(x.status()>=400)log('HTTP',x.status(),x.url().slice(0,115))});p.on('console',m=>{if(m.type()==='error'&&!m.text().includes('Permissions policy violation: unload'))log('console',m.text().slice(0,180))});p.on('requestfailed',r=>{if(!r.failure()?.errorText.includes('ABORTED'))log(r.url().slice(0,110),r.failure()?.errorText)});
const sleep=ms=>p.waitForTimeout(ms);const frames=()=>p.frames().map(f=>f.url().slice(0,130));const find=async(sel,ms=18000)=>{let end=Date.now()+ms;while(Date.now()<end){for(let f of p.frames())if(!f.isDetached()&&await f.locator(sel).count().catch(()=>0))return f;await sleep(175)}throw Error("Missing "+sel)};
await p.goto(base,{waitUntil:'load'});await p.setViewportSize({width:390,height:844});const launcher=p.locator('a.wp-start').first();assert.ok(await launcher.isVisible());
const destination=new URL(await launcher.getAttribute('href'));assert.equal(destination.origin,'https://playground.wordpress.net');assert.equal(destination.searchParams.get('storage'),'temp');
const [win]=await Promise.all([ctx.waitForEvent('page'),launcher.click()]);p=win;p.setDefaultTimeout(10500);await p.setViewportSize({width:1380,height:950});log('Einstieg über Pages');w=await find('body.wp-admin .wrap .widefat',75000);log(w.url().slice(0,125),(await w.innerText('.wrap')).slice(0,380));await w.waitForLoadState('load',{timeout:25000});const links=await w.locator('.widefat tr td:first-child a').evaluateAll(as=>as.map(a=>a.href));log('links',links.length);
async function edit(i){await w.goto(links[i],{waitUntil:'domcontentloaded'});await w.waitForFunction(()=>window.wp?.data?.select('core/editor')?.getCurrentPostId()&&wp.data.select('core/block-editor').getBlocks().length>0,null,{timeout:16000});await sleep(420);const info=await w.evaluate(()=>{let a=wp.data.select('core/block-editor').getBlocks();return [wp.data.select('core/editor').getEditedPostAttribute('title'),a.length,a.filter(b=>!b.isValid).map(b=>[b.name,b.attributes.className,b.originalContent?.slice(0,175)])]});log(i,JSON.stringify(info));return info}
async function saveEdit(i){
 const before=await edit(i);assert.deepEqual(before[2],[]);
 const payload=await w.evaluate(async ()=>{
 const ed=wp.data.select('core/editor'),act=wp.data.dispatch('core/editor'),blocks=wp.data.select('core/block-editor').getBlocks(),dispatch=wp.data.dispatch('core/block-editor');
 const upload=async(blob,name)=>{const f=new FormData();f.append('file',blob,name);return await wp.apiFetch({path:'/wp/v2/media',method:'POST',body:f})};
 const canvas=document.createElement('canvas');canvas.width=400;canvas.height=220;const draw=canvas.getContext('2d');draw.fillStyle='#153962';draw.fillRect(0,0,400,220);draw.fillStyle='#fff';draw.font='30px sans-serif';draw.fillText('Testmotiv',80,125);
 const img=await upload(await new Promise(res=>canvas.toBlob(res)),'testmotiv.png');
 const update=(type,attrs)=>dispatch.updateBlockAttributes(blocks.find(b=>b.name==='core/'+type).clientId,attrs);
 act.editPost({featured_media:img.id});
 act.editPost({title:'Redaktionstest '+ed.getCurrentPostId()});
 update('paragraph',{content:'Entwurf im Browser getestet.'});
 await act.savePost();
 return [ed.getCurrentPost().link,ed.isEditedPostDirty(),ed.didPostSaveRequestSucceed(),img.id];
 });
 log('SAVE',payload);assert.equal(payload[2],true);assert.equal(payload[1],false);
 const after=await edit(i);assert.deepEqual(after[2],[]);assert.ok(after[0].startsWith('Redaktionstest'));
 await w.goto(payload[0],{waitUntil:'domcontentloaded'}).catch(()=>{});w=await find('main h1');await w.waitForFunction(()=>Array.from(document.images).some(x=>x.src.includes('testmotiv')&&x.naturalWidth>0),null,{timeout:8500});await sleep(240);const content=await w.locator('main').innerText();log('FRONT',content.slice(0,116));
 assert.ok(content.includes('Redaktionstest')&&content.includes('Entwurf im Browser getestet.'));
 assert.ok(await w.evaluate(()=>Array.from(document.images).some(x=>x.src.includes('testmotiv')&&x.naturalWidth>0)));

 log('SPEICHERN UND ANSICHT OK');
}
assert.equal(links.length,64);
await p.setViewportSize({width:390,height:844});await sleep(330);
assert.ok(await w.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+2));
await w.locator('.wrap > p .button-primary').click();
await w.waitForURL(/page=ki-sprachen/);await w.waitForSelector('.wrap table thead');
assert.equal(await w.locator('.wrap tbody tr').count(),22);
assert.equal(await w.locator('.wrap tbody a').count(),64);
await w.locator('.wrap .button').first().click();await w.waitForURL(/missing=1/);
assert.equal(await w.locator('.wrap tbody tr').count(),2);log('22 Gruppen, 64 Seiten, 2 Lücken');
await p.setViewportSize({width:1350,height:910});
for(const i of [0,19,41,62]){
 await saveEdit(i);
 if(i===19){
  await w.locator('#find').click();await w.fill('input[type=search]','Entwurf im Browser');
  // The index excludes the homepage.
  const matches=w.locator('.results a:visible');
  assert.equal(await matches.count(),1);
  assert.ok((await matches.first().getAttribute('href')).endsWith('/4fit-tin/'));
  await w.locator('#searchbox button').click();await w.locator('#searchbox').waitFor({state:'hidden'});
  await w.locator('.langs a[lang="en"]').click();await w.waitForURL('**/en/4fit-tin/');
  assert.ok(!(await w.innerText('main')).includes('Redaktionstest'));
  await w.locator('.langs a[lang="ru"]').click();await w.waitForURL('**/ru/knie/');
  log('Suche, Sprachtrennung und Gruppenrückfall OK');
 }
}
log('PASS')}catch(e){console.error(e.message.slice(0,450));for(const f of p.frames())console.error(f.url().slice(0,115),(await f.locator('body').innerText({timeout:500}).catch(()=>'-')).slice(0,295));process.exitCode=1}finally{await b.close()}})()
