document.addEventListener('DOMContentLoaded', () => {
 const root = document.documentElement;
 root.classList.toggle('tiny-dark', root.dataset.tinyColorMode === 'dark');
 const button = document.querySelector('.menu-btn');
 const menu = document.querySelector('#main-menu');
 const searchButton = document.querySelector('.tiny-search-toggle');
 const searchPanel = document.querySelector('#tiny-search-panel');
 let closeSearch = () => {};
 if (button && menu) {
  button.hidden = false;
  const setOpen = open => {
   menu.hidden = !open;
   button.setAttribute('aria-expanded', String(open));
   button.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
   button.querySelector('span').textContent = open ? '×' : '☰';
  };
  setOpen(false);
  button.addEventListener('click', () => { const open = menu.hidden; if (open) closeSearch(); setOpen(open); });
  document.addEventListener('keydown', event => {
   if (event.key === 'Escape' && !menu.hidden) { setOpen(false); button.focus(); }
  });
 }
 if (searchButton && searchPanel) {
  const input = searchPanel.querySelector('input[type="search"]');
  searchButton.hidden = false;
  const setSearchOpen = open => {
   searchPanel.hidden = !open;
   searchButton.setAttribute('aria-expanded', String(open));
   searchButton.setAttribute('aria-label', open ? 'Close search' : 'Open search');
   if (open && input) input.focus();
  };
  closeSearch = () => setSearchOpen(false);
  searchButton.addEventListener('click', () => {
   const open = searchPanel.hidden;
   if (open && menu && !menu.hidden && button) button.click();
   setSearchOpen(open);
  });
  document.addEventListener('keydown', event => {
   if (event.key === 'Escape' && !searchPanel.hidden) { setSearchOpen(false); searchButton.focus(); }
  });
 }
});
document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('#main-menu li').forEach((li,index)=>{
 const sub=Array.from(li.children).find(el=>el.matches('ul'));if(!sub)return;
 const link=Array.from(li.children).find(el=>el.matches('a'));const btn=document.createElement('button');btn.type='button';btn.className='submenu-toggle';btn.textContent='+';btn.setAttribute('aria-label','Open submenu for '+(link?.textContent||''));sub.id='tiny-submenu-'+index;btn.setAttribute('aria-controls',sub.id);btn.setAttribute('aria-expanded','false');sub.hidden=true;(link||li.firstChild).after(btn);
 btn.addEventListener('click',()=>{const open=sub.hidden;sub.hidden=!open;btn.setAttribute('aria-expanded',String(open));btn.textContent='+';btn.setAttribute('aria-label',(open?'Close':'Open')+' submenu for '+(link?.textContent||''));});
 li.addEventListener('keydown',e=>{if(e.key==='Escape'&&!sub.hidden){e.stopPropagation();sub.hidden=true;btn.setAttribute('aria-expanded','false');btn.textContent='+';btn.focus();}});
 });
});
