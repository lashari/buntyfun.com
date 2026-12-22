<div x-data="funLove()" class="mx-auto mt-6 max-w-xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <form @submit.prevent="run()" class="grid gap-3 sm:grid-cols-2">
        <label class="text-sm font-medium">First name<input x-model="a" required maxlength="40" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-base"></label>
        <label class="text-sm font-medium">Second name<input x-model="b" required maxlength="40" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-base"></label>
        <button class="rounded-full bg-brand-600 px-6 py-3 font-semibold text-white hover:bg-brand-700 sm:col-span-2">Calculate</button>
    </form>
    <div x-show="score !== null" x-cloak class="mt-6 text-center" aria-live="polite">
        <p class="text-6xl font-bold text-brand-600"><span x-text="shown"></span>%</p>
        <div class="mx-auto mt-3 h-3 max-w-sm overflow-hidden rounded-full bg-brand-100"><div class="h-full rounded-full bg-brand-500" :style="'width:' + shown + '%'"></div></div>
        <p class="mt-4 text-lg font-semibold text-navy-700" x-text="names"></p>
        <p class="mt-1 text-slate-600" x-text="text"></p>
        <p class="mt-3 rounded-xl bg-navy-50 p-3 text-sm">FLAMES says: <strong x-text="flames"></strong></p>
        <a :href="'https://wa.me/?text=' + encodeURIComponent(names + ': ' + score + '% 💘 FLAMES: ' + flames + '\nTry yours: ' + location.origin + location.pathname)" target="_blank" rel="noopener" class="mt-4 inline-block rounded-full bg-sea-700 px-5 py-2.5 font-semibold text-white">Share result on WhatsApp</a>
    </div>
    <p class="mt-5 text-center text-xs text-slate-500">Just for fun. The score comes from the letters, nothing else.</p>
</div>
<script>
    window.funLove = () => ({
        a: '', b: '', score: null, shown: 0, text: '', flames: '', names: '',
        run() {
            const clean = (s) => s.toLowerCase().normalize('NFKC').replace(/[^\p{L}\p{M}]/gu, '');
            const x = clean(this.a), y = clean(this.b);
            if (!x || !y) return;
            let h = 2166136261;
            for (const c of [x, y].sort().join('+')) { h ^= c.codePointAt(0); h = Math.imul(h, 16777619) >>> 0; }
            this.score = 35 + (h % 65);
            this.names = this.a.trim() + ' + ' + this.b.trim();
            this.text = this.score > 89 ? 'Somebody call the caterers.' : this.score > 74 ? 'Very promising. Share your snacks.' : this.score > 54 ? 'Good start. Laugh at each other\'s jokes.' : 'The letters are shy today. Tea may help.';
            const l = [...x], r = [...y];
            for (let i = l.length - 1; i >= 0; i--) { const j = r.indexOf(l[i]); if (j > -1) { l.splice(i, 1); r.splice(j, 1); } }
            const n = l.length + r.length, f = ['Friends', 'Love', 'Affection', 'Marriage', 'Enemies', 'Siblings'];
            let p = 0; while (n && f.length > 1) { p = (p + n - 1) % f.length; f.splice(p, 1); }
            this.flames = n ? f[0] : 'No letters left, a perfect match of names';
            BF.track('fun_love');
            if (matchMedia('(prefers-reduced-motion: reduce)').matches) { this.shown = this.score; return; }
            this.shown = 0; const t = setInterval(() => { this.shown = Math.min(this.score, this.shown + 2); if (this.shown >= this.score) clearInterval(t); }, 20);
        },
    });
</script>
