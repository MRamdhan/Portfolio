import React, {useEffect, useState} from 'react'
import {createRoot} from 'react-dom/client'
import localProjects from './projects.json'
import localPortfolio from './portfolio.json'
import Badge from './Badge'
import './style.css'

const fallback = {...localPortfolio, projects:localProjects}
const api = import.meta.env.VITE_PORTFOLIO_API ?? (import.meta.env.DEV?'http://127.0.0.1:8000/api/portfolio':'')
const SKILLS_PER_PAGE = 5
const MOBILE_SKILLS_QUERY = '(max-width:520px)'

function Arrow(){
  return <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" aria-hidden="true"><path d="M5 19 19 5M6 5h13v13"/></svg>
}

function Navigation({projects,skills,experiences}){
  const [open,setOpen] = useState(false)
  const sections = {Experienced:experiences.length,Project:projects.length,Skills:skills.length,Contact:true}
  return <header onKeyDown={e=>{if(e.key==='Escape') setOpen(false)}} onBlur={e=>{if(!e.currentTarget.contains(e.relatedTarget)) setOpen(false)}}>
    <div className="wrap bar">
      <a className="logo" href="#" onClick={()=>setOpen(false)}><img src="./mark.svg" alt=""/>MRamdhan</a>
      <button aria-label="Menu" aria-expanded={open} aria-controls="links" onClick={()=>setOpen(!open)}>{open?'×':'☰'}</button>
      <nav id="links" className={open?'open':''}>
        {Object.keys(sections).filter(label=>sections[label]).map(label=>
          <a key={label} href={'#'+label.toLowerCase()} onClick={()=>setOpen(false)}>{label==="Experienced"?"Experience":label==="Project"?"Projects":label}</a>)}
      </nav>
    </div>
  </header>
}

function Typing({role}){
  const [text,setText] = useState(role)
  useEffect(()=>{
    if(matchMedia('(prefers-reduced-motion: reduce)').matches) return
    let i=role.length, step=-1, timer
    function tick(){
      i+=step
      setText(role.slice(0,i))
      if(i===0 || i===role.length) step*=-1
      timer=setTimeout(tick,i===role.length?3200:step===1?105:55)
    }
    timer=setTimeout(tick,3500)
    return ()=>clearTimeout(timer)
  },[])
  return <p className="role" aria-label={role}><span aria-hidden="true">{text}</span></p>
}

function Hero({profile,socials}){
  return <section className="wrap hero" id="hero">
    <div className="intro">
      <p className="hello">Hello Everyone <img width="22" src="./asset/hi.webp" alt="👋"/></p>
      <h1>{profile.first_name}<br/><span>{profile.last_name}</span></h1>
      <Typing key={profile.role} role={profile.role}/>
      <div className="actions"><a className="action" href={profile.cv} target="_blank" rel="noopener">Open CV <Arrow/></a>
        {socials.filter(([name])=>name!=='instagram').reverse().map(([name,url])=><a key={name} href={url} target="_blank" rel="noopener"><img src={"./"+name+".svg"} alt=""/>{name==="github"?"GitHub":"LinkedIn"}</a>)}
      </div>
    </div>
    <div className="portrait">
      <svg className="orbit" viewBox="0 0 500 500" aria-hidden="true">
        {Array.from({length:16},(_,i)=><ellipse key={i} cx="250" cy="250" rx={235-i*4} ry={230-i*8} transform={'rotate('+(i*4-30)+' 250 250)'}/>)}
      </svg>
      <Badge/>
    </div>
  </section>
}

function Heading({index,children}){
  return <h2><span aria-hidden="true">{index}</span>{children}</h2>
}

function Experience({experiences}){
  if(!experiences.length) return null
  return <section className="band" id="experienced">
    <div className="wrap block">
      <Heading index="01">Experience</Heading>
      <div className="services">
        {experiences.map(({title,image,description})=><article key={title}><img src={image} alt=""/><h3>{title}</h3>
          <p>{description}</p></article>)}
      </div>
    </div>
  </section>
}

function Projects({projects}){
  if(!projects.length) return null
  return <section className="wrap block" id="project">
    <Heading index="02">Projects</Heading>
    <div className="projects">
      {projects.map(({title,image,url,demo,tags,description})=>
        <article key={title}>
          <div className="cover"><img loading="lazy" decoding="async" fetchPriority="low" src={image} alt={title}/></div>
          <h3>{url||demo?<a href={url||demo} target="_blank" rel="noopener">{title}<Arrow/></a>:title}</h3>
          {url&&demo&&<a href={demo} target="_blank" rel="noopener">Live demo</a>}
          <small>{tags.join('   +   ')}</small>
          <p>{description}</p>
        </article>)}
    </div>
  </section>
}

function Skills({skills}){
  const [isMobile,setIsMobile] = useState(()=>window.matchMedia(MOBILE_SKILLS_QUERY).matches)
  const [page,setPage] = useState(0)
  const [showAll,setShowAll] = useState(false)

  useEffect(()=>{
    const media = window.matchMedia(MOBILE_SKILLS_QUERY)
    const handleChange = event => {
      setIsMobile(event.matches)
      setPage(0)
      setShowAll(false)
    }
    media.addEventListener('change',handleChange)
    return ()=>media.removeEventListener('change',handleChange)
  },[])

  const pageCount = Math.ceil(skills.length / SKILLS_PER_PAGE)
  const currentPage = Math.min(page,pageCount-1)
  const start = currentPage*SKILLS_PER_PAGE+1
  const end = Math.min(skills.length,(currentPage+1)*SKILLS_PER_PAGE)
  const visibleSkills = !isMobile||showAll ? skills : skills.slice(start-1,end)

  return <section className="band" id="skills">
    <div className="wrap block">
      <Heading index="03">Skills &amp; Tools</Heading>
      <ul id="skills-list">{visibleSkills.map(([name,icon,level='Expert'])=>
        <li key={name}><img loading="lazy" src={icon} alt=""/>{name}<small>{level}</small></li>)}</ul>
      {isMobile&&pageCount>1&&<div className="skills-controls">
        {!showAll&&<div className="skills-pager" role="group" aria-label="Skills pagination">
          <button type="button" className="skills-arrow" aria-label="Previous skills page" aria-controls="skills-list" disabled={currentPage===0} onClick={()=>setPage(Math.max(0,currentPage-1))}>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
          </button>
          <div className="skills-pages">
            {Array.from({length:pageCount},(_,i)=>
              <button key={i} type="button" className={i===currentPage?'page active':'page'} aria-label={'Skills page '+(i+1)} aria-controls="skills-list" aria-current={i===currentPage?'page':undefined} onClick={()=>setPage(i)}>{i+1}</button>)}
          </div>
          <button type="button" className="skills-arrow" aria-label="Next skills page" aria-controls="skills-list" disabled={currentPage===pageCount-1} onClick={()=>setPage(Math.min(pageCount-1,currentPage+1))}>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
          </button>
        </div>}
        <div className="skills-load">
          <span className="skills-count" aria-live="polite">{showAll?'Showing all '+skills.length:'Showing '+start+'–'+end+' of '+skills.length}</span>
          <button type="button" className="skills-all" aria-controls="skills-list" onClick={()=>setShowAll(value=>!value)}>{showAll?'Show less':'Show all '+skills.length}</button>
        </div>
      </div>}
    </div>
  </section>
}

function Contact({profile}){
  return <section className="wrap block" id="contact">
    <Heading index="04">Contact Me</Heading>
    <div className="contact">
      <form action="https://formspree.io/f/manwveek" method="POST">
        <input name="name" placeholder="Name" aria-label="Name" autoComplete="name" required/>
        <input name="email" type="email" placeholder="Email" aria-label="Email" autoComplete="email" required/>
        <textarea name="message" placeholder="Message" aria-label="Message" rows="6" required/>
        <button className="action">Send Message <Arrow/></button>
      </form>
      <dl>
        <dt>Country</dt><dd>{profile.country}</dd>
        <dt>Phone</dt><dd><a href={'tel:'+profile.phone.replace(/[^\d+]/g,'')}>{profile.phone}</a></dd>
        <dt>Email</dt><dd><a href={'mailto:'+profile.email}>{profile.email}</a></dd>
      </dl>
    </div>
  </section>
}

function App(){
  const [data,setData] = useState(api?null:fallback)
  useEffect(()=>{
    if(!api) return
    const controller = new AbortController()
    const timeout = setTimeout(()=>controller.abort(),6000)
    fetch(api,{signal:controller.signal,headers:{Accept:'application/json'}})
      .then(response=>{
        if(!response.ok) throw new Error(`CMS ${response.status}`)
        return response.json()
      })
      .then(result=>{
        if(!result.profile?.role || !['socials','projects','skills','experiences'].every(key=>Array.isArray(result[key])) ||
          !result.projects.every(item=>Array.isArray(item.tags))) throw new Error('Invalid portfolio')
        setData(result)
      })
      .catch(()=>setData(fallback))
      .finally(()=>clearTimeout(timeout))
    return ()=>{clearTimeout(timeout);controller.abort()}
  },[])
  if(!data) return <main className="wrap block" role="status">Loading portfolio…</main>
  const {profile,socials,projects,skills,experiences} = data
  return <>
    <Navigation projects={projects} skills={skills} experiences={experiences}/>
    <main><Hero profile={profile} socials={socials}/><Experience experiences={experiences}/><Projects projects={projects}/>{skills.length>0&&<Skills skills={skills}/>}<Contact profile={profile}/></main>
    <footer><div className="wrap end"><strong>Stay in <em>touch</em></strong>
      <div>{socials.map(([name,url])=><a key={name} href={url} target="_blank" rel="noopener"><img src={'./'+name+'.svg'} alt={name}/></a>)}
      </div><a href="#" className="up">Back to top <Arrow/></a></div>
    </footer>
  </>
}

createRoot(document.getElementById('root')).render(<App/>)


