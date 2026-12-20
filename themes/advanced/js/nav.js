(function(){
  var b=document.getElementById('burger'), m=document.getElementById('menu');
  if(!b||!m) return;
  function set(open){
    m.hidden=!open;
    b.classList.toggle('on', open);
    b.setAttribute('aria-expanded', open?'true':'false');
    document.body.style.overflow = open ? 'hidden' : '';
  }
  b.addEventListener('click', function(){ set(m.hidden); });
  m.addEventListener('click', function(e){ if(e.target.tagName==='A'||e.target===m) set(false); });
  document.addEventListener('keydown', function(e){ if(e.key==='Escape') set(false); });
})();
