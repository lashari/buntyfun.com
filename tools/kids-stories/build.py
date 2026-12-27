"""Build app/Content/KidsStoriesData.php from the episode scripts + texts.py.
Run: python3 tools/kids-stories/build.py   (scripts live in OpenMontage/projects/<project>/script.txt or on the TINKABACKUP drive)"""
import os, re
from texts import S
from more import more, script
S = S + more()
P = os.path.expanduser('~/Desktop/AI_Tools/OpenMontage/projects')
OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), '../../app/Content/KidsStoriesData.php')
UR = {'Narrator':'','Noori':'نوری','Kaka':'کاکا','Mithu':'مٹھو','Gilu':'گِلّو','Baba Tortoise':'بابا کچھوا','Everyone':'سب','Little Bird':'ننھی چڑیا','Moti':'موتی',
 'Sheru':'شیرو','Chunni':'چُنّی','Banku':'بنکو','Dadi':'دادی','Jugni':'جگنی','Tarru':'ٹرّو','Kanti':'کانٹی','Shaam':'شام','Nilu':'نیلو','Kaku':'کاکو','Baba':'بابا','Rani':'رانی'}
UR.update({'Barfu':'برفو','Lali':'لالی','Thando':'ٹھنڈو چاچا','Tillu':'ٹلّو','Chalako':'چالاکو','Garju':'گرجو','Lambu':'لمبو','Mano':'مانو','Bakru':'سیٹھ بکرو','Gola':'گولا','Jack':'جیک','Kiko':'کیکو','Pippi':'پِپّی',
 'Bhalu':'بابا بھالو','Chamku':'چمکو','Mina':'مینا','Tiktik':'ٹِک ٹِک','Zoya':'زویا','Gilli':'گلی','Golu':'سیٹھ گولو','Handi':'ہانڈی','Mitthu':'مٹھو','Nani':'نانی','Hachi':'ہاچی','Kitsu':'کِتسو','Miko':'میکو','Professor':'پروفیسر','Tanu':'تانو',
 'Dholu':'ڈھولو','Kaju':'کاجو','Kukdi':'ککڑی','Meru':'میرو','Rosie':'روزی','Bao':'باؤ','Chiku':'چیکو','Lili':'لیلی','Zuzu':'زوزو','Gullu':'گُلو','Mama':'امی','Soni':'سونی','Timtim':'ٹم ٹم','Udi':'اُدی','Boru':'بورو','Mishi':'مشی','Nina':'نینا','Tiko':'ٹیکو',
 'Chunu':'چُنو','Kachhu':'کچھو','Rukh':'رُخ','Sindbad':'سندباد','Sissi':'سسی','Amma':'اماں','Ghonga':'گھونگا','Taus':'طاؤس صاحب','Goos':'کپتان گوس','Huff':'ہف صاحب','Marjo':'مارجو','Neel':'نیل','Smitty':'پروفیسر سمٹی','Ami':'امی','Dolma':'ڈولما خالہ','Magar':'مگر صاحب','Rang':'رنگ','Zino':'زینو',
 'Bernard':'لارڈ برنارڈ','Howard':'ہاورڈ صاحب','Jamal':'جمال','Numi':'نومی','Tut':'توت','Bruno':'برونو','Greta':'گریٹا آنٹی','Mayor':'میئر','Pim':'پِم','Quill':'ڈاکٹر کوئل','King':'بادشاہ','Mira':'میرا','Noor':'نور','Rocco':'روکو','Dhaar':'دھاڑ','Echo':'گونج','Pip':'پِپ','Toto':'ٹوٹو',
 'Ali':'علی بابا','Captain':'کپتان','Chikoo':'چیکو','Door':'دروازہ','Marjana':'مرجانہ','Qasim':'قاسم','Finn':'فِن','Grace':'گریس','Gracie':'گریس','Lord':'نواب','Owen':'ابو','Queen':'ملکہ','Chutki':'چٹکی','Dhanni':'سیٹھ دھنّی','Sara':'سارہ','Baby':'ننھا سانپ','Chuchu':'چُوچُو','Darzi':'درزی','Guddu':'گُڈّو','Nag':'ناگ','Nagina':'ناگینا','Rikki':'رِکی',
 'Fog':'دھند','Zaki':'ذکی','Betty':'بیٹی','Blood':'کرنل بلڈ','Charles':'بادشاہ چارلس','Corky':'کورکی','Perrot':'پیرٹ','Talbot':'ٹالبٹ','Bahman':'بہمن','Bird':'پرندہ','Pari':'پری','Stone':'پتھر','Cow':'سمندری گائے','Kotick':'کوٹک','Matka':'ماں','Vitch':'والرس','Bilal':'بلال','Hakim':'حکیم صاحب','Shabnam':'شبنم','Titli':'تتلی',
 'Luna':'پروفیسر لونا','Olga':'اولگا','Pico':'ڈون پیکو','Remi':'ریمی','Tono':'کپتان ٹونو','Kori':'کوری','Aladdin':'الہ دین','Badr':'بدر','Granny':'نانی','Zarbo':'زربو'})
OWN = {('moon-rabbit','Mama'):('Chanda Mama','چندا ماما'), ('golden-king-12','Kaju'):('King Kaju','بادشاہ کاجو'), ('midnight-helpers','Golu'):('Golu','سیٹھ گولو'), ('talking-bird','Stone'):('Stone','پتھر'), ('ali-baba','Ali'):('Ali Baba','علی بابا'), ('white-seal','Cow'):('Sea Cow','سمندری گائے'), ('white-seal','Matka'):('Matka','امی'), ('hare-lion','Zuzu'):('Zuzu','زوزو')}
q = lambda s: "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"
secs = lambda t: int(t.split(':')[0]) * 60 + int(t.split(':')[1])
def parts(project):
    out = []
    for raw in open(script(project), encoding='utf-8'):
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
            en, ur = OWN.get((project, f[0]), (who, UR[f[0]]))
            out[-1]['len'].append((en, f[1])); out[-1]['lur'].append((ur, f[2]))
    return out
PARTS = os.path.join(os.path.dirname(os.path.abspath(__file__)), '../../resources/kids-stories')
os.makedirs(PARTS, exist_ok=True)
b = ["<?php\n\nnamespace App\\Content;\n\n/** Made by tools/kids-stories/build.py. Do not edit by hand: change texts.py / texts2.py and build again. The story text is in resources/kids-stories. */\nclass KidsStoriesData\n{\n    public const STORIES = ["]
for s in S:
    ps = parts(s['project'])
    b.append(f"        {q(s['slug'])} => [\n            'ep' => {s['ep']}, 'playlist' => {q(s['playlist'])},")
    for l in ('en', 'ur'):
        m = s['marks_' + l].split()
        assert len(m) == len(ps), (s['slug'], l, len(m), len(ps))
        yt = s['yt_' + l]
        b.append(f"            '{l}' => [\n                'youtube' => {q(yt) if yt else 'null'}, 'start' => {q(s['start_'+l])}, 'seconds' => {s['sec_'+l]},")
        for k in ('name', 'title', 'desc', 'sum', 'moral', 'note'):
            if s.get(k+'_'+l): b.append(f"                '{k}' => {q(s[k+'_'+l])},")
        b.append("                'questions' => [" + ', '.join(q(x) for x in s['q_'+l]) + "],\n            ],")
        p = ["<?php\n\n// Made by tools/kids-stories/build.py: [start second, part name, [[who, line], ...]]\nreturn ["]
        for mark, x in zip(m, ps):
            p.append(f"    [{secs(mark)}, {q(x[l])}, [")
            p += [f"        [{q(w)}, {q(line)}]," for w, line in x['l'+l]]
            p.append("    ]],")
        p.append("];\n")
        open(f"{PARTS}/{s['slug']}-{l}.php", 'w', encoding='utf-8').write('\n'.join(p))
    b.append("        ],")
b.append("    ];\n}\n")
open(OUT, 'w', encoding='utf-8').write('\n'.join(b))
for s in S: print(s['slug'], len(s['title_en']), len(s['title_ur']), len(s['desc_en']), len(s['desc_ur']), 'video ids', s['yt_en'], s['yt_ur'])
