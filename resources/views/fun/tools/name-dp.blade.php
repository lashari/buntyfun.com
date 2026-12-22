{{-- Name DP maker: 12 designs on one 1080 px canvas, drawn on the visitor's device. The name always stays inside the round crop. --}}
<link href="https://fonts.bunny.net/css?family=noto-nastaliq-urdu:700|gulzar:400|lalezar:400|reem-kufi:700|aref-ruqaa:700|rakkas:400|marhey:700|great-vibes:400|pacifico:400|playfair-display:800|bebas-neue:400|orbitron:800|baloo-2:800&display=swap" rel="stylesheet">
<div x-data="nameDp()" class="mt-6 grid gap-6 lg:grid-cols-[1fr_1.1fr]">
    <div class="order-2 space-y-4 lg:order-1">
        <label class="block text-sm font-medium">Your name, in Urdu or English<input x-model="name" @input="draw()" maxlength="24" dir="auto" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"></label>
        <p x-show="urdu()" x-cloak><button type="button" @click="name = urdu(); font = 0; draw()" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold">Write it in Urdu: <span class="font-urdu" lang="ur" x-text="urdu()"></span></button></p>
        <label class="block text-sm font-medium">Small line under it (optional)<input x-model="line" @input="draw()" maxlength="28" dir="auto" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"></label>
        <fieldset><legend class="text-sm font-medium">Design</legend>
            <div class="mt-2 grid grid-cols-3 gap-2 text-sm"><template x-for="(k, i) in designs" :key="i"><button type="button" @click="kind = i; draw()" :aria-pressed="kind === i" :class="kind === i ? 'border-brand-500 ring-2 ring-brand-200' : 'border-slate-300'" class="rounded-xl border bg-white px-2 py-2" x-text="k.n"></button></template></div></fieldset>
        <fieldset><legend class="text-sm font-medium">Lettering</legend>
            <div class="mt-2 grid grid-cols-3 gap-2 text-sm"><template x-for="(f, i) in fonts()" :key="f[0]"><button type="button" @click="font = i; draw()" :aria-pressed="font === i" :class="font === i ? 'border-brand-500 ring-2 ring-brand-200' : 'border-slate-300'" class="rounded-xl border bg-white px-2 py-2" x-text="f[0]"></button></template></div></fieldset>
    </div>
    <div class="order-1 lg:order-2">
        <canvas x-ref="c" width="1080" height="1080" class="mx-auto max-h-[70vh] max-w-full rounded-2xl shadow-lg" role="img" :aria-label="'Name picture: ' + name"></canvas>
        <div class="mt-4 flex flex-wrap items-center justify-center gap-3">
            <canvas x-ref="r" width="160" height="160" class="h-16 w-16 rounded-full" role="img" aria-label="Round preview"></canvas>
            <button type="button" @click="save()" class="rounded-full bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700">Download DP</button>
            <button type="button" x-show="canShare" x-cloak @click="share()" class="rounded-full bg-sea-700 px-6 py-3 font-semibold text-white">Share</button>
        </div>
        <p class="mt-2 text-center text-sm text-slate-500" role="status" x-text="note"></p>
    </div>
</div>
<script>
    window.nameDp = () => {
        const T = 6.2832, NAST = '700 #px "Noto Nastaliq Urdu"', UR = [['Design style', null], ['Nastaliq', NAST], ['Gulzar', '400 #px Gulzar'], ['Kufi', '700 #px "Reem Kufi"'], ['Ruqaa', '700 #px "Aref Ruqaa"'], ['Poster', '400 #px Lalezar'], ['Rakkas', '400 #px Rakkas'], ['Round', '700 #px Marhey']],
            EN = [['Design style', null], ['Signature', '400 #px "Great Vibes"'], ['Brush', '400 #px Pacifico'], ['Classic', '800 #px "Playfair Display"'], ['Poster', '400 #px "Bebas Neue"'], ['Tech', '800 #px Orbitron'], ['Round', '800 #px "Baloo 2"']],
            isUr = (t) => /[\u0600-\u06FF]/.test(t);
        // Common names: English spellings → Urdu.
        const NAMES = {};
        'ayesha aisha aysha:عائشہ|fatima:فاطمہ|zainab zaynab:زینب|maryam mariam:مریم|khadija:خدیجہ|hira:حرا|sana:ثنا|amna:آمنہ|noor nur:نور|iqra:اقرا|laiba:لائبہ|mahnoor:ماہ نور|hafsa:حفصہ|sara sarah:سارہ|rabia:رابعہ|sidra:سدرہ|saba:صبا|sadia:سعدیہ|nida:ندا|kiran:کرن|asma:اسماء|bushra:بشریٰ|farah:فرح|hina:حنا|madiha:مدیحہ|mehwish:مہوش|nadia:نادیہ|samina:ثمینہ|shazia:شازیہ|sumaira sumera:سمیرا|zara:زارا|areeba:اریبہ|eman iman:ایمان|aliza:علیزہ|anaya:عنایہ|minahil:مناہل|alina:الینا|kinza:کنزہ|tooba tuba:طوبیٰ|javeria:جویریہ|muhammad mohammad mohammed:محمد|ahmed ahmad:احمد|ali:علی|hassan hasan:حسن|hussain husain:حسین|umar omar umer:عمر|usman:عثمان|bilal:بلال|hamza:حمزہ|abdullah:عبداللہ|ibrahim:ابراہیم|ismail:اسماعیل|yusuf yousuf yousaf:یوسف|zain:زین|fahad:فہد|faisal:فیصل|imran:عمران|kamran:کامران|kashif:کاشف|asif:آصف|adnan:عدنان|arslan:ارسلان|asad:اسد|awais owais:اویس|danish:دانش|farhan:فرحان|haider:حیدر|haris:حارث|irfan:عرفان|junaid:جنید|khalid:خالد|nadeem:ندیم|naeem:نعیم|naveed:نوید|noman:نعمان|omer:عمر|rizwan:رضوان|saad:سعد|salman:سلمان|shahid:شاہد|shahzad:شہزاد|shoaib:شعیب|sohail:سہیل|tahir:طاہر|talha:طلحہ|tariq:طارق|usama:اسامہ|waleed:ولید|waqas:وقاص|yasir:یاسر|zeeshan:ذیشان|zubair:زبیر|rehan:ریحان|ammar:عمار|anas:انس|khan:خان|malik:ملک|butt:بٹ|sheikh:شیخ|syed:سید|raza:رضا|abbas:عباس|iqbal:اقبال|akram:اکرم|aslam:اسلم|bibi:بی بی|begum:بیگم'
            .split('|').forEach((p) => { const [k, v] = p.split(':'); k.split(' ').forEach((n) => { NAMES[n] = v; }); });
        // Same "random" picture every time, so typing does not make the background jump.
        const rnd = (s) => () => { s = (s * 16807) % 2147483647; return s / 2147483647; };
        const lin = (g, a, y1 = 0, y2 = 1080, x1 = 0, x2 = 0) => { const q = g.createLinearGradient(x1, y1, x2, y2); a.forEach((c, i) => q.addColorStop(i / (a.length - 1), c)); return q; };
        const rad = (g, a, r = 760, x = 540, y = 540) => { const q = g.createRadialGradient(x, y, 0, x, y, r); a.forEach((c, i) => q.addColorStop(i / (a.length - 1), c)); return q; };
        const all = (g, f) => { g.fillStyle = f; g.fillRect(0, 0, 1080, 1080); };
        const dot = (g, x, y, r, f) => { g.fillStyle = f; g.beginPath(); g.arc(x, y, r, 0, T); g.fill(); };
        const ring = (g, r, w, c) => { g.strokeStyle = c; g.lineWidth = w; g.beginPath(); g.arc(540, 540, r, 0, T); g.stroke(); };
        const at = (g, x, y, a, s, f) => { g.save(); g.translate(x, y); g.rotate(a); g.scale(s, s); f(); g.restore(); };
        const around = (g, n, r, f, off = 0) => { for (let i = 0; i < n; i++) { const a = i / n * T + off; at(g, 540 + Math.cos(a) * r, 540 + Math.sin(a) * r, a, 1, () => f(i)); } };
        const leaf = (g, l, w, c) => { g.fillStyle = c; g.beginPath(); g.moveTo(0, 0); g.quadraticCurveTo(l / 2, -w, l, 0); g.quadraticCurveTo(l / 2, w, 0, 0); g.fill(); };
        const flower = (g, r, c, mid, n = 6) => { for (let i = 0; i < n; i++) { g.save(); g.rotate(i / n * T); g.fillStyle = c; g.beginPath(); g.ellipse(r * 0.62, 0, r * 0.5, r * 0.32, 0, 0, T); g.fill(); g.restore(); } dot(g, 0, 0, r * 0.26, mid); };
        const heart = (g, s, c) => { g.fillStyle = c; g.beginPath(); g.moveTo(0, s * 0.9); g.bezierCurveTo(-s * 1.5, -s * 0.2, -s * 0.7, -s * 1.2, 0, -s * 0.4); g.bezierCurveTo(s * 0.7, -s * 1.2, s * 1.5, -s * 0.2, 0, s * 0.9); g.fill(); };
        const spark = (g, r, c) => { g.fillStyle = c; g.beginPath(); for (let i = 0; i < 8; i++) { const q = i % 2 ? r * 0.16 : r, a = i * T / 8; g.lineTo(Math.cos(a) * q, Math.sin(a) * q); } g.fill(); };
        // n: label, bg: background, en/ur: lettering, c: fill (colour or function), line: small line colour; glow, out: [colour, width], deep: [colour, depth]
        const D = [
            { n: 'Neon', en: 2, ur: 1, c: '#fff4fb', line: '#7df9ff', glow: '#ff2fa0', bg: (g) => { all(g, '#120a22'); g.strokeStyle = 'rgba(255,255,255,.05)'; g.lineWidth = 4; for (let y = 0; y < 19; y++) for (let x = -1; x < 9; x++) g.strokeRect(x * 130 + (y % 2) * 65, y * 58, 130, 58); all(g, rad(g, ['rgba(255,47,160,.38)', 'rgba(255,47,160,0)'], 560)); g.shadowColor = '#22e6ff'; g.shadowBlur = 50; ring(g, 470, 12, '#aef8ff'); ring(g, 470, 12, '#aef8ff'); g.shadowBlur = 0; } },
            { n: 'Black gold', en: 3, ur: 2, c: (g) => lin(g, ['#fff3c4', '#e2b04a', '#8d5f16', '#f6dc8d'], 330, 750), line: '#e7c983', bg: (g) => { all(g, rad(g, ['#33302b', '#0b0a09'])); const G = lin(g, ['#fbe7a5', '#9b6a1c', '#f6dc8d'], 60, 1020, 60, 1020); ring(g, 486, 5, G); ring(g, 462, 2, G); around(g, 48, 474, () => dot(g, 0, 0, 4, '#f0cf7a')); around(g, 4, 474, () => { g.rotate(T / 8); g.fillStyle = '#f6dc8d'; g.fillRect(-20, -20, 40, 40); g.fillStyle = '#14110d'; g.fillRect(-9, -9, 18, 18); }); } },
            { n: 'Flowers', en: 1, ur: 1, c: '#7a1f3d', line: '#4e6b4a', bg: (g) => { all(g, '#fdf3ea'); const r = rnd(9); around(g, 34, 440, (i) => { g.rotate(1.2 + r()); leaf(g, 110, 26, ['#7c9a6d', '#a9bf94', '#56744c'][i % 3]); }); around(g, 13, 440, (i) => { const s = 0.8 + r() * 0.6; g.scale(s, s); flower(g, 82, ['#e8879c', '#f4b8a4', '#c94f6d', '#f7d3c4'][i % 4], '#f3c04b', 5 + i % 2); }, 0.2); } },
            { n: 'Galaxy', en: 5, ur: 3, c: '#ffffff', line: '#ffd9a8', glow: '#8f7bff', bg: (g) => { all(g, lin(g, ['#0b0726', '#2a1161', '#7a2a86', '#0e0a30'], 0, 1080, 0, 1080)); all(g, rad(g, ['rgba(255,140,190,.45)', 'rgba(255,140,190,0)'], 420, 300, 760)); all(g, rad(g, ['rgba(90,170,255,.45)', 'rgba(90,170,255,0)'], 460, 800, 300)); const r = rnd(31); for (let i = 0; i < 260; i++) dot(g, r() * 1080, r() * 1080, r() * 3.2, 'rgba(255,255,255,' + (0.3 + r() * 0.7) + ')'); at(g, 540, 540, -0.35, 1, () => { g.strokeStyle = 'rgba(255,220,180,.6)'; for (const [q, w] of [[500, 10], [470, 3], [525, 3]]) { g.lineWidth = w; g.beginPath(); g.ellipse(0, 0, q, q * 0.62, 0, 0, T); g.stroke(); } }); } },
            { n: 'Ink', en: 1, ur: 1, c: '#17130f', line: '#a3271d', bg: (g) => { all(g, '#efe5d2'); const r = rnd(5); for (let i = 0; i < 900; i++) dot(g, r() * 1080, r() * 1080, r() * 2, 'rgba(110,80,40,.13)'); g.lineCap = 'round'; for (let i = 0; i < 26; i++) { g.strokeStyle = 'rgba(163,39,29,' + (0.25 + r() * 0.6) + ')'; g.lineWidth = 2 + r() * 7; g.beginPath(); g.arc(540, 540, 440 + r() * 46, 0.5 + r() * 0.3, 5.5 + r() * 0.4); g.stroke(); } } },
            { n: 'Pop', en: 6, ur: 5, c: '#ffffff', line: '#1b1b1f', out: ['#1b1b1f', 0.12], deep: ['#e0245e', 0.09], bg: (g) => { all(g, '#ffd400'); for (let i = 0; i < 24; i++) { g.fillStyle = i % 2 ? '#ffb700' : '#ffd400'; g.beginPath(); g.moveTo(540, 540); g.arc(540, 540, 800, i * T / 24, (i + 1) * T / 24); g.fill(); } for (let y = 0; y < 27; y++) for (let x = 0; x < 27; x++) { const X = x * 42, Y = y * 42, d = Math.hypot(X - 540, Y - 540); if (d > 380) dot(g, X, Y, Math.min(17, (d - 380) / 20), '#ff5a36'); } } },
            { n: 'Moonlight', en: 1, ur: 2, c: '#fff6d8', line: '#cfe0ff', bg: (g) => { all(g, lin(g, ['#0a1638', '#1f3f7d', '#5a78b8'])); const r = rnd(77); for (let i = 0; i < 90; i++) dot(g, r() * 1080, r() * 700, 1 + r() * 3, 'rgba(255,255,255,.8)'); g.save(); g.shadowColor = '#ffe9ab'; g.shadowBlur = 60; g.fillStyle = '#ffeebc'; g.beginPath(); g.arc(540, 540, 480, 0.9, 5.4, false); g.arc(620, 500, 444, 5.33, 1.05, true); g.fill(); g.restore(); g.fillStyle = 'rgba(8,16,40,.9)'; g.beginPath(); g.moveTo(0, 1080); for (let x = 0; x <= 1080; x += 60) g.lineTo(x, 980 - Math.sin(x / 130) * 26 - (x % 120 ? 0 : 14)); g.lineTo(1080, 1080); g.fill(); } },
            { n: 'Chrome', en: 5, ur: 6, c: (g) => lin(g, ['#ffffff', '#b9c6dd', '#5e6f92', '#f5f8ff', '#8b9cc0', '#ffffff'], 350, 730), line: '#27325a', out: ['#27325a', 0.05], bg: (g) => { all(g, lin(g, ['#c8f1ff', '#e4d2ff', '#ffd3ec', '#d6fff3'], 0, 1080, 0, 1080)); for (let i = 0; i < 9; i++) ring(g, 300 + i * 34, 7, 'rgba(255,255,255,' + (0.15 + i * 0.07) + ')'); for (const [x, y, q] of [[230, 260, 90], [850, 250, 60], [820, 850, 100], [250, 830, 55], [540, 130, 46]]) at(g, x, y, 0, 1, () => spark(g, q, '#ffffff')); } },
            { n: 'Hearts', en: 2, ur: 7, c: '#ffffff', line: '#ffe3ec', out: ['#b3123f', 0.1], bg: (g) => { all(g, '#ff8fab'); const r = rnd(12); for (let i = 0; i < 60; i++) at(g, r() * 1080, r() * 1080, r() - 0.5, 1, () => heart(g, 18 + r() * 34, ['#ffb3c6', '#fb6f92', '#ffc2d1'][i % 3])); at(g, 540, 565, 0, 1, () => { heart(g, 480, '#fff'); heart(g, 455, '#e0315f'); }); } },
            { n: 'Gamer', en: 4, ur: 5, c: '#ffffff', line: '#ffd1d1', deep: ['#ff1f3d', 0.05], bg: (g) => { all(g, '#0d0d12'); const r = rnd(41); around(g, 40, 545, (i) => { const l = 60 + r() * 200; g.fillStyle = ['#ff1f3d', '#7a0c1e', '#2a2a36', '#ff5c3d'][i % 4]; g.beginPath(); g.moveTo(-l, 0); g.lineTo(260, -40 - r() * 50); g.lineTo(260, 40 + r() * 30); g.fill(); }); g.strokeStyle = '#ff1f3d'; g.lineWidth = 8; g.beginPath(); for (let i = 0; i < 6; i++) g.lineTo(540 + Math.cos(i * T / 6) * 440, 540 + Math.sin(i * T / 6) * 440); g.closePath(); g.fillStyle = 'rgba(13,13,18,.88)'; g.fill(); g.stroke(); } },
            { n: 'Truck art', en: 6, ur: 5, c: '#ffe14d', line: '#ffffff', out: ['#0c2f7a', 0.11], bg: (g) => { all(g, '#d3122f'); around(g, 28, 520, (i) => { g.fillStyle = ['#ffd21f', '#0f8f4d', '#1559c9', '#ff7a1a'][i % 4]; g.beginPath(); g.arc(0, 0, 66, 0, T); g.fill(); dot(g, 0, 0, 36, '#fff'); dot(g, 0, 0, 18, '#d3122f'); }); dot(g, 540, 540, 462, '#0f7a45'); ring(g, 462, 12, '#ffd21f'); ring(g, 436, 5, '#ffffff'); around(g, 40, 412, (i) => leaf(g, -44, 13, i % 2 ? '#ffd21f' : '#ff5fa2')); for (const [x, y] of [[540, 235], [540, 850]]) at(g, x, y, 0, 1, () => { for (const k of [-1, 1]) at(g, k * 60, 0, k > 0 ? 0 : Math.PI, 1, () => { leaf(g, 130, 34, '#ffd21f'); leaf(g, 90, 18, '#1559c9'); }); flower(g, 72, '#ff5fa2', '#ffd21f', 8); }); } },
            { n: 'Letter', en: 3, ur: 2, c: '#ffffff', line: '#ffe9cf', bg: (g, m) => { all(g, lin(g, ['#ff7b54', '#c2347a', '#4b2a8c'], 0, 1080, 0, 1080)); const t = [...m.name.trim()][0] || '', u = isUr(t); g.textAlign = 'center'; g.textBaseline = 'alphabetic'; g.font = (u ? NAST : EN[3][1]).replace('#', 760); const b = g.measureText(t), h = b.actualBoundingBoxAscent + b.actualBoundingBoxDescent; g.fillStyle = 'rgba(255,255,255,.17)'; g.fillText(u ? t : t.toUpperCase(), 540, 540 - h / 2 + b.actualBoundingBoxAscent); ring(g, 478, 6, 'rgba(255,255,255,.55)'); } },
        ];
        return {
            name: 'Ayesha', line: '', kind: 0, font: 0, note: '', canShare: false, designs: D,
            init() {
                try { this.canShare = !!navigator.canShare && navigator.canShare({ files: [new File(['x'], 'x.jpg', { type: 'image/jpeg' })] }); } catch { this.canShare = false; }
                this.draw(); window.addEventListener('load', () => this.draw());
            },
            fonts() { return isUr(this.name) ? UR : EN; },
            urdu() { if (isUr(this.name)) return ''; const w = this.name.trim().toLowerCase().split(/\s+/), u = w.map((x) => NAMES[x]); return u.every(Boolean) ? u.join(' ') : ''; },
            face(t) { const u = isUr(t), list = u ? UR : EN, k = D[this.kind]; const i = Math.min(isUr(t) === isUr(this.name) ? this.font : 0, list.length - 1); return list[i || (u ? k.ur : k.en)][1] + ', "Noto Nastaliq Urdu", sans-serif'; },
            draw() {
                if (this.font >= this.fonts().length) this.font = 0;
                this.paint();
                // Web fonts arrive when first used: paint again once they are here.
                const f = this.face(this.name || 'A').replace('#', 60);
                if (document.fonts) Promise.all([document.fonts.load(f, this.name || 'A'), document.fonts.load('700 60px "Noto Nastaliq Urdu"', 'نام')]).then(() => this.paint()).catch(() => {});
            },
            paint() {
                const g = this.$refs.c.getContext('2d'), k = D[this.kind], name = this.name.trim(), small = this.line.trim();
                g.setTransform(1, 0, 0, 1, 0, 0); g.shadowBlur = 0; g.globalAlpha = 1; g.clearRect(0, 0, 1080, 1080);
                g.save(); k.bg(g, this); g.restore();
                if (name) {
                    const w = name.split(/\s+/), n = w.length, h = Math.ceil(n / 2), rows = n > 1 && name.length > 8 ? [w.slice(0, h).join(' '), w.slice(h).join(' ')] : [name];
                    const maxW = [2, 6, 8].includes(this.kind) ? 610 : this.kind === 10 ? 680 : 760, maxH = (this.kind === 8 ? 330 : 400) - (small ? 40 : 0), face = this.face(name);
                    g.textAlign = 'center'; g.textBaseline = 'alphabetic'; g.direction = isUr(name) ? 'rtl' : 'ltr'; g.lineJoin = 'round';
                    const cx = this.kind === 6 ? 590 : 540; let s = 330, box, gap, H, W;
                    for (; s > 24; s -= 4) { g.font = face.replace('#', s); box = rows.map((t) => { const m = g.measureText(t); return { l: m.actualBoundingBoxLeft, r: m.actualBoundingBoxRight, a: m.actualBoundingBoxAscent, d: m.actualBoundingBoxDescent }; }); gap = s * 0.14; H = box.reduce((q, b) => q + b.a + b.d, gap * (rows.length - 1)); W = Math.max(...box.map((b) => b.l + b.r)); if (W <= maxW && H <= maxH) break; }
                    let y = (this.kind === 8 ? 515 : 540) - H / 2 - (small ? 40 : 0); const fill = typeof k.c === 'function' ? k.c(g) : k.c;
                    rows.forEach((t, i) => {
                        const b = box[i], x = cx + (b.l - b.r) / 2; y += b.a;
                        if (k.deep) { const d = Math.round(s * k.deep[1]); for (let j = d; j > 0; j -= 2) { g.fillStyle = k.deep[0]; if (k.out) { g.strokeStyle = k.deep[0]; g.lineWidth = s * k.out[1]; g.strokeText(t, x + j, y + j); } g.fillText(t, x + j, y + j); } }
                        if (k.out) { g.strokeStyle = k.out[0]; g.lineWidth = s * k.out[1]; g.strokeText(t, x, y); }
                        g.fillStyle = fill;
                        if (k.glow) { g.shadowColor = k.glow; for (const q of [70, 36, 16]) { g.shadowBlur = q; g.fillText(t, x, y); } g.shadowBlur = 0; }
                        g.fillText(t, x, y); y += b.d + gap;
                    });
                    if (small) this.small(g, small, y - gap + 34 + s * ((k.out ? k.out[1] / 2 : 0) + (k.deep ? k.deep[1] : 0)), k.line, cx);
                }
                g.globalAlpha = 0.7; g.direction = 'ltr'; g.textAlign = 'center'; g.textBaseline = 'alphabetic'; g.font = '600 24px Poppins, sans-serif'; const d = [2, 4, 5, 7].includes(this.kind); g.lineWidth = 5; g.strokeStyle = d ? 'rgba(255,255,255,.5)' : 'rgba(0,0,0,.45)'; g.strokeText('buntyfun.com', 960, 1058); g.fillStyle = d ? '#222' : '#fff'; g.fillText('buntyfun.com', 960, 1058); g.globalAlpha = 1;
                const r = this.$refs.r.getContext('2d'); r.imageSmoothingQuality = 'high'; r.drawImage(this.$refs.c, 0, 0, 160, 160);
            },
            small(g, t, top, col, cx) {
                const u = isUr(t); let s = u ? 52 : 50; const f = () => { g.font = u ? NAST.replace('#', s) : '600 ' + s + 'px Poppins, sans-serif'; }; f(); while (g.measureText(t).width > 540 && s > 22) { s -= 2; f(); }
                g.direction = u ? 'rtl' : 'ltr'; const m = g.measureText(t); g.fillStyle = col; g.fillText(t, cx, top + m.actualBoundingBoxAscent);
            },
            file() { return new Promise((ok) => this.$refs.c.toBlob((b) => ok(new File([b], 'name-dp.jpg', { type: 'image/jpeg' })), 'image/jpeg', 0.93)); },
            async save() { const f = await this.file(), a = document.createElement('a'); a.href = URL.createObjectURL(f); a.download = f.name; a.click(); setTimeout(() => URL.revokeObjectURL(a.href), 5000); this.note = 'Saved to your downloads.'; BF.track('fun_dp_download', { design: D[this.kind].n }); },
            async share() { try { await navigator.share({ files: [await this.file()] }); BF.track('fun_dp_share', { design: D[this.kind].n }); } catch (e) { if (e.name !== 'AbortError') this.note = 'Sharing did not work here. Use Download instead.'; } },
        };
    };
</script>
