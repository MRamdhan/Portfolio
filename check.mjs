import {preview} from 'vite'
import {chromium} from 'playwright-core'
import assert from 'node:assert/strict'
const server=await preview({preview:{host:'127.0.0.1',port:4191}})
let browser
try{
  browser=await chromium.launch({channel:'chrome',args:['--enable-unsafe-swiftshader'],headless:true})
  const page=await browser.newPage({reducedMotion:'reduce'})
  page.on('pageerror',e=>console.error(e.message))
  page.on('console',m=>console.log(m.text().slice(0,120)))
  page.on('requestfailed',r=>console.log(r.url().slice(0,100),r.failure()))
  await page.goto(server.resolvedUrls.local[0],{waitUntil:'domcontentloaded'})
  await page.waitForSelector('h1',{timeout:60000})
  await page.waitForSelector('.badge canvas',{timeout:60000})
  await page.evaluate(async()=>{await document.fonts.ready;await Promise.all([...document.images].map(i=>{i.loading='eager';return i.decode()}))})
  assert.equal(await page.locator('.projects article').count(),12)
  assert.equal(await page.locator('li').count(),12)
  assert.equal(await page.locator('.skills-controls').count(),0)
  assert.equal((await page.request.get(await page.locator('.intro a.action').evaluate(a=>a.href))).status(),200)
  for(const width of [1440,1024,768,701,600,390,320]){
    await page.setViewportSize({width,height:850})
    await page.waitForTimeout(250)
    const overflow=await page.evaluate(()=>document.documentElement.scrollWidth-innerWidth)
    console.log(width,overflow,await page.locator('.badge canvas').count())
    assert.equal(overflow,0)
    if(width===1440||width===390||width===768)await page.screenshot({path:'check'+width+'.jpg'})
    if(width<700){
      await page.click('.bar button')
      await page.click('a[href="#contact"]',{timeout:15000})
      assert.equal(await page.locator('nav').isVisible(),false)
      await page.evaluate(()=>window.scrollTo(0,0))
    }
  }
  await page.setViewportSize({width:390,height:844})
  await page.waitForTimeout(250)
  assert.equal(await page.locator('#skills li').count(),5)
  await page.click('button[aria-label="Next skills page"]')
  assert.equal(await page.locator('#skills li').count(),5)
  assert.equal(await page.locator('.skills-pages .page.active').innerText(),'2')
  assert.equal(await page.locator('.skills-count').innerText(),'Showing 6–10 of 12')
  await page.click('.skills-all')
  assert.equal(await page.locator('#skills li').count(),12)
  assert.equal(await page.locator('.skills-count').innerText(),'Showing all 12')
  await page.click('.skills-all')
  assert.equal(await page.locator('#skills li').count(),5)
  await page.setViewportSize({width:1024,height:820})
  for(const id of ['experienced','skills','contact'])await page.locator('#'+id).screenshot({path:'check'+id+'.jpg'})
  let data
  await page.route('https://formspree.io/**',route=>{
    data=[route.request().method(),route.request().url(),route.request().postData()]
    return route.fulfill({body:'ok',contentType:'text/plain'})
  })
  await page.fill('[name=name]','Test')
  await page.fill('[name=email]','test@example.com')
  await page.fill('textarea','Test')
  await page.click('form button')
  assert.deepEqual(data,['POST','https://formspree.io/f/manwveek','name=Test&email=test%40example.com&message=Test'])
  console.log('PASS')
}finally{
  await browser?.close()
  server.httpServer.close()
}



