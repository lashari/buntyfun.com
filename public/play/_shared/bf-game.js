/* BuntyFun original games: storage, seeded random, result card and share bridge. */
(function (g) {
  'use strict';
  var B = {};
  B.$ = function (s) { return document.querySelector(s); };
  B.get = function (k, d) { try { var v = localStorage.getItem('bfg_' + k); return v === null ? d : JSON.parse(v); } catch (e) { return d; } };
  B.set = function (k, v) { try { localStorage.setItem('bfg_' + k, JSON.stringify(v)); } catch (e) { /* private mode */ } };
  B.today = function () { var d = new Date(), p = function (n) { return (n < 10 ? '0' : '') + n; }; return p(d.getMonth() + 1) + '-' + p(d.getDate()) + '-' + d.getFullYear(); };
  B.time = function (s) { return Math.floor(s / 60) + ':' + ('0' + s % 60).slice(-2); };
  B.calm = !!(g.matchMedia && g.matchMedia('(prefers-reduced-motion: reduce)').matches);
  /* The BuntyFun page around the game shows the share buttons. Opened alone, use the phone's own share. */
  B.share = function (text) {
    if (g.parent !== g) { g.parent.postMessage({ bfShare: String(text) }, g.location.origin); return; }
    if (navigator.share) navigator.share({ text: text }).catch(function () {});
  };
  /* card({title, text, buttons: [[label, fn, isMain]]}) */
  B.card = function (o) {
    var el = document.querySelector('.over');
    if (!el) { el = document.createElement('div'); el.className = 'over'; document.querySelector('.stage').appendChild(el); }
    el.innerHTML = ''; el.hidden = false;
    var c = document.createElement('div'); c.className = 'card'; c.setAttribute('role', 'dialog'); c.setAttribute('aria-label', o.title);
    var h = document.createElement('h2'); h.textContent = o.title; c.appendChild(h);
    if (o.text) { var p = document.createElement('p'); p.textContent = o.text; c.appendChild(p); }
    var r = document.createElement('div'); r.className = 'row';
    o.buttons.forEach(function (b) {
      var x = document.createElement('button'); x.type = 'button'; x.textContent = b[0]; if (b[2]) x.className = 'go';
      x.onclick = function () { if (b[1](x) !== false) el.hidden = true; }; r.appendChild(x);
    });
    c.appendChild(r); el.appendChild(c);
    var main = r.querySelector('.go'); if (main) main.focus({ preventScroll: true });
  };
  B.hideCard = function () { var el = document.querySelector('.over'); if (el) el.hidden = true; };
  /* Group of buttons where one is pressed. */
  B.choice = function (attr, value, fn) {
    var all = [].slice.call(document.querySelectorAll('[data-' + attr + ']'));
    function mark(v) { all.forEach(function (b) { b.setAttribute('aria-pressed', String(b.getAttribute('data-' + attr) === String(v))); }); }
    all.forEach(function (b) { b.addEventListener('click', function () { var v = b.getAttribute('data-' + attr); mark(v); fn(v); }); });
    mark(value);
    return mark;
  };
  g.BFG = B;
})(window);
