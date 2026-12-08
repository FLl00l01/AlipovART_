/* ===========================================================================
   AlipovART — interactions
   =========================================================================== */
(function () {
  'use strict';

  /* ---- Авто-заполнение data-text на .grad/.brand-3d/.chrome-text ----- */
  document.querySelectorAll('.grad, .brand-3d, .chrome-text').forEach(function (el) {
    if (!el.hasAttribute('data-text')) {
      el.setAttribute('data-text', el.textContent.trim());
    }
  });

  var topbar  = document.getElementById('topbar');
  var contact = document.getElementById('contact');

  /* ---- Топбар: фон при скролле + уезжает вверх только когда контакт у верха ---- */
  function onScroll() {
    if (window.scrollY > 40) topbar.classList.add('scrolled');
    else topbar.classList.remove('scrolled');

    // Прячем топбар только когда блок «контакт» подъехал к самому верху —
    // это и есть «переход на блок контакта», а не первое касание снизу.
    if (contact) {
      var rect = contact.getBoundingClientRect();
      var headerH = topbar.offsetHeight || 80;
      if (rect.top <= headerH + 30) {
        topbar.classList.add('hide');
      } else {
        topbar.classList.remove('hide');
      }
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---- Появление секций при скролле ---- */
  var reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var ro = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('in'); ro.unobserve(e.target); }
      });
    }, { threshold: 0.12 });
    reveals.forEach(function (el) { ro.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('in'); });
  }

  /* ---- Видео-кружок (как на conversionway.ru) ---- */
  var bubble   = document.getElementById('videoBubble');
  var video    = document.getElementById('promoVideo');
  var fallback = document.getElementById('videoFallback');
  var closeBtn = document.getElementById('videoClose');
  var hasVideo = false;

  // Показываем кружок после небольшой задержки
  setTimeout(function () { bubble.classList.add('show'); }, 1400);

  // Центрируем кружок у подвала
  window.addEventListener('scroll', function () {
    var scrollBottom = window.scrollY + window.innerHeight;
    var pageHeight   = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
    bubble.classList.toggle('at-bottom', scrollBottom >= pageHeight - 140);
  }, { passive: true });

  // Проверяем, есть ли реально видеофайл
  video.addEventListener('loadeddata', function () {
    hasVideo = true;
    fallback.style.display = 'none';
    video.play().catch(function () {});
  });
  video.addEventListener('error', function () {
    fallback.style.display = 'flex';
  });
  // пробуем загрузить
  try { video.load(); } catch (e) {}

  bubble.addEventListener('click', function (e) {
    if (e.target === closeBtn) return;
    if (!bubble.classList.contains('expanded')) {
      bubble.classList.add('expanded');
      if (hasVideo) { video.muted = false; video.play().catch(function () {}); }
    }
  });
  closeBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    bubble.classList.remove('expanded');
    video.muted = true;
  });

  /* ---- Cookie ---- */
  var cookie = document.getElementById('cookie');
  var okBtn  = document.getElementById('cookieOk');
  try {
    if (!localStorage.getItem('aa_cookie_ok')) {
      setTimeout(function () { cookie.classList.add('show'); }, 2200);
    }
  } catch (e) { setTimeout(function () { cookie.classList.add('show'); }, 2200); }
  okBtn.addEventListener('click', function () {
    cookie.classList.remove('show');
    try { localStorage.setItem('aa_cookie_ok', '1'); } catch (e) {}
  });

  /* ---- Форма заявки (без перезагрузки страницы) ---- */
  var form = document.getElementById('leadForm');
  var note = document.getElementById('formNote');
  if (form) {
    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      note.className = 'form-note';
      note.textContent = '';

      if (!form.consent.checked) {
        note.className = 'form-note err';
        note.textContent = 'Необходимо согласие на обработку персональных данных.';
        return;
      }
      var btn = form.querySelector('button[type=submit]');
      var old = btn.textContent;
      btn.disabled = true; btn.textContent = 'Отправляем…';

      fetch('send.php', { method: 'POST', body: new FormData(form) })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (d && d.ok) {
            note.className = 'form-note ok';
            note.textContent = 'Спасибо! Заявка отправлена — мы свяжемся с вами в ближайшее время.';
            form.reset();
          } else {
            note.className = 'form-note err';
            note.textContent = (d && d.error) || 'Не удалось отправить. Напишите нам в мессенджер.';
          }
        })
        .catch(function () {
          note.className = 'form-note err';
          note.textContent = 'Ошибка сети. Напишите нам в мессенджер или позвоните.';
        })
        .finally(function () { btn.disabled = false; btn.textContent = old; });
    });
  }

  /* ---- Параллакс RGB-оболочки от движения мыши (десктоп) ---- */
  if (window.matchMedia('(pointer:fine)').matches) {
    var orbs = document.querySelectorAll('.orb');
    window.addEventListener('mousemove', function (e) {
      var x = (e.clientX / window.innerWidth - 0.5);
      var y = (e.clientY / window.innerHeight - 0.5);
      orbs.forEach(function (o, i) {
        var k = (i + 1) * 14;
        o.style.marginLeft = (x * k) + 'px';
        o.style.marginTop  = (y * k) + 'px';
      });
    }, { passive: true });
  }
})();
