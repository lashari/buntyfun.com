/* Carrom physics, rules and computer player. Original BuntyFun code, MIT. Board is 100 x 100. */
(function (g) {
  'use strict';
  var RC = 2.4, RS = 3.1, RP = 4.4, PK = [[4.4, 4.4], [95.6, 4.4], [4.4, 95.6], [95.6, 95.6]];
  var MU = 85, VMAX = 235, DT = 1 / 240, LINE = [83, 17], X0 = 22, X1 = 78;
  function coin(t, x, y) { return { t: t, x: x, y: y, vx: 0, vy: 0, r: t === 's' ? RS : RC, m: t === 's' ? 2.4 : 1, on: true }; }
  function start() {
    var d = [coin('q', 50, 50)], i, a, k = 2 * RC + 0.12;
    for (i = 0; i < 6; i++) { a = i * Math.PI / 3 + Math.PI / 6; d.push(coin(i % 2 ? 'b' : 'w', 50 + k * Math.cos(a), 50 + k * Math.sin(a))); }
    for (i = 0; i < 12; i++) { a = i * Math.PI / 6 + Math.PI / 6; var q = i % 2 ? k * 1.76 : k * 2; d.push(coin(i % 2 ? 'b' : 'w', 50 + q * Math.cos(a), 50 + q * Math.sin(a))); }
    return { d: d, turn: 0, queen: 'board', over: null };
  }
  /* One small step. Returns true while something still moves. Calls hit(speed) on contacts. */
  function step(d, dt, hit) {
    var i, j, a, b, moving = false, n = d.length;
    for (i = 0; i < n; i++) {
      a = d[i]; if (!a.on) continue;
      var v = Math.sqrt(a.vx * a.vx + a.vy * a.vy);
      if (v > 0) {
        var w = Math.max(0, v - MU * dt); a.vx *= w / v; a.vy *= w / v; a.x += a.vx * dt; a.y += a.vy * dt; if (w > 0) moving = true;
        for (j = 0; j < 4; j++) { var px = a.x - PK[j][0], py = a.y - PK[j][1]; if (px * px + py * py < RP * RP * 0.8) { a.on = false; a.vx = a.vy = 0; if (hit) hit(40, 'p'); break; } }
        if (!a.on) continue;
        if (a.x < a.r) { a.x = a.r; a.vx = Math.abs(a.vx) * 0.78; } else if (a.x > 100 - a.r) { a.x = 100 - a.r; a.vx = -Math.abs(a.vx) * 0.78; }
        if (a.y < a.r) { a.y = a.r; a.vy = Math.abs(a.vy) * 0.78; } else if (a.y > 100 - a.r) { a.y = 100 - a.r; a.vy = -Math.abs(a.vy) * 0.78; }
      }
    }
    for (i = 0; i < n; i++) {
      a = d[i]; if (!a.on) continue;
      for (j = i + 1; j < n; j++) {
        b = d[j]; if (!b.on) continue;
        var dx = b.x - a.x, dy = b.y - a.y, R = a.r + b.r, q = dx * dx + dy * dy;
        if (q >= R * R || q === 0) continue;
        var s = Math.sqrt(q), nx = dx / s, ny = dy / s, o = R - s, M = a.m + b.m;
        a.x -= nx * o * b.m / M; a.y -= ny * o * b.m / M; b.x += nx * o * a.m / M; b.y += ny * o * a.m / M;
        var rel = (a.vx - b.vx) * nx + (a.vy - b.vy) * ny;
        if (rel > 0) { var J = 1.93 * rel / M; a.vx -= J * b.m * nx; a.vy -= J * b.m * ny; b.vx += J * a.m * nx; b.vy += J * a.m * ny; moving = true; if (hit) hit(rel); }
      }
    }
    return moving;
  }
  function settle(d) { var k = 0; while (step(d, DT) && k++ < 4000); }
  function clear(st, x, y, r) { return st.d.every(function (a) { return !a.on || a.t === 's' || Math.hypot(a.x - x, a.y - y) >= a.r + r; }); }
  function left(st, t) { return st.d.filter(function (a) { return a.on && a.t === t; }).length; }
  function putBack(st, a) {
    for (var q = 0; q < 40; q += 0.8) for (var k = 0; k < 12; k++) {
      var x = 50 + q * Math.cos(k * Math.PI / 6), y = 50 + q * Math.sin(k * Math.PI / 6);
      if (clear(st, x, y, RC + 0.02)) { a.x = x; a.y = y; a.vx = a.vy = 0; a.on = true; return; }
    }
  }
  /* Applies the rules once everything has stopped. gone = coins pocketed by this shot, foul = striker pocketed. */
  function judge(st, gone, foul) {
    var me = st.turn, mine = me ? 'b' : 'w', theirs = me ? 'w' : 'b', note = '', again = false;
    var own = gone.filter(function (a) { return a.t === mine; }), queen = st.d[0], gotQ = gone.indexOf(queen) >= 0;
    if (foul) {
      own.forEach(function (a) { putBack(st, a); });
      var extra = st.d.filter(function (a) { return a.t === mine && !a.on; })[0]; if (extra) putBack(st, extra);
      if (gotQ || st.queen === 'cover') { putBack(st, queen); st.queen = 'board'; }
      note = 'Foul: striker pocketed.' + (own.length || extra ? ' Coins go back.' : '');
    } else {
      if (gotQ) { if (own.length) { st.queen = me; note = 'Queen taken and covered.'; } else { st.queen = 'cover'; note = 'Queen pocketed. Now cover it with your own coin.'; } again = true; }
      else if (st.queen === 'cover') { if (own.length) { st.queen = me; note = 'Queen covered.'; } else { putBack(st, queen); st.queen = 'board'; note = 'Queen not covered. It goes back.'; } }
      if (own.length) again = true;
      if (st.queen === 'cover' && !left(st, mine)) { putBack(st, queen); st.queen = 'board'; again = false; }
    }
    if (st.queen === 'board') [mine, theirs].forEach(function (t) {
      if (left(st, t)) return;
      var a = st.d.filter(function (x) { return x.t === t; })[0]; putBack(st, a); note = 'The queen must go before the last coin. One coin comes back.'; if (t === mine) again = false;
    });
    var win = !left(st, mine) ? me : !left(st, theirs) ? 1 - me : null;
    if (win !== null) { var loser = win ? 'w' : 'b'; st.over = { win: win, points: left(st, loser) + (st.queen === win ? 3 : 0) }; }
    else if (!again) st.turn = 1 - me;
    return { note: note, again: again };
  }
  function shoot(st, x, ang, pow) { var s = coin('s', x, LINE[st.turn]); s.vx = Math.cos(ang) * VMAX * pow; s.vy = Math.sin(ang) * VMAX * pow; return s; }
  function trial(st, x, ang, pow) {
    var d = st.d.map(function (a) { return { t: a.t, x: a.x, y: a.y, vx: 0, vy: 0, r: a.r, m: a.m, on: a.on }; }), s = shoot(st, x, ang, pow); d.push(s); settle(d);
    var mine = st.turn ? 'b' : 'w', v = 0, own = 0, q = false;
    st.d.forEach(function (a, i) { if (a.on && !d[i].on) { if (a.t === mine) { own++; v += 10; } else if (a.t === 'q') q = true; else v -= 6; } });
    if (q) v += own ? 22 : 9; if (st.queen === 'cover' && own) v += 15; if (!s.on) v -= 25 + own * 10;
    return v;
  }
  function blocked(st, x, y, tx, ty, r, skip) {
    var L = Math.hypot(tx - x, ty - y), ux = (tx - x) / L, uy = (ty - y) / L;
    return st.d.some(function (a) { if (!a.on || a === skip) return false; var p = (a.x - x) * ux + (a.y - y) * uy; if (p <= 0 || p >= L) return false; return Math.abs((a.x - x) * uy - (a.y - y) * ux) < a.r + r - 0.1; });
  }
  function spots(st) { var o = []; for (var x = X0; x <= X1; x += 7) if (clear(st, x, LINE[st.turn], RS)) o.push(x); return o; }
  function choose(st, level, rnd) {
    rnd = rnd || Math.random; var mine = st.turn ? 'b' : 'w', y = LINE[st.turn], xs = spots(st), c = [], i;
    if (!xs.length) xs = [50];
    st.d.forEach(function (a) {
      if (!a.on || (a.t !== mine && a.t !== 'q') || (a.t === 'q' && st.queen !== 'board')) return;
      PK.forEach(function (p) {
        var L = Math.hypot(p[0] - a.x, p[1] - a.y); if (L < 0.1) return; var ux = (p[0] - a.x) / L, uy = (p[1] - a.y) / L, gx = a.x - ux * (RC + RS), gy = a.y - uy * (RC + RS);
        if (blocked(st, a.x, a.y, p[0], p[1], RC, a)) return;
        xs.forEach(function (x) {
          var M = Math.hypot(gx - x, gy - y); if (M < 1) return; var cut = ((gx - x) * ux + (gy - y) * uy) / M;
          if (cut < 0.3 || blocked(st, x, y, gx, gy, RS, a)) return;
          c.push({ x: x, ang: Math.atan2(gy - y, gx - x), pow: Math.min(1, Math.sqrt(2 * MU * (M + L / (cut * cut) + 22)) / VMAX * 1.1), s: cut * 60 - M * 0.2 - L * 0.4 });
        });
      });
    });
    c.sort(function (p, q) { return q.s - p.s; }); c = c.slice(0, [0, 3, 12, 40][level]);
    for (i = 0; i < [0, 2, 8, 24][level]; i++) c.push({ x: xs[Math.floor(rnd() * xs.length)], ang: (st.turn ? 1 : -1) * Math.PI * (0.15 + 0.7 * rnd()), pow: 0.45 + 0.55 * rnd() });
    var best = null, bv = -1e9; c.forEach(function (k) { var v = trial(st, k.x, k.ang, k.pow) + rnd() * 0.5; if (v > bv) { bv = v; best = k; } });
    var slip = [0, 0.05, 0.018, 0.003][level] * (rnd() + rnd() - 1) * 2;
    return { x: best.x, ang: best.ang + slip, pow: best.pow };
  }
  var api = { RC: RC, RS: RS, RP: RP, PK: PK, LINE: LINE, X0: X0, X1: X1, DT: DT, VMAX: VMAX, start: start, step: step, settle: settle, clear: clear, left: left, judge: judge, shoot: shoot, choose: choose, blocked: blocked };
  if (typeof module !== 'undefined') module.exports = api; else g.Carrom = api;
})(this);
