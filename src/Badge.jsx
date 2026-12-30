import {useEffect,useState} from 'react'

// Portrait silhouette in the original 2208 × 2208 coordinate space of me.png.
const portrait = `M132 2208 L164 2060 Q230 1820 316 1498 Q323 1440 378 1439
L656 1348 Q762 1295 806 1286 L851 1232 L873 1197 L871 1157 Q831 1093 825 1025
Q787 1043 766 950 Q719 808 777 816 L754 755 L746 650 Q743 586 814 527
Q808 493 894 454 Q861 433 993 396 L951 363 L1018 389
Q1270 347 1315 452 L1308 491 Q1469 485 1450 610 L1415 728 L1399 810
Q1429 831 1380 967 Q1384 1007 1363 1022 Q1349 1091 1289 1154
L1296 1243 L1324 1286 Q1430 1310 1520 1361 L1740 1429 Q1790 1414 1818 1529
L1888 1711 Q1919 1818 1970 1846 L2023 1937 L2026 2044 L2075 2121 L2088 2208Z`

const ink = '#f2eee6'
const accent = '#d7c2a3'
const font = '"Plus Jakarta Sans Variable",sans-serif'

function ribbon(){
  const canvas=document.createElement('canvas')
  canvas.width=960
  canvas.height=144
  const c=canvas.getContext('2d')
  c.fillStyle='#0e1117'
  c.fillRect(0,0,960,144)
  c.fillStyle='rgba(242,238,230,.12)'
  c.fillRect(0,0,960,3)
  c.fillRect(0,141,960,3)
  c.textBaseline='middle'
  c.fillStyle=ink
  c.font='700 68px '+font
  c.fillText('MRamdhan',155,74)
  c.fillStyle=accent
  c.beginPath()
  c.arc(660,73,5,0,Math.PI*2)
  c.fill()
  c.font='600 54px '+font
  c.fillText('</>',748,73)
  return canvas.toDataURL()
}

function artwork(photo,back=false){
  const canvas=document.createElement('canvas')
  canvas.width=800
  canvas.height=1125
  const c=canvas.getContext('2d')
  function label(text,x,y,size,weight=500,align='center',color=ink){
    c.textAlign=align
    c.textBaseline='alphabetic'
    c.fillStyle=color
    c.font=weight+' '+size+'px '+font
    c.fillText(text,x,y)
  }
  const sky=c.createLinearGradient(60,0,720,1000)
  sky.addColorStop(0,'#090b0f')
  sky.addColorStop(.5,'#18202a')
  sky.addColorStop(1,'#090b0f')
  c.fillStyle=sky
  c.fillRect(0,0,800,1125)
  const glow=c.createRadialGradient(400,390,20,400,420,430)
  glow.addColorStop(0,'rgba(215,194,163,.15)')
  glow.addColorStop(.55,'rgba(215,194,163,.04)')
  glow.addColorStop(1,'rgba(215,194,163,0)')
  c.fillStyle=glow
  c.fillRect(0,0,800,1125)
  if(!back){
    // A muted champagne disc frames the portrait against the midnight background.
    const sun=c.createLinearGradient(0,176,0,770)
    sun.addColorStop(0,'#eadcc4')
    sun.addColorStop(.52,'#c9b493')
    sun.addColorStop(1,'#77664f')
    c.fillStyle=sun
    c.beginPath()
    c.arc(400,474,290,0,2*Math.PI)
    c.fill()
    c.strokeStyle='rgba(215,194,163,.26)'
    c.lineWidth=2
    for(const r of [316,341,367]){
      c.beginPath()
      c.arc(400,474,r,0,2*Math.PI)
      c.stroke()
    }
    c.save()
    c.translate(-113,-24)
    c.scale(.47,.47)
    c.clip(new Path2D(portrait))
    c.drawImage(photo,0,0,2208,2208)
    c.restore()
  }else{
    label('</>',400,462,160,300,'center',accent)
    c.fillStyle=accent
    c.fillRect(376,516,48,3)
    label('github.com/MRamdhan',400,584,32,600)
  }
  const shadow=c.createLinearGradient(0,610,0,1125)
  shadow.addColorStop(0,'rgba(9,11,15,0)')
  shadow.addColorStop(.42,'rgba(9,11,15,.92)')
  shadow.addColorStop(.68,'#090b0f')
  c.fillStyle=shadow
  c.fillRect(0,610,800,515)
  label('MR.',46,91,46,700,'left')
  label('INDONESIA',752,82,18,700,'right','rgba(242,238,230,.68)')
  c.fillStyle=accent
  c.fillRect(48,794,58,3)
  label('Ramdhan Irawan',46,910,62,700,'left')
  label('Fullstack Web Developer',49,956,23,500,'left','rgba(242,238,230,.7)')
  c.fillStyle='rgba(215,194,163,.8)'
  c.fillRect(49,1054,214,3)
  c.fillStyle='rgba(215,194,163,.4)'
  c.fillRect(294,1054,214,3)
  c.fillStyle='rgba(215,194,163,.16)'
  c.fillRect(539,1054,214,3)
  return canvas.toDataURL()
}

export default function Badge(){
  const [faces,setFaces]=useState(null)
  const [Lanyard,setLanyard]=useState(null)
  useEffect(()=>{
    let active=true
    const photo=new Image()
    photo.src='./asset/me.webp'
    const fonts=Promise.all([
      document.fonts.load('300 160px '+font),
      document.fonts.load('500 32px '+font),
      document.fonts.load('700 68px '+font)
    ])
    Promise.all([photo.decode(),fonts]).then(()=>{
      if(active) setFaces([artwork(photo),artwork(photo,true),ribbon()])
    }).catch(console.warn)
    import('./Lanyard').then(module=>{
      if(active) setLanyard(()=>module.default)
    }).catch(()=>console.warn('Three.js unavailable. Showing static badge.'))
    return ()=>{active=false}
  },[])
  return <div className="badge" role="img" aria-label="Ramdhan Irawan, Fullstack Web Developer">
    {faces&&Lanyard&&<Lanyard frontImage={faces[0]} backImage={faces[1]} cardColor="#0d1117"
      size={0.52} strapLength={0.67} strapImage={faces[2]} strapColor="#0d1015" strapWidth={0.66}
      cornerRadius={0.16} finish="matte" breeze={0.24}/>}
    <div className="static"><span>MRamdhan　&lt;/&gt;　MRamdhan</span><img src={faces?.[0]||'./asset/me.webp'} alt="Ramdhan Irawan"/></div>
  </div>
}
