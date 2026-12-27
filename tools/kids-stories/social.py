"""Share posts for Admin -> Social: 2 Urdu + 2 English a day, 10 minutes after the YouTube time (Pakistan). Writes social.json + POSTS.md."""
import json, sys, os
from datetime import datetime, timedelta
from texts import S
from more import more, youtube
OUT = sys.argv[1]
ALL = S + more()
for s in ALL[:5]:
    for k, l in (('en', 'english'), ('ur', 'urdu')): s['tags_' + k] = youtube(s['ep'], l)[3]
SITE = 'https://buntyfun.com'
rows = []
def url(s, k): return f"{SITE}{'/ur' if k == 'ur' else ''}/kids-stories/{s['slug']}"
def post(s, k, when, old=False):
    if k == 'en':
        body = f"{'📖' if old else '🎬 New story:'} {s['name_en']}\n\n{s['sum_en']}\n\n💬 {s['q_en'][-1]}\n\nWatch the video and read the full story aloud. Free, with no ads on the page."
        fb, ig = '👇', '📍 buntyfun.com, Kids Stories (link in bio 👆)'
    else:
        body = f"{'📖' if old else '🎬 نئی کہانی:'} {s['name_ur']}\n\n{s['sum_ur']}\n\n💬 {s['q_ur'][-1]}\n\nویڈیو دیکھیے اور پوری کہانی اردو میں پڑھ کر سنائیے۔ بالکل مفت، اور صفحے پر کوئی اشتہار نہیں۔"
        fb, ig = '👇', '📍 buntyfun.com پر بچوں کی کہانیاں (لنک بائیو میں ہے 👆)'
    rows.append(dict(ep=s['ep'], lang=k, pkt=when.strftime('%Y-%m-%d %H:%M'), utc=(when - timedelta(hours=5)).strftime('%Y-%m-%dT%H:%M'),
        link=url(s, k), image=f"{SITE}/images/kids-stories/{s['slug']}-{k}.jpg",
        facebook=f"{body} {fb}\n\n{s['tags_'+k]}", instagram=f"{body}\n{ig}\n\n{s['tags_'+k]}"))
t = lambda x: datetime.strptime(x, '%Y-%m-%d %H:%M') + timedelta(minutes=10)
for s in ALL:
    if s['ep'] >= 7:
        for k in ('ur', 'en'): post(s, k, t(s['start_' + k]))
# 12-28 to 01-02: YouTube has one episode a day, so the earlier slot shares episodes 1 to 6.
for i, s in enumerate(ALL[:6]):
    d = datetime(2026, 12, 28) + timedelta(i)
    post(s, 'ur', d + timedelta(hours=13, minutes=10), True); post(s, 'en', d + timedelta(hours=16, minutes=10), True)
hub = {'ep': 0, 'slug': '', 'tags_en': '#KidsStories #BedtimeStories #MoralStories #TinkaNest #BuntyFun', 'tags_ur': '#UrduKahani #بچوں_کی_کہانیاں #UrduStories #TinkaNestUrdu #BuntyFun',
 'name_en': 'What will you read tonight?', 'sum_en': 'A sparrow in a storm, a cat with an angry genie, a dragon who blows bubbles. Our kids stories are all in one place, each with its video, the full text to read aloud and a few questions to talk about. From tomorrow there are two new ones every day.', 'q_en': ['Which story does your child like best?'],
 'name_ur': 'آج رات کون سی کہانی؟', 'sum_ur': 'طوفان میں چڑیا، غصے والا جن، اور بلبلے نکالنے والا ڈریگن۔ بچوں کی ساری کہانیاں ایک جگہ: ہر کہانی کی ویڈیو، پڑھ کر سنانے کے لیے پورا متن، اور بات کرنے کے لیے چند سوال۔ کل سے روز دو نئی کہانیاں آئیں گی۔', 'q_ur': ['آپ کے بچے کو کون سی کہانی سب سے زیادہ پسند ہے؟']}
for k, h in (('ur', 13), ('en', 16)):
    post(hub, k, datetime(2027, 1, 3, h, 10), True)
    rows[-1]['link'] = SITE + ('/ur' if k == 'ur' else '') + '/kids-stories'
    rows[-1]['image'] = f"{SITE}/images/kids-stories/sindbad-and-the-giant-bird-{k}.jpg"
rows.sort(key=lambda r: r['pkt'])
from collections import Counter
c = Counter((r['pkt'][:10], r['lang']) for r in rows)
assert set(c.values()) == {2} and len(c) == 38, c
assert max(len(r[p]) for r in rows for p in ('facebook', 'instagram')) < 1900
json.dump(rows, open(f'{OUT}/social.json', 'w', encoding='utf-8'), ensure_ascii=False)
with open(f'{OUT}/POSTS.md', 'w', encoding='utf-8') as f:
    f.write('# Kids stories: share posts (Pakistan time)\n2 Urdu + 2 English a day, 12-28-2026 to 01-15-2027.\n')
    for r in rows: f.write(f"\n## {r['pkt']} | {r['lang'].upper()} | episode {r['ep'] or 'all'}\n{r['link']}\n\n{r['facebook']}\n")
print(len(rows), 'posts', rows[0]['pkt'], rows[-1]['pkt'], 'longest', max(len(r['facebook']) for r in rows))
