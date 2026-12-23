/* Arrow Escape: board maker and rules. Original BuntyFun code, MIT. */
(function (g) {
  'use strict';
  var D = [[0, -1], [1, 0], [0, 1], [-1, 0]];
  function rng(seed) { var a = seed >>> 0; return function () { a = (a + 0x6D2B79F5) | 0; var t = Math.imul(a ^ (a >>> 15), 1 | a); t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t; return ((t ^ (t >>> 14)) >>> 0) / 4294967296; }; }
  function hash(s) { var h = 2166136261; for (var i = 0; i < s.length; i++) { h ^= s.charCodeAt(i); h = Math.imul(h, 16777619); } return h >>> 0; }
  /* Cells from the head to the edge, not counting the head. */
  function ray(w, h, x, y, d) { var out = []; x += D[d][0]; y += D[d][1]; while (x >= 0 && y >= 0 && x < w && y < h) { out.push(y * w + x); x += D[d][0]; y += D[d][1]; } return out; }
  /* Arrows are laid in reverse order of leaving: a new arrow must have a clear way past all arrows
     already on the board. So the last one laid can always leave first, and every board can be cleared. */
  function make(w, h, seed) {
    var r = rng(seed), occ = new Array(w * h).fill(-1), arrows = [];
    for (;;) {
      var best = null, bs = 1e9;
      for (var i = 0; i < w * h; i++) {
        if (occ[i] >= 0) continue;
        var x = i % w, y = (i / w) | 0;
        for (var d = 0; d < 4; d++) {
          var bx = x - D[d][0], by = y - D[d][1];
          if (bx < 0 || by < 0 || bx >= w || by >= h || occ[by * w + bx] >= 0) continue;
          var way = ray(w, h, x, y, d);
          if (way.some(function (c) { return occ[c] >= 0; })) continue;
          var s = Math.abs(x - (w - 1) / 2) / w + Math.abs(y - (h - 1) / 2) / h - way.length * 0.05 + r() * 0.55;
          if (s < bs) { bs = s; best = { x: x, y: y, d: d, way: way }; }
        }
      }
      if (!best) break;
      var cells = [best.y * w + best.x], cx = best.x - D[best.d][0], cy = best.y - D[best.d][1], dir = (best.d + 2) % 4;
      cells.push(cy * w + cx);
      var want = 2 + Math.floor(r() * Math.min(6, 1 + w / 2));
      while (cells.length < want) {
        var opt = [];
        for (var k = 0; k < 4; k++) {
          var nx = cx + D[k][0], ny = cy + D[k][1], n = ny * w + nx;
          if (nx < 0 || ny < 0 || nx >= w || ny >= h || occ[n] >= 0 || cells.indexOf(n) >= 0 || best.way.indexOf(n) >= 0) continue;
          opt.push(k); if (k === dir) opt.push(k);
        }
        if (!opt.length) break;
        dir = opt[Math.floor(r() * opt.length)]; cx += D[dir][0]; cy += D[dir][1]; cells.push(cy * w + cx);
      }
      var id = arrows.length;
      cells.forEach(function (c) { occ[c] = id; });
      arrows.push({ id: id, d: best.d, cells: cells, gone: false }); /* cells[0] is the head */
    }
    return { w: w, h: h, occ: occ, arrows: arrows, left: arrows.length };
  }
  /* Free squares in front of an arrow, or -1 when its way out is clear. */
  function gap(b, id) {
    var a = b.arrows[id], way = ray(b.w, b.h, a.cells[0] % b.w, (a.cells[0] / b.w) | 0, a.d);
    for (var i = 0; i < way.length; i++) if (b.occ[way[i]] >= 0) return i;
    return -1;
  }
  function remove(b, id) { var a = b.arrows[id]; a.gone = true; a.cells.forEach(function (c) { b.occ[c] = -1; }); b.left--; }
  function free(b) { return b.arrows.filter(function (a) { return !a.gone && gap(b, a.id) < 0; }).map(function (a) { return a.id; }); }
  function size(level) { var w = Math.min(4 + Math.floor((level + 1) / 3), 11); return [w, Math.min(w + 1 + Math.floor(w / 4), 14)]; }
  function level(n) { var s = size(n); return make(s[0], s[1], hash('arrow-level-' + n)); }
  function daily(day) { return make(9, 11, hash('arrow-daily-' + day)); }
  var api = { D: D, make: make, gap: gap, remove: remove, free: free, level: level, daily: daily, ray: ray, size: size };
  if (typeof module !== 'undefined') module.exports = api; else g.Arrows = api;
})(this);
