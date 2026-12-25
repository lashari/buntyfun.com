"""Build app/Content/KidsStoriesData.php from the episode scripts + texts.py.
Run: python3 tools/kids-stories/build.py   (scripts live in OpenMontage/projects/<project>/script.txt)"""
import os, re
from texts import S
P = os.path.expanduser('~/Desktop/AI_Tools/OpenMontage/projects')
OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), '../../app/Content/KidsStoriesData.php')
UR = {'Narrator':'','Noori':'نوری','Kaka':'کاکا','Mithu':'مٹھو','Gilu':'گِلّو','Baba Tortoise':'بابا کچھوا','Everyone':'سب','Little Bird':'ننھی چڑیا','Moti':'موتی',
 'Sheru':'شیرو','Chunni':'چُنّی','Banku':'بنکو','Dadi':'دادی','Jugni':'جگنی','Tarru':'ٹرّو','Kanti':'کانٹی','Shaam':'شام','Nilu':'نیلو','Kaku':'کاکو','Baba':'بابا','Rani':'رانی'}
q = lambda s: "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"
secs = lambda t: int(t.split(':')[0]) * 60 + int(t.split(':')[1])
def parts(project):
    out = []
    for raw in open(f'{P}/{project}/script.txt', encoding='utf-8'):
        l = raw.strip()
        if not l: continue
        if l[0] == '#':
            f = [x.strip() for x in l[1:].split('|')]
            out.append({'en': f[0], 'ur': f[1], 'len': [], 'lur': []})
            if len(f) > 2: out[-1]['len'].append(('@', f[2]))
        elif l[0] == '@':
            out[-1]['len'].append(('@', re.sub(r'^@[\d.]*\s*', '', l)))
        else:
            f = [x.strip() for x in l.split('|')]
            assert len(f) >= 3 and f[0] in UR, l
            who = '' if f[0] == 'Narrator' else f[0]
            out[-1]['len'].append((who, f[1])); out[-1]['lur'].append((UR[f[0]], f[2]))
    return out
b = ["<?php\n\nnamespace App\\Content;\n\n/** Made by tools/kids-stories/build.py. Do not edit by hand: change texts.py and build again. */\nclass KidsStoriesData\n{\n    public const STORIES = ["]
for s in S:
    ps = parts(s['project'])
    b.append(f"        {q(s['slug'])} => [\n            'ep' => {s['ep']}, 'playlist' => {q(s['playlist'])},")
    for l in ('en', 'ur'):
        m = s['marks_' + l].split()
        assert len(m) == len(ps), (s['slug'], l, len(m), len(ps))
        yt = s['yt_' + l]
        b.append(f"            '{l}' => [\n                'youtube' => {q(yt) if yt else 'null'}, 'start' => {q(s['start_'+l])}, 'seconds' => {s['sec_'+l]},")
        for k in ('name', 'title', 'desc', 'sum', 'moral'): b.append(f"                '{k}' => {q(s[k+'_'+l])},")
        b.append("                'questions' => [" + ', '.join(q(x) for x in s['q_'+l]) + "],\n                'parts' => [")
        for mark, p in zip(m, ps):
            b.append(f"                    [{secs(mark)}, {q(p[l])}, [")
            b += [f"                        [{q(w)}, {q(t)}]," for w, t in p['l'+l]]
            b.append("                    ]],")
        b.append("                ],\n            ],")
    b.append("        ],")
b.append("    ];\n}\n")
open(OUT, 'w', encoding='utf-8').write('\n'.join(b))
for s in S: print(s['slug'], len(s['title_en']), len(s['title_ur']), len(s['desc_en']), len(s['desc_ur']), 'video ids', s['yt_en'], s['yt_ur'])
