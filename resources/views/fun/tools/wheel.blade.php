<div x-data="funWheel()" class="mt-6 grid gap-6 md:grid-cols-[1.2fr_1fr]">
    <div class="text-center">
        <div class="relative mx-auto w-full max-w-md">
            <div class="absolute left-1/2 top-0 z-10 h-0 w-0 -translate-x-1/2 border-x-[14px] border-t-[26px] border-x-transparent border-t-navy-700" aria-hidden="true"></div>
            <canvas x-ref="c" width="800" height="800" class="w-full cursor-pointer" @click="spin()" role="img" aria-label="Wheel with your entries"></canvas>
        </div>
        <button type="button" @click="spin()" :disabled="busy" class="mt-4 rounded-full bg-brand-600 px-10 py-3 text-lg font-semibold text-white hover:bg-brand-700 disabled:opacity-60" x-text="busy ? 'Spinning…' : 'Spin'">Spin</button>
        <p class="mt-4 min-h-10 text-2xl font-bold text-navy-700" aria-live="polite" x-text="win ? '🎉 ' + win : ''"></p>
    </div>
    <div>
        <label class="text-sm font-medium">Names or choices, one per line
            <textarea x-model="text" @input="edit()" rows="10" :disabled="busy" class="mt-1 w-full rounded-xl border border-slate-300 bg-white p-3 text-base"></textarea></label>
        <label class="mt-2 flex items-center gap-2 text-sm"><input type="checkbox" x-model="remove" class="h-4 w-4"> Remove the winner after each spin</label>
        <p class="mt-4 text-sm font-medium">Ready wheels</p>
        <div class="mt-2 flex flex-wrap gap-2 text-sm">
            <template x-for="(v, k) in presets" :key="k"><button type="button" :disabled="busy" @click="text = v.join('\n'); edit()" class="rounded-full border border-slate-300 bg-white px-3 py-1.5 hover:border-brand-400" x-text="k"></button></template>
        </div>
    </div>
</div>
<script>
    window.funWheel = () => ({
        text: '', remove: false, busy: false, win: '', rot: 0,
        presets: { 'Yes or no': ['Yes', 'No', 'Yes', 'No', 'Yes', 'No'], 'Numbers 1 to 10': [1, 2, 3, 4, 5, 6, 7, 8, 9, 10], 'What to eat': ['Biryani', 'Pizza', 'Burger', 'Karahi', 'Pasta', 'Daal chawal', 'Shawarma', 'Cook at home'], 'Truth or dare': ['Truth', 'Dare', 'Truth', 'Dare', 'Truth', 'Dare'], 'Family game': ['Ludo', 'Chess', 'Quiz', 'Charades', 'Truth or dare', 'Riddles'] },
        init() { const s = BF.store.get('wheel'); this.text = typeof s === 'string' && s.trim() ? s : ['Ali', 'Sara', 'Omar', 'Ayesha', 'Bilal', 'Zara'].join('\n'); this.draw(); },
        list() { return this.text.split('\n').map((x) => x.trim()).filter(Boolean).slice(0, 60); },
        edit() { this.win = ''; BF.store.set('wheel', this.text); this.draw(); },
        draw() {
            const c = this.$refs.c, g = c.getContext('2d'), L = this.list(), n = L.length, col = ['#f57c00', '#0b2d5b', '#14b8c4', '#fbbf24', '#1e4c8a', '#fb923c'];
            g.clearRect(0, 0, 800, 800); if (!n) return;
            const w = 2 * Math.PI / n, size = Math.max(14, Math.min(38, 640 / n));
            L.forEach((t, i) => {
                let k = i % col.length; if (n > 1 && i === n - 1 && k === 0) k = 2;
                g.save(); g.translate(400, 400); g.rotate(this.rot + i * w);
                g.beginPath(); g.moveTo(0, 0); g.arc(0, 0, 380, 0, w); g.closePath(); g.fillStyle = col[k]; g.fill(); g.strokeStyle = '#fff'; g.lineWidth = n > 1 ? 3 : 0.01; g.stroke();
                g.rotate(w / 2); g.fillStyle = k === 1 || k === 4 ? '#fff' : '#061a36'; g.font = '600 ' + size + 'px Poppins, sans-serif'; g.textAlign = 'right'; g.textBaseline = 'middle';
                let s = t; while (g.measureText(s).width > 280 && s.length > 2) s = s.slice(0, -2) + '…'; g.fillText(s, 355, 0); g.restore();
            });
            g.beginPath(); g.arc(400, 400, 46, 0, 7); g.fillStyle = '#fff'; g.fill();
        },
        rand(n) { const m = Math.floor(4294967296 / n) * n, b = new Uint32Array(1); do crypto.getRandomValues(b); while (b[0] >= m); return b[0] % n; },
        spin() {
            const L = this.list(); if (this.busy || L.length < 2) return;
            this.busy = true; this.win = ''; BF.track('fun_wheel_spin');
            const i = this.rand(L.length), w = 2 * Math.PI / L.length, T = 2 * Math.PI, from = this.rot % T;
            // the pointer is at the top (-90°): stop somewhere inside the winner's slice, never on its edge
            let to = -Math.PI / 2 - (i + 0.15 + Math.random() * 0.7) * w; while (to < from) to += T; to += 5 * T;
            const ms = matchMedia('(prefers-reduced-motion: reduce)').matches ? 300 : 4200, t0 = performance.now();
            const step = (t) => { const p = Math.min(1, Math.max(0, (t - t0) / ms)); this.rot = from + (to - from) * (1 - Math.pow(1 - p, 4)); this.draw();
                if (p < 1) return requestAnimationFrame(step);
                this.busy = false; this.win = L[i];
                if (this.remove) { L.splice(i, 1); this.text = L.join('\n'); BF.store.set('wheel', this.text); setTimeout(() => { if (!this.busy) this.draw(); }, 1500); } };
            requestAnimationFrame(step);
        },
    });
</script>
