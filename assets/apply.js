(function () {
  'use strict';
  /* nav background after scrolling */
  var nav = document.getElementById('nav2');
  var onScroll = function () { nav.classList.toggle('scrolled', window.scrollY > 30); };
  onScroll(); window.addEventListener('scroll', onScroll, { passive: true });

  /* reveal on scroll */
  var io = new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
  }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
  document.querySelectorAll('[data-r]').forEach(function (el) { io.observe(el); });

  /* thank-you page: personalise, and count the conversion once */
  var ty = document.getElementById('tyText');
  if (ty) {
    var d = null; try { d = JSON.parse(sessionStorage.getItem('ct_apply') || 'null'); } catch (x) {}
    if (d && d.name) ty.textContent = ty.dataset.tpl.replace('{name}', d.name).replace('{whatsapp}', d.whatsapp || '');
    if (d && d.fresh) {
      if (window.fbq) window.fbq('track', 'SubmitApplication');
      d.fresh = 0; try { sessionStorage.setItem('ct_apply', JSON.stringify(d)); } catch (x) {}
    }
  }

  /* form */
  var form = document.getElementById('applyForm');
  if (!form) return;
  var EMAIL = /^[^@\s]+@[^@\s]+\.[^@\s]+$/, LINK = /^(https?:\/\/)?[^\s.]+\.[^\s]{2,}/i;
  function check(box) {
    var k = box.dataset.k, radios = box.querySelectorAll('input[type=radio]');
    if (radios.length) return box.querySelector('input:checked') ? '' : 'Please pick one.';
    var el = box.querySelector('.inp'), v = (el.value || '').trim();
    if (!v) return 'This one is required.';
    if (k === 'email' && !EMAIL.test(v)) return 'That email does not look right.';
    if (k === 'whatsapp' && v.replace(/\D/g, '').length < 10) return 'Enter a full number, with country code if outside India.';
    if ((k === 'portfolio' || k === 'video') && !LINK.test(v)) return 'Paste a full link, for example https://youtu.be/…';
    return '';
  }
  function show(box, msg) {
    box.querySelector('.invalid-feedback').textContent = msg;
    var el = box.querySelector('.inp'); if (el) el.classList.toggle('is-invalid', !!msg);
  }
  form.addEventListener('change', function (e) {
    var box = e.target.closest('.fld'); if (!box) return;
    if (e.target.type === 'radio') box.querySelectorAll('.ap-opts label').forEach(function (l) { l.classList.toggle('on', l.querySelector('input').checked); });
    if (box.querySelector('.invalid-feedback').textContent) show(box, check(box));
  });
  // clear a field's error as soon as it is fixed (no checks on blur: a layout jump there can swallow the next click)
  form.addEventListener('input', function (e) {
    var box = e.target.closest('.fld');
    if (box && box.querySelector('.invalid-feedback').textContent && !check(box)) show(box, '');
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var err = document.getElementById('formError'); err.textContent = '';
    var first = null;
    form.querySelectorAll('.fld').forEach(function (box) { var m = check(box); show(box, m); if (m && !first) first = box; });
    if (first) { first.scrollIntoView({ behavior: 'smooth', block: 'center' }); return; }
    var btn = document.getElementById('sendBtn'); btn.disabled = true; btn.textContent = 'Sending…';
    var fd = new FormData(form);
    fetch(form.action, { method: 'POST', body: fd, credentials: 'same-origin', headers: { Accept: 'application/json' } })
      .then(function (r) { return r.json().catch(function () { return { ok: false, blocked: r.status }; }); })
      .then(function (res) {
        if (res.ok) {
          try { sessionStorage.setItem('ct_apply', JSON.stringify({ name: (fd.get('name') || '').trim().split(' ')[0], whatsapp: (fd.get('whatsapp') || '').trim(), fresh: 1 })); } catch (x) {}
          location.href = '/applied';
          return;
        }
        if (res.errors) Object.keys(res.errors).forEach(function (k) { var b = form.querySelector('.fld[data-k="' + k + '"]'); if (b) show(b, 'Please check this one.'); });
        else if (res.blocked) { err.innerHTML = 'Our server could not accept this application (error ' + res.blocked + '). Please apply through <a href="https://forms.gle/5BU1DbhDMW6pL6V16" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline">our Google Form</a> instead. Sorry for the trouble.'; }
        else err.textContent = res.error || 'Could not send your application. Please try again.';
        btn.disabled = false; btn.textContent = 'Send application';
      })
      .catch(function () { err.textContent = 'Could not send. Check your internet and try again.'; btn.disabled = false; btn.textContent = 'Send application'; });
  });
})();
