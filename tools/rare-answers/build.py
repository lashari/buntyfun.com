#!/usr/bin/env python3
"""Builds public/js/games/rare-answers.json for /fun/rare-answer-game.
Rarity = rank by typical (median) daily visits to the English Wikipedia page over the last 60 days, so one-day news
spikes do not count (most visited answer 10 points, least visited 100).
Usage: build.py CACHE.json   (delete the cache to fetch fresh views). Changing sets.txt order changes the daily order."""
import json, os, re, statistics, sys, time, urllib.parse, urllib.request
H = os.path.dirname(os.path.abspath(__file__)); CACHE = sys.argv[1]
cache = json.load(open(CACHE)) if os.path.exists(CACHE) else {}

def item(s):
    left, _, wiki = s.partition('>'); names = left.split('|')
    return {'n': names[0], 'x': names[1:], 'w': wiki or names[0]}
countries = []
for l in open(H + '/countries.txt', encoding='utf-8'):
    nm, k, cap, f = l.rstrip('\n').split(':'); c = item(nm); c.update(k=k, f=f, cap=None if cap == '-' else item(cap)); countries.append(c)
C = {c['n']: c for c in countries}
parents = {}; sets = []   # sets: (question, category, items, parent)
def add(q, cat, items, parent):
    seen, out = set(), []
    for i in items:
        if i['n'] not in seen: seen.add(i['n']); out.append(i)
    assert len(out) >= 6, (q, len(out)); sets.append((q, cat, out, parent))
for l in open(H + '/sets.txt', encoding='utf-8'):
    if l.startswith('#') or not l.strip(): continue
    q, r = l.rstrip('\n').split(' @', 1); cat, a = r.split(': ', 1)
    its = [item(s) for s in a.split(';')]
    its = [dict(C[i['n']], ) if i['n'] in C and i['w'] == i['n'] and ('country' in q or 'Cup' in q or 'Arab' in q or 'European' in q) else i for i in its]
    parents[q] = its; add(q, cat, its, q)
W = lambda q, items: add(q, 'World', items, 'countries')
both = {'Asia': {'Egypt', 'Russia'}, 'Europe': {'Turkey', 'Cyprus', 'Georgia', 'Armenia', 'Azerbaijan', 'Kazakhstan'}}
for k, n in dict(F='Africa', A='Asia', E='Europe', N='North America, Central America or the Caribbean', S='South America', O='Oceania').items():
    W('Name a country in ' + n, [c for c in countries if c['k'] == k or c['n'] in both.get(n, ())])
W('Name a country with no coast (landlocked)', [c for c in countries if 'L' in c['f']])
W('Name an island country', [c for c in countries if 'I' in c['f']] + [C['Australia']])
ALSO = ('Burma', 'Czechia', 'Holland', 'Swaziland', 'East Timor', 'Cape Verde', "Cote d'Ivoire")
for ch in 'ABCGILMNPSTU': W(f'Name a country that starts with {ch}', [c for c in countries if any(x.startswith(ch) for x in [c['n']] + [y for y in c['x'] if y in ALSO])])
W('Name a country with exactly four letters', [c for c in countries if len(c['n']) == 4])
W('Name a country that ends in -land', [c for c in countries if c['n'].endswith('land')] + [])
W('Name a country that ends in -stan', [c for c in countries if c['n'].endswith('stan')])
for k, n in dict(F='Africa', A='Asia', E='Europe').items(): add('Name a capital city in ' + n, 'World', [c['cap'] for c in countries if c['k'] == k and c['cap']], 'capitals')
add('Name a capital city in the Americas', 'World', [c['cap'] for c in countries if c['k'] in 'NS'], 'capitals')
caps = [c['cap'] for c in countries if c['cap']]
for ch in 'BMP': add(f'Name a capital city that starts with {ch}', 'World', [c for c in caps if c['n'].startswith(ch)], 'capitals')
def by(q, letters, cat, text):
    for ch in letters: add(text.format(ch), cat, [i for i in parents[q] if i['n'].startswith(ch)], q)
by('Name any chemical element', 'BCNPRST', 'Science', 'Name a chemical element that starts with {}')
by('Name a city or town in Pakistan', 'BKMS', 'Pakistan', 'Name a city or town in Pakistan that starts with {}')
by('Name a fruit', 'BCMP', 'Food', 'Name a fruit that starts with {}')
by('Name a vegetable', 'BC', 'Food', 'Name a vegetable that starts with {}')
by('Name a spice or herb used in cooking', 'CS', 'Food', 'Name a spice or herb that starts with {}')
by('Name a bird', 'CPS', 'Nature', 'Name a bird that starts with {}')
by('Name a dog breed', 'BPS', 'Nature', 'Name a dog breed that starts with {}')
by('Name a musical instrument', 'BCST', 'Arts', 'Name a musical instrument that starts with {}')
by('Name a river', 'MST', 'Nature', 'Name a river that starts with {}')
by('Name a constellation', 'CP', 'Science', 'Name a constellation that starts with {}')
by('Name a US state', 'MN', 'World', 'Name a US state that starts with {}')

# ---- views
titles = sorted({i['w'] for s in sets for i in s[2]} - set(cache))
def api(p):
    u = 'https://en.wikipedia.org/w/api.php?' + urllib.parse.urlencode(p)
    for n in range(4):
        try: return json.load(urllib.request.urlopen(urllib.request.Request(u, headers={'User-Agent': 'generic-trivia-research/1.0'}), timeout=30))
        except Exception as e:
            err = e; time.sleep(max(20 * (n + 1), int((getattr(e, 'headers', None) or {}).get('Retry-After') or 0)))  # be polite: 429 means slow down
    raise err
for b in range(0, len(titles), 50):
    part = titles[b:b + 50]; base = dict(action='query', format='json', formatversion=2, redirects=1, prop='pageviews|pageprops|description', ppprop='disambiguation', pvipdays=60, titles='|'.join(part)); cont = {}; got = {}; mp = {}
    while True:
        r = api({**base, **cont}); q = r['query']
        for k in ('normalized', 'redirects'):
            for m in q.get(k, []): mp[m['from']] = m['to']
        for p in q['pages']:
            g = got.setdefault(p['title'], {'v': 0, 'd': '', 'bad': ''})
            if p.get('missing'): g['bad'] = 'MISSING'
            if 'disambiguation' in p.get('pageprops', {}): g['bad'] = 'DISAMBIG'
            g['d'] = p.get('description', g['d']); pv = [x or 0 for x in p.get('pageviews', {}).values()]; g['v'] = max(g['v'], statistics.median(pv) if pv else 0, sum(pv) / 1e6)
        if 'continue' not in r: break
        cont = r['continue']; time.sleep(3)
    for t in part:
        e = t
        while e in mp and mp[e] != e: e = mp[e]
        if e in got: cache[t] = dict(got[e], t=e)
        else: print('NO RESULT', t)
    json.dump(cache, open(CACHE, 'w'), ensure_ascii=False); time.sleep(3)

bad = 0
for q, cat, items, par in sets:
    pages = {}
    for i in items:
        c = cache[i['w']]
        if c['bad'] or not c['v']: bad += 1; print('BAD', i['n'], '>', i['w'], c['bad'], c['v'])
        if c['t'] in pages: print('SAME PAGE (tie, fine)', q, i['n'], pages[c['t']], c['t'])
        pages[c['t']] = i['n']

# ---- order: five a day; at most two World rounds; no category twice otherwise unless needed; a source list rests two days
def order():
    left = list(sets); days = []; D = len(sets) // 5; world = lambda s: s[1] == 'World'
    while len(days) < D:
        day = []; quota = round(sum(map(world, left)) / (D - len(days)))  # spread World rounds evenly
        while len(day) < 5:
            w = len(day) < quota
            recent = {s[3] for d in days[-2:] for s in d if not world(s)} | {s[3] for s in day if s[3] not in ('countries', 'capitals')}
            pool = [s for s in left if world(s) == w] or left
            size = lambda c: sum(1 for s in left if s[1] == c)
            s = max(pool, key=lambda s: (s[3] not in recent, w or s[1] not in {x[1] for x in day}, s[3] not in {x[3] for x in day}, size(s[1]), sum(1 for x in left if x[3] == s[3]), len(s[0]) * 7919 % 101, s[0]))
            day.append(s); left.remove(s)
        days.append(sorted(day, key=lambda s: -len(s[2])))
    return [s for d in days for s in d] + left
out = []
for q, cat, items, par in order():
    r = sorted(items, key=lambda i: -cache[i['w']]['v']); n = len(r) - 1
    out.append({'q': q, 'c': cat, 'a': [[i['n'], 10 + round(90 * k / n)] + i['x'] for k, i in enumerate(r)]})
dates = time.strftime('%Y-%m-%d')
p = os.path.join(H, '../../public/js/games/rare-answers.json')
json.dump({'views': dates, 'sets': out}, open(p, 'w', encoding='utf-8'), ensure_ascii=False, separators=(',', ':'))
print(len(out), 'sets', len(out) // 5, 'days', os.path.getsize(p), 'bytes; bad', bad, 'answers', sum(len(s['a']) for s in out))
