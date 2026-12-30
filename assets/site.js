/* ChatturAi site behaviour: video posters, forms, dial codes, booking flow. */
(function () {
  'use strict';

  /* ── hero showreel: poster stays until the Mux player is ready ── */
  var hero = document.getElementById('heroMuxVideo');
  if (hero && hero.dataset.src) {
    hero.addEventListener('load', function () {
      hero.classList.add('is-loaded');
      var p = document.getElementById('heroPoster');
      if (p) p.style.display = 'none';
    }, { once: true });
    hero.src = hero.dataset.src;
  }

  /* ── lower videos: load the real player only on click ── */
  document.addEventListener('click', function (e) {
    var b = e.target.closest && e.target.closest('button[data-src].mux-lite, button[data-src].mux-lite--testimonial');
    if (!b) return;
    var f = document.createElement('iframe');
    f.src = b.dataset.src;
    f.title = b.dataset.title || 'Video';
    f.allow = 'accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture';
    f.allowFullscreen = true;
    b.replaceWith(f);
  });

  /* ── portfolio filter: highlight the section you jumped to ── */
  var jumps = document.querySelectorAll('[data-jump]');
  jumps.forEach(function (a) {
    a.addEventListener('click', function () {
      jumps.forEach(function (x) { x.classList.toggle('on', x === a); });
    });
  });

  /* ── country dial codes (same list as the old site) ── */
  var C = [["US","1","United States"],["GB","44","United Kingdom"],["IN","91","India"],["CA","1","Canada"],["AU","61","Australia"],["AE","971","UAE"],["SA","966","Saudi Arabia"],["SG","65","Singapore"],["DE","49","Germany"],["FR","33","France"],["NL","31","Netherlands"],["ES","34","Spain"],["IT","39","Italy"],["IE","353","Ireland"],["CH","41","Switzerland"],["SE","46","Sweden"],["NO","47","Norway"],["DK","45","Denmark"],["FI","358","Finland"],["BE","32","Belgium"],["AT","43","Austria"],["PT","351","Portugal"],["PL","48","Poland"],["CZ","420","Czechia"],["GR","30","Greece"],["RO","40","Romania"],["HU","36","Hungary"],["NZ","64","New Zealand"],["ZA","27","South Africa"],["NG","234","Nigeria"],["KE","254","Kenya"],["EG","20","Egypt"],["MA","212","Morocco"],["GH","233","Ghana"],["TZ","255","Tanzania"],["BR","55","Brazil"],["MX","52","Mexico"],["AR","54","Argentina"],["CL","56","Chile"],["CO","57","Colombia"],["PE","51","Peru"],["JP","81","Japan"],["KR","82","South Korea"],["CN","86","China"],["HK","852","Hong Kong"],["TW","886","Taiwan"],["TH","66","Thailand"],["VN","84","Vietnam"],["ID","62","Indonesia"],["MY","60","Malaysia"],["PH","63","Philippines"],["PK","92","Pakistan"],["BD","880","Bangladesh"],["LK","94","Sri Lanka"],["NP","977","Nepal"],["IL","972","Israel"],["TR","90","Turkey"],["QA","974","Qatar"],["KW","965","Kuwait"],["BH","973","Bahrain"],["OM","968","Oman"],["JO","962","Jordan"],["LB","961","Lebanon"],["RU","7","Russia"],["UA","380","Ukraine"],["IS","354","Iceland"],["LU","352","Luxembourg"]];
  var TZ = {"Asia/Kolkata":"IN","Asia/Calcutta":"IN","Asia/Dubai":"AE","Asia/Riyadh":"SA","Asia/Singapore":"SG","Asia/Tokyo":"JP","Asia/Seoul":"KR","Asia/Shanghai":"CN","Asia/Hong_Kong":"HK","Asia/Taipei":"TW","Asia/Bangkok":"TH","Asia/Jakarta":"ID","Asia/Kuala_Lumpur":"MY","Asia/Manila":"PH","Asia/Karachi":"PK","Asia/Dhaka":"BD","Asia/Colombo":"LK","Asia/Kathmandu":"NP","Asia/Jerusalem":"IL","Asia/Istanbul":"TR","Europe/London":"GB","Europe/Dublin":"IE","Europe/Paris":"FR","Europe/Berlin":"DE","Europe/Amsterdam":"NL","Europe/Madrid":"ES","Europe/Rome":"IT","Europe/Zurich":"CH","Europe/Stockholm":"SE","Europe/Oslo":"NO","Europe/Copenhagen":"DK","Europe/Helsinki":"FI","Europe/Brussels":"BE","Europe/Vienna":"AT","Europe/Lisbon":"PT","Europe/Warsaw":"PL","Europe/Prague":"CZ","Europe/Athens":"GR","Europe/Bucharest":"RO","Europe/Budapest":"HU","Europe/Moscow":"RU","Europe/Kiev":"UA","Europe/Kyiv":"UA","America/New_York":"US","America/Chicago":"US","America/Denver":"US","America/Phoenix":"US","America/Los_Angeles":"US","America/Anchorage":"US","Pacific/Honolulu":"US","America/Toronto":"CA","America/Vancouver":"CA","America/Edmonton":"CA","America/Winnipeg":"CA","America/Mexico_City":"MX","America/Sao_Paulo":"BR","America/Argentina/Buenos_Aires":"AR","America/Santiago":"CL","America/Bogota":"CO","America/Lima":"PE","Australia/Sydney":"AU","Australia/Melbourne":"AU","Australia/Brisbane":"AU","Australia/Perth":"AU","Pacific/Auckland":"NZ","Africa/Johannesburg":"ZA","Africa/Lagos":"NG","Africa/Nairobi":"KE","Africa/Cairo":"EG","Africa/Casablanca":"MA","Africa/Accra":"GH","Africa/Dar_es_Salaam":"TZ"};
  function flag(iso) { return String.fromCodePoint.apply(null, iso.toUpperCase().split('').map(function (c) { return 0x1F1A5 + c.charCodeAt(0); })); }
  function guessCountry() {
    try { var tz = Intl.DateTimeFormat().resolvedOptions().timeZone; if (TZ[tz]) return TZ[tz]; } catch (e) {}
    try { var m = (navigator.language || '').split('-')[1]; if (m && m.length === 2) return m.toUpperCase(); } catch (e) {}
    return 'US';
  }
  var guess = guessCountry();
  document.querySelectorAll('select[data-dial]').forEach(function (sel) {
    var view = sel.parentNode.querySelector('[data-dialview]');
    C.slice().sort(function (a, b) { return a[2].localeCompare(b[2]); }).forEach(function (c) {
      var o = document.createElement('option');
      o.value = '+' + c[1]; o.dataset.iso = c[0];
      o.textContent = flag(c[0]) + '  ' + c[2] + '  +' + c[1];
      if (c[0] === guess) o.selected = true;
      sel.appendChild(o);
    });
    var show = function () { var o = sel.options[sel.selectedIndex]; if (o && view) view.textContent = flag(o.dataset.iso) + '  ' + o.value; };
    sel.addEventListener('change', show); show();
  });

  /* ── forms ── */
  var EMAIL = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;
  function fieldOk(el, form) {
    if (el.type === 'radio') return !!form.querySelector('input[name="' + el.name + '"]:checked');
    var v = (el.value || '').trim();
    if (!v) return !el.required;
    var t = el.dataset.type;
    if (t === 'email') return EMAIL.test(v);
    if (t === 'phone') return v.replace(/\D/g, '').length >= 7;
    if (t === 'url') return /^(https?:\/\/)?[^\s.]+\.[^\s]{2,}/i.test(v);
    return true;
  }
  function validate(form) {
    var first = null;
    form.querySelectorAll('.q').forEach(function (q) {
      var bad = false;
      q.querySelectorAll('input:not([type=hidden]), textarea').forEach(function (el) { if (el.required && !fieldOk(el, form)) bad = true; });
      q.classList.toggle('bad', bad);
      if (bad && !first) first = q;
    });
    if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' });
    return !first;
  }
  function showError(form, msg) {
    var box = form.querySelector('.form-error');
    if (!box) return alert(msg);
    box.textContent = msg; box.hidden = !msg;
  }

  document.querySelectorAll('form.js-form').forEach(function (form) {
    var kind = form.dataset.form;
    var clear = function (e) { var q = e.target.closest('.q'); if (q && q.classList.contains('bad')) q.classList.toggle('bad', false); };
    form.addEventListener('input', clear); form.addEventListener('change', clear);

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      showError(form, '');
      if (!validate(form)) return;
      var btn = form.querySelector('button[type=submit]');
      btn.disabled = true;
      if (kind !== 'book') btn.innerHTML = 'Sending…';
      var loader = document.getElementById('pageLoader');
      var fd = new FormData(form);
      // hosting firewall rejects "https://..." in answers: send links as plain text, without the "https://"
      fd.forEach(function (v, k) { if (typeof v === 'string' && /https?:\/\//i.test(v)) fd.set(k, v.replace(/\bhttps?:\/\//gi, '')); });

      if (kind === 'book') {
        if (loader) loader.classList.add('show');
        var name = (fd.get('name') || '').trim(), parts = name.split(/\s+/);
        var user = { email: (fd.get('email') || '').trim(), phone: (fd.get('phone') || '').trim(), first_name: parts[0], last_name: parts.slice(1).join(' ') };
        if (window.metaEvent) window.metaEvent('Lead', user);
        try { sessionStorage.setItem('chatturai_user', JSON.stringify(user)); } catch (x) {}
      }

      fetch(form.action, { method: 'POST', body: fd, credentials: 'same-origin', headers: { Accept: 'application/json' } })
        .then(function (r) { return r.json().catch(function () { return { ok: false, error: 'Our server could not accept this message (error ' + r.status + '). Please email contact@chatturai.com instead.' }; }); })
        .then(function (res) {
          if (res.ok) {
            if (kind === 'book') { setTimeout(function () { location.href = res.redirect || '/book-a-call/time'; }, 3000); return; }
            if (kind === 'apply' && window.fbq) window.fbq('track', 'SubmitApplication');
            if (kind === 'contact' && window.fbq) window.fbq('track', 'Contact');
            form.style.display = 'none';
            var sent = document.getElementById('sent');
            if (sent) { sent.classList.add('on'); sent.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
            return;
          }
          if (loader) loader.classList.remove('show');
          if (res.errors) {
            Object.keys(res.errors).forEach(function (k) {
              var q = form.querySelector('.q[data-q="' + k + '"]') || (k === 'phone' && form.querySelector('.q[data-q="phone"]'));
              if (q) q.classList.add('bad');
            });
            var f = form.querySelector('.q.bad'); if (f) f.scrollIntoView({ behavior: 'smooth', block: 'center' });
          } else {
            showError(form, res.error || 'Something went wrong. Please try again.');
          }
          resetBtn();
        })
        .catch(function () {
          if (loader) loader.classList.remove('show');
          showError(form, 'Could not send. Check your internet connection and try again.');
          resetBtn();
        });
      function resetBtn() { btn.disabled = false; btn.innerHTML = btn.dataset.label + ' <span class="dot">→</span>'; }
    });
  });

  /* ── step 2: Calendly, prefilled with the details from step 1 ── */
  var cal = document.getElementById('cal');
  if (cal) {
    var qs = new URLSearchParams(location.search);
    var url = cal.dataset.url + (cal.dataset.url.indexOf('?') > -1 ? '&' : '?') + 'hide_gdpr_banner=1' +
      (qs.get('name') ? '&name=' + encodeURIComponent(qs.get('name')) : '') + (qs.get('email') ? '&email=' + encodeURIComponent(qs.get('email')) : '');
    var start = function () {
      if (window.Calendly) window.Calendly.initInlineWidget({ url: url, parentElement: cal });
      else setTimeout(start, 150);
    };
    start();
    window.addEventListener('message', function (e) {
      if (e.data && e.data.event === 'calendly.event_scheduled') location.href = '/booked';
    });
  }
})();
