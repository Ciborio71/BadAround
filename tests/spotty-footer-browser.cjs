const {chromium}=require('playwright-core');const assert=require('node:assert/strict');
(async()=>{const browser=await chromium.launch({executablePath:process.env.CHROME_BIN||'/usr/bin/google-chrome',args:['--no-sandbox']});try{
 const page=await browser.newPage();await page.goto('http://127.0.0.1:8765/spotty-footer-fixture.html');
 for(const width of [1440,1024,768,375]){
  await page.setViewportSize({width,height:1100});const cta=page.locator('.ba-footer-spotty__cta'),art=page.locator('.ba-footer-spotty__art');
  await art.scrollIntoViewIfNeeded();await art.evaluate(el=>el.decode());
  assert.equal(await cta.getAttribute('href'),'https://badaround.it/sentinelle/');assert.equal(await art.getAttribute('loading'),'lazy');assert.equal(await art.getAttribute('alt'),'');
  assert.equal((await page.locator('#ba-footer-spotty-title').innerText()).replace(/\s+/g,' '),'AIUTA SPOTTY, LA TUA SENTINELLA DI QUARTIERE');assert.equal(await cta.innerText(),'Diventa una sentinella');
  assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'no overflow '+width);
  const box=await page.locator('.ba-footer-spotty').boundingBox(),main=await page.locator('.ba-footer-main').boundingBox(),legal=await page.locator('.ba-footer-bottom').boundingBox();
  assert(Math.abs(main.x-legal.x)<1,'footer alignment '+width);assert(box.x>=main.x&&box.x+box.width<=main.x+main.width+1,'Spotty inside footer');if(width>1100){const nav=await page.locator('.ba-footer-nav').boundingBox();assert(box.x>=nav.x+nav.width,'Spotty in right column');}
  const image=await art.boundingBox(),heading=await page.locator('#ba-footer-spotty-title').boundingBox();assert(heading.y+heading.height<=image.y+1,'heading above image');assert(Math.abs(image.width/image.height-1.5)<.01,'uncropped image');const button=await cta.boundingBox();assert(button.y>=image.y&&button.y+button.height<=image.y+image.height*.45,'CTA overlay above map');assert(button.x+button.width<=image.x+image.width*.52,'CTA left of face');if(width>1100){const nav=await page.locator('.ba-footer-nav h2').first().boundingBox();assert(Math.abs(heading.y-nav.y)<2,'heading aligned with navigation');}
  await page.evaluate(()=>{document.body.tabIndex=-1;document.body.focus();window.scrollTo(0,0)});for(let i=0;i<20;i++){await page.keyboard.press('Tab');if(await cta.evaluate(el=>el===document.activeElement))break;}assert(await cta.evaluate(el=>el===document.activeElement),'CTA reachable by Tab');
  assert.equal(await cta.evaluate(el=>getComputedStyle(el).outlineStyle),'solid');
  await page.route('https://badaround.it/sentinelle/',r=>r.fulfill({contentType:'text/html',body:'<h1>Sentinelle</h1>'}));
  if(width===1440||width===375){await page.evaluate(()=>document.activeElement.blur());await page.locator('.ba-site-footer').screenshot({path:`spotty-footer-${width}.png`});}
  console.log('PASS Spotty footer',width);
 }
 await page.locator('.ba-footer-spotty__cta').focus();await page.keyboard.press('Enter');await page.waitForURL('https://badaround.it/sentinelle/');console.log('PASS CTA destination via keyboard');
}finally{await browser.close()}})().catch(e=>{console.error(e);process.exit(1)});
