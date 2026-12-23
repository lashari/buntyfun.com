// Rules checks for the six BuntyFun light games. Run: node --test tests/js/light-games.test.cjs
const test = require('node:test'), assert = require('node:assert'), P = __dirname + '/../../public/play/';
const load = s => { const m = { exports: {} }; new Function('module', require('fs').readFileSync(P + s + '/logic.js', 'utf8')).call({}, m); return m.exports; };
const seeded = a => () => { a = (a + 0x6D2B79F5) | 0; let t = Math.imul(a ^ (a >>> 15), 1 | a); t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t; return ((t ^ (t >>> 14)) >>> 0) / 4294967296; };

test('arrow escape: every board clears, is well filled and is not all free at once', () => {
  const A = load('arrow-escape'); let worst = 1, most = 0, slow = 0;
  const boards = [...Array(80).keys()].map(n => () => A.level(n + 1)).concat([...Array(60).keys()].map(d => () => A.daily('day' + d)));
  boards.forEach((mk, i) => {
    const t = Date.now(), b = mk(); slow = Math.max(slow, Date.now() - t);
    const used = b.occ.filter(x => x >= 0).length / b.occ.length; worst = Math.min(worst, used);
    if (i >= 8) most = Math.max(most, A.free(b).length / b.arrows.length);
    const seen = new Set(); b.arrows.forEach(a => a.cells.forEach((c, k) => { assert(!seen.has(c)); seen.add(c); if (k) { const p = a.cells[k - 1]; assert.equal(Math.abs(p % b.w - c % b.w) + Math.abs((p / b.w | 0) - (c / b.w | 0)), 1); } }));
    while (b.left) { const f = A.free(b); assert(f.length, 'stuck'); A.remove(b, f[i % f.length]); }
  });
  console.log('fill min', worst.toFixed(2), 'free at start max', most.toFixed(2), 'slowest ms', slow);
  assert(worst > 0.7); assert(most < 0.6);
  assert.deepEqual(A.daily('x'), A.daily('x'));
});

test('block puzzle: clears lines, tray always playable, games end', () => {
  const B = load('block-puzzle-8x8'); const row = B.empty(); for (let x = 0; x < 7; x++) row[x] = 1;
  const r = B.place(row, B.SHAPES[0], 7, 0); assert.equal(r.lines, 1); assert(r.board.every(v => !v)); assert.equal(B.points(B.SHAPES[0], 1, 1), 11);
  const both = B.empty(); for (let i = 0; i < 7; i++) { both[i] = 1; both[(i + 1) * 8 + 7] = 1; }
  assert.equal(B.place(both, B.SHAPES[0], 7, 0).lines, 2);
  const lens = []; for (let g = 0; g < 200; g++) { const rnd = seeded(g); let b = B.empty(), n = 0; outer: for (; n < 600;) { const t = B.tray(b, rnd); assert(!B.stuck(b, t)); for (const s of t) { const at = B.anyFit(b, s); if (!at) break outer; b = B.place(b, s, at[0], at[1]).board; n++; } } lens.push(n); }
  lens.sort((a, b) => a - b); console.log('first-fit game length median', lens[100]); assert(lens[100] > 8);
});

test('nut sort: levels 1-60 are solvable and quick to make', () => {
  const N = load('nut-sort'); let slow = 0;
  for (let n = 1; n <= 60; n++) { const t = Date.now(); let s = N.level(n); slow = Math.max(slow, Date.now() - t); const cnt = {}; s.flat().forEach(c => cnt[c] = (cnt[c] || 0) + 1); assert(Object.values(cnt).every(v => v === 4)); for (const [a, b] of N.solve(s, 1e5)) { assert(N.can(s, a, b)); s = N.move(s, a, b); } assert(N.won(s)); }
  console.log('slowest level ms', slow); assert(slow < 1500);
});

test('dots and boxes: full games add up; hard beats easy; hard is fast', () => {
  const D = load('dots-and-boxes'); let hard = 0, slow = 0;
  for (let g = 0; g < 40; g++) { const rnd = seeded(g), s = D.make(3 + g % 3), H = 1 + g % 2; while (s.left) { const t = Date.now(), e = D.choose(s, s.turn === H ? 3 : 1, rnd); slow = Math.max(slow, Date.now() - t); assert(!s.line[e]); D.play(s, e); } assert.equal(s.score[1] + s.score[2], s.n * s.n); if (s.score[H] > s.score[3 - H]) hard++; }
  console.log('hard wins', hard, '/ 40, slowest move ms', slow); assert(hard >= 32);
});

test('12 beads: legal play, captures, hard beats easy', () => {
  const B = load('12-beads'); const s = B.start(); assert.equal(B.count(s, 1), 12); assert.equal(B.count(s, 2), 12); assert.equal(B.moves(s, 1, false).length, B.NEAR[12].filter(n => s[n] === 1).length);
  let hard = 0, draws = 0, slow = 0; const G = 24;
  for (let g = 0; g < G; g++) { const rnd = seeded(g), H = 1 + g % 2, must = g % 4 > 1; let b = B.start(), me = 1, quiet = 0, win = 0; while (true) { const t = Date.now(), m = B.choose(b, me, me === H ? 3 : 1, must, rnd); slow = Math.max(slow, Date.now() - t); if (!m) { win = 3 - me; break; } assert.equal(B.count(b, 3 - me) - B.count(m.board, 3 - me), m.took.length); b = m.board; if (!B.count(b, 3 - me)) { win = me; break; } quiet = m.took.length ? 0 : quiet + 1; if (quiet >= 60) break; me = 3 - me; } if (win === H) hard++; if (!win) draws++; }
  console.log('hard wins', hard, 'draws', draws, 'of', G, 'slowest move ms', slow); assert(hard >= G * 0.7);
});

test('carrom: games finish, rules hold, hard beats easy', () => {
  const C = load('carrom'); let hard = 0, shots = [], slow = 0; const G = 16;
  for (let g = 0; g < G; g++) {
    const rnd = seeded(g), st = C.start(), H = g % 2; let n = 0; assert.equal(st.d.length, 19);
    while (!st.over && n++ < 400) { const t = Date.now(), k = C.choose(st, st.turn === H ? 3 : 1, rnd); slow = Math.max(slow, Date.now() - t); const was = st.d.filter(a => a.on), s = C.shoot(st, k.x, k.ang, k.pow), all = st.d.concat(s); C.settle(all); C.judge(st, was.filter(a => !a.on), !s.on); st.d.forEach(a => { if (a.on) assert(a.x > 0 && a.x < 100 && a.y > 0 && a.y < 100); }); if (st.queen === 'board') assert(st.d[0].on); }
    assert(st.over, 'game did not end'); shots.push(n); if (st.over.win === H) hard++;
  }
  console.log('hard wins', hard, 'of', G, 'shots', shots.sort((a, b) => a - b).join(' '), 'slowest AI ms', slow); assert(hard >= G * 0.75);
});
