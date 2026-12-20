(function(){
  var nav=document.getElementById('nav');
  var onScroll=function(){ nav.classList.toggle('stuck', window.scrollY>40); };
  onScroll(); window.addEventListener('scroll', onScroll, {passive:true});

  var io=new IntersectionObserver(function(es){
    es.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } });
  },{threshold:.08,rootMargin:'0px 0px -6% 0px'});
  document.querySelectorAll('.rv').forEach(function(el,i){
    el.style.transitionDelay=(Math.min(i%3,2)*80)+'ms'; io.observe(el);
  });
})();
