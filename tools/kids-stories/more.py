"""Turns texts2.py + the youtube-text files of an episode into the same dicts as texts.py."""
import os, re, glob
from datetime import date, timedelta
from texts2 import T
HERE = os.path.dirname(os.path.abspath(__file__))
P = os.path.expanduser('~/Desktop/AI_Tools/OpenMontage/projects')
USB = '/Volumes/TINKABACKUP/Tinka_Nest'
# YouTube ids from Studio, 12-27-2026
EN = dict(zip(range(6, 38), 'KXM9aNlacM8 kH4mJWaDE9k pS84h8V0FdA KfK4NhhTyQw qvQKg6SLkIg hr9HWyZEniw Dp_J3gjUrHQ jRlZ2SkMqLA aoTxCIxEKVQ PHMoZZ_Rm0k lsbt12nva-Q jLEDcGYjySw 8KprrH2NWWs kECShNPP6uk oWr3ovcuEvo xrIVLap_B2Y 3e0UXjKILS4 1mY4Zpnfii4 ZwFSBcT0_A4 YvKGGLa_xjw mlEkwWmjm6g _21glbji0pc oxU4n7HDxwQ -_BesTWHNX0 cJHtRyEMAdk F-EXoq45WkE -BbWOB9g0jM 7Q6hdKrzcvo z0zIzjlWjuk OJEBGXdxoPQ lttHtjvJWOI 2IBGxdAv2pU'.split()))
UR = dict(zip(range(6, 38), '4yumKsy8ubY CoCAmYiKMXY FS3mJUsOAlE zcEjnCUxP_0 RQjav99-c98 KYUrzM3UfM8 WASKgnALYgw IJuhe5w7srI ZjocicFe8Pw PeKJDMRgBSk xlSryPGTrec 9Sq-hMHnH5o MlWY-abBKA4 BMr7QehuXPk DgqUUpG8lMQ HstROL2i9OI e9MK0-bNZjo B09MXrigxnM KsY8WcZ8l3M -MzYI8D2aiU vB8qPsHmyFo _Y9mwCqg0Uo Yd5DdL1Mmhw TnVdAsJ3yr8 vpNfoglvJyM ByOS4BNxIss WMQkz6MbaO8 PVorLNdXNjA b8p8xUM4kVM 2VNLinoH_9k BpVPfvIvb3Y IIZOsJ1FAhA'.split()))
assert len(EN) == len(UR) == 32

def starts(ep):
    """YouTube times, Pakistan time: (en, ur)."""
    if ep == 6: return '2026-12-27 22:00', '2026-12-27 19:00'
    if ep <= 13: d, late = date(2026, 12, 28) + timedelta(ep - 7), True
    else: d, late = date(2027, 1, 4) + timedelta((ep - 14) // 2), ep % 2 == 1
    return (f'{d} 20:00', f'{d} 17:00') if late else (f'{d} 16:00', f'{d} 13:00')

def script(project):
    for f in (f'{HERE}/scripts/{project}.txt', f'{P}/{project}/script.txt', f'{USB}/Project_Files/{project}/script.txt'):
        if os.path.exists(f): return f
    raise SystemExit('no script: ' + project)

def youtube(ep, lang):
    """summary, parents' note, part times, hashtags."""
    f = glob.glob(f'{USB}/Ready_to_Upload/Episode_{ep:02d}_*/youtube-text-{lang}.txt')[0]
    L = [l.strip() for l in open(f, encoding='utf-8')]
    body = L[L.index(next(l for l in L if l.startswith('DESCRIPTION'))) + 1:]
    marks = [m.group(1) for l in body if (m := re.match(r'(\d+:\d\d) \S', l))]
    tags = next(l for l in reversed(body) if l.startswith('#'))
    text = [l for l in body if l and not l.startswith(('#', '"', 'Story parts', 'Watch in', 'کہانی کے حصے', 'انگریزی میں')) and 'youtube.com' not in l and not re.match(r'\d+:\d\d ', l)]
    note = next((l for l in text if re.match(r'(A note f|F)or parents|والدین کے لیے', l)), '')
    note = re.sub(r'^((A note f|F)or parents[^:]*|والدین کے لیے[^:]*):\s*', '', note)
    return text, note[:1].upper() + note[1:], ' '.join(marks), tags

def more():
    secs = {}
    for l in open(f'{HERE}/seconds.txt'):
        a, b, c = l.split(); secs[int(a), b] = int(float(c))
    out = []
    for (ep, slug, project, playlist, ne, te, de, me, qe, nu, tu, du, mu, qu) in T:
        s = dict(ep=ep, slug=slug, project=project, playlist=playlist, start_en=starts(ep)[0], start_ur=starts(ep)[1], yt_en=EN[ep], yt_ur=UR[ep],
                 name_en=ne, title_en=te, desc_en=de, moral_en=me, q_en=qe, name_ur=nu, title_ur=tu, desc_ur=du, moral_ur=mu, q_ur=qu)
        for k, lang in (('en', 'english'), ('ur', 'urdu')):
            text, s['note_' + k], s['marks_' + k], s['tags_' + k] = youtube(ep, lang)
            s['sum_' + k] = text[0]
            s['sec_' + k] = secs[ep, lang]
        out.append(s)
    return out
