/* 12 Beads (Bara Guti) rules and computer player. Original BuntyFun code, MIT. */
(function (g) {
  'use strict';
  /* 5 x 5 points. Straight lines everywhere; diagonal lines only from points where row + column is even. */
  var NEAR = [], JUMP = [];
  for (var i = 0; i < 25; i++) {
    var r = (i / 5) | 0, c = i % 5; NEAR.push([]); JUMP.push([]);
    for (var y = -1; y <= 1; y++) for (var x = -1; x <= 1; x++) {
      if (!x && !y) continue; if (x && y && (r + c) % 2) continue;
      var a = r + y, b = c + x; if (a < 0 || b < 0 || a > 4 || b > 4) continue;
      NEAR[i].push(a * 5 + b);
      var p = a + y, q = b + x; if (p >= 0 && q >= 0 && p < 5 && q < 5) JUMP[i].push([a * 5 + b, p * 5 + q]);
    }
  }
  /* 1 = light beads (bottom, first move), 2 = dark beads (top). */
  function start() { var s = []; for (var i = 0; i < 25; i++) s.push(i < 12 ? 2 : i === 12 ? 0 : 1); return s; }
  function jumps(b, i) { var me = b[i]; return JUMP[i].filter(function (j) { return b[j[0]] === 3 - me && !b[j[1]]; }); }
  function steps(b, i) { return NEAR[i].filter(function (n) { return !b[n]; }); }
  function hop(b, i, j) { var n = b.slice(); n[j[1]] = n[i]; n[i] = 0; n[j[0]] = 0; return n; }
  function canJump(b, me) { for (var i = 0; i < 25; i++) if (b[i] === me && jumps(b, i).length) return true; return false; }
  /* All turns: {path: [from, to, ...], took: [..], board}. With must = true a capture has to be taken. */
  function moves(b, me, must) {
    var out = [], i;
    function chain(bd, at, path, took) {
      jumps(bd, at).forEach(function (j) {
        var n = hop(bd, at, j), p = path.concat(j[1]), t = took.concat(j[0]);
        if (!must || !jumps(n, j[1]).length) out.push({ path: p, took: t, board: n });
        chain(n, j[1], p, t);
      });
    }
    for (i = 0; i < 25; i++) if (b[i] === me) chain(b, i, [i], []);
    if (must && out.length) return out;
    for (i = 0; i < 25; i++) if (b[i] === me) steps(b, i).forEach(function (n) { var q = b.slice(); q[n] = me; q[i] = 0; out.push({ path: [i, n], took: [], board: q }); });
    return out;
  }
  function count(b, me) { var n = 0; for (var i = 0; i < 25; i++) if (b[i] === me) n++; return n; }
  function value(b, me) { return 10 * (count(b, me) - count(b, 3 - me)); }
  function search(b, me, must, depth, alpha, beta) {
    var ms = moves(b, me, must); if (!ms.length) return -1000 - depth;
    if (!count(b, 3 - me)) return 1000 + depth;
    if (depth <= 0 && (!ms[0].took.length || depth < -2)) return value(b, me);
    ms.sort(function (p, q) { return q.took.length - p.took.length; });
    if (depth <= 0) { alpha = Math.max(alpha, value(b, me)); ms = ms.filter(function (m) { return m.took.length; }); }
    for (var i = 0; i < ms.length && alpha < beta; i++) alpha = Math.max(alpha, -search(ms[i].board, 3 - me, must, depth - 1, -beta, -alpha));
    return alpha;
  }
  function choose(b, me, level, must, rnd) {
    rnd = rnd || Math.random; var ms = moves(b, me, must); if (!ms.length) return null;
    if (level === 1 && rnd() < 0.35) return ms[Math.floor(rnd() * ms.length)];
    var depth = [0, 0, 2, 4][level], best = -1e9, pick = [];
    ms.forEach(function (m) {
      var v = -search(m.board, 3 - me, must, depth, -1e9, 1e9);
      if (v > best) { best = v; pick = [m]; } else if (v === best) pick.push(m);
    });
    return pick[Math.floor(rnd() * pick.length)];
  }
  var api = { NEAR: NEAR, start: start, jumps: jumps, steps: steps, hop: hop, canJump: canJump, moves: moves, count: count, choose: choose };
  if (typeof module !== 'undefined') module.exports = api; else g.Beads = api;
})(this);
