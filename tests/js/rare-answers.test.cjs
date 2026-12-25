// Rare answer game: data and answer matching. Run: node --test tests/js/rare-answers.test.cjs
const test = require('node:test'), assert = require('node:assert'), fs = require('fs'), P = __dirname + '/../../public/js/games/';
const m = { exports: {} }; new Function('module', fs.readFileSync(P + 'rare-answers.js', 'utf8'))(m);
const R = m.exports, sets = JSON.parse(fs.readFileSync(P + 'rare-answers.json', 'utf8')).sets, all = R.known(sets);
const find = (q) => sets.find((s) => s.q === q), hit = (q, t) => (R.match(find(q), t, all) || [null])[0];

test('data: whole days, unique questions, points from 10 to 100, no name used twice in a question', () => {
  assert.equal(new Set(sets.map((s) => s.q)).size, sets.length); assert(sets.length >= 75);
  for (const s of sets) {
    assert(s.a.length >= 6, s.q); assert.equal(s.a[0][1], 10); assert.equal(s.a.at(-1)[1], 100);
    s.a.forEach((a, i) => i && assert(a[1] >= s.a[i - 1][1], s.q));
    const names = s.a.flatMap((a) => [...new Set(R.names(a))]); assert.equal(new Set(names).size, names.length, s.q + ' ' + names.filter((n, i) => names.indexOf(n) !== i)); assert(names.every(Boolean), s.q);
  }
});
test('every listed name is accepted as itself', () => { for (const s of sets) for (const a of s.a) for (const n of [a[0], ...a.slice(2)]) assert.equal(R.match(s, n, all), a, s.q + ': ' + n); });
test('a day never repeats a question or a source list twice', () => { for (let d = 0; d < Math.floor(sets.length / 5); d++) assert.equal(new Set(R.daily(sets.length, d)).size, 5); });
test('real answers to other questions are never taken as typing mistakes', () => {
  assert.equal(hit('Name a country that starts with G', 'Zambia'), null); assert.equal(hit('Name a country in Europe', 'Australia'), null);
  for (const s of sets) { const own = new Set(s.a.flatMap(R.names)); for (const n of all) if (!own.has(n)) assert.equal(R.match(s, n, all), null, s.q + ': ' + n); }
});
test('spelling, accents and short names', () => {
  assert.equal(hit('Name a country in Africa', "cote d'ivoire"), 'Ivory Coast'); assert.equal(hit('Name a country in Africa', 'Mozambiqe'), 'Mozambique');
  assert.equal(hit('Name a country in Africa', 'the gambia'), 'Gambia'); assert.equal(hit('Name a capital city in Africa', 'Yaoundé'), 'Yaounde');
  assert.equal(hit('Name a country in Asia', 'uae'), 'United Arab Emirates'); assert.equal(hit('Name a country in Africa', 'Atlantis'), null); assert.equal(hit('Name a country in Africa', '  '), null);
  assert.equal(hit('Name a US president', 'Lincon'), 'Abraham Lincoln'); assert.equal(hit('Name a city or town in Pakistan', 'Fasialabad'), 'Faisalabad');
});
