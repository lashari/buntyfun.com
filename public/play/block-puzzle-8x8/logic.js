/* Block Puzzle 8x8 rules. Original BuntyFun code, MIT. */
(function (g) {
  'use strict';
  var N = 8;
  /* Each shape: rows of a small picture. Weight = how often it comes. */
  var SRC = [['#', 2], ['##', 3], ['#/#', 3], ['###', 4], ['#/#/#', 4], ['####', 3], ['#/#/#/#', 3], ['#####', 1.5], ['#/#/#/#/#', 1.5],
    ['##/##', 5], ['###/###/###', 1.6], ['###/###', 2], ['##/##/##', 2],
    ['#./##', 3], ['.#/##', 3], ['##/#.', 3], ['##/.#', 3],
    ['#../###', 2], ['..#/###', 2], ['###/#..', 2], ['###/..#', 2], ['##/#./#.', 2], ['##/.#/.#', 2], ['#./#./##', 2], ['.#/.#/##', 2],
    ['###/.#.', 2], ['.#./###', 2], ['#./##/#.', 2], ['.#/##/.#', 2], ['##./.##', 1.5], ['.##/##.', 1.5], ['#./##/.#', 1.5], ['.#/##/#.', 1.5],
    ['#../#../###', 1.2], ['..#/..#/###', 1.2], ['###/#../#..', 1.2], ['###/..#/..#', 1.2]];
  var SHAPES = SRC.map(function (s, id) {
    var rows = s[0].split('/'), cells = [];
    rows.forEach(function (row, y) { row.split('').forEach(function (c, x) { if (c === '#') cells.push([x, y]); }); });
    return { id: id, w: rows[0].length, h: rows.length, cells: cells, weight: s[1], color: 1 + id % 7 };
  });
  var TOTAL = SHAPES.reduce(function (a, s) { return a + s.weight; }, 0);
  function empty() { return new Array(N * N).fill(0); }
  function fits(b, s, x, y) {
    if (x < 0 || y < 0 || x + s.w > N || y + s.h > N) return false;
    return s.cells.every(function (c) { return !b[(y + c[1]) * N + x + c[0]]; });
  }
  function anyFit(b, s) { for (var y = 0; y <= N - s.h; y++) for (var x = 0; x <= N - s.w; x++) if (fits(b, s, x, y)) return [x, y]; return null; }
  /* Puts a shape down and clears full rows and columns. */
  function place(b, s, x, y) {
    var n = b.slice(), i, j, rows = [], cols = [], gone = {};
    s.cells.forEach(function (c) { n[(y + c[1]) * N + x + c[0]] = s.color; });
    for (i = 0; i < N; i++) {
      var r = true, k = true;
      for (j = 0; j < N; j++) { if (!n[i * N + j]) r = false; if (!n[j * N + i]) k = false; }
      if (r) rows.push(i); if (k) cols.push(i);
    }
    rows.forEach(function (q) { for (j = 0; j < N; j++) gone[q * N + j] = 1; });
    cols.forEach(function (q) { for (j = 0; j < N; j++) gone[j * N + q] = 1; });
    var cleared = Object.keys(gone).map(Number); cleared.forEach(function (c) { n[c] = 0; });
    return { board: n, lines: rows.length + cols.length, cleared: cleared };
  }
  /* 1 point a square, 10 x lines x lines, times the streak of placements that cleared something. */
  function points(s, lines, streak) { return s.cells.length + 10 * lines * lines * Math.max(1, streak); }
  function pick(r) { var t = r() * TOTAL; for (var i = 0; i < SHAPES.length; i++) { t -= SHAPES[i].weight; if (t <= 0) return SHAPES[i]; } return SHAPES[0]; }
  /* Three shapes; at least one always fits when any shape can. */
  function tray(b, r) {
    var t;
    for (var i = 0; i < 40; i++) { t = [pick(r), pick(r), pick(r)]; if (t.some(function (s) { return anyFit(b, s); })) return t; }
    for (i = 0; i < SHAPES.length; i++) if (anyFit(b, SHAPES[i])) { t[0] = SHAPES[i]; return t; }
    return t;
  }
  function stuck(b, t) { return !t.some(function (s) { return s && anyFit(b, s); }); }
  var api = { N: N, SHAPES: SHAPES, empty: empty, fits: fits, anyFit: anyFit, place: place, points: points, tray: tray, stuck: stuck };
  if (typeof module !== 'undefined') module.exports = api; else g.Blocks = api;
})(this);
