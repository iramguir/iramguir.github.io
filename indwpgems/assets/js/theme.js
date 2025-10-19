'use strict';
(function(){
  // Mobile nav toggle
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.primary-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Cookie bar
  const cookieBar = document.querySelector('.cookie-bar');
  const cookieAccepted = (window.indwpgems && window.indwpgems.cookieAccepted === '1');
  if (cookieBar && !cookieAccepted) {
    cookieBar.classList.add('show');
    const btn = document.getElementById('cookie-accept');
    if (btn) {
      btn.addEventListener('click', () => {
        const d = new Date();
        d.setTime(d.getTime() + (365*24*60*60*1000));
        document.cookie = 'indwpgems_cookie_ok=1; expires=' + d.toUTCString() + '; path=/; SameSite=Lax';
        cookieBar.classList.remove('show');
      });
    }
  }
})();
