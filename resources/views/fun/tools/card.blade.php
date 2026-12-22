@php
    $wall = $cfg['mode'] === 'wallpaper';
    $y = \App\Content\NewYearWishes::YEAR;
    // occasion => [label, headline, first message, design]
    $occasions = [
        'new-year' => ['New Year', "Happy New Year $y", "May $y bring you good health, peace and plenty of reasons to smile.", 'fireworks'],
        'birthday' => ['Birthday', 'Happy Birthday', 'Wishing you a day full of laughter and a year full of good news.', 'confetti'],
        'eid' => ['Eid', 'Eid Mubarak', 'May Allah accept your prayers and fill your home with joy.', 'crescent'],
        'ramadan' => ['Ramadan', 'Ramadan Mubarak', 'Wishing you a month of peace, patience and accepted prayers.', 'crescent'],
        'jumma' => ['Jumma', 'Jumma Mubarak', 'May this blessed Friday bring ease to your heart and barakah to your home.', 'crescent'],
        'anniversary' => ['Anniversary', 'Happy Anniversary', 'Here is to many more years of love, patience and shared tea.', 'hearts'],
        'thank-you' => ['Thank you', 'Thank You', 'Your kindness made a real difference. I will not forget it.', 'waves'],
        'morning' => ['Good morning', 'Good Morning', 'Start slowly, smile once, and have a lovely day.', 'sunrise'],
        'get-well' => ['Get well', 'Get Well Soon', 'Rest well and take your time. We are all thinking of you.', 'waves'],
    ];
@endphp
<div x-data="funCard({{ Js::from(['wall' => $wall, 'occasion' => $cfg['occasion'], 'occasions' => $occasions]) }})" class="mt-6 grid gap-6 lg:grid-cols-[1fr_1.1fr]">
    <div class="order-2 space-y-4 lg:order-1">
        @unless ($wall)
            <label class="block text-sm font-medium">Occasion
                <select x-model="occ" @change="pick()" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base">
                    @foreach ($occasions as $k => $o)<option value="{{ $k }}">{{ $o[0] }}</option>@endforeach
                </select></label>
            <label class="block text-sm font-medium">Name of the person<input x-model="to" @input="draw()" maxlength="40" placeholder="e.g. Ayesha" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"></label>
        @endunless
        <label class="block text-sm font-medium">{{ $wall ? 'Name, word or short quote (optional)' : 'Message (English or Urdu)' }}
            <textarea x-model="msg" @input="draw()" rows="3" maxlength="220" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"></textarea></label>
        @unless ($wall)
            <label class="block text-sm font-medium">From (optional)<input x-model="from" @input="draw()" maxlength="40" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"></label>
        @endunless
        <fieldset><legend class="text-sm font-medium">Design</legend>
            <div class="mt-2 grid grid-cols-3 gap-2 text-sm">
                <template x-for="d in Object.keys(designs)" :key="d"><button type="button" @click="design = d; draw()" :aria-pressed="design === d" :class="design === d ? 'border-brand-500 ring-2 ring-brand-200' : 'border-slate-300'" class="rounded-xl border bg-white px-2 py-2 capitalize" x-text="d"></button></template>
            </div></fieldset>
        <fieldset><legend class="text-sm font-medium">Colours</legend>
            <div class="mt-2 flex flex-wrap gap-2">
                <template x-for="(p, i) in palettes" :key="i"><button type="button" @click="pal = i; draw()" :aria-pressed="pal === i" :aria-label="'Colours ' + (i + 1)" :style="'background:linear-gradient(135deg,' + p[0] + ',' + p[1] + ')'" :class="pal === i ? 'ring-4 ring-brand-300' : ''" class="h-10 w-10 rounded-full border border-slate-300"></button></template>
            </div></fieldset>
        <label class="block text-sm font-medium">Size
            <select x-model="size" @change="draw()" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base">
                @unless ($wall)<option value="1080x1080">Square: chats and posts</option>@endunless
                <option value="1080x1920">{{ $wall ? 'Phone wallpaper' : 'Status: WhatsApp and stories' }}</option>
                <option value="1920x1080">{{ $wall ? 'Laptop or PC wallpaper' : 'Landscape: Facebook and email' }}</option>
            </select></label>
    </div>
    <div class="order-1 lg:order-2">
        <div class="lg:sticky lg:top-24">
            <canvas x-ref="c" width="1080" height="1080" class="mx-auto max-h-[70vh] max-w-full rounded-2xl shadow-lg" role="img" :aria-label="'Preview: ' + (head ? head + '. ' : '') + msg"></canvas>
            <div class="mt-4 flex flex-wrap justify-center gap-3">
                <button type="button" @click="save()" class="rounded-full bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700">Download picture</button>
                <button type="button" x-show="canShare" x-cloak @click="share()" class="rounded-full bg-sea-700 px-6 py-3 font-semibold text-white">Share</button>
                <button type="button" @click="seed = Math.random() * 1e9 | 0; draw()" class="rounded-full border border-slate-300 bg-white px-6 py-3 font-semibold text-slate-700 hover:bg-slate-50">Shuffle</button>
            </div>
            <p class="mt-2 text-center text-sm text-slate-500" role="status" x-text="note"></p>
        </div>
    </div>
</div>
<script>
    window.funCard = (cfg) => {
        const rng = (s) => () => { s = (s + 0x6D2B79F5) | 0; let t = Math.imul(s ^ (s >>> 15), 1 | s); t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t; return ((t ^ (t >>> 14)) >>> 0) / 4294967296; };
        const T = 6.28318, dot = (g, x, y, r) => { g.beginPath(); g.arc(x, y, r, 0, T); g.fill(); };
        // every design: (g, w, h, u = short side, r = seeded random, [bg1, bg2, accent, ink])
        const designs = {
            fireworks(g, w, h, u, r, p) {
                for (let i = 0; i < 60; i++) { g.globalAlpha = 0.2 + r() * 0.5; g.fillStyle = p[3]; dot(g, r() * w, r() * h, 1 + r() * 2.5); }
                for (let i = 0; i < 7; i++) { const top = i % 2, x = w * (0.1 + 0.8 * r()), y = top ? h * (0.02 + r() * 0.09) : h * (0.86 + r() * 0.12), R = u * (0.07 + r() * (top ? 0.05 : 0.1)), n = 22 + (r() * 14 | 0);
                    g.strokeStyle = g.fillStyle = [p[2], p[3], '#ff8fa3', '#7ee0ff'][i % 4]; g.lineWidth = u / 330;
                    for (let k = 0; k < n; k++) { const a = k / n * T, q = R * (0.8 + r() * 0.3); g.globalAlpha = 0.75; g.beginPath(); g.moveTo(x + Math.cos(a) * R * 0.25, y + Math.sin(a) * R * 0.25); g.lineTo(x + Math.cos(a) * q, y + Math.sin(a) * q); g.stroke(); dot(g, x + Math.cos(a) * q, y + Math.sin(a) * q, u / 220); } }
            },
            confetti(g, w, h, u, r, p) { for (let i = 0; i < 170; i++) { const y = r() * h, edge = Math.abs(y / h - 0.5) * 2; g.globalAlpha = 0.25 + edge * 0.7; g.fillStyle = [p[2], p[3], '#ff6b8b', '#4cc9f0', '#ffd166'][i % 5]; g.save(); g.translate(r() * w, y); g.rotate(r() * T); const s = u * (0.008 + r() * 0.014); if (edge > 0.55) { if (i % 3) g.fillRect(-s, -s / 2, s * 2, s); else dot(g, 0, 0, s * 0.7); } g.restore(); } },
            crescent(g, w, h, u, r, p) {
                for (let i = 0; i < 70; i++) { g.globalAlpha = 0.25 + r() * 0.6; g.fillStyle = p[3]; dot(g, r() * w, r() * h * 0.75, 1 + r() * 3); }
                const x = w * 0.5, y = h * (h > w ? 0.17 : 0.17), R = u * 0.1; g.globalAlpha = 1; g.fillStyle = p[2]; const d = R * 0.42, q0 = R * 0.78, A = Math.acos((R * R + d * d - q0 * q0) / (2 * R * d)), B = Math.atan2(R * Math.sin(A), R * Math.cos(A) - d); g.beginPath(); g.arc(x, y, R, A, T - A); g.arc(x + d, y, q0, -B, B, true); g.closePath(); g.fill();
                g.fillStyle = 'rgba(0,0,0,.28)'; const b = h * 0.9; g.fillRect(0, b + u * 0.05, w, h); for (let i = 0; i < 9; i++) { const cx = (i + 0.5) * w / 9, q = w / 9 * (i % 2 ? 0.3 : 0.44); g.beginPath(); g.moveTo(cx - q, h); g.lineTo(cx - q, b + u * 0.05); g.quadraticCurveTo(cx - q, b - q * 0.5, cx, b - q); g.quadraticCurveTo(cx + q, b - q * 0.5, cx + q, b + u * 0.05); g.lineTo(cx + q, h); g.fill(); }
            },
            hearts(g, w, h, u, r, p) { for (let i = 0; i < 46; i++) { const y = r() * h, edge = Math.abs(y / h - 0.5) * 2, s = u * (0.015 + r() * 0.04); if (edge < 0.45) continue; g.globalAlpha = 0.25 + r() * 0.6; g.fillStyle = [p[2], p[3], '#ff8fa3'][i % 3]; g.save(); g.translate(r() * w, y); g.rotate((r() - 0.5) * 0.9); g.beginPath(); g.moveTo(0, s * 0.9); g.bezierCurveTo(-s * 1.6, -s * 0.2, -s * 0.8, -s * 1.3, 0, -s * 0.4); g.bezierCurveTo(s * 0.8, -s * 1.3, s * 1.6, -s * 0.2, 0, s * 0.9); g.fill(); g.restore(); } },
            waves(g, w, h, u, r, p) { for (let i = 0; i < 6; i++) { const y = h * (0.62 + i * 0.07), a = u * (0.03 + r() * 0.05), f = 1 + r() * 1.6, o = r() * T; g.globalAlpha = 0.2 + i * 0.05; g.fillStyle = i % 2 ? p[2] : p[3]; g.beginPath(); g.moveTo(0, h); for (let x = 0; x <= w; x += 12) g.lineTo(x, y + Math.sin(x / w * T * f + o) * a); g.lineTo(w, h); g.fill(); } },
            sunrise(g, w, h, u, r, p) { const y = h * 0.86, x = w / 2; g.fillStyle = p[2]; for (let i = 7; i > 0; i--) { g.globalAlpha = 0.1; dot(g, x, y, u * (0.13 + i * 0.075)); } g.globalAlpha = 1; dot(g, x, y, u * 0.15); let m = r() * T; for (let i = 0; i < 3; i++) { g.globalAlpha = 0.45 + i * 0.25; g.fillStyle = p[1]; g.beginPath(); g.moveTo(0, h); for (let k = 0; k <= w; k += 10) g.lineTo(k, h * (0.88 + i * 0.035) + Math.sin(k / w * T * (1.2 + i * 0.7) + m + i) * u * 0.03); g.lineTo(w, h); g.fill(); } },
            bubbles(g, w, h, u, r, p) { for (let i = 0; i < 26; i++) { const R = u * (0.03 + r() * 0.17), x = r() * w, y = r() * h; g.globalAlpha = 0.08 + r() * 0.2; g.fillStyle = i % 2 ? p[2] : p[3]; dot(g, x, y, R); g.globalAlpha = 0.35; g.strokeStyle = p[3]; g.lineWidth = u / 500; g.beginPath(); g.arc(x, y, R, 0, T); g.stroke(); } },
            mountains(g, w, h, u, r, p) { g.globalAlpha = 0.9; g.fillStyle = p[2]; dot(g, w * (0.25 + r() * 0.5), h * 0.24, u * 0.09); for (let i = 0; i < 4; i++) { g.globalAlpha = 0.14 + i * 0.1; g.fillStyle = i % 2 ? p[3] : p[2]; let y = h * (0.6 + i * 0.1); g.beginPath(); g.moveTo(0, h); g.lineTo(0, y); for (let x = 0; x <= w + 1; ) { const st = u * (0.08 + r() * 0.1); x += st; y = h * (0.6 + i * 0.1) - r() * u * 0.17 * (4 - i) / 3; g.lineTo(x, y); } g.lineTo(w, h); g.fill(); } },
            grid(g, w, h, u, r, p) { const s = u / 8; for (let y = 0; y < h; y += s) for (let x = 0; x < w; x += s) { const k = r(); g.globalAlpha = 0.08 + r() * 0.22; g.fillStyle = k < 0.5 ? p[2] : p[3]; g.beginPath(); if (k < 0.25) g.arc(x, y, s, 0, T / 4); else if (k < 0.5) g.arc(x + s, y + s, s, T / 2, T * 0.75); else if (k < 0.7) g.arc(x + s / 2, y + s / 2, s * 0.28, 0, T); else continue; if (k < 0.25) g.lineTo(x, y); else if (k < 0.5) g.lineTo(x + s, y + s); g.fill(); } },
        };
        const palettes = [['#0b2d5b', '#061a36', '#fbbf24', '#ffffff'], ['#3b0a45', '#12052e', '#ff9e5e', '#ffe9f3'], ['#064e4a', '#02211f', '#f6c945', '#e9fff9'], ['#7a1233', '#2c0514', '#ffc2d1', '#fff4f6'], ['#111111', '#000000', '#d4af37', '#f6f0dc'], ['#ffe3cf', '#ffb98a', '#e4572e', '#3a1c12'], ['#dff5ff', '#a7d8f0', '#0e7f88', '#0b2d5b'], ['#efe6ff', '#c9b6f2', '#7b4bc4', '#2c1a52']];
        const first = cfg.wall ? ['', '', '', 'mountains'] : cfg.occasions[cfg.occasion];
        return {
            occ: cfg.occasion, to: '', from: '', head: first[1], msg: first[2], design: first[3], pal: 0, size: cfg.wall ? '1080x1920' : '1080x1080', seed: 7, note: '', canShare: false, designs, palettes,
            init() {
                try { this.canShare = !!navigator.canShare && navigator.canShare({ files: [new File(['x'], 'x.png', { type: 'image/png' })] }); } catch { this.canShare = false; }
                this.draw();
                if (document.fonts) Promise.all(['700 80px Poppins', '500 40px Poppins', '40px "Noto Nastaliq Urdu"'].map((f) => document.fonts.load(f, f.includes('Urdu') ? 'نیا' : 'A'))).then(() => this.draw()).catch(() => {});
            },
            pick() { const o = cfg.occasions[this.occ]; this.head = o[1]; this.msg = o[2]; this.design = o[3]; this.draw(); },
            wrap(g, t, max) { const out = []; for (const para of t.split('\n')) { let l = ''; for (const word of para.split(/\s+/)) { const n = l ? l + ' ' + word : word; if (g.measureText(n).width > max && l) { out.push(l); l = word; } else l = n; } out.push(l); } return out; },
            // text blocks are measured first, then shrunk until the whole column fits
            text(g, w, h, u, p) {
                const B = [];
                if (this.head) B.push([this.head, 700, 0.105, p[2]]);
                if (this.to.trim()) B.push([this.to.trim(), 700, 0.075, p[3]]);
                if (this.msg.trim()) B.push([this.msg.trim(), cfg.wall ? 700 : 500, cfg.wall ? 0.09 : 0.046, p[3]]);
                if (this.from.trim()) B.push(['From ' + this.from.trim(), 500, 0.04, p[2]]);
                const box = h * (h > w ? 0.5 : 0.62);
                for (let k = 1; k > 0.2; k *= 0.93) {
                    let H = 0, wide = false; const lines = [];
                    for (const [t, wt, s, c] of B) { const ur = /[\u0600-\u06FF]/.test(t), px = u * s * k * (ur ? 0.85 : 1); g.font = ur ? px + 'px "Noto Nastaliq Urdu", serif' : wt + ' ' + px + 'px Poppins, sans-serif'; const lh = px * (ur ? 2.1 : 1.32);
                        for (const l of this.wrap(g, t, w * 0.8)) { if (g.measureText(l).width > w * 0.86) wide = true; lines.push([l, g.font, c, lh, ur]); H += lh; } H += u * 0.03; lines.push([null, '', '', u * 0.03]); }
                    if ((H > box || wide) && k > 0.22) continue;
                    let y = h / 2 - (H - u * 0.03) / 2 + (this.design === 'crescent' ? h * 0.03 : 0); g.textAlign = 'center'; g.textBaseline = 'middle';
                    for (const [l, f, c, lh, ur] of lines) { if (l !== null) { g.font = f; g.fillStyle = c; g.direction = ur ? 'rtl' : 'ltr'; g.fillText(l, w / 2, y + lh / 2); } y += lh; }
                    return;
                }
            },
            draw() {
                const c = this.$refs.c, [w, h] = this.size.split('x').map(Number), u = Math.min(w, h), p = palettes[this.pal], g = c.getContext('2d');
                c.width = w; c.height = h;
                const b = g.createLinearGradient(0, 0, w * 0.3, h); b.addColorStop(0, p[0]); b.addColorStop(1, p[1]); g.fillStyle = b; g.fillRect(0, 0, w, h);
                g.save(); designs[this.design](g, w, h, u, rng(this.seed), p); g.restore(); g.globalAlpha = 1;
                this.text(g, w, h, u, p);
                if (!cfg.wall) { g.globalAlpha = 0.75; g.direction = 'ltr'; g.textAlign = 'center'; g.font = '500 ' + u * 0.022 + 'px Poppins, sans-serif'; g.fillStyle = p[3]; g.fillText('buntyfun.com', w / 2, h - u * 0.03); g.globalAlpha = 1; }
            },
            file() { return new Promise((ok) => this.$refs.c.toBlob((b) => ok(new File([b], 'buntyfun-' + (cfg.wall ? 'wallpaper' : this.occ) + '.png', { type: 'image/png' })), 'image/png')); },
            async save() { const f = await this.file(), a = document.createElement('a'); a.href = URL.createObjectURL(f); a.download = f.name; a.click(); setTimeout(() => URL.revokeObjectURL(a.href), 5000); this.note = 'Saved to your downloads.'; BF.track('fun_card_download', { occasion: this.occ, design: this.design }); },
            async share() { try { await navigator.share({ files: [await this.file()], text: cfg.wall ? '' : 'Make yours: ' + location.origin + location.pathname }); BF.track('fun_card_share', { occasion: this.occ }); } catch (e) { if (e.name !== 'AbortError') this.note = 'Sharing did not work here. Use Download instead.'; } },
        };
    };
</script>
