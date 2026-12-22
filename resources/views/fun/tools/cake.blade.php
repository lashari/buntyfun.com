<div x-data="funCake()" class="mt-6 grid gap-6 lg:grid-cols-[1fr_1.1fr]">
    <div class="order-2 space-y-4 lg:order-1">
        <label class="block text-sm font-medium">Name on the cake<input x-model="name" @input="draw()" maxlength="18" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"></label>
        <label class="block text-sm font-medium">Age (optional)<input x-model="age" @input="draw()" inputmode="numeric" maxlength="3" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base"></label>
        <label class="block text-sm font-medium">Photo (optional, stays on your device)<input type="file" accept="image/*" @change="photo($event)" class="mt-1 block w-full text-sm"></label>
        <fieldset><legend class="text-sm font-medium">Cake</legend>
            <div class="mt-2 grid grid-cols-3 gap-2 text-sm"><template x-for="(k, i) in cakes" :key="i"><button type="button" @click="kind = i; draw()" :aria-pressed="kind === i" :class="kind === i ? 'border-brand-500 ring-2 ring-brand-200' : 'border-slate-300'" class="rounded-xl border bg-white px-2 py-2" x-text="k.n"></button></template></div></fieldset>
    </div>
    <div class="order-1 lg:order-2">
        <canvas x-ref="c" width="1080" height="1080" class="mx-auto max-h-[70vh] max-w-full rounded-2xl shadow-lg" role="img" :aria-label="'Birthday cake with the name ' + name"></canvas>
        <div class="mt-4 flex flex-wrap justify-center gap-3">
            <button type="button" @click="save()" class="rounded-full bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700">Download picture</button>
            <button type="button" x-show="canShare" x-cloak @click="share()" class="rounded-full bg-sea-700 px-6 py-3 font-semibold text-white">Share</button>
        </div>
        <p class="mt-2 text-center text-sm text-slate-500" role="status" x-text="note"></p>
    </div>
</div>
<script>
    window.funCake = () => ({
        name: 'Ayesha', age: '', kind: 0, img: null, note: '', canShare: false,
        // bg, bg2, sponge side, icing, text on cake, accent
        cakes: [
            { n: 'Strawberry', c: ['#ffe3ec', '#ffb3c9', '#fff4e6', '#ff5c8a', '#a1123f', '#d90429'], t: 'berries' },
            { n: 'Chocolate', c: ['#f6e3cf', '#d9a87c', '#6b3a20', '#3a1c0f', '#ffe8c7', '#f2b84b'], t: 'balls' },
            { n: 'Pistachio', c: ['#e9f7e1', '#a9d6a0', '#f7ffe9', '#6fae55', '#22531f', '#e7568a'], t: 'petals' },
            { n: 'Blueberry', c: ['#dfe9ff', '#8fa8f0', '#f4f6ff', '#4a5fd0', '#1d2a7a', '#26348f'], t: 'balls' },
            { n: 'Rainbow', c: ['#fff6cf', '#9fe3ff', '#ffffff', '#ff7ab8', '#5b2be0', '#ffd23f'], t: 'sprinkles' },
            { n: 'Black gold', c: ['#2a2a30', '#0c0c0f', '#1c1c20', '#d4a94a', '#f6dfa0', '#f6dfa0'], t: 'stars' },
        ],
        init() {
            try { this.canShare = !!navigator.canShare && navigator.canShare({ files: [new File(['x'], 'x.jpg', { type: 'image/jpeg' })] }); } catch { this.canShare = false; }
            this.draw(); if (document.fonts) Promise.all([document.fonts.load('700 60px Poppins', 'A'), document.fonts.load('60px "Noto Nastaliq Urdu"', 'نام')]).then(() => this.draw()).catch(() => {});
        },
        photo(e) { const f = e.target.files[0]; if (!f) { this.img = null; this.draw(); return; } const u = URL.createObjectURL(f), im = new Image(); im.onload = () => { this.img = im; this.draw(); URL.revokeObjectURL(u); }; im.onerror = () => { this.note = 'This file could not be opened as a photo.'; URL.revokeObjectURL(u); }; im.src = u; },
        draw() {
            const g = this.$refs.c.getContext('2d'), k = this.cakes[this.kind], [b1, b2, side, ice, ink, acc] = k.c, T = 6.2832;
            const circ = (x, y, r, f) => { g.fillStyle = f; g.beginPath(); g.arc(x, y, r, 0, T); g.fill(); }, ell = (x, y, a, b, f) => { g.fillStyle = f; g.beginPath(); g.ellipse(x, y, a, b, 0, 0, T); g.fill(); };
            const bg = g.createRadialGradient(540, 430, 80, 540, 540, 820); bg.addColorStop(0, b1); bg.addColorStop(1, b2); g.fillStyle = bg; g.fillRect(0, 0, 1080, 1080);
            const conf = ['#ff5d8f', '#ffd23f', '#4cc9f0', '#80ed99', '#b388ff'];
            for (let i = 0; i < 70; i++) { const x = (i * 197) % 1080, y = (i * 131) % 1000; if (x > 170 && x < 910 && y > 60) continue; g.save(); g.translate(x, y); g.rotate(i); g.fillStyle = conf[i % 5]; if (i % 2) g.fillRect(-14, -5, 28, 10); else { g.beginPath(); g.arc(0, 0, 8, 0, T); g.fill(); } g.restore(); }
            g.fillStyle = 'rgba(0,0,0,.13)'; g.beginPath(); g.ellipse(540, 985, 440, 42, 0, 0, T); g.fill(); ell(540, 956, 440, 50, '#ffffff'); ell(540, 948, 400, 40, '#eef1f5');
            const tier = (cx, top, w, h, s) => { // one cake layer: side, cream lines, top, dripping icing
                const x = cx - w / 2, r = w * 0.075; g.fillStyle = side; g.beginPath(); g.moveTo(x, top); g.lineTo(x, top + h); g.ellipse(cx, top + h, w / 2, r, 0, Math.PI, 0, true); g.lineTo(x + w, top); g.fill();
                const sh = g.createLinearGradient(x, 0, x + w, 0); sh.addColorStop(0, 'rgba(0,0,0,.20)'); sh.addColorStop(0.25, 'rgba(255,255,255,.12)'); sh.addColorStop(0.7, 'rgba(0,0,0,0)'); sh.addColorStop(1, 'rgba(0,0,0,.24)'); g.fillStyle = sh; g.fill();
                g.fillStyle = ice; g.beginPath(); g.moveTo(x, top); const n = s, q = w / n; for (let i = 0; i < n; i++) { const a = x + i * q, e = Math.sqrt(Math.max(0, 1 - Math.pow((a + q / 2 - cx) / (w / 2), 2))) * r, d = top + e + 26 + ((i * 37) % 5) * h * 0.045; g.lineTo(a, d - 18); g.bezierCurveTo(a, d + 26, a + q * 0.62, d + 26, a + q * 0.62, d - 14); g.quadraticCurveTo(a + q * 0.8, d - 34, a + q, d - 18); } g.lineTo(x + w, top); g.fill(); ell(cx, top, w / 2, r, ice);
                g.globalAlpha = 0.25; ell(cx - w * 0.08, top - r * 0.12, w * 0.36, r * 0.55, '#fff'); g.globalAlpha = 1;
                for (let i = 0; i <= 26; i++) { const a = Math.PI * (1 - i / 26), px = cx + Math.cos(a) * w / 2, py = top + h + Math.sin(a) * r; circ(px, py - 6, w * 0.021, ice); circ(px - 3, py - 11, w * 0.007, 'rgba(255,255,255,.55)'); }
            };
            tier(540, 640, 720, 270, 15); tier(540, 440, 440, 170, 10);
            const top = (x, y, i) => { if (k.t === 'berries') { g.fillStyle = acc; g.beginPath(); g.moveTo(x, y + 26); g.bezierCurveTo(x - 40, y - 4, x - 22, y - 34, x, y - 24); g.bezierCurveTo(x + 22, y - 34, x + 40, y - 4, x, y + 26); g.fill(); g.fillStyle = '#ffe9a8'; for (const [a, b] of [[-9, -6], [8, -8], [0, 6]]) g.fillRect(x + a, y + b, 4, 6); g.fillStyle = '#3f9b46'; g.beginPath(); g.moveTo(x - 17, y - 26); g.lineTo(x, y - 14); g.lineTo(x + 17, y - 26); g.lineTo(x, y - 38); g.fill(); }
                else if (k.t === 'petals') { for (let j = 0; j < 6; j++) circ(x + Math.cos(j * 1.047) * 15, y + Math.sin(j * 1.047) * 11, 11, acc); circ(x, y, 8, '#ffe08a'); }
                else if (k.t === 'sprinkles') { circ(x, y, 22, conf[i % 5]); circ(x - 7, y - 8, 6, 'rgba(255,255,255,.7)'); }
                else if (k.t === 'stars') { g.fillStyle = acc; g.beginPath(); for (let j = 0; j < 10; j++) { const r = j % 2 ? 10 : 25, a = j * 0.6283 - 1.5708; g.lineTo(x + Math.cos(a) * r, y + Math.sin(a) * r); } g.fill(); }
                else { circ(x, y, 24, acc); circ(x - 8, y - 9, 7, 'rgba(255,255,255,.6)'); } };
            for (let i = 0; i < 9; i++) { const a = Math.PI * (0.06 + i * 0.11); if (Math.abs(Math.cos(a)) > 0.63) top(540 + Math.cos(a) * 320, 636 + Math.sin(a) * 26, i); }
            // photo or age sits on top, with candles either side
            const mid = this.img || this.age.trim(); for (const x of mid ? [370, 410, 670, 710] : [410, 475, 540, 605, 670]) { const y = 436; g.fillStyle = conf[(x / 5 | 0) % 5]; g.fillRect(x - 8, y - 96, 16, 100); g.fillStyle = 'rgba(255,255,255,.7)'; for (let j = 0; j < 4; j++) g.fillRect(x - 8, y - 88 + j * 24, 16, 8); g.globalAlpha = 0.25; circ(x, y - 124, 34, '#ffd23f'); g.globalAlpha = 1; g.fillStyle = '#ff9d1f'; g.beginPath(); g.moveTo(x, y - 156); g.quadraticCurveTo(x + 20, y - 118, x, y - 102); g.quadraticCurveTo(x - 20, y - 118, x, y - 156); g.fill(); circ(x, y - 114, 5, '#fff6c9'); }
            if (this.img) { const im = this.img, R = 138, s = Math.max(2 * R / im.width, 2 * R / im.height); g.fillStyle = '#b98b52'; g.fillRect(534, 380, 12, 66); circ(540, 270, R + 14, '#fff'); circ(540, 270, R + 6, acc); g.save(); g.beginPath(); g.arc(540, 270, R, 0, T); g.clip(); g.drawImage(im, 540 - im.width * s / 2, 270 - im.height * s / 2, im.width * s, im.height * s); g.restore(); }
            else if (this.age.trim()) { g.font = '700 200px Poppins, sans-serif'; g.textAlign = 'center'; g.textBaseline = 'alphabetic'; g.direction = 'ltr'; g.lineWidth = 22; g.strokeStyle = '#fff'; g.lineJoin = 'round'; g.strokeText(this.age.trim(), 540, 420); g.fillStyle = acc; g.fillText(this.age.trim(), 540, 420); }
            const dark = this.kind === 5, line = (t, y, max, size, col, out) => { const ur = /[\u0600-\u06FF]/.test(t); let s = ur ? size * 0.85 : size; const f = () => { g.font = ur ? s + 'px "Noto Nastaliq Urdu", serif' : '700 ' + s + 'px Poppins, sans-serif'; }; f(); while (g.measureText(t).width > max && s > 20) { s -= 2; f(); } g.textAlign = 'center'; g.textBaseline = 'middle'; g.direction = ur ? 'rtl' : 'ltr'; if (out) { g.lineWidth = s * 0.16; g.lineJoin = 'round'; g.strokeStyle = out; g.strokeText(t, 540, y); } g.fillStyle = col; g.fillText(t, 540, y); };
            line('Happy Birthday', this.img ? 74 : 110, 860, this.img ? 72 : 92, dark ? '#f6dfa0' : ink);
            if (this.kind === 1) line('Happy Birthday', this.img ? 74 : 110, 860, this.img ? 72 : 92, '#3a1c0f');
            if (this.name.trim()) line(this.name.trim(), 838, 620, 118, ink, dark || this.kind === 1 ? 'rgba(0,0,0,.35)' : '#ffffff');
            g.globalAlpha = 0.75; g.direction = 'ltr'; g.font = '500 22px Poppins, sans-serif'; g.fillStyle = dark ? '#fff' : '#333'; g.fillText('buntyfun.com', 540, 1052); g.globalAlpha = 1;
        },
        file() { return new Promise((ok) => this.$refs.c.toBlob((b) => ok(new File([b], 'birthday-cake.jpg', { type: 'image/jpeg' })), 'image/jpeg', 0.92)); },
        async save() { const f = await this.file(), a = document.createElement('a'); a.href = URL.createObjectURL(f); a.download = f.name; a.click(); setTimeout(() => URL.revokeObjectURL(a.href), 5000); this.note = 'Saved to your downloads.'; BF.track('fun_cake_download', { cake: this.cakes[this.kind].n }); },
        async share() { try { await navigator.share({ files: [await this.file()] }); BF.track('fun_cake_share', { cake: this.cakes[this.kind].n }); } catch (e) { if (e.name !== 'AbortError') this.note = 'Sharing did not work here. Use Download instead.'; } },
    });
</script>
