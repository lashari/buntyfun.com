/* Dots and Boxes rules and computer player. Original BuntyFun code, MIT. */
(function (g) {
  'use strict';
  /* n x n boxes. Lines 0..n(n+1)-1 are across, the rest are down. */
  function make(n) {
    var H = n * (n + 1), boxes = [], of = [], i, r, c;
    for (i = 0; i < 2 * H; i++) of.push([]);
    for (r = 0; r < n; r++) for (c = 0; c < n; c++) {
      var e = [r * n + c, (r + 1) * n + c, H + r * (n + 1) + c, H + r * (n + 1) + c + 1], id = boxes.length;
      boxes.push(e); e.forEach(function (x) { of[x].push(id); });
    }
    return { n: n, H: H, boxes: boxes, of: of, line: new Array(2 * H).fill(0), owner: new Array(n * n).fill(0), turn: 1, score: [0, 0, 0], left: 2 * H };
  }
  function sides(s, b) { var k = 0; s.boxes[b].forEach(function (e) { if (s.line[e]) k++; }); return k; }
  /* Draws a line; returns the boxes it closed. The same player goes again after closing one. */
  function play(s, e) {
    s.line[e] = s.turn; s.left--;
    var got = s.of[e].filter(function (b) { return sides(s, b) === 4; });
    got.forEach(function (b) { s.owner[b] = s.turn; }); s.score[s.turn] += got.length;
    if (!got.length) s.turn = 3 - s.turn;
    return got;
  }
  function open(s) { var o = []; s.line.forEach(function (v, i) { if (!v) o.push(i); }); return o; }
  function gives(s, e) { return s.of[e].some(function (b) { return sides(s, b) === 2; }); }
  function takes(s, e) { return s.of[e].filter(function (b) { return sides(s, b) === 3; }).length; }
  /* Boxes the other side can take in a row after line e is drawn. */
  function cost(s, e) {
    var l = s.line.slice(), n = 0, more = true; l[e] = 1;
    while (more) {
      more = false;
      for (var b = 0; b < s.boxes.length; b++) {
        var f = s.boxes[b].filter(function (x) { return !l[x]; });
        if (f.length === 1) { l[f[0]] = 1; more = true; n++; }
      }
    }
    return n;
  }
  /* Exact end game: best (mine - theirs) from here for every set of open lines. */
  function exact(s, o) {
    var m = o.length, memo = new Int8Array(1 << m).fill(-100), pos = {}; o.forEach(function (e, i) { pos[e] = i; });
    var mask = s.boxes.map(function (b) { var k = 0; b.forEach(function (e) { if (pos[e] !== undefined) k |= 1 << pos[e]; }); return k; });
    var near = o.map(function (e) { return s.of[e].map(function (b) { return mask[b]; }); });
    function v(set) {
      if (!set) return 0; if (memo[set] !== -100) return memo[set];
      var best = -99;
      for (var i = 0; i < m; i++) if (set & (1 << i)) best = Math.max(best, val(set, i));
      memo[set] = best; return best;
    }
    function val(set, i) { var t = set & ~(1 << i), got = 0; near[i].forEach(function (k) { if (!(k & t)) got++; }); return got ? got + v(t) : -v(t); }
    var full = (1 << m) - 1, best = -99, pick = [];
    for (var i = 0; i < m; i++) { var x = val(full, i); if (x > best) { best = x; pick = [o[i]]; } else if (x === best) pick.push(o[i]); }
    return pick;
  }
  function choose(s, level, r) {
    r = r || Math.random;
    var o = open(s), any = function (a) { return a[Math.floor(r() * a.length)]; };
    if (level === 3 && o.length <= 17) return any(exact(s, o));
    var take = o.filter(function (e) { return takes(s, e); });
    if (take.length && (level > 1 || r() < 0.75)) return any(take);
    if (level === 1 && r() < 0.4) return any(o);
    var safe = o.filter(function (e) { return !gives(s, e); });
    if (safe.length) return any(safe);
    if (level === 1) return any(o);
    var best = 1e9, pick = []; o.forEach(function (e) { var c = cost(s, e); if (c < best) { best = c; pick = [e]; } else if (c === best) pick.push(e); });
    return any(pick);
  }
  var api = { make: make, play: play, open: open, choose: choose, sides: sides };
  if (typeof module !== 'undefined') module.exports = api; else g.Dots = api;
})(this);
