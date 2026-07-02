(function() {
  'use strict';

  var s = typeof rgStrings !== 'undefined' ? rgStrings : {};
  var ajax = typeof rgAjax !== 'undefined' ? rgAjax : {};

  // ─── Typewriter ───
  var tw = document.getElementById('typewriterText');
  if (tw) {
    var phrases = ['Transform your body.', 'Build real muscle.', 'Lose fat today.', 'Push your limits.', 'Change your life.'];
    var idx = 0, charIdx = 0, dir = 1, tid;
    function typeCycle() {
      var p = phrases[idx];
      if (dir === 1) {
        if (charIdx < p.length) {
          tw.textContent = p.slice(0, ++charIdx);
          tid = setTimeout(typeCycle, 55);
        } else {
          dir = -1;
          tid = setTimeout(typeCycle, 2000);
        }
      } else {
        if (charIdx > 0) {
          tw.textContent = p.slice(0, --charIdx);
          tid = setTimeout(typeCycle, 30);
        } else {
          dir = 1;
          idx = (idx + 1) % phrases.length;
          tid = setTimeout(typeCycle, 300);
        }
      }
    }
    typeCycle();
  }

  // ─── Cursor glow ───
  var glow = document.getElementById('cursorGlow');
  if (glow) {
    document.addEventListener('mousemove', function(e) {
      glow.style.left = e.clientX + 'px';
      glow.style.top = e.clientY + 'px';
    });
  }

  // ─── Header scroll ───
  var header = document.getElementById('header');
  if (header) {
    window.addEventListener('scroll', function() {
      header.classList.toggle('scrolled', window.scrollY > 60);
    });
  }

  // ─── Mobile nav ───
  var hamburger = document.getElementById('hamburger');
  var mobileNav = document.getElementById('mobileNav');
  var overlay = document.getElementById('overlay');
  var closeNav = document.getElementById('closeNav');

  if (hamburger && mobileNav) {
    function toggleNav() {
      var active = mobileNav.classList.toggle('active');
      hamburger.classList.toggle('active');
      if (overlay) overlay.classList.toggle('active');
      hamburger.setAttribute('aria-expanded', active);
      mobileNav.setAttribute('aria-hidden', !active);
      document.body.style.overflow = active ? 'hidden' : '';
    }
    hamburger.addEventListener('click', toggleNav);
    if (overlay) overlay.addEventListener('click', toggleNav);
    if (closeNav) closeNav.addEventListener('click', toggleNav);
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && mobileNav.classList.contains('active')) toggleNav();
    });
    mobileNav.querySelectorAll('a').forEach(function(a) {
      a.addEventListener('click', function() {
        if (mobileNav.classList.contains('active')) toggleNav();
      });
    });
  }

  // ─── Counters ───
  var counters = document.querySelectorAll('[data-count-to]');
  if (counters.length) {
    var counted = false;
    var co = new IntersectionObserver(function(entries) {
      entries.forEach(function(e) {
        if (e.isIntersecting && !counted) {
          counted = true;
          counters.forEach(function(el) {
            var target = parseInt(el.getAttribute('data-count-to'));
            if (isNaN(target)) return;
            var current = 0;
            var step = Math.max(1, Math.floor(target / 50));
            var ci = setInterval(function() {
              current += step;
              if (current >= target) { current = target; clearInterval(ci); }
              el.textContent = current + (target < 100 ? '' : '+');
            }, 25);
          });
        }
      });
    }, { threshold: 0.3 });
    co.observe(counters[0].closest('.strip') || document.body);
  }

  // ─── FAQ ───
  document.querySelectorAll('.faq-question').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var item = this.closest('.faq-item');
      if (item.classList.contains('active')) {
        item.classList.remove('active');
      } else {
        document.querySelectorAll('.faq-item.active').forEach(function(i) { i.classList.remove('active'); });
        item.classList.add('active');
      }
    });
  });

  // ─── Scroll reveal ───
  var ro = new IntersectionObserver(function(entries) {
    entries.forEach(function(e) {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        ro.unobserve(e.target);
      }
    });
  }, { threshold: 0.15 });
  document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale').forEach(function(el) {
    ro.observe(el);
  });

  // ─── Contact form ───
  var contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      var btn = contactForm.querySelector('button');
      var orig = btn.innerHTML;
      var msg = document.getElementById('contactMsg');
      var fd = new FormData();
      fd.append('action', 'rg_send_contact');
      fd.append('_ajax_nonce', ajax.nonce || '');
      fd.append('name', contactForm.querySelector('[name="name"]').value);
      fd.append('email', contactForm.querySelector('[name="email"]').value);
      fd.append('message', contactForm.querySelector('[name="message"]').value);
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> ' + (s.sending || 'Sending...');
      fetch(ajax.url, { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(function(d) {
          if (d.success) {
            msg.textContent = d.success === true ? (s.sent || 'Message sent!') : d.data;
            msg.className = 'form-message is-success';
            contactForm.reset();
          } else {
            msg.textContent = d.data || s.error || 'Error';
            msg.className = 'form-message is-error';
          }
          btn.innerHTML = orig;
          btn.disabled = false;
          msg.style.display = 'block';
          setTimeout(function() { msg.style.display = 'none'; }, 4000);
        })
        .catch(function() {
          msg.textContent = s.error || 'Error';
          msg.className = 'form-message is-error';
          msg.style.display = 'block';
          btn.innerHTML = orig;
          btn.disabled = false;
          setTimeout(function() { msg.style.display = 'none'; }, 4000);
        });
    });
  }

  // ─── Booking form ───
  var bookingForm = document.getElementById('bookingForm');
  if (bookingForm) {
    bookingForm.addEventListener('submit', function(e) {
      e.preventDefault();
      var btn = bookingForm.querySelector('button');
      var orig = btn.innerHTML;
      var msg = document.getElementById('bookingMsg');
      var inputs = bookingForm.querySelectorAll('input, select');
      var fd = new FormData();
      fd.append('action', 'rg_send_booking');
      fd.append('_ajax_nonce', ajax.nonce || '');
      fd.append('date', inputs[0].value);
      fd.append('time', inputs[1].value);
      fd.append('name', inputs[2].value);
      fd.append('email', inputs[3].value);
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> ' + (s.sending || 'Sending...');
      fetch(ajax.url, { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(function(d) {
          if (d.success) {
            msg.textContent = s.bookingSent || 'Confirmed!';
            msg.className = 'form-message is-success';
            bookingForm.reset();
          } else {
            msg.textContent = d.data || s.error || 'Error';
            msg.className = 'form-message is-error';
          }
          btn.innerHTML = orig;
          btn.disabled = false;
          msg.style.display = 'block';
          setTimeout(function() { msg.style.display = 'none'; }, 4000);
        })
        .catch(function() {
          msg.textContent = s.error || 'Error';
          msg.className = 'form-message is-error';
          msg.style.display = 'block';
          btn.innerHTML = orig;
          btn.disabled = false;
          setTimeout(function() { msg.style.display = 'none'; }, 4000);
        });
    });
  }

  // ─── i18n ───
  var translations = {
    es: {
      'nav-home': 'Inicio',
      'nav-portfolio': 'Resultados',
      'nav-contact': 'Contacto',
      'nav-join': 'Únete Ahora',
      'footer-desc': 'Transforma tu cuerpo. Construye fuerza real. Cambia tu vida con coaching personalizado de Reali Gomez.',
      'footer-quick': 'Enlaces',
      'footer-contact': 'Contacto',
      'footer-address': 'Chicago, Illinois',
      'footer-legal': 'Legal',
      'footer-privacy': 'Privacidad',
      'footer-terms': 'Términos',
      'footer-rights': 'Todos los derechos reservados.'
    }
  };

  function applyLang(lang) {
    var t = translations[lang];
    if (!t) return;
    document.querySelectorAll('[data-i18n]').forEach(function(el) {
      var key = el.getAttribute('data-i18n');
      if (t[key]) {
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
          el.setAttribute('placeholder', t[key]);
        } else {
          el.textContent = t[key];
        }
      }
    });
    document.documentElement.lang = lang === 'es' ? 'es-MX' : 'en-US';
  }

  var langBtn = document.getElementById('langSwitch');
  var langBtnMob = document.getElementById('langSwitchMobile');
  var currentLang = 'en';

  function toggleLang(e) {
    e.preventDefault();
    currentLang = currentLang === 'en' ? 'es' : 'en';
    applyLang(currentLang);
    if (langBtn) langBtn.textContent = currentLang === 'es' ? 'EN' : 'ES';
    if (langBtnMob) langBtnMob.textContent = currentLang === 'es' ? 'EN' : 'ES';
    try { localStorage.setItem('rg_lang', currentLang); } catch(e) {}
  }

  if (langBtn) langBtn.addEventListener('click', toggleLang);
  if (langBtnMob) langBtnMob.addEventListener('click', toggleLang);

  var saved = localStorage.getItem('rg_lang');
  if (saved === 'es') {
    currentLang = 'es';
    applyLang('es');
    if (langBtn) langBtn.textContent = 'EN';
    if (langBtnMob) langBtnMob.textContent = 'EN';
  }
})();
