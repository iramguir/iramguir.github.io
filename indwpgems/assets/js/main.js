(function(){
  // Sticky header shadow toggle
  const header = document.querySelector('.site-header');
  const cookieBar = document.getElementById('ind-cookie');
  const btnAccept = document.getElementById('ind-cookie-accept');

  const onScroll = () => {
    if (!header) return;
    if (window.scrollY > 4) header.classList.add('is-scrolled');
    else header.classList.remove('is-scrolled');
  };
  window.addEventListener('scroll', onScroll, {passive:true});
  onScroll();

  // Cookie notice
  function cookieAccepted(){
    try { return window.localStorage.getItem('indwpgems_cookie') === '1'; } catch(e){ return document.cookie.indexOf('indwpgems_cookie=1') !== -1; }
  }
  function acceptCookie(){
    try { window.localStorage.setItem('indwpgems_cookie','1'); } catch(e){ document.cookie = 'indwpgems_cookie=1;path=/;max-age=' + (60*60*24*365); }
    if (cookieBar) cookieBar.classList.add('hidden');
  }
  if (cookieBar){
    if (cookieAccepted()) cookieBar.classList.add('hidden');
    if (btnAccept) btnAccept.addEventListener('click', acceptCookie);
  }
})();
