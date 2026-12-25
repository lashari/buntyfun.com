{{-- Eid card maker: photo in a gold crescent, names and a wish. Everything is drawn on the visitor's device; nothing is uploaded. --}}
@php
    // greeting => [headline, wishes]. The Urdu lines are the ones already used on /pictures/eid-mubarak-images
    $sets = [
        'eid' => ['Eid Mubarak', ['May Allah accept your prayers and fill your home with joy.', 'From our home to yours: joy, sweets and a door that is always open.', 'Eid is a little quieter without you. Come home soon.', 'Dear elders, the queue for Eidi starts here.']],
        'eid-ur' => ['عید مبارک', ['اللہ آپ کے گھر کو عید کی خوشیوں سے بھر دے۔', 'اللہ ہماری اور آپ کی عبادتیں قبول فرمائے۔', 'جو اپنوں سے دور ہیں، انہیں بھی عید مبارک۔', 'گلے ملیے، گلے شکوے بھول جائیے۔']],
        'chand' => ['Chand Raat Mubarak', ['The moon is here, the mehndi is wet, and nobody is sleeping tonight.', 'Thank you, Allah, for letting us complete this month.']],
        'chand-ur' => ['چاند رات مبارک', ['چاند بھی آ گیا، اب آپ بھی گھر آ جائیے۔']],
        'adha' => ['Eid ul-Adha Mubarak', ['May Allah accept your sacrifice and your prayers.', 'May your home be full of guests and your heart full of peace.']],
    ];
@endphp
<div x-data="eidCard({{ Js::from($sets) }})" class="mt-6 grid gap-6 lg:grid-cols-[1fr_1.1fr]">
    <div class="order-2 space-y-4 lg:order-1">
        <label class="block text-sm font-medium">Greeting
            <select x-model="kind" @change="msg = sets[kind][1][0]; draw()" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base">
                @foreach ($sets as $k => $s)<option value="{{ $k }}">{{ $s[0] }}</option>@endforeach
            </select></label>
        <label class="block text-sm font-medium">Photo (optional, stays on your device)<input type="file" accept="image/*" @change="photo($event)" class="mt-1 block w-full text-sm"></label>
        <div x-show="img" x-cloak class="space-y-2 rounded-xl border border-slate-300 bg-white px-4 py-3">
            <label class="block text-sm font-medium">Zoom<input type="range" min="1" max="3" step="0.02" x-model.number="zoom" @input="draw()" class="mt-1 block w-full"></label>
            <label class="block text-sm font-medium">Move left or right<input type="range" min="-1" max="1" step="0.02" x-model.number="px" @input="draw()" class="mt-1 block w-full"></label>
            <label class="block text-sm font-medium">Move up or down<input type="range" min="-1" max="1" step="0.02" x-model.number="py" @input="draw()" class="mt-1 block w-full"></label>
            <button type="button" @click="img = null; $root.querySelector('input[type=file]').value = ''; draw()" class="text-sm font-semibold text-brand-700 underline">Remove photo</button>
        </div>
        <label class="block text-sm font-medium">Name on the card<input x-model="to" @input="draw()" maxlength="32" dir="auto" placeholder="e.g. Ayesha" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"></label>
        <label class="block text-sm font-medium">From (optional)<input x-model="from" @input="draw()" maxlength="32" dir="auto" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"></label>
        <label class="block text-sm font-medium">Message, English or Urdu<textarea x-model="msg" @input="draw()" rows="3" maxlength="160" dir="auto" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"></textarea></label>
        <button type="button" x-show="sets[kind][1].length > 1" @click="const l = sets[kind][1]; msg = l[(l.indexOf(msg) + 1) % l.length]; draw()" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold">Another message</button>
        <fieldset><legend class="text-sm font-medium">Design</legend>
            <div class="mt-2 grid grid-cols-3 gap-2 text-sm"><template x-for="(d, i) in designs" :key="i"><button type="button" @click="design = i; draw()" :aria-pressed="design === i" :class="design === i ? 'border-brand-500 ring-2 ring-brand-200' : 'border-slate-300'" class="rounded-xl border bg-white px-2 py-2" x-text="d.n"></button></template></div></fieldset>
        <fieldset><legend class="text-sm font-medium">Size</legend>
            <div class="mt-2 grid grid-cols-2 gap-2 text-sm"><template x-for="s in [['Square: chats, posts', 1080], ['WhatsApp status', 1920]]" :key="s[1]"><button type="button" @click="h = s[1]; draw()" :aria-pressed="h === s[1]" :class="h === s[1] ? 'border-brand-500 ring-2 ring-brand-200' : 'border-slate-300'" class="rounded-xl border bg-white px-2 py-2" x-text="s[0]"></button></template></div></fieldset>
    </div>
    <div class="order-1 lg:order-2">
        <div class="lg:sticky lg:top-24">
            <canvas x-ref="c" width="1080" height="1080" class="mx-auto max-h-[70vh] max-w-full rounded-2xl shadow-lg" role="img" :aria-label="'Eid card: ' + sets[kind][0] + ' ' + to"></canvas>
            <div class="mt-4 flex flex-wrap justify-center gap-3">
                <button type="button" @click="save()" class="rounded-full bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700">Download card</button>
                <button type="button" x-show="canShare" x-cloak @click="share()" class="rounded-full bg-sea-700 px-6 py-3 font-semibold text-white">Share</button>
            </div>
            <p class="mt-2 text-center text-sm text-slate-500" role="status" x-text="note"></p>
        </div>
    </div>
</div>
<script>
    window.eidCard = (sets) => {
        const T = Math.PI * 2, W = 1080, GOLD = ['#fff6cf', '#f3cf73', '#b47a1e', '#f9e3a0', '#8f5a12'];
        const rnd = (s) => () => { s = (s * 16807) % 2147483647; return s / 2147483647; };
        const lin = (g, a, x1, y1, x2, y2) => { const q = g.createLinearGradient(x1, y1, x2, y2); a.forEach((c, i) => q.addColorStop(i / (a.length - 1), c)); return q; };
        const rad = (g, a, x, y, r, fx = x, fy = y) => { const q = g.createRadialGradient(fx, fy, 0, x, y, r); a.forEach((c, i) => q.addColorStop(i / (a.length - 1), c)); return q; };
        const dot = (g, x, y, r, f) => { g.fillStyle = f; g.beginPath(); g.arc(x, y, r, 0, T); g.fill(); };
        const shade = (g, b, y, c = 'rgba(0,0,0,.45)') => { g.shadowColor = c; g.shadowBlur = b; g.shadowOffsetY = y; };
        const flat = (g) => { g.shadowColor = 'transparent'; g.shadowBlur = 0; g.shadowOffsetY = 0; };
        const isUr = (t) => /[\u0600-\u06FF]/.test(t);
        // glowing brass lantern on a chain
        const lantern = (g, x, y, s) => {
            const glow = rad(g, ['rgba(255,196,84,.6)', 'rgba(255,170,60,.18)', 'rgba(255,170,60,0)'], x, y + 95 * s, 210 * s); g.fillStyle = glow; g.fillRect(x - 210 * s, y - 115 * s, 420 * s, 420 * s);
            g.strokeStyle = '#d9ac52'; g.lineWidth = 2.4 * s; for (let c = y - 26 * s; c > -12; c -= 13 * s) { g.beginPath(); g.ellipse(x, c, 3.4 * s, 7.4 * s, 0, 0, T); g.stroke(); }
            const m = (w) => lin(g, ['#6d430c', '#f8dd94', '#c08a2c', '#fff3c6', '#8a5712', '#5a3507'], x - w, 0, x + w, 0), P = (f, a) => { g.fillStyle = f; g.beginPath(); a.forEach(([p, q]) => g.lineTo(x + p * s, y + q * s)); g.fill(); };
            shade(g, 26 * s, 14 * s); g.fillStyle = m(46 * s); g.beginPath(); g.moveTo(x - 46 * s, y + 42 * s); g.bezierCurveTo(x - 44 * s, y + 6 * s, x - 14 * s, y + 6 * s, x, y - 22 * s); g.bezierCurveTo(x + 14 * s, y + 6 * s, x + 44 * s, y + 6 * s, x + 46 * s, y + 42 * s); g.fill(); flat(g);
            P(m(56 * s), [[-56, 42], [56, 42], [50, 56], [-50, 56]]);
            P(rad(g, ['#fffbe0', '#ffd36b', '#f08a1d', '#8c3f08'], x, y + 100 * s, 74 * s), [[-46, 56], [46, 56], [58, 98], [40, 146], [-40, 146], [-58, 98]]);
            g.strokeStyle = m(56 * s); g.lineWidth = 5 * s; for (const [a, b, c] of [[-46, -58, -40], [-16, -20, -14], [16, 20, 14], [46, 58, 40]]) { g.beginPath(); g.moveTo(x + a * s, y + 56 * s); g.lineTo(x + b * s, y + 98 * s); g.lineTo(x + c * s, y + 146 * s); g.stroke(); }
            g.lineWidth = 4 * s; g.beginPath(); g.moveTo(x - 58 * s, y + 98 * s); g.lineTo(x + 58 * s, y + 98 * s); g.stroke();
            P(m(50 * s), [[-46, 146], [46, 146], [54, 160], [-54, 160]]); P(m(30 * s), [[-34, 160], [34, 160], [8, 184], [-8, 184]]); dot(g, x, y + 192 * s, 8 * s, m(8 * s));
        };
        // domes and minarets with side light
        const mosque = (g, h, y, s, c, lit) => {
            const F = (w) => (x) => lin(g, [c[0], c[1], c[2]], x - w, 0, x + w, 0);
            const dome = (x, r, base) => { g.fillStyle = rad(g, [c[0], c[1], c[2]], x, base - r * 0.4, r * 1.7, x - r * 0.45, base - r * 0.9); g.beginPath(); g.moveTo(x - r * 0.92, base); g.bezierCurveTo(x - r * 1.3, base - r * 0.85, x - r * 0.35, base - r * 1.1, x, base - r * 1.65); g.bezierCurveTo(x + r * 0.35, base - r * 1.1, x + r * 1.3, base - r * 0.85, x + r * 0.92, base); g.fill(); g.fillStyle = lit; g.fillRect(x - 1.6 * s, base - r * 1.65 - 24 * s, 3.2 * s, 26 * s); dot(g, x, base - r * 1.65 - 26 * s, 4.5 * s, lit); };
            const win = (x, b, w, q) => { g.fillStyle = lit; g.beginPath(); g.moveTo(x - w, b); g.lineTo(x - w, b - q * 0.55); g.quadraticCurveTo(x - w, b - q * 0.85, x, b - q); g.quadraticCurveTo(x + w, b - q * 0.85, x + w, b - q * 0.55); g.lineTo(x + w, b); g.fill(); };
            const tower = (x, t) => { g.fillStyle = F(15 * s)(x); g.fillRect(x - 13 * s, y - t, 26 * s, h - y + t); for (const q of [0, t * 0.45]) { g.fillStyle = F(22 * s)(x); g.fillRect(x - 21 * s, y - t + q, 42 * s, 9 * s); } dome(x, 14 * s, y - t); win(x, y - t + 50 * s, 4 * s, 24 * s); };
            for (const k of [-1, 1]) { tower(540 + k * 470 * s, 210 * s); tower(540 + k * 265 * s, 150 * s); }
            for (const k of [-1, 1]) { dome(540 + k * 365 * s, 62 * s, y - 24 * s); dome(540 + k * 165 * s, 50 * s, y - 34 * s); }
            dome(540, 104 * s, y - 40 * s); g.fillStyle = F(480 * s)(540); g.fillRect(0, y - 42 * s, W, h);
            for (let i = -12; i <= 12; i++) win(540 + i * 54 * s, y + 18 * s, 12 * s, i ? 46 * s : 66 * s);
        };
        // eight-point star lattice, raised: dark line under a light one
        const lattice = (g, h, c, a) => { const S = 135, one = (col, o) => { g.strokeStyle = col; g.lineWidth = 3; for (let y = 0; y <= h + S; y += S) for (let x = 0; x <= W + S; x += S) { for (const t of [0, T / 8]) { g.beginPath(); for (let i = 0; i < 4; i++) { const q = t + i * T / 4 + T / 8; g.lineTo(x + Math.cos(q) * S * 0.5 + o, y + Math.sin(q) * S * 0.5 + o); } g.closePath(); g.stroke(); } g.beginPath(); g.arc(x + S / 2 + o, y + S / 2 + o, S * 0.14, 0, T); g.stroke(); } }; g.globalAlpha = a; one('rgba(0,0,0,.75)', 3); one(c, 0); g.globalAlpha = 1; };
        const rose = (g, x, y, r, c, seed) => { const q = rnd(seed); shade(g, r * 0.35, r * 0.16, 'rgba(60,10,30,.45)'); for (const [n, d, s] of [[7, 0.62, 0.52], [6, 0.4, 0.46], [5, 0.2, 0.36]]) { const o = q() * T; for (let i = 0; i < n; i++) { const a = o + i / n * T, X = x + Math.cos(a) * r * d, Y = y + Math.sin(a) * r * d; g.save(); g.translate(X, Y); g.rotate(a); g.fillStyle = rad(g, [c[2], c[1], c[0]], 0, 0, r * s, -r * s * 0.7, 0); g.beginPath(); g.ellipse(0, 0, r * s * 0.86, r * s, 0, 0, T); g.fill(); g.restore(); } } flat(g); dot(g, x, y, r * 0.17, rad(g, ['#fff0b8', '#e0a030'], x, y, r * 0.17)); };
        const leaf = (g, x, y, a, l) => { g.save(); g.translate(x, y); g.rotate(a); shade(g, 12, 6, 'rgba(20,40,20,.4)'); g.fillStyle = lin(g, ['#b8d39c', '#5f8f57', '#2f5c3a'], 0, -l * 0.2, 0, l * 0.2); g.beginPath(); g.moveTo(0, 0); g.quadraticCurveTo(l / 2, -l * 0.36, l, 0); g.quadraticCurveTo(l / 2, l * 0.36, 0, 0); g.fill(); flat(g); g.restore(); };
        const flowers = (g, h, c) => { const r = rnd(17), at = [[70, 70, 105], [215, 40, 72], [45, 225, 74], [W - 70, h - 70, 110], [W - 225, h - 45, 74], [W - 45, h - 230, 76], [W - 60, 60, 66], [60, h - 60, 70]]; for (const [x, y] of at) for (let i = 0; i < 6; i++) leaf(g, x, y, i / 6 * T + r(), 120 + r() * 50); at.forEach(([x, y, q], i) => rose(g, x, y, q, c[i % c.length], 5 + i)); };
        const arch = (g, h, wall, inner) => { const top = h > 1100 ? 120 : 34, L = 118, R = W - 118, s = top + 300, path = () => { g.moveTo(L, h + 40); g.lineTo(L, s); g.bezierCurveTo(L, top + 130, 400, top + 110, 540, top); g.bezierCurveTo(680, top + 110, R, top + 130, R, s); g.lineTo(R, h + 40); g.closePath(); };
            g.fillStyle = inner(g, h); g.fillRect(0, 0, W, h); g.save(); shade(g, 60, 22, 'rgba(40,22,0,.75)'); g.fillStyle = wall(g, h); g.beginPath(); g.rect(-60, -60, W + 120, h + 160); path(); g.fill('evenodd'); g.restore();
            for (const [w, c] of [[26, lin(g, GOLD, 0, 0, W, h)], [4, '#fff7da']]) { g.lineWidth = w; g.strokeStyle = c; g.beginPath(); path(); g.stroke(); } };
        const sky = (g, h, n, far) => { const r = rnd(91); for (let i = 0; i < n; i++) dot(g, r() * W, r() * h * far, 0.8 + r() * 2.6, 'rgba(255,255,255,' + (0.25 + r() * 0.7) + ')'); for (let i = 0; i < 16; i++) { const x = r() * W, y = h * (0.45 + r() * 0.5), q = 20 + r() * 55; dot(g, x, y, q, rad(g, ['rgba(255,214,130,.20)', 'rgba(255,214,130,.12)', 'rgba(255,214,130,0)'], x, y, q)); } };
        const hang = (g, h) => { const t = h > 1100; for (const [x, y, s] of t ? [[120, 330, 1.05], [960, 330, 1.05], [250, 130, 0.72], [830, 130, 0.72]] : [[96, 250, 0.86], [984, 250, 0.86], [205, 80, 0.56], [875, 80, 0.56]]) lantern(g, x, y, s); };
        const LIGHT = ['#fffbe6', '#ffe39a', '#eeb94a'], DARK = ['#9a6416', '#6d430c', '#a9741f'];
        // n: name, ink: message colour, head: headline gradient, name: name colour, foot: space kept free at the bottom, bg: painter
        const D = [
            { n: 'Moonlit mosque', ink: '#eaf1ff', head: LIGHT, name: '#ffffff', foot: 0.245, bg: (g, h) => { g.fillStyle = lin(g, ['#050b24', '#102a5e', '#3a5a9c', '#8a7aa8'], 0, 0, 0, h); g.fillRect(0, 0, W, h); sky(g, h, 170, 0.7); g.globalAlpha = 0.5; mosque(g, h, h - 120, h > 1100 ? 0.74 : 0.6, ['#4a66a0', '#2c4680', '#1c3164'], '#c9b98a'); g.globalAlpha = 1; g.fillStyle = lin(g, ['rgba(160,170,215,0)', 'rgba(160,170,215,.35)'], 0, h - 260, 0, h); g.fillRect(0, h - 260, W, 260); mosque(g, h, h - 66, h > 1100 ? 1.06 : 0.8, ['#24407c', '#0f2250', '#060f2c'], '#ffcf6b'); hang(g, h); } },
            { n: 'Emerald gold', ink: '#e9fff5', head: LIGHT, name: '#ffffff', foot: 0.07, bg: (g, h) => { arch(g, h, (g, h) => lin(g, ['#0c6b52', '#064335', '#0a5a46'], 0, 0, W, h), (g, h) => rad(g, ['#0f7d61', '#05493a', '#022a22'], 540, h * 0.42, h * 0.75)); g.save(); g.globalCompositeOperation = 'soft-light'; lattice(g, h, '#ffe9a8', 0.6); g.restore(); hang(g, h); } },
            { n: 'Rose garden', ink: '#5b2338', head: ['#c2356a', '#8e1b48', '#c2356a'], name: '#4a1228', foot: 0.12, light: 1, bg: (g, h) => { g.fillStyle = rad(g, ['#fffaf6', '#ffe9e6', '#f6bfca'], 540, h / 2, h * 0.75); g.fillRect(0, 0, W, h); flowers(g, h, [['#a3174c', '#e8517f', '#ffc3d3'], ['#d77a90', '#f8b9c6', '#fff0f2'], ['#c9683f', '#f6a77c', '#ffe2cc']]); } },
            { n: 'Ivory arch', ink: '#4b361a', head: DARK, name: '#3b2608', foot: 0.07, light: 1, bg: (g, h) => { arch(g, h, (g, h) => lin(g, ['#fffdf6', '#efe0c4', '#fbf3e2'], 0, 0, W, h), (g, h) => rad(g, ['#fffdf7', '#f9ecd2', '#e6cb9b'], 540, h * 0.45, h * 0.75)); g.save(); g.globalCompositeOperation = 'multiply'; lattice(g, h, '#c79a4c', 0.16); g.restore(); hang(g, h); } },
            { n: 'Sunset', ink: '#fff3e4', head: LIGHT, name: '#ffffff', foot: 0.245, bg: (g, h) => { g.fillStyle = lin(g, ['#2a1048', '#7b2466', '#d8553f', '#ffb45a'], 0, 0, 0, h); g.fillRect(0, 0, W, h); sky(g, h, 90, 0.4); dot(g, 540, h - 190, 330, rad(g, ['rgba(255,240,180,.75)', 'rgba(255,190,90,.3)', 'rgba(255,190,90,0)'], 540, h - 190, 330)); mosque(g, h, h - 66, h > 1100 ? 1.06 : 0.8, ['#7a2f5a', '#3d1240', '#1d0826'], '#ffd98a'); hang(g, h); } },
            { n: 'Black gold', ink: '#f1e6cd', head: LIGHT, name: '#fff6dc', foot: 0.105, bg: (g, h) => { g.fillStyle = rad(g, ['#3a3227', '#17130e', '#060504'], 540, h * 0.42, h * 0.75); g.fillRect(0, 0, W, h); lattice(g, h, '#d9ac52', 0.17); sky(g, h, 0, 1); const G = lin(g, GOLD, 0, 0, W, h); shade(g, 18, 8); g.strokeStyle = G; g.lineWidth = 12; g.strokeRect(34, 34, W - 68, h - 68); flat(g); g.lineWidth = 2.5; g.strokeRect(54, 54, W - 108, h - 108); hang(g, h); } },
        ];
        const cache = {};
        return {
            sets, kind: 'eid', msg: sets.eid[1][0], to: '', from: '', design: 0, h: 1080, img: null, zoom: 1, px: 0, py: 0, note: '', canShare: false, designs: D,
            init() {
                try { this.canShare = !!navigator.canShare && navigator.canShare({ files: [new File(['x'], 'x.jpg', { type: 'image/jpeg' })] }); } catch { this.canShare = false; }
                this.draw(); if (document.fonts) Promise.all(['700 60px Poppins', '500 40px Poppins', '700 60px "Noto Nastaliq Urdu"', '40px "Noto Nastaliq Urdu"'].map((f) => document.fonts.load(f, f.includes('Urdu') ? 'عید' : 'A'))).then(() => this.draw()).catch(() => {});
            },
            photo(e) {
                const f = e.target.files[0]; if (!f) return; const u = URL.createObjectURL(f), im = new Image(); this.note = '';
                im.onload = () => { const s = Math.min(1, 1400 / Math.min(im.width, im.height)), c = document.createElement('canvas'); c.width = Math.max(1, im.width * s | 0); c.height = Math.max(1, im.height * s | 0); c.getContext('2d').drawImage(im, 0, 0, c.width, c.height); this.img = Object.freeze({ get: () => c }); this.zoom = 1; this.px = this.py = 0; this.draw(); URL.revokeObjectURL(u); };
                im.onerror = () => { this.note = 'This file could not be opened as a photo. Try a JPG or PNG.'; URL.revokeObjectURL(u); }; im.src = u;
            },
            // gold crescent; the photo sits in its hollow
            moon(g, cx, cy, r) {
                const R = r * 1.2, d = r * 0.27, q = r * 1.03, A = Math.acos((R * R + d * d - q * q) / (2 * R * d)), B = Math.atan2(R * Math.sin(A), R * Math.cos(A) - d), t = -0.6;
                const path = () => { g.beginPath(); g.arc(0, 0, R, A, T - A); g.arc(d, 0, q, -B, B, true); g.closePath(); };
                g.save(); g.translate(cx - Math.cos(t) * d, cy - Math.sin(t) * d); g.rotate(t); shade(g, 34, 14, 'rgba(0,0,0,.5)'); g.fillStyle = lin(g, ['#fff4c4', '#f0c661', '#c58b28', '#ffe9a6', '#9a6214'], -R, -R * 0.6, R * 0.2, R); path(); g.fill(); flat(g);
                path(); g.clip(); g.lineWidth = r * 0.07; g.strokeStyle = 'rgba(255,255,240,.6)'; g.beginPath(); g.arc(r * 0.03, r * 0.02, R, 0, T); g.stroke(); g.strokeStyle = 'rgba(110,64,8,.45)'; g.beginPath(); g.arc(d, 0, q, 0, T); g.stroke(); g.restore();
                if (!this.img) { const x = cx + r * 0.3, y = cy - r * 0.06; g.save(); shade(g, 20, 8); g.fillStyle = lin(g, ['#fff6cf', '#e5b64f', '#a86f18'], x, y - r * 0.36, x, y + r * 0.36); g.beginPath(); for (let i = 0; i < 10; i++) { const k = i % 2 ? 0.15 : 0.36, a = i * T / 10 - T / 4; g.lineTo(x + Math.cos(a) * r * k, y + Math.sin(a) * r * k); } g.fill(); g.restore(); return; }
                const im = this.img.get(), s = Math.max(2 * r / im.width, 2 * r / im.height) * this.zoom, w = im.width * s, h = im.height * s;
                g.save(); shade(g, 22, 8); dot(g, cx, cy, r, '#fff'); flat(g); g.beginPath(); g.arc(cx, cy, r * 0.965, 0, T); g.clip(); g.imageSmoothingQuality = 'high'; g.drawImage(im, cx - w / 2 + this.px * (w / 2 - r), cy - h / 2 + this.py * (h / 2 - r), w, h); g.restore();
            },
            wrap(g, t, max) { const out = []; for (const para of t.split('\n')) { let l = ''; for (const word of para.trim().split(/\s+/)) { const n = l ? l + ' ' + word : word; if (g.measureText(n).width > max && l) { out.push(l); l = word; } else l = n; } out.push(l); } return out; },
            draw() {
                const c = this.$refs.c, h = this.h, k = D[this.design], id = this.design + '-' + h; if (c.height !== h) c.height = h; const g = c.getContext('2d');
                if (!cache[id]) { const b = document.createElement('canvas'); b.width = W; b.height = h; k.bg(b.getContext('2d'), h); cache[id] = b; }
                g.drawImage(cache[id], 0, 0);
                const tall = h > 1100, top = h * (tall ? 0.13 : 0.075), bottom = h * (1 - k.foot), max = 690, F = (t, wt, px) => isUr(t) ? wt + ' ' + px * 0.82 + 'px "Noto Nastaliq Urdu", serif' : wt + ' ' + px + 'px Poppins, sans-serif';
                // [text, weight, size, colour, space above]
                const B = [[this.sets[this.kind][0], 700, 92, 'head', 34], [this.to.trim(), 700, 72, k.name, 4], [this.msg.trim(), 500, 38, k.ink, 14], [this.from.trim() && (isUr(this.from) ? this.from.trim() : 'From ' + this.from.trim()), 700, 36, 'head', 18]].filter((b) => b[0]);
                let r = tall ? (this.img ? 270 : 210) : (this.img ? 178 : 128), rows, H;
                for (let s = tall ? 1.25 : 1; s > 0.3; s *= 0.95) {
                    rows = []; H = r * 2.5; let wide = false;
                    for (const [t, wt, size, col, gap] of B) { let px = size; g.font = F(t, wt, px * s); if (size > 60) { while (px > size * 0.55 && g.measureText(t).width > max) { px -= 2; g.font = F(t, wt, px * s); } } const lh = px * s * (isUr(t) ? 1.95 : 1.28); H += gap * s; this.wrap(g, t, max).forEach((l, i) => { if (g.measureText(l).width > max) wide = true; rows.push([l, g.font, col, lh, i ? 0 : gap * s]); H += lh; }); }
                    if (H <= bottom - top && !wide) break; if (H > bottom - top) r *= 0.985;
                }
                let y = top + Math.max(0, (bottom - top - H) / 2); this.moon(g, 540 + r * 0.2, y + r * 1.1, r); y += r * 2.5;
                g.textAlign = 'center'; g.textBaseline = 'middle';
                for (const [t, f, col, lh, gap] of rows) { y += gap; g.font = f; g.direction = isUr(t) ? 'rtl' : 'ltr'; if (k.light) shade(g, 0, 2, 'rgba(255,255,255,.8)'); else shade(g, 12, 5, 'rgba(0,0,0,.6)'); g.fillStyle = col === 'head' ? lin(g, k.head, 0, y, 0, y + lh) : col; g.fillText(t, 540, y + lh / 2); y += lh; } flat(g);
                g.direction = 'ltr'; g.font = '500 22px Poppins, sans-serif'; g.fillStyle = k.light ? 'rgba(60,35,10,.8)' : 'rgba(255,255,255,.85)'; g.fillText('buntyfun.com', 540, h - (this.design === 5 ? 78 : 26));
            },
            file() { return new Promise((ok) => this.$refs.c.toBlob((b) => ok(new File([b], 'eid-card.jpg', { type: 'image/jpeg' })), 'image/jpeg', 0.93)); },
            async save() { const f = await this.file(), a = document.createElement('a'); a.href = URL.createObjectURL(f); a.download = f.name; a.click(); setTimeout(() => URL.revokeObjectURL(a.href), 5000); this.note = 'Saved to your downloads.'; BF.track('fun_eid_card_download', { design: D[this.design].n, photo: this.img ? 1 : 0 }); },
            async share() { try { await navigator.share({ files: [await this.file()], text: 'Make yours: ' + location.origin + location.pathname }); BF.track('fun_eid_card_share', { design: D[this.design].n }); } catch (e) { if (e.name !== 'AbortError') this.note = 'Sharing did not work here. Use Download instead.'; } },
        };
    };
</script>
