// Run with Node.js, Playwright and a local Chromium installation.
const { chromium } = require('@playwright/test');
const assert = require('node:assert/strict');
const base = process.argv[2] || 'https://alexdermohr.github.io/werner-k-implant/';
(async () => {
  const browser = await chromium.launch({executablePath:process.env.CHROME_BIN || undefined, headless:true});
  try {
    const p=await browser.newPage({viewport:{width:1440,height:910}});
    p.setDefaultTimeout(5000);
    const faults=[];
    p.on('pageerror',err=>faults.push(err.message));
    p.on('response',r=>{if(r.status()>=400)faults.push(r.status()+' '+new URL(r.url()).pathname)});
    const go=async path=>{const r=await p.goto(base+path,{waitUntil:'load'}); assert.equal(r.status(),200)};
    const route=async path=>{await p.waitForURL(base+path);await p.locator('h1').waitFor()};
    const size=async width=>{
     await p.setViewportSize({width,height:844});
     const result=await p.evaluate(()=>document.documentElement.scrollWidth-window.innerWidth);
     assert.ok(result<2,p.url()+' overflow '+result+'px at '+width);
    };
    await go('');
    assert.equal(await p.locator('.editor').count(),new URL(base).hostname.endsWith('.ts.net')?1:0);
    await p.click('#expand');await p.click('#dropdown a[href$="knie/"]');await route('knie/');
    await p.click('.entries a[href$="4fit-tin/"]');await route('4fit-tin/');
    await p.click('.langs [lang=en]');await route('en/4fit-tin/');
    await p.click('.langs [lang=ru]');await route('ru/knie/');
    await size(375);await p.click('.menu');await p.click('#expand');await p.click('#dropdown a[href$="huefte/"]');await route('ru/huefte/');
    await p.click('.langs [lang=de]');await route('huefte/');
    await p.click('#find');await p.fill('dialog input','xyzabc123');assert.ok(await p.isVisible('.results p'));
    for(const [term,route] of [['Hüfte','huefte'],['Huefte','huefte'],['TiN','4fit-tin'],['Titannitrid','4fit-tin']]){
      await p.fill('dialog input',term);
      assert.ok(await p.isVisible('.results a[href$="'+route+'/"]'),term);
    }
    await p.fill('dialog input','4 fit');await p.click('.results a[href$="4fit/"]');await route('4fit/');
    await p.click('header .brand');await route('');
    await p.click('.hero a');await route('produkte/');
    await p.click('[data-search]');await p.keyboard.press('Escape');assert.equal(await p.isVisible('dialog'),false);
    console.log('Navigation, menu, language fallback, search, empty state and Escape OK');
    for(const path of ['','ru/','en/','produkte/','4fit-tin/','patienten/','ru/unternehmen/','ru/knie/','en/aktuelles/']){
     await go(path);
     for(const width of [320,375,430,700,768,930,931,1024,1440])await size(width);
     assert.ok(await p.evaluate(()=>Array.from(document.images).every(i=>i.complete&&i.naturalWidth>0)));
    }
    assert.deepEqual(faults,[]);
    console.log('81 viewport checks and image loads OK');
  } finally { await browser.close(); }
})().catch(err=>{console.error(err); process.exitCode=1;});
