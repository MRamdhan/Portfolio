import {preview} from 'vite'
import {chromium} from 'playwright-core'
const server=await preview({preview:{host:'127.0.0.1',port:4195}})
const browser=await chromium.launch({channel:'chrome',args:['--enable-unsafe-swiftshader']})
try{
 const p=await browser.newPage({viewport:{width:1280,height:820},reducedMotion:'reduce'})
 p.on('pageerror',e=>console.log(e.message))
 p.on('console',m=>console.log(m.text().slice(0,240)))
 p.on('requestfailed',r=>console.log(r.url().slice(0,80)))
 await p.goto(server.resolvedUrls.local[0])
 for(let width of [1280,390]){
 await p.setViewportSize({width,height:820})
 await p.waitForTimeout(2300)
 console.log(await p.evaluate(()=>[document.body.innerText.slice(0,130),document.querySelector('h1')?.outerHTML,document.querySelector('.badge')?.outerHTML.slice(0,300)]))
 await p.screenshot({path:'check'+width+'.jpg',quality:90,timeout:60000})
 const box=await p.locator('.badge canvas').first().boundingBox({timeout:5000})
 if(width===1280&&box){
 let x=box.x+box.width/2,y=box.y+box.height*.56
 await p.mouse.move(x,y)
 await p.mouse.down()
 await p.mouse.move(x+60,y+10,{steps:4})
 console.log('drag',await p.locator('canvas').first().evaluate(el=>el.style.cursor))
 await p.mouse.up()
 }
 }
}finally{await browser.close();server.httpServer.close()}
