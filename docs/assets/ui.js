const get = s => document.querySelector(s);
const toggle = (btn,on) => {
  btn.setAttribute('aria-expanded',String(on));
  const el=document.getElementById(btn.getAttribute('aria-controls'));
  if(btn.id==='expand') el.hidden=!on;
  else el.classList.toggle('open',on);
};
const menu=get('.menu'), expand=get('#expand'), dialog=get('dialog'), field=get('input[type=search]');
const closeNav=()=>{toggle(expand,false);toggle(menu,false)};
for(const b of [menu,expand]) b.onclick=()=>{
  const opening=b.getAttribute('aria-expanded')==='false';
  toggle(b,opening);
  if(b===menu) toggle(expand,false);
  if(b===expand && opening && !matchMedia('(max-width: 930px)').matches) get('#dropdown a').focus();
};
document.addEventListener('keydown',e=>{
  if(e.key==='Escape'&&!dialog.open){
    if(!get('#dropdown').hidden){toggle(expand,false);expand.focus()}
    else if(get('#sections').classList.contains('open')){closeNav();menu.focus()}
  }
});
for(const event of ['click','focusin']) document.addEventListener(event,e=>{if(!e.target.closest('.mast'))closeNav()});
matchMedia('(max-width: 930px)').addEventListener('change',closeNav);
const options=[...document.querySelectorAll('.results a')];
const clean=s=>s.toLocaleLowerCase().replace(/ä/g,'a').replace(/ö/g,'o').replace(/ü/g,'u').normalize('NFD').replace(/[^\p{L}\d]/gu,'');
const filter=()=>{
  const query=clean(field.value);
  for(const a of options)a.hidden=!clean(a.textContent).includes(query);
  get('.results p').hidden=options.some(a=>!a.hidden);
  get('.results').scrollTop=0;
};
field.oninput=filter;
field.onkeydown=e=>{if(e.key==='Enter')get('.results a:not([hidden])')?.click()};
for(const b of document.querySelectorAll('#find,[data-search]'))b.onclick=()=>{
  closeNav();field.value='';filter();dialog.showModal();field.focus();
};
get('dialog button').onclick=()=>dialog.close();
dialog.onclick=e=>{if(e.target===dialog)dialog.close()};
