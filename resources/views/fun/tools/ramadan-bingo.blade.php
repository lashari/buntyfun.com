@php use App\Content\RamadanDeeds; @endphp
@include('fun.tools._sheet')
<div x-data="ramBingo({{ Js::from(RamadanDeeds::SETS) }})" class="mx-auto mt-6 max-w-xl">
    <div class="flex flex-wrap justify-center gap-2 font-semibold" role="group" aria-label="Card type">
        <template x-for="k in Object.keys(sets)" :key="k"><button type="button" @click="pick(k)" :aria-pressed="kind === k" class="rounded-full px-5 py-2.5" :class="kind === k ? 'bg-navy-700 text-white' : 'border border-slate-300 bg-white'" x-text="sets[k][0]"></button></template>
    </div>
    <div class="mt-4 grid grid-cols-5 gap-1">
        <template x-for="(t, i) in cells" :key="kind + seed + i"><button type="button" @click="tap(i)" :aria-pressed="on.includes(i)" class="flex h-20 items-center justify-center rounded-xl px-1 text-center font-semibold leading-tight text-[10px] sm:text-sm" :class="on.includes(i) ? (lineCells.includes(i) ? 'bg-brand-600 text-white' : 'bg-sea-700 text-white') : 'border border-slate-200 bg-white text-navy-700'" x-text="t"></button></template>
    </div>
    <p class="mt-3 min-h-6 text-center font-bold text-navy-700" aria-live="polite" x-text="on.length === 25 ? 'Full card! MashaAllah!' : lines.length ? 'Bingo! Lines finished: ' + lines.length : 'Done: ' + (on.length - 1) + ' of 24. Five in a row is a bingo.'"></p>
    <div class="mt-3 flex flex-wrap justify-center gap-2 font-semibold">
        <button type="button" @click="fresh()" class="rounded-full border border-slate-300 bg-white px-5 py-2.5" x-text="sure ? 'Tap again to lose your ticks' : 'New card'"></button>
        <button type="button" @click="share()" class="rounded-full bg-sea-700 px-5 py-2.5 text-white">Share on WhatsApp</button>
    </div>
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 text-center">
        <h2 class="text-lg font-bold">Print bingo cards</h2>
        <p class="mt-1 text-sm text-slate-600">Every card is different. One card on each A4 page. Choose "Save as PDF" in the print window to keep a file.</p>
        <div class="mt-3 flex flex-wrap items-center justify-center gap-2 font-semibold">
            <label class="text-sm">Cards <select x-model.number="n" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-base"><option value="1">1</option><option value="4">4</option><option value="10">10</option><option value="30">30 (a class)</option></select></label>
            <button type="button" @click="print()" class="rounded-full bg-brand-600 px-5 py-2.5 text-white">Print or save as PDF</button>
        </div>
    </div>
</div>
<section class="mx-auto mt-10 max-w-xl">
    <h2 class="text-lg font-bold">All good deeds on the cards</h2>
    @foreach (RamadanDeeds::SETS as [$label, $deeds])
        <h3 class="mt-4 font-semibold">{{ $label }}</h3>
        <p class="mt-1 text-sm leading-relaxed text-slate-700">{{ implode('. ', $deeds) }}.</p>
    @endforeach
</section>
<script>
    window.ramBingo = (sets) => ({
        sets, kind: 'family', seed: 1, on: [12], sure: false, n: 1,
        rows: [0, 1, 2, 3, 4].flatMap((r) => [[0, 1, 2, 3, 4].map((c) => r * 5 + c), [0, 1, 2, 3, 4].map((c) => c * 5 + r)]).concat([[0, 6, 12, 18, 24], [4, 8, 12, 16, 20]]),
        init() { const s = BF.store.get('ramadan_bingo'); if (s && sets[s.kind] && s.on) Object.assign(this, { kind: s.kind, seed: s.seed, on: s.on }); else this.seed = this.roll(); },
        roll() { return Math.floor(Math.random() * 1e9) + 1; },
        // The same number always gives the same card, so only the number is saved.
        card(kind, seed) {
            const a = [...sets[kind][1]]; let s = seed;
            const rnd = () => { s = (s + 0x6D2B79F5) | 0; let t = Math.imul(s ^ (s >>> 15), 1 | s); t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t; return ((t ^ (t >>> 14)) >>> 0) / 4294967296; };
            for (let i = a.length - 1; i > 0; i--) { const j = Math.floor(rnd() * (i + 1)); [a[i], a[j]] = [a[j], a[i]]; }
            const c = a.slice(0, 24); c.splice(12, 0, 'Ramadan Mubarak 🌙'); return c;
        },
        get cells() { return this.card(this.kind, this.seed); },
        get lines() { return this.rows.filter((r) => r.every((i) => this.on.includes(i))); },
        get lineCells() { return this.lines.flat(); },
        save() { BF.store.set('ramadan_bingo', { kind: this.kind, seed: this.seed, on: this.on }); },
        tap(i) {
            this.sure = false; if (i === 12) return;
            const before = this.lines.length; this.on = this.on.includes(i) ? this.on.filter((x) => x !== i) : [...this.on, i];
            this.save(); if (this.lines.length > before) BF.track('game_complete', { game_key: 'ramadan_bingo', score: this.lines.length, mode: this.kind });
        },
        fresh() { if (this.on.length > 1 && !this.sure) { this.sure = true; return; } this.sure = false; this.seed = this.roll(); this.on = [12]; this.save(); },
        pick(k) { if (k === this.kind) return; if (this.on.length > 1 && !this.sure) { this.sure = true; return; } this.kind = k; this.fresh(); },
        share() { BF.track('whatsapp', { page_path: location.pathname }); window.open('https://wa.me/?text=' + encodeURIComponent('Ramadan Bingo: ' + (this.on.length - 1) + ' good deeds done. Get your own card:\n' + location.origin + location.pathname), '_blank', 'noopener'); },
        print() {
            const seeds = [this.seed]; while (seeds.length < this.n) { const s = this.roll(); if (!seeds.includes(s)) seeds.push(s); }
            printSheet(seeds.map((s) => { const c = this.card(this.kind, s); return '<div class="page"><h2 style="text-align:center">Ramadan Bingo</h2><p style="text-align:center;margin:4px 0 12px">Name: ______________________ &nbsp; Tick a box when the good deed is done. Five in a row is a bingo.</p><table style="table-layout:fixed">'
                + [0, 1, 2, 3, 4].map((r) => '<tr>' + c.slice(r * 5, r * 5 + 5).map((t) => '<td style="height:44mm;padding:6px;text-align:center;font-size:15px;font-weight:bold">' + t + '</td>').join('') + '</tr>').join('') + '</table><p class="foot">Free cards: buntyfun.com/fun/ramadan-bingo</p></div>'; }).join(''));
        },
    });
</script>
