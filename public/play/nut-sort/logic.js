/* Nut Sort rules, level maker and solver. Original BuntyFun code, MIT. */
(function (g) {
  'use strict';
  var CAP = 4;
  function rng(seed) { var a = seed >>> 0; return function () { a = (a + 0x6D2B79F5) | 0; var t = Math.imul(a ^ (a >>> 15), 1 | a); t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t; return ((t ^ (t >>> 14)) >>> 0) / 4294967296; }; }
  function run(b) { if (!b.length) return 0; var c = b[b.length - 1], n = 0; while (n < b.length && b[b.length - 1 - n] === c) n++; return n; }
  function done(b) { return b.length === CAP && run(b) === CAP; }
  /* How many nuts would move from bolt a to bolt b (0 = not allowed). */
  function can(s, a, b) {
    if (a === b || !s[a].length || s[b].length >= CAP || done(s[a])) return 0;
    if (s[b].length && s[b][s[b].length - 1] !== s[a][s[a].length - 1]) return 0;
    return Math.min(run(s[a]), CAP - s[b].length);
  }
  function move(s, a, b) { var n = can(s, a, b), t = s.map(function (x) { return x.slice(); }); for (var i = 0; i < n; i++) t[b].push(t[a].pop()); return t; }
  function won(s) { return s.every(function (b) { return !b.length || done(b); }); }
  function solve(start, max) {
    var seen = new Set(), nodes = 0;
    function go(s, path) {
      if (won(s)) return path;
      if (++nodes > max) return null;
      var key = s.map(function (b) { return b.join(','); }).sort().join('|');
      if (seen.has(key)) return null; seen.add(key);
      var ms = [];
      for (var a = 0; a < s.length; a++) {
        var emptyUsed = false;
        for (var b = 0; b < s.length; b++) {
          var n = can(s, a, b); if (!n) continue;
          if (!s[b].length) { if (emptyUsed || run(s[a]) === s[a].length) continue; emptyUsed = true; }
          ms.push([a, b, (s[b].length ? 10 : 0) + (n === run(s[a]) ? 5 : 0) + s[b].length]);
        }
      }
      ms.sort(function (p, q) { return q[2] - p[2]; });
      for (var i = 0; i < ms.length; i++) { var r = go(move(s, ms[i][0], ms[i][1]), path.concat([[ms[i][0], ms[i][1]]])); if (r) return r; if (nodes > max) return null; }
      return null;
    }
    return go(start, []);
  }
  function colors(n) { return Math.min(3 + Math.floor(n / 3), 10); }
  function level(n) {
    var k = colors(n);
    for (var t = 0; ; t++) {
      var r = rng(n * 7919 + t * 104729 + 17), pool = [], i, j;
      for (i = 0; i < k; i++) for (j = 0; j < CAP; j++) pool.push(i);
      for (i = pool.length - 1; i > 0; i--) { j = Math.floor(r() * (i + 1)); var x = pool[i]; pool[i] = pool[j]; pool[j] = x; }
      var s = []; for (i = 0; i < k; i++) s.push(pool.slice(i * CAP, i * CAP + CAP));
      s.push([], []);
      if (s.some(done)) continue;
      if (solve(s, 4000)) return s;
    }
  }
  var api = { CAP: CAP, can: can, move: move, won: won, done: done, run: run, solve: solve, level: level, colors: colors };
  if (typeof module !== 'undefined') module.exports = api; else g.Nuts = api;
})(this);
